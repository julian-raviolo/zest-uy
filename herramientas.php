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
      </div>
    </div>
  </section>

          <?php $feat = null; foreach ($H['herramientas'] as $s => $t) { if (!empty($t['destacada'])) { $feat = [$s, $t]; } } ?>
  <?php if ($feat): [$fs, $ft] = $feat; ?>
  <section class="lp-sec dg-feat-sec" aria-label="Guía destacada">
    <div class="wrap">
      <a class="dg-feat" href="/herramientas/<?= e($fs) ?>/" data-reveal>
        <div class="dg-feat__txt">
          <span class="dg-tagline">Lo más descargado · Gratis</span>
          <h2>Lanzá tu negocio <em>online</em> en 30 días</h2>
          <p><?= e($ft['lead']) ?></p>
          <span class="btn">Descargar la guía <?= ico('arrow', 'btn__ico') ?></span>
        </div>
        <div class="dg-feat__book" aria-hidden="true">
          <div class="dg-cover"><span class="dg-cover__logo"><?= zest_mark('#FF5B2E', '#F2EFE6', 'dg-cover__mark', '') ?><i>zest</i></span><span class="dg-cover__k">Guía práctica · Uruguay</span><b>Lanzá tu negocio <em>online</em> en 30 días</b><small>zest.uy</small></div>
        </div>
      </a>
    </div>
  </section>
  <?php endif; ?>

  <section class="lp-sec dg-cat" id="herramientas" aria-labelledby="cat-todas">
    <div class="wrap">
      <div class="dg-cat__head" data-reveal>
        <span class="lp-ico"><?= ico('medir') ?></span>
        <div><h2 class="h2" id="cat-todas">Diagnósticos y calculadora</h2><p>Probalos gratis: el resultado es inmediato y el informe completo lo pedís cuando quieras.</p></div>
      </div>
      <div class="dg-grid">
        <?php $i = 0; foreach ($H['herramientas'] as $slug => $t): if (!empty($t['destacada'])) { continue; } ?>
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

  <section class="lp-sec lp-sec--form">
    <div class="wrap">
      <div class="lp-form" data-reveal>
        <div class="lp-form__intro">
          <p class="label label--dark">¿Preferís que lo veamos juntos?</p>
          <h2 class="lp-form__title">Una auditoría completa, gratis</h2>
          <p class="lp-form__lead">Cada mes elegimos 3 negocios y revisamos su web, redes y ficha de Google.</p>
        </div>
        <div class="lp-form__form"><a class="btn btn--block" href="/herramientas/auditoria-gratis/">Postular a la auditoría gratis <?= ico('arrow', 'btn__ico') ?></a></div>
      </div>
    </div>
  </section>
</main>
<?php $year = date('Y'); require __DIR__ . '/partials/footer.php'; ?>
</body>
</html>
