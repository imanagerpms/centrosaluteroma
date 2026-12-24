<?php
header('Content-Type: application/xml; charset=utf-8');
header('Cache-Control: public, max-age=3600');

require __DIR__ . '/includes/ai-discovery.php';
require __DIR__ . '/data/branche-data.php';

$urls = [
  ['loc' => csr_site_url('index.php'), 'priority' => '1.0', 'changefreq' => 'weekly'],
  ['loc' => csr_site_url('servizi.php'), 'priority' => '0.9', 'changefreq' => 'weekly'],
  ['loc' => csr_site_url('giorgio-crucitti.php'), 'priority' => '0.8', 'changefreq' => 'monthly'],
  ['loc' => csr_site_url('privacy.php'), 'priority' => '0.3', 'changefreq' => 'yearly'],
  ['loc' => csr_site_url('servizi.json'), 'priority' => '0.5', 'changefreq' => 'weekly'],
  ['loc' => csr_site_url('llms.txt'), 'priority' => '0.4', 'changefreq' => 'weekly'],
];

foreach ($BRANCHE as $slug => $b) {
  if (!csr_service_is_active($b)) {
    continue;
  }
  $urls[] = [
    'loc'        => csr_site_url('servizio.php?b=' . rawurlencode($slug)),
    'priority'   => '0.8',
    'changefreq' => 'monthly',
  ];
}

$lastmod = gmdate('Y-m-d');

echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
echo '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";
foreach ($urls as $u) {
  echo "  <url>\n";
  echo '    <loc>' . htmlspecialchars($u['loc'], ENT_XML1) . "</loc>\n";
  echo '    <lastmod>' . $lastmod . "</lastmod>\n";
  echo '    <changefreq>' . $u['changefreq'] . "</changefreq>\n";
  echo '    <priority>' . $u['priority'] . "</priority>\n";
  echo "  </url>\n";
}
echo "</urlset>\n";
