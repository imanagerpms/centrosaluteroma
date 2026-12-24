<?php
$page_base = 'index.php';
$base_url  = '';
require_once __DIR__ . '/includes/ai-discovery.php';
$c      = csr_site_config();
$gruppi = require __DIR__ . '/data/crucitti-video.php';

// Il ritratto compare da solo quando esiste img/team/giorgio-crucitti.jpg
$foto = is_file(__DIR__ . '/img/team/giorgio-crucitti.jpg') ? 'img/team/giorgio-crucitti.jpg' : '';

$page_title = 'Dott. Giorgio Crucitti, direttore sanitario';
$meta_desc  = 'Giorgio Crucitti, direttore sanitario di Centro Salute Roma: chirurgo toracico di formazione, docente di medicina funzionale e ambientale. Biografia, interviste e video.';
$page_url   = csr_site_url('giorgio-crucitti.php');

/** Tracciato del battito, con distanze e altezze diverse per ogni seme. */
function crucitti_tracciato($seme, $larghezza, $base, $ampiezza) {
  $h = md5($seme);
  $d = "M0 $base";
  $x = 0;
  for ($i = 0; $x < $larghezza - 70; $i++) {
    $n = hexdec($h[$i % 32]);
    $x += 34 + $n * 5;
    $a = $ampiezza * (0.55 + $n / 34);
    $d .= sprintf(' L%d %d q7 -9 14 0 l6 0 l4 %d l7 %d l7 %d l4 %d l7 0 q9 -14 18 0',
      $x, $base, $ampiezza * 0.12, -$a, $a * 1.35, -($a * 0.35) - $ampiezza * 0.12);
    $x += 67;
  }
  return $d . " L$larghezza $base";
}

