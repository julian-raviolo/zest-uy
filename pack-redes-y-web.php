<?php
declare(strict_types=1);

require __DIR__ . '/includes/functions.php';
require __DIR__ . '/includes/icons.php';
$config  = require __DIR__ . '/includes/config.php';
$pack    = require __DIR__ . '/includes/pack.php';
$site    = $config['site'];
$contact = $config['contact'];
$services = $config['services'];
$email   = $contact['email_user'] . '@' . $contact['email_domain'];
$base    = rtrim($site['url'], '/');

$hl  = static fn (string $t): string => preg_replace('/\*(.+?)\*/', '<em>$1</em>', e($t));
$fmt = static fn (int $n): string => number_format($n, 0, ',', '.');
$minimo = min(array_column($pack['planes'], 'precio'));

$pageTitle = 'Pack mensual de redes sociales y página web en Uruguay | Zest';
$pageDesc  = 'Web propia con dominio y hosting más gestión de redes sociales, por un precio fijo al mes. Desde $ ' . $fmt($minimo) . ' mensuales, con contrato mínimo de 6 meses.';
$canonical = $base . '/pack-redes-y-web/';
$selfPath  = '/pack-redes-y-web/';
$schema = ['@context' => 'https://schema.org', '@graph' => [
    [
        '@type' => 'Service', 'name' => 'Pack mensual de redes sociales y página web', 'description' => $pageDesc, 'areaServed' => 'UY',
        'provider' => ['@type' => 'Organization', 'name' => $site['name'], 'url' => $base . '/'], 'url' => $canonical,
        'offers' => array_map(static fn ($p) => [
            '@type' => 'Offer', 'name' => 'Plan ' . $p['nombre'], 'price' => (string) $p['precio'], 'priceCurrency' => 'UYU',
            'priceSpecification' => ['@type' => 'UnitPriceSpecification', 'price' => (string) $p['precio'], 'priceCurrency' => 'UYU', 'unitText' => 'MON'],
        ], $pack['planes']),
    ],
    [
        '@type' => 'FAQPage', 'mainEntity' => array_map(static fn ($f) => [
            '@type' => 'Question', 'name' => $f[0], 'acceptedAnswer' => ['@type' => 'Answer', 'text' => $f[1]],
        ], $pack['faq']),
    ],
]];

$formStatus = (string) ($_GET['form'] ?? '');
$formOrigen = 'pack';
$formExtra  = array_merge(
    [['plan', 'select', 'Plan que te interesa', array_merge(array_column($pack['planes'], 'nombre'), ['Plan a medida (a consultar)'])]],
    $pack['extra']
);
$formTitulo = 'Elegí tu plan y hablemos';
$formLead   = 'Contanos de tu negocio y te confirmamos el plan que mejor encaja. Si necesitás algo distinto, armamos uno a medida.';

