<?php $page_base = 'index.php'; ?>
<!DOCTYPE html>
<html lang="it">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="Privacy Policy e Cookie Policy - Centro Salute Roma">
  <title>Privacy e Cookie Policy | Centro Salute Roma</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="css/style.css?v=<?php echo filemtime(__DIR__ . '/css/style.css'); ?>">
  <?php
  require_once __DIR__ . '/includes/ai-discovery.php';
  $csr_ai_page = [
    'canonical'   => csr_site_url('privacy.php'),
    'title'       => 'Privacy e Cookie Policy | Centro Salute Roma',
    'description' => 'Privacy Policy e Cookie Policy - Centro Salute Roma',
  ];
  require __DIR__ . '/includes/head-ai.php';
  ?>
  <style>
    .privacy-page { padding: calc(var(--header-height, 4rem) + 2rem) 0 4rem; }
    .privacy-page .container { max-width: 52rem; }
    .privacy-page h1 { font-size: 1.75rem; margin-bottom: 0.5rem; }
    .privacy-page h2 { font-size: 1.25rem; margin: 2rem 0 0.75rem; color: var(--color-text); }
    .privacy-page h3 { font-size: 1.05rem; margin: 1.25rem 0 0.5rem; }
    .privacy-page p, .privacy-page li { color: var(--color-text-muted); line-height: 1.65; margin-bottom: 0.75rem; }
    .privacy-page ul { padding-left: 1.25rem; margin-bottom: 1rem; }
    .privacy-page a { color: var(--color-primary); }
    .privacy-page .back { display: inline-block; margin-bottom: 1.5rem; font-weight: 600; }
  </style>
