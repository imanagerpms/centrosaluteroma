<?php
/**
 * Eventi in home. Per pubblicarne uno basta aggiungerlo a questo elenco:
 * la sezione "Eventi" e la voce di menu compaiono da sole e spariscono
 * il giorno dopo la data dell'evento.
 */
return (function () {
  $eventi = [
    [
      'data'       => '2026-04-12',
      'data_testo' => '12 aprile 2026',
      'orario'     => '11:00–13:00',
      'luogo'      => 'Libreria Eli, Viale Somalia 50/A, Roma',
      'titolo'     => 'Immagine ed esistenza',
      'testo'      => 'A cura di Giorgio Crucitti e Andrea Littera. Tecnica IMAGOTEA, meditazione attiva: scopri quali immagini guidano la tua esistenza e come orientarle a tuo vantaggio.',
      'dettagli'   => 'Ingresso 15 € · prenotazione obbligatoria',
      'email'      => 'eventi@libreriaeli.it',
      'telefono'   => '06 8621 1712',
      'locandina'  => 'img/events/ImmagineEdEsistenza.jfif',
      'larghezza'  => 800,
      'altezza'    => 1131,
    ],
  ];

  $oggi = (new DateTime('now', new DateTimeZone('Europe/Rome')))->format('Y-m-d');

  return array_values(array_filter($eventi, function ($evento) use ($oggi) {
    return $evento['data'] >= $oggi;
  }));
})();