zest_session();
$noindex = true;
require __DIR__ . '/partials/landing-top.php';
?>
<main id="contenido" class="lp lp--pack">

  <section class="lp-hero" aria-labelledby="lp-h1">
    <div class="wrap lp-hero__grid">
      <div class="lp-hero__copy">
        <p class="label" data-reveal><span>●</span> Pack mensual · contrato mínimo de 6 meses</p>
        <h1 class="lp-h1" id="lp-h1" data-reveal style="--d:60ms">Tu web y tus redes, resueltas por <em>un precio fijo</em> al mes</h1>
        <p class="lp-lead" data-reveal style="--d:120ms">Web propia con dominio y hosting, más gestión de redes sociales con contenido todos los meses. Un equipo, una cuota y cero vueltas.</p>
        <div class="lp-price-hint" data-reveal style="--d:160ms">Desde <strong>$&nbsp;<?= $fmt($minimo) ?></strong> por mes <span>· contrato mínimo de 6 meses</span></div>
        <div class="lp-cta" data-reveal style="--d:200ms">
          <a class="btn" href="<?= e($selfPath) ?>#planes">Ver los planes <?= ico('arrow', 'btn__ico') ?></a>
          <a class="btn btn--ghost" href="<?= e($selfPath) ?>#consulta">Hablar con Zest</a>
        </div>
      </div>
      <div class="lp-hero__art" data-reveal style="--d:140ms" aria-hidden="true">
        <div class="mock">
          <div class="mock__browser">
            <div class="mock__bar"><i></i><i></i><i></i><span>tunegocio.com.uy</span></div>
            <div class="mock__body">
              <div class="mock__h"></div><div class="mock__p"></div><div class="mock__p mock__p--s"></div>
              <div class="mock__btn"></div>
              <div class="mock__row"><b></b><b></b><b></b></div>
            </div>
          </div>
          <div class="mock__phone">
            <div class="mock__ig"><span class="mock__av"></span><span class="mock__nm"></span></div>
            <div class="mock__grid"><i></i><i></i><i></i><i></i><i></i><i></i></div>
          </div>
          <span class="mock__badge mock__badge--a">Web online ✓</span>
          <span class="mock__badge mock__badge--b">6 posteos al mes</span>
        </div>
      </div>
    </div>
  </section>

  <div class="ticker" aria-hidden="true">
    <div class="ticker__track">
      <?php for ($i = 0; $i < 4; $i++): foreach (['Dominio y hosting', 'Diseño con tu marca', 'Posteos e historias', 'Anuncios en redes', 'Estrategia integral'] as $w): ?><span><?= e($w) ?></span><?php endforeach; endfor; ?>
    </div>
  </div>

  <section class="lp-sec" aria-labelledby="siempre-title">
    <div class="wrap">
      <div class="head">
        <p class="label" data-reveal><span>●</span> En todos los planes</p>
        <h2 class="h2" id="siempre-title" data-reveal style="--d:60ms">Lo que nunca cambia, elijas el plan que elijas</h2>
      </div>
      <div class="lp-cards">
        <?php foreach ($pack['siempre'] as $i => [$t, $d]): ?>
        <article class="lp-card" data-reveal style="--d:<?= $i * 80 ?>ms"><span class="lp-ico"><?= ico(['web', 'redes', 'medir', 'consultoria'][$i % 4]) ?></span><h3><?= e($t) ?></h3><p><?= e($d) ?></p></article>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <section class="lp-sec lp-sec--plans" id="planes" aria-labelledby="planes-title">
    <div class="wrap">
      <div class="head">
        <p class="label" data-reveal><span>●</span> Planes</p>
        <h2 class="h2" id="planes-title" data-reveal style="--d:60ms">Tres planes para crecer a tu ritmo</h2>
        <p class="head__lead" data-reveal style="--d:120ms">Precios en pesos uruguayos, por mes, con contrato mínimo de 6 meses. La inversión en anuncios se paga aparte, directo a Google o Meta.</p>
      </div>
      <div class="plans">
        <?php foreach ($pack['planes'] as $i => $p): ?>
        <article class="plan<?= $p['destacado'] ? ' plan--hot' : '' ?>" data-reveal style="--d:<?= $i * 90 ?>ms">
          <?php if ($p['destacado']): ?><span class="plan__tag">El más elegido</span><?php endif; ?>
          <h3 class="plan__name"><?= e($p['nombre']) ?></h3>
          <p class="plan__lead"><?= e($p['bajada']) ?></p>
          <p class="plan__price"><span>$</span><b><?= $fmt($p['precio']) ?></b><small>/ mes</small></p>
          <p class="plan__annual">Precio con contrato mínimo de 6 meses</p>
          <div class="plan__group"><h4>Tu web</h4><ul><?php foreach ($p['web'] as $x): ?><li><?= ico('check', 'lp-ck') ?><?= e($x) ?></li><?php endforeach; ?></ul></div>
          <div class="plan__group"><h4>Tus redes</h4><ul><?php foreach ($p['redes'] as $x): ?><li><?= ico('check', 'lp-ck') ?><?= e($x) ?></li><?php endforeach; ?></ul></div>
          <div class="plan__group"><h4>Y además</h4><ul><?php foreach ($p['extra'] as $x): ?><li><?= ico('check', 'lp-ck') ?><?= e($x) ?></li><?php endforeach; ?></ul></div>
          <a class="btn<?= $p['destacado'] ? '' : ' btn--ghost' ?> btn--block" href="<?= e($selfPath) ?>#consulta" data-plan="<?= e($p['nombre']) ?>">Elegir <?= e($p['nombre']) ?></a>
        </article>
        <?php endforeach; ?>
      </div>
      <aside class="custom" data-reveal>
        <span class="lp-ico"><?= ico('consultoria') ?></span>
        <div class="custom__txt">
          <h3>¿Necesitás algo más grande o distinto?</h3>
          <p>Más volumen de contenido, más redes, una tienda online o campañas a tu medida. Armamos un plan a consultar.</p>
        </div>
        <a class="btn btn--ghost" href="<?= e($selfPath) ?>#consulta" data-plan="Plan a medida (a consultar)">Quiero un plan a medida <?= ico('arrow', 'btn__ico') ?></a>
      </aside>
    </div>
  </section>

  <section class="lp-sec" aria-labelledby="comparar-title">
    <div class="wrap">
      <div class="head">
        <p class="label" data-reveal><span>●</span> Comparar</p>
        <h2 class="h2" id="comparar-title" data-reveal style="--d:60ms">Qué cambia de un plan a otro</h2>
      </div>
      <div class="cmpt-wrap" data-reveal>
        <table class="cmpt">
          <thead><tr><th scope="col"></th><?php foreach ($pack['planes'] as $p): ?><th scope="col"><?= e($p['nombre']) ?><small>$&nbsp;<?= $fmt($p['precio']) ?></small></th><?php endforeach; ?></tr></thead>
          <tbody>
            <?php foreach ($pack['comparar'] as [$fila, $a, $b, $c]): ?>
            <tr><th scope="row"><?= e($fila) ?></th><td><?= e($a) ?></td><td><?= e($b) ?></td><td><?= e($c) ?></td></tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </div>
  </section>

  <section class="lp-sec lp-sec--road" id="como" aria-labelledby="como-title">
    <div class="wrap">
      <div class="head">
        <p class="label" data-reveal><span>●</span> Cómo arrancamos</p>
        <h2 class="h2" id="como-title" data-reveal style="--d:60ms">De la primera reunión a tu primer mes</h2>
      </div>
      <ol class="road" data-road>
        <?php foreach ($pack['pasos'] as $i => [$t, $d, $out, $time]): ?>
        <li class="road__step" style="--i:<?= $i ?>"><span class="road__dot"><?= ico(['escuchar', 'planear', 'hacer', 'medir'][$i % 4]) ?></span><span class="road__time">Paso <?= $i + 1 ?> · <?= e($time) ?></span><h3><?= e($t) ?></h3><p><?= e($d) ?></p><span class="road__out"><?= ico('check', 'lp-ck') ?><?= e($out) ?></span></li>
        <?php endforeach; ?>
      </ol>
    </div>
  </section>

  <section class="lp-sec" aria-labelledby="faq-title">
    <div class="wrap lp-faq">
      <div class="head"><p class="label" data-reveal><span>●</span> Preguntas</p><h2 class="h2" id="faq-title" data-reveal style="--d:60ms">Lo que más nos preguntan</h2></div>
      <div class="faq__list" data-reveal>
        <?php foreach ($pack['faq'] as [$q, $a]): ?><details class="lp-qa"><summary><?= e($q) ?></summary><p><?= e($a) ?></p></details><?php endforeach; ?>
      </div>
    </div>
  </section>

  <?php require __DIR__ . '/partials/landing-form.php'; ?>
</main>
<script>
  // Los botones "Elegir plan" dejan el plan elegido en el formulario
  document.querySelectorAll('[data-plan]').forEach(function (a) {
    a.addEventListener('click', function () {
      var s = document.querySelector('select[name="extra[plan]"]');
      if (!s) return;
      s.value = a.getAttribute('data-plan');
      var f = s.closest('label') || s;
      f.classList.remove('is-flash'); void f.offsetWidth; f.classList.add('is-flash');
      setTimeout(function () { try { s.focus({ preventScroll: true }); } catch (e) {} }, 700);
    });
  });
  // También funciona con /pack-redes-y-web/?plan=Crecimiento#consulta
  (function () {
    var q = new URLSearchParams(location.search).get('plan'), s = document.querySelector('select[name="extra[plan]"]');
    if (q && s) { for (var i = 0; i < s.options.length; i++) if (s.options[i].value.toLowerCase() === q.toLowerCase()) s.selectedIndex = i; }
  })();
</script>
<?php $year = date('Y'); require __DIR__ . '/partials/footer.php'; ?>
</body>
</html>
