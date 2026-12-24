<?php
/**
 * Metadati machine-readable: JSON-LD, link discovery per crawler e assistenti AI.
 */

function csr_site_config() {
  static $config = null;
  if ($config === null) {
    $config = require dirname(__DIR__) . '/data/site-config.php';
  }
  return $config;
}

function csr_site_url($path = '') {
  $base = rtrim(csr_site_config()['base_url'], '/');
  if ($path === '' || $path === '/') {
    return $base . '/';
  }
  return $base . '/' . ltrim($path, '/');
}

function csr_service_is_active(array $b) {
  return !empty($b['active']) && !empty($b['intro']);
}

function csr_services_export(array $branche) {
  $out = [];
  foreach ($branche as $slug => $b) {
    $active = csr_service_is_active($b);
    $out[] = [
      'id'          => $slug,
      'name'        => $b['title'] ?? $slug,
      'subtitle'    => $b['subtitle'] ?? '',
      'status'      => $active ? 'active' : 'coming_soon',
      'url'         => $active ? csr_site_url('servizio.php?b=' . rawurlencode($slug)) : null,
      'description' => $b['intro'] ?? '',
      'meta_desc'   => $b['meta_desc'] ?? '',
      'booking_url' => $b['cta_url'] ?? csr_site_config()['booking_url'],
    ];
  }
  return $out;
}

function csr_opening_hours_schema() {
  $specs = [];
  foreach (csr_site_config()['opening_hours'] as $block) {
    $specs[] = [
      '@type'     => 'OpeningHoursSpecification',
      'dayOfWeek' => $block['days'],
      'opens'     => $block['opens'],
      'closes'    => $block['closes'],
    ];
  }
  return $specs;
}

function csr_load_branche() {
  static $branche = null; if ($branche === null && isset($GLOBALS['BRANCHE'])) { $branche = $GLOBALS['BRANCHE']; } // evita il doppio caricamento (errore 500)
  if ($branche === null) {
    $file = dirname(__DIR__) . '/data/branche-data.php';
    if (is_file($file)) {
      require $file;
      $branche = isset($BRANCHE) && is_array($BRANCHE) ? $BRANCHE : [];
    } else {
      $branche = [];
    }
  }
  return $branche;
}

function csr_organization_schema() {
  $c = csr_site_config();
  $addr = $c['address'];
  $specialties = [];
  foreach (csr_load_branche() as $b) {
    if (csr_service_is_active($b) && !empty($b['title'])) {
      $specialties[] = $b['title'];
    }
  }
  $schema = [
    '@type'            => ['MedicalClinic', 'MedicalBusiness'],
    '@id'              => csr_site_url('#organization'),
    'name'             => $c['name'],
    'legalName'        => $c['legal_name'],
    'description'      => $c['description'],
    'url'              => csr_site_url('/'),
    'telephone'        => $c['phone'],
    'email'            => $c['email'],
    'vatID'            => $c['vat_id'],
    'image'            => csr_site_url('/video/poster.jpg'),
    'address'          => [
      '@type'           => 'PostalAddress',
      'streetAddress'   => $addr['street'],
      'addressLocality' => $addr['city'],
      'addressRegion'   => $addr['region'],
      'postalCode'      => $addr['postal'],
      'addressCountry'  => $addr['country'],
    ],
    'geo' => [
      '@type'     => 'GeoCoordinates',
      'latitude'  => $c['geo']['latitude'],
      'longitude' => $c['geo']['longitude'],
    ],
    'openingHoursSpecification' => csr_opening_hours_schema(),
    'sameAs'                    => [$c['booking_url']],
    'availableLanguage'         => ['Italian'],
  ];
  if ($specialties) {
    $schema['medicalSpecialty'] = array_values(array_unique($specialties));
  }
  return $schema;
}

function csr_website_schema() {
  $c = csr_site_config();
  return [
    '@type'     => 'WebSite',
    '@id'       => csr_site_url('#website'),
    'url'       => csr_site_url('/'),
    'name'      => $c['name'],
    'inLanguage'=> 'it',
    'publisher' => ['@id' => csr_site_url('#organization')],
  ];
}

function csr_build_jsonld(array $page = []) {
  $graph = [
    csr_organization_schema(),
    csr_website_schema(),
  ];

  $canonical = $page['canonical'] ?? csr_site_url('/');
  $webPage = [
    '@type'       => $page['schema_type'] ?? 'WebPage',
    '@id'         => $canonical . '#webpage',
    'url'         => $canonical,
    'name'        => $page['title'] ?? csr_site_config()['name'],
    'description' => $page['description'] ?? csr_site_config()['description'],
    'inLanguage'  => 'it',
    'isPartOf'    => ['@id' => csr_site_url('#website')],
    'about'       => ['@id' => csr_site_url('#organization')],
  ];
  $graph[] = $webPage;

  if (!empty($page['service'])) {
    $s = $page['service'];
    $slug = $page['service_slug'] ?? '';
    $graph[] = [
      '@type'       => 'Service',
      '@id'         => $canonical . '#service',
      'name'        => $s['title'] ?? '',
      'description' => $s['intro'] ?? '',
      'url'         => $canonical,
      'provider'    => ['@id' => csr_site_url('#organization')],
      'serviceType' => $s['subtitle'] ?? '',
      'identifier'  => $slug,
    ];
    $webPage['mainEntity'] = ['@id' => $canonical . '#service'];
  }

  if (!empty($page['breadcrumb'])) {
    $items = [];
    $pos = 1;
    foreach ($page['breadcrumb'] as $crumb) {
      $entry = [
        '@type'    => 'ListItem',
        'position' => $pos++,
        'name'     => $crumb['name'],
      ];
      if (!empty($crumb['url'])) {
        $entry['item'] = $crumb['url'];
      }
      $items[] = $entry;
    }
    $graph[] = [
      '@type'           => 'BreadcrumbList',
      '@id'             => $canonical . '#breadcrumb',
      'itemListElement' => $items,
    ];
  }

  return [
    '@context' => 'https://schema.org',
    '@graph'   => $graph,
  ];
}

function csr_render_ai_head(array $page = []) {
  $c = csr_site_config();
  $jsonld = csr_build_jsonld($page);
  $esc = function ($s) {
    return htmlspecialchars($s, ENT_QUOTES, 'UTF-8');
  };
  ?>
  <meta name="robots" content="index, follow, max-image-preview:large">
  <meta name="author" content="<?php echo $esc($c['legal_name']); ?>">
  <link rel="alternate" type="text/plain" href="<?php echo $esc(csr_site_url($c['ai_resources']['llms'])); ?>" title="llms.txt – guida per assistenti AI">
  <link rel="alternate" type="application/json" href="<?php echo $esc(csr_site_url($c['ai_resources']['services'])); ?>" title="Catalogo servizi (JSON)">
  <?php if (!empty($page['canonical'])): ?>
  <meta property="og:type" content="website">
  <meta property="og:locale" content="<?php echo $esc($c['locale']); ?>">
  <meta property="og:site_name" content="<?php echo $esc($c['name']); ?>">
  <meta property="og:title" content="<?php echo $esc($page['title'] ?? $c['name']); ?>">
  <meta property="og:description" content="<?php echo $esc($page['description'] ?? $c['description']); ?>">
  <meta property="og:url" content="<?php echo $esc($page['canonical']); ?>">
  <?php endif; ?>
  <script type="application/ld+json"><?php echo json_encode($jsonld, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT); ?></script>
  <?php
}
