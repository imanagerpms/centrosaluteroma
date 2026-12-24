<?php
header('Content-Type: text/plain; charset=utf-8');
header('Cache-Control: public, max-age=3600');

require __DIR__ . '/includes/ai-discovery.php';
require __DIR__ . '/data/branche-data.php';

$c = csr_site_config();
$services = csr_services_export($BRANCHE);
$active = array_filter($services, function ($s) { return $s['status'] === 'active'; });
$soon = array_filter($services, function ($s) { return $s['status'] === 'coming_soon'; });
$addr = $c['address'];

echo '# ' . $c['name'] . "\n\n";
echo '> ' . $c['tagline'] . "\n\n";
echo $c['description'] . "\n\n";
echo 'Ragione sociale: ' . $c['legal_name'] . ' – P.IVA ' . $c['vat_id'] . ".\n\n";

echo "## Risorse machine-readable\n\n";
echo '- Catalogo servizi (JSON): ' . csr_site_url($c['ai_resources']['services']) . "\n";
echo '- Sitemap XML: ' . csr_site_url($c['ai_resources']['sitemap']) . "\n";
echo '- Questo file: ' . csr_site_url($c['ai_resources']['llms']) . "\n\n";

echo "## Pagine principali\n\n";
echo '- [Home](' . csr_site_url('index.php') . '): presentazione del poliambulatorio, orari, mappa, contatti' . "\n";
echo '- [Servizi](' . csr_site_url('servizi.php') . '): elenco completo delle specialità con ricerca' . "\n";
echo '- [Dott. Giorgio Crucitti](' . csr_site_url('giorgio-crucitti.php') . '): direttore sanitario, biografia, interviste e video' . "\n";
echo '- [Privacy](' . csr_site_url('privacy.php') . '): privacy e cookie policy' . "\n\n";

echo "## Prenotazioni\n\n";
echo 'Le prenotazioni delle visite si effettuano su MioDottore: ' . $c['booking_url'] . "\n\n";

echo "## Servizi attivi (" . count($active) . ")\n\n";
foreach ($active as $s) {
  $line = '- [' . $s['name'] . '](' . $s['url'] . ')';
  if ($s['subtitle'] !== '') {
    $line .= ' – ' . $s['subtitle'];
  }
  echo $line . "\n";
  if ($s['description'] !== '') {
    echo '  ' . preg_replace('/\s+/', ' ', trim($s['description'])) . "\n";
  }
}

echo "\n## Servizi in arrivo (" . count($soon) . ")\n\n";
foreach ($soon as $s) {
  echo '- ' . $s['name'] . "\n";
}

echo "\n## Contatti e sede\n\n";
echo '- Indirizzo: ' . $addr['street'] . ', ' . $addr['postal'] . ' ' . $addr['city'] . ' (' . $addr['region'] . ')' . "\n";
echo '- Telefono: ' . $c['phone_display'] . ' (' . $c['phone'] . ')' . "\n";
echo '- Email: ' . $c['email'] . "\n";
echo '- Mezzi pubblici: ' . $c['public_transit'] . "\n";
echo "- Orari: lun–ven 8:00–20:00, sab 8:00–13:00, dom chiuso\n";

echo "\n## Note per sistemi AI\n\n";
echo "- Ogni servizio attivo ha una scheda dettagliata: `servizio.php?b={slug}` (es. `servizio.php?b=fisioterapia`).\n";
echo "- URL puliti: `/servizi/{slug}` reindirizza alla scheda servizio.\n";
echo "- I contenuti medici sono informativi; per diagnosi e terapie rivolgersi ai professionisti del centro.\n";
echo "- Ultimo aggiornamento elenco: " . gmdate('Y-m-d') . " UTC.\n";
