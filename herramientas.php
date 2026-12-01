<?php
declare(strict_types=1);

require __DIR__ . '/includes/functions.php';
require __DIR__ . '/includes/icons.php';
$config   = require __DIR__ . '/includes/config.php';
$H        = require __DIR__ . '/includes/herramientas.php';
$site     = $config['site'];
$contact  = $config['contact'];
$services = $config['services'];
$email    = $contact['email_user'] . '@' . $contact['email_domain'];
$base     = rtrim($site['url'], '/');

$pageTitle = 'Herramientas gratis para tu negocio | Zest';
$pageDesc  = 'Diagnósticos gratuitos: revisá tu web, tus redes, tu ficha de Google y tu marca en minutos. Pedí el informe completo si querés mejorar.';
$canonical = $base . '/herramientas/';
$schema    = null;
$selfPath  = '/herramientas/';
zest_session();
require __DIR__ . '/partials/landing-top.php';
?>
<body>
<main class="lp" id="contenido">
  <section class="lp-hero dg-hero">
    <div class="wrap">
      <div class="dg-hero__copy">
        <p class="label" data-reveal><span>●</span> Herramientas gratis</p>
        <h1 class="lp-h1" data-reveal style="--d:60ms">Diagnosticá tu negocio en <em>minutos</em>, sin costo</h1>
        <p class="lp-lead" data-reveal style="--d:120ms">Elegí una herramienta, obtené tu resultado al instante y, si querés el informe completo con qué mejorar y en qué orden, lo pedís y te lo mandamos.</p>
        <div class="dg-jump" data-reveal style="--d:180ms">
          <?php foreach ($H['categorias'] as $k => [$nom]): ?><a class="dg-chip" href="/herramientas/#<?= e($k) ?>"><?= e($nom) ?></a><?php endforeach; ?>
        </div>
      </div>
    </div>
  </section>

  <?php foreach ($H['categorias'] as $k => [$nom, $ico, $desc]): ?>
  <section class="lp-sec dg-cat" id="<?= e($k) ?>" aria-labelledby="cat-<?= e($k) ?>">
    <div class="wrap">
      <div class="dg-cat__head" data-reveal>
        <span class="lp-ico"><?= ico($ico) ?></span>
        <div><h2 class="h2" id="cat-<?= e($k) ?>"><?= e($nom) ?></h2><p><?= e($desc) ?></p></div>
      </div>
      <div class="dg-grid">
        <?php $i = 0; foreach ($H['herramientas'] as $slug => $t): if ($t['cat'] !== $k) { continue; } ?>
        <a class="dg-card" href="/herramientas/<?= e($slug) ?>/" data-reveal style="--d:<?= $i++ * 70 ?>ms">
          <span class="lp-ico"><?= ico($t['icono']) ?></span>
          <h3><?= e($t['titulo']) ?></h3>
          <p><?= e($t['corto']) ?></p>
          <span class="dg-card__meta"><span>Gratis · <?= e($t['tiempo']) ?></span><span class="dg-card__go">Probar <?= ico('arrow', 'btn__ico') ?></span></span>
        </a>
        <?php endforeach; ?>
      </div>
    </div>
  </section>
  <?php endforeach; ?>

  <section class="lp-sec lp-sec--form">
    <div class="wrap">
      <div class="lp-form" data-reveal>
        <div class="lp-form__intro">
          <p class="label label--dark">¿Preferís que lo veamos juntos?</p>
          <h2 class="lp-form__title">Una auditoría completa, sin compromiso</h2>
          <p class="lp-form__lead">Revisamos tu web, tus redes y tus anuncios y te decimos por dónde empezar.</p>
        </div>
        <div class="lp-form__form"><a class="btn btn--block" href="/#contacto">Pedir una auditoría <?= ico('arrow', 'btn__ico') ?></a></div>
      </div>
    </div>
  </section>
</main>
<?php $year = date('Y'); require __DIR__ . '/partials/footer.php'; ?>
</body>
</html>
