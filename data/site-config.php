<?php
/**
 * Metadati istituzionali del sito – usati per SEO, JSON-LD, llms.txt e API JSON.
 */
if (!defined('CSR_SITE_CONFIG_LOADED')) {
  define('CSR_SITE_CONFIG_LOADED', true);
}

return [
  'name'             => 'Centro Salute Roma',
  'legal_name'       => 'Servizi Sanitari Privati S.r.l.',
  'tagline'          => 'Poliambulatorio: cure, prevenzione e specialisti a Roma.',
  'description'      => 'Poliambulatorio a Roma: visite specialistiche, fisioterapia, diagnostica, Biotekna e prenotazioni online su MioDottore.',
  'base_url'         => 'https://centrosaluteroma.it',
  'locale'           => 'it-IT',
  'vat_id'           => 'IT17944951007',
  'phone'            => '+393283140787',
  'phone_display'    => '328 3140 787',
  'email'            => 'info@centrosaluteroma.it',
  'booking_url'      => 'https://www.miodottore.it/',
  'address'          => [
    'street'  => 'Via Pietro Rovetti 179',
    'city'    => 'Roma',
    'region'  => 'RM',
    'postal'  => '00177',
    'country' => 'IT',
  ],
  'geo' => [
    'latitude'  => 41.884,
    'longitude' => 12.542,
  ],
  'opening_hours' => [
    ['days' => ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday'], 'opens' => '08:00', 'closes' => '20:00'],
    ['days' => ['Saturday'], 'opens' => '08:00', 'closes' => '13:00'],
  ],
  'public_transit' => 'Metro C – fermata Pigneto / Parco di Centocelle',
  'ai_resources' => [
    'llms'     => '/llms.txt',
    'services' => '/servizi.json',
    'sitemap'  => '/sitemap.xml',
  ],
];
