<?php
$page_base = 'index.php';
$base_url  = '';
$interviste = require __DIR__ . '/data/interviste-data.php';

$page_title = 'Interviste';
$meta_desc  = 'Le interviste video del dott. Giorgio Crucitti pubblicate da Centro Salute Roma.';
?>
<!DOCTYPE html>
<html lang="it">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="<?php echo htmlspecialchars($meta_desc); ?>">
  <title><?php echo htmlspecialchars($page_title); ?> | Centro Salute Roma</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="<?php echo $base_url; ?>css/style.css">
  <?php
  require_once __DIR__ . '/includes/ai-discovery.php';
  $csr_ai_page = [
    'canonical'   => csr_site_url('interviste.php'),
    'title'       => $page_title . ' | Centro Salute Roma',
    'description' => $meta_desc,
  ];
  require __DIR__ . '/includes/head-ai.php';
  ?>
  <link rel="canonical" href="<?php echo htmlspecialchars(csr_site_url('interviste.php')); ?>">
</head>
<body>
<?php include __DIR__ . '/includes/header.php'; ?>

  <main id="main" class="branche-page">
    <section class="section section--hero-sub">
      <div class="container">
        <h1 class="section__title section__title--large">Interviste</h1>
        <p class="branche-page__intro intervista-intro">Le interviste video del dott. Giorgio Crucitti.</p>
      </div>
    </section>

    <section class="section section--light" aria-label="Elenco delle interviste">
      <div class="container">
        <div class="interviste-grid">
          <?php foreach ($interviste as $v):
            $watch = 'https://www.youtube.com/watch?v=' . rawurlencode($v['youtube']);
          ?>
          <article class="intervista-card">
            <div class="intervista-card__video">
              <a href="<?php echo htmlspecialchars($watch); ?>" class="intervista-card__play" target="_blank" rel="noopener noreferrer"
                data-youtube="<?php echo htmlspecialchars($v['youtube']); ?>" data-title="<?php echo htmlspecialchars($v['titolo']); ?>"
                aria-label="Guarda il video: <?php echo htmlspecialchars($v['titolo']); ?>">
                <svg width="64" height="64" viewBox="0 0 64 64" aria-hidden="true"><circle cx="32" cy="32" r="32" fill="#fff"/><path d="M26 20l20 12-20 12z" fill="#0f766e"/></svg>
                <span>Guarda il video</span>
              </a>
            </div>
            <div class="intervista-card__body">
              <h2 class="event-card__title"><?php echo htmlspecialchars($v['titolo']); ?></h2>
              <?php if (!empty($v['data'])): ?>
                <p class="event-card__meta"><time datetime="<?php echo htmlspecialchars($v['data']); ?>"><?php echo date('d/m/Y', strtotime($v['data'])); ?></time></p>
              <?php endif; ?>
              <?php if (!empty($v['descrizione'])): ?>
                <p class="event-card__text"><?php echo htmlspecialchars($v['descrizione']); ?></p>
              <?php endif; ?>
              <p class="intervista-card__link"><a href="<?php echo htmlspecialchars($watch); ?>" class="link" target="_blank" rel="noopener noreferrer">Apri su YouTube</a></p>
            </div>
          </article>
          <?php endforeach; ?>
        </div>
        <p class="intervista-note">I video sono ospitati su YouTube: premendo play il browser si collega ai server di Google. <a href="privacy.php#cookie" class="link">Cookie Policy</a></p>
      </div>
    </section>
  </main>

<?php include __DIR__ . '/includes/footer.php'; ?>
</body>
</html>