</head>
<body>
<?php include __DIR__ . '/includes/header.php'; ?>

  <main class="privacy-page" id="main">
    <div class="container">
      <a href="index.php" class="back">← Torna alla home</a>

      <h1>Privacy Policy</h1>
      <p><strong>REGOLAMENTO UE 679/2016 SUL TRATTAMENTO DEI DATI PERSONALI – ART. 13</strong></p>
      <p>Informativa privacy – centrosaluteroma.it</p>

      <p><strong>Servizi Sanitari Privati S.r.l.</strong> con sede legale in Via Pietro Rovetti, 179 – 00177 Roma (RM), P.IVA IT17944951007 (in seguito, “Titolare”), in qualità di Titolare del trattamento, La informa ai sensi del D.lgs. 196/2003, come novellato dal D.lgs. 101/2018 (in seguito, “Codice Privacy”) e dell’art. 13 Regolamento UE n. 2016/679 (in seguito, “GDPR”) che i Suoi dati saranno trattati secondo principi di correttezza, liceità, trasparenza, nel rispetto delle finalità e modalità di seguito indicate, raccogliendoli nella misura necessaria ed esatta per il trattamento.</p>
      <p>Per esercitare i diritti contemplati dagli artt. 15 e ss. del GDPR può rivolgersi al Titolare scrivendo a <a href="mailto:info@centrosaluteroma.it">info@centrosaluteroma.it</a>.</p>

      <h2>1. Oggetto del trattamento</h2>
      <p>La presente Privacy Policy riguarda la gestione del sito <strong>https://www.centrosaluteroma.it</strong> (o centrosaluteroma.it) in riferimento al trattamento dei dati personali degli utenti. Per trattamento di dati personali si intende qualsiasi operazione o insieme di operazioni, compiute con o senza l’ausilio di processi automatizzati e applicate a dati personali o insiemi di dati personali, come la raccolta, la registrazione, l’organizzazione, la strutturazione, la conservazione, l’elaborazione, la selezione, il blocco, l’adattamento o la modifica, l’estrazione, la consultazione, l’uso, la comunicazione mediante trasmissione, la diffusione o qualsiasi altra forma di messa a disposizione, il raffronto o l’interconnessione, la limitazione, la cancellazione o la distruzione.</p>

      <h3>1.1 Tipologia di dati raccolti</h3>
      <p>Ai sensi del Regolamento UE 679/2016, quando utilizza i nostri servizi il Titolare può raccogliere alcuni Suoi dati personali. Di seguito Le indichiamo quali dati raccogliamo, per quali finalità e come li utilizziamo.</p>

      <h3>1.1.1 Dati forniti dall’utente</h3>
      <p>Quando richiede informazioni tramite il modulo di contatto del sito Le chiediamo di fornirci alcuni dati necessari per evadere la richiesta. A titolo esemplificativo e non esaustivo:</p>
      <ul>
        <li>nome e cognome</li>
        <li>indirizzo e-mail</li>
        <li>numero di telefono</li>
        <li>messaggio / oggetto della richiesta</li>
      </ul>
      <p>Eventuali informazioni relative allo stato di salute (dati particolari ai sensi dell’art. 9 GDPR) indicate, anche accidentalmente, nel modulo di contatto dall’utente verranno immediatamente cancellate e non trattate.</p>
      <p>Le prenotazioni delle visite sono gestite tramite la piattaforma <strong>MioDottore</strong> (link esterno). Il trattamento dei dati in quel contesto è regolato dalla privacy policy di MioDottore; il Titolare non tratta i dati inseriti direttamente su tale piattaforma se non nella misura in cui ne venga informato dall’utente o dal fornitore del servizio, nei limiti di legge.</p>

      <h3>1.1.2 Dati raccolti automaticamente</h3>
      <p>In relazione alla navigazione del sito possono essere raccolti:</p>
      <ul>
        <li>dati raccolti mediante cookie o tecnologie similari (si veda la sezione <a href="#cookie">Cookie Policy</a>);</li>
        <li>dati tecnici: ad esempio indirizzo IP, tipo di browser, informazioni sul dispositivo, dati relativi alla posizione approssimativa.</li>
      </ul>

      <h2>2. Finalità del trattamento e base giuridica</h2>
      <p>I dati personali da Lei forniti sono trattati dal Titolare per:</p>
      <p><strong>2.1)</strong> Finalità connesse alla fornitura dei servizi richiesti: evasione delle richieste di contatto, risposta alle informazioni richieste, consentire l’accesso e la fruizione del sito. Base giuridica: esecuzione di un accordo o misure precontrattuali (art. 6, par. 1, lett. b) GDPR).</p>
      <p><strong>2.2)</strong> Raccolta di informazioni statistiche sull’uso del sito (pagine visitate, numero di visitatori, ecc.) e miglioramento della fruibilità. Base giuridica: legittimo interesse del Titolare (art. 6, par. 1, lett. f) GDPR).</p>
      <p><strong>2.3)</strong> Con il Suo consenso, invio di materiale informativo o promozionale (newsletter, comunicazioni) relativi ai servizi del Titolare; il consenso è revocabile in qualsiasi momento. Base giuridica: consenso (art. 6, par. 1, lett. a) GDPR).</p>

      <h2>3. Modalità del trattamento</h2>
      <p>Il trattamento dei Suoi dati personali è effettuato mediante le operazioni indicate all’art. 4, n. 2) GDPR (raccolta, registrazione, organizzazione, conservazione, consultazione, elaborazione, modificazione, selezione, estrazione, raffronto, utilizzo, interconnessione, blocco, comunicazione, cancellazione e distruzione). I dati sono trattati con strumenti cartacei, elettronici e/o automatizzati. Sono adottate misure adeguate a garantire sicurezza e riservatezza.</p>

      <h2>4. Accesso ai dati e comunicazione</h2>
      <p>I Suoi dati potranno essere resi accessibili, per le finalità di cui al punto 2, a:</p>
      <ul>
        <li>dipendenti e collaboratori del Titolare, in qualità di autorizzati al trattamento;</li>
        <li>soggetti terzi che svolgono attività in outsourcing (società ICT, provider del sito, consulenti, ecc.), in qualità di responsabili esterni del trattamento.</li>
      </ul>
      <p>Il Titolare potrà comunicare i Suoi dati ad Autorità, Organi di Polizia, Enti Pubblici e a tutti i soggetti ai quali la comunicazione sia obbligatoria per legge. I Suoi dati non saranno diffusi.</p>

      <h2>5. Periodo di conservazione</h2>
      <p>I dati sono conservati per il tempo strettamente necessario allo svolgimento delle finalità indicate. Alla scadenza i dati saranno cancellati o anonimizzati, salvo ulteriori obblighi di legge o necessità di difesa in sede giudiziaria. I dati trattati in base al consenso (punto 2.3) saranno conservati fino alla revoca del consenso.</p>

      <h2>6. Trasferimento dati</h2>
      <p>I dati personali forniti dall’utente non sono oggetto di trasferimento sistematico al di fuori dell’Unione europea. Ove si rendesse necessario, il Titolare garantirà che il trasferimento avvenga nel rispetto del GDPR (clausole tipo, adeguatezza, ecc.). I dati raccolti automaticamente (es. tramite cookie o servizi terzi come Google Maps) potrebbero essere condivisi con server anche extra UE; si rinvia alla <a href="#cookie">Cookie Policy</a>.</p>

      <h2>7. Natura del conferimento</h2>
      <p>Il conferimento dei dati per le finalità di cui ai punti 2.1 e 2.2 è necessario per l’erogazione del servizio richiesto; l’eventuale rifiuto può comportare l’impossibilità di evadere la richiesta. Il conferimento per le finalità di cui al punto 2.3 è facoltativo. In merito ai cookie si veda la <a href="#cookie">Cookie Policy</a>.</p>

      <h2>8. Diritti dell’interessato</h2>
      <p>In qualunque momento, nei casi previsti dalla legge, può esercitare i diritti di cui agli artt. 15 e ss. GDPR:</p>
      <ul>
        <li>ottenere conferma dell’esistenza di dati personali che La riguardano e la loro copia in forma intelligibile;</li>
        <li>ottenere l’aggiornamento, la rettificazione o l’integrazione dei dati;</li>
        <li>richiedere la cancellazione, la limitazione del trattamento, opporsi al trattamento;</li>
        <li>chiedere la portabilità dei dati;</li>
        <li>revocare il consenso ove previsto.</li>
      </ul>
      <p>Può presentare reclamo all’Autorità Garante per la Protezione dei Dati Personali.</p>
      <p>Per esercitare i diritti può rivolgersi al Titolare all’indirizzo <a href="mailto:info@centrosaluteroma.it">info@centrosaluteroma.it</a>.</p>

      <hr style="margin: 3rem 0; border: none; border-top: 1px solid var(--color-border);">

      <h1 id="cookie">Cookie Policy e accettazione cookie</h1>
      <p>Il sito centrosaluteroma.it utilizza cookie e tecnologie similari per il corretto funzionamento del sito e, ove applicabile, per finalità statistiche o di miglioramento dell’esperienza utente.</p>

      <h2>Cosa sono i cookie</h2>
      <p>I cookie sono piccoli file di testo che i siti visitati inviano al dispositivo dell’utente (computer, tablet, smartphone), dove vengono memorizzati per essere poi ritrasmessi agli stessi siti in occasione di visite successive.</p>

      <h2>Tipologie di cookie utilizzati</h2>
      <ul>
        <li><strong>Cookie tecnici / strettamente necessari:</strong> indispensabili per la navigazione e per l’uso delle funzionalità del sito (es. gestione del consenso ai cookie, preferenze di visualizzazione). Non richiedono consenso.</li>
        <li><strong>Cookie di terze parti:</strong> il sito può includere contenuti esterni (es. mappe Google Maps, font Google Fonts, video YouTube caricati solo quando si preme play) che potrebbero impostare cookie propri. Per le modalità di gestione e disattivazione si rimanda alle informative delle rispettive terze parti (es. Google).</li>
      </ul>
      <p>Il sito non utilizza cookie di profilazione per finalità pubblicitarie.</p>

      <h2>Come gestire i cookie</h2>
      <p>È possibile disattivare o limitare i cookie attraverso le impostazioni del proprio browser. La disattivazione di cookie tecnici potrebbe compromettere alcune funzionalità del sito. Per istruzioni sui principali browser: Chrome, Firefox, Safari, Edge (cercare “cookie” o “privacy” nelle impostazioni).</p>
      <p>L’accettazione dei cookie può essere registrata tramite il banner presente sul sito; la preferenza è conservata nel dispositivo dell’utente (memoria locale) fino alla revoca o alla scadenza indicata.</p>

      <p style="margin-top: 2rem;"><strong>Ultimo aggiornamento:</strong> febbraio 2025.</p>
      <p><a href="index.php" class="back">← Torna alla home</a></p>
    </div>
  </main>

<?php include __DIR__ . '/includes/footer.php'; ?>
</body>
</html>