function crucitti_video($v, $classe = '') {
  $e     = function ($s) { return htmlspecialchars($s, ENT_QUOTES, 'UTF-8'); };
  $watch = 'https://www.youtube.com/watch?v=' . rawurlencode($v['youtube']);
  ?>
  <article class="gc-video <?php echo $classe; ?>">
    <div class="gc-video__frame">
      <a href="<?php echo $e($watch); ?>" class="gc-video__play" target="_blank" rel="noopener noreferrer"
        data-youtube="<?php echo $e($v['youtube']); ?>" data-title="<?php echo $e($v['titolo']); ?>"
        aria-label="Guarda il video: <?php echo $e($v['titolo']); ?>, durata <?php echo $e($v['durata']); ?>">
        <svg class="gc-video__trace" viewBox="0 0 640 360" preserveAspectRatio="xMidYMid slice" aria-hidden="true"><path d="<?php echo crucitti_tracciato($v['youtube'], 640, 190, 95); ?>"/></svg>
        <svg class="gc-video__icon" viewBox="0 0 64 64" aria-hidden="true"><circle cx="32" cy="32" r="32"/><path d="M26 20l20 12-20 12z"/></svg>
        <span class="gc-video__time"><?php echo $e($v['durata']); ?></span>
      </a>
    </div>
    <div class="gc-video__body">
      <h4 class="gc-video__title"><?php echo $e($v['titolo']); ?></h4>
      <?php if (!empty($v['testo'])): ?><p class="gc-video__text"><?php echo $e($v['testo']); ?></p><?php endif; ?>
      <p class="gc-video__source"><?php echo $e($v['fonte']); ?></p>
    </div>
  </article>
  <?php
}
?>
<!DOCTYPE html>
<html lang="it">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="<?php echo htmlspecialchars($meta_desc); ?>">
  <title><?php echo htmlspecialchars($page_title); ?> | Centro Salute Roma</title>
  <link rel="canonical" href="<?php echo htmlspecialchars($page_url); ?>">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="css/style.css?v=<?php echo filemtime(__DIR__ . '/css/style.css'); ?>">
  <link rel="stylesheet" href="css/crucitti.css?v=<?php echo filemtime(__DIR__ . '/css/crucitti.css'); ?>">
  <?php
  $csr_ai_page = [
    'canonical'   => $page_url,
    'title'       => $page_title . ' | Centro Salute Roma',
    'description' => $meta_desc,
    'schema_type' => 'ProfilePage',
  ];
  require __DIR__ . '/includes/head-ai.php';
  ?>
  <script type="application/ld+json"><?php echo json_encode([
    '@context'  => 'https://schema.org',
    '@type'     => 'Person',
    'name'      => 'Giorgio Crucitti',
    'honorificPrefix' => 'Dott.',
    'jobTitle'  => 'Direttore sanitario',
    'url'       => $page_url,
    'worksFor'  => ['@id' => csr_site_url('#organization')],
    'alumniOf'  => 'Università degli Studi di Roma "La Sapienza"',
    'sameAs'    => ['https://www.giorgiocrucitti.it/'],
  ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG); ?></script>
</head>
<body>
<?php include __DIR__ . '/includes/header.php'; ?>

  <main id="main" class="gc">
    <section class="gc-hero<?php echo $foto ? ' gc-hero--foto' : ''; ?>" aria-labelledby="gc-nome">
      <svg class="gc-hero__trace" viewBox="0 0 1600 300" preserveAspectRatio="xMidYMid slice" aria-hidden="true">
        <path pathLength="1" d="<?php echo crucitti_tracciato('Giorgio Crucitti', 1600, 170, 110); ?>"/>
      </svg>
      <div class="container gc-hero__inner">
        <div>
          <p class="gc-hero__role">Direttore sanitario di Centro Salute Roma</p>
          <h1 id="gc-nome" class="gc-hero__name"><span>Giorgio</span> <span>Crucitti</span></h1>
          <p class="gc-hero__lead">Medico, chirurgo toracico di formazione. Oggi studia e insegna come ambiente, stress e abitudini lasciano il segno sul corpo.</p>
          <p class="gc-hero__actions">
            <a href="#video" class="btn btn--white btn--lg">Guarda i video</a>
            <a href="tel:<?php echo $c['phone']; ?>" class="gc-hero__tel">Chiama il centro: <?php echo $c['phone_display']; ?></a>
          </p>
        </div>
        <?php if ($foto): ?>
          <img class="gc-hero__foto" src="<?php echo $foto; ?>" width="390" height="355" alt="Il dott. Giorgio Crucitti">
        <?php endif; ?>
      </div>
    </section>

    <section class="section" aria-labelledby="gc-storia">
      <div class="container gc-story">
        <h2 id="gc-storia" class="gc-h2">Dalla sala operatoria alla persona intera</h2>
        <div class="gc-story__text">
          <p>Giorgio Crucitti si laurea in Medicina e Chirurgia alla Sapienza di Roma nel 1994 e nel 2000 si specializza in Chirurgia Toracica: un mestiere fatto di anatomia e di precisione.</p>
          <p>Poi allarga lo sguardo. Si forma in terapia neurale, in medicina funzionale e ambientale, in medicina biointegrata e in medicina estetica. Il filo che le unisce è una domanda: che cosa c’è intorno a un sintomo? Come dorme, mangia e respira quella persona, in che ambiente vive, quanto stress porta con sé.</p>
          <p>È anche un divulgatore. Insegna ai colleghi, racconta il suo lavoro in video e interviste e, con Andrea Littera, ha curato a Roma l’incontro «Immagine ed esistenza», dedicato alla meditazione attiva.</p>
        </div>
      </div>
    </section>

    <section class="section section--light" aria-labelledby="gc-percorso">
      <div class="container">
        <h2 id="gc-percorso" class="gc-h2">Il percorso</h2>
        <ol class="gc-path">
          <li><span class="gc-path__when">1994</span><div><h3>Laurea in Medicina e Chirurgia</h3><p>Università degli Studi di Roma «La Sapienza».</p></div></li>
          <li><span class="gc-path__when">2000</span><div><h3>Specializzazione in Chirurgia Toracica</h3><p>Università degli Studi di Roma «La Sapienza».</p></div></li>
          <li><span class="gc-path__when">Poi</span><div><h3>Gli studi che cambiano prospettiva</h3><p>Diploma in Terapia Neurale con Neuralia, diplomi in Medicina Funzionale e in Medicina Ambientale con SIMF (oggi AIMF Health), master in Medicina Biointegrata all’Università di Chieti, perfezionamento in Medicina Estetica e dell’Invecchiamento a Roma Tor Vergata.</p></div></li>
          <li><span class="gc-path__when">In cattedra</span><div><h3>Docente nelle scuole ospedaliere romane</h3><p>Medicina estetica al Santo Spirito in Saxia e al Fatebenefratelli San Pietro. Micronutrizione all’Accademia «Linus Pauling» di Caserta.</p></div></li>
          <li class="is-now"><span class="gc-path__when">Oggi</span><div><h3>Direttore sanitario di Centro Salute Roma</h3><p>Insegna Medicina Funzionale e Ambientale per AIMF Health e fa parte del coordinamento scientifico di Neuralia, l’Associazione Italiana di Terapia Neurale.</p></div></li>
        </ol>
      </div>
    </section>

    <section class="section" aria-labelledby="gc-ambiti">
      <div class="container">
        <h2 id="gc-ambiti" class="gc-h2">Di cosa si occupa</h2>
        <dl class="gc-fields">
          <div><dt>Medicina funzionale</dt><dd>Osserva insieme alimentazione, sonno, stress e metabolismo, invece di un sintomo alla volta.</dd></div>
          <div><dt>Medicina ambientale</dt><dd>Studia il rapporto tra salute e ambiente: aria, inquinanti, esposizioni di tutti i giorni.</dd></div>
          <div><dt>Terapia neurale</dt><dd>Una metodica di medicina complementare che usa piccole infiltrazioni di anestetico locale e guarda al sistema nervoso vegetativo.</dd></div>
          <div><dt>Medicina estetica</dt><dd>Pelle, invecchiamento e strategie alimentari, dentro una valutazione medica generale.</dd></div>
        </dl>
      </div>
    </section>

    <section class="gc-videos" id="video" aria-labelledby="gc-video">
      <div class="container">
        <h2 id="gc-video" class="gc-h2">Ascoltalo dalla sua voce</h2>
        <?php foreach ($gruppi as $nome => $video): $interviste = $nome === 'Interviste'; ?>
          <h3 class="gc-videos__group"><?php echo htmlspecialchars($nome); ?></h3>
          <div class="gc-grid<?php echo $interviste ? ' gc-grid--interviste' : ''; ?>">
            <?php foreach ($video as $i => $v) { crucitti_video($v, $interviste && $i === 0 ? 'gc-video--main' : ''); } ?>
          </div>
        <?php endforeach; ?>
        <p class="gc-videos__note">I video sono su YouTube: premendo play il browser si collega ai server di Google (<a href="privacy.php#cookie">Cookie Policy</a>). Hanno scopo informativo e non sostituiscono una visita medica.</p>
      </div>
    </section>

    <section class="cta" aria-labelledby="gc-cta">
      <div class="container">
        <h2 id="gc-cta" class="cta__title">Vuoi parlarne di persona?</h2>
        <p class="cta__text">Chiama il centro per chiedere un appuntamento. Siamo in <?php echo htmlspecialchars($c['address']['street']); ?>, a Roma.</p>
        <a href="tel:<?php echo $c['phone']; ?>" class="btn btn--white btn--lg">Chiama <?php echo $c['phone_display']; ?></a>
      </div>
    </section>
  </main>

<?php include __DIR__ . '/includes/footer.php'; ?>
</body>
</html>
