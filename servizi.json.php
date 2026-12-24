<?php
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: public, max-age=3600');
header('Access-Control-Allow-Origin: *');

require __DIR__ . '/includes/ai-discovery.php';
require __DIR__ . '/data/branche-data.php';

$c = csr_site_config();
$services = csr_services_export($BRANCHE);

echo json_encode([
  '@context'     => 'https://schema.org',
  '@type'        => 'ItemList',
  'name'         => $c['name'] . ' – Catalogo servizi',
  'description'  => 'Elenco machine-readable delle specialità e prestazioni del poliambulatorio.',
  'url'          => csr_site_url('servizi.php'),
  'dateModified' => gmdate('c'),
  'organization' => [
    'name'      => $c['name'],
    'legalName' => $c['legal_name'],
    'url'       => csr_site_url('/'),
    'telephone' => $c['phone'],
    'email'     => $c['email'],
    'address'   => $c['address']['street'] . ', ' . $c['address']['postal'] . ' ' . $c['address']['city'] . ' (' . $c['address']['region'] . ')',
    'booking'   => $c['booking_url'],
  ],
  'pages' => [
    ['name' => 'Home', 'url' => csr_site_url('index.php')],
    ['name' => 'Servizi', 'url' => csr_site_url('servizi.php')],
    ['name' => 'Privacy', 'url' => csr_site_url('privacy.php')],
    ['name' => 'llms.txt', 'url' => csr_site_url($c['ai_resources']['llms'])],
    ['name' => 'Sitemap', 'url' => csr_site_url($c['ai_resources']['sitemap'])],
  ],
  'services' => $services,
  'stats'    => [
    'total'       => count($services),
    'active'      => count(array_filter($services, function ($s) { return $s['status'] === 'active'; })),
    'coming_soon' => count(array_filter($services, function ($s) { return $s['status'] === 'coming_soon'; })),
  ],
], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT);
