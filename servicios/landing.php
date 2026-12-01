<?php
declare(strict_types=1);

require dirname(__DIR__) . '/includes/functions.php';
require dirname(__DIR__) . '/includes/icons.php';
require dirname(__DIR__) . '/includes/illustrations.php';
$config   = require dirname(__DIR__) . '/includes/config.php';
$landings = require dirname(__DIR__) . '/includes/landings.php';
$site     = $config['site'];
$contact  = $config['contact'];
$services = $config['services'];
$email    = $contact['email_user'] . '@' . $contact['email_domain'];
$base     = rtrim($site['url'], '/');

$slug = preg_replace('/[^a-z0-9-]/', '', (string) ($_GET['slug'] ?? ''));
if (!isset($landings[$slug])) {
    http_response_code(404);
    header('Location: /#servicios', true, 302);
    exit;
}
$L = $landings[$slug];
$serv = null;
foreach ($services as $s) { if ($s['id'] === $L['id']) { $serv = $s; } }

/** Marca *palabra* en naranja. */
$hl = static fn (string $t): string => preg_replace('/\*(.+?)\*/', '<em>$1</em>', e($t));

$pageTitle = $L['title'] . ' | Zest';
$pageDesc  = $L['desc'];
$canonical = $base . '/servicios/' . $slug . '/';
$selfPath  = '/servicios/' . $slug . '/';
$schema = ['@context' => 'https://schema.org', '@graph' => [
    [
        '@type' => 'Service', 'name' => $L['title'], 'description' => $L['desc'], 'areaServed' => 'UY',
        'provider' => ['@type' => 'Organization', 'name' => $site['name'], 'url' => $base . '/'],
        'url' => $canonical,
    ],
    [
        '@type' => 'BreadcrumbList', 'itemListElement' => [
            ['@type' => 'ListItem', 'position' => 1, 'name' => 'Inicio', 'item' => $base . '/'],
            ['@type' => 'ListItem', 'position' => 2, 'name' => 'Servicios', 'item' => $base . '/#servicios'],
            ['@type' => 'ListItem', 'position' => 3, 'name' => $L['kicker'], 'item' => $canonical],
        ],
    ],
    [
        '@type' => 'FAQPage', 'mainEntity' => array_map(static fn ($f) => [
            '@type' => 'Question', 'name' => $f[0], 'acceptedAnswer' => ['@type' => 'Answer', 'text' => $f[1]],
        ], $L['faq']),
    ],
]];

$formStatus = (string) ($_GET['form'] ?? '');
$formOrigen = $slug;
$formExtra  = $L['extra'];
$formTitulo = 'Contanos qué necesitás';
$formLead   = 'Completá estos datos y te armamos una propuesta para ' . mb_strtolower($L['kicker']) . '.';

zest_session();
require dirname(__DIR__) . '/partials/landing-top.php';
?>
<main id="contenido" class="lp">

  <!-- 1 · Hero -->
  <section class="lp-hero" aria-labelledby="lp-h1">
    <div class="wrap lp-hero__grid">
      <div class="lp-hero__copy">
        <a class="lp-back" href="/#servicios"><?= ico('arrow', 'lp-back__ico') ?> Todos los servicios</a>
        <p class="label" data-reveal><span>●</span> <?= e($L['kicker']) ?></p>
        <h1 class="lp-h1" id="lp-h1" data-reveal style="--d:60ms"><?= $hl($L['h1']) ?></h1>
        <p class="lp-lead" data-reveal style="--d:120ms"><?= e($L['lead']) ?></p>
        <div class="lp-cta" data-reveal style="--d:180ms">
          <a class="btn" href="<?= e($selfPath) ?>#consulta" data-want="<?= e($L['kicker']) ?>">Pedir propuesta <?= ico('arrow', 'btn__ico') ?></a>
          <a class="btn btn--ghost" href="<?= e($selfPath) ?>#como">Ver cómo trabajamos</a>
        </div>
      </div>
      <div class="lp-hero__art is-active" data-reveal style="--d:140ms">
        <figure class="art art--dark"><?= illustration($L['id']) ?></figure>
      </div>
    </div>
  </section>

  <!-- 2 · Cinta -->
  <div class="ticker" aria-hidden="true">
    <div class="ticker__track">
      <?php for ($i = 0; $i < 4; $i++): foreach ($L['ticker'] as $w): ?><span><?= e($w) ?></span><?php endforeach; endfor; ?>
    </div>
  </div>

  <!-- 3 · Qué incluye -->
  <section class="lp-sec" aria-labelledby="incluye-title">
    <div class="wrap">
      <div class="head">
        <p class="label" data-reveal><span>●</span> Qué incluye</p>
        <h2 class="h2" id="incluye-title" data-reveal style="--d:60ms">Todo lo que necesitás, en un solo lugar</h2>
      </div>
      <div class="lp-cards">
        <?php foreach ($L['incluye'] as $i => [$t, $d]): ?>
        <article class="lp-card" data-reveal style="--d:<?= $i * 80 ?>ms">
          <span class="lp-ico"><?= ico([$L['id'], 'hacer', 'medir', 'planear'][$i] ?? $L['id']) ?></span>
          <h3><?= e($t) ?></h3>
          <p><?= e($d) ?></p>
        </article>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <!-- 4 · Cómo trabajamos (roadmap) -->
  <section class="lp-sec lp-sec--road" id="como" aria-labelledby="como-title">
    <div class="wrap">
      <div class="head">
        <p class="label" data-reveal><span>●</span> Cómo trabajamos</p>
        <h2 class="h2" id="como-title" data-reveal style="--d:60ms">Así avanzamos, paso a paso</h2>
        <p class="head__lead" data-reveal style="--d:120ms">Cada etapa termina con algo concreto que podés ver y aprobar.</p>
      </div>
      <ol class="road" data-road>
        <?php foreach ($L['pasos'] as $i => [$t, $d, $out, $time]): ?>
        <li class="road__step" style="--i:<?= $i ?>">
          <span class="road__dot"><?= ico(['escuchar', 'planear', 'hacer', 'medir'][$i % 4]) ?></span>
          <span class="road__time">Paso <?= $i + 1 ?> · <?= e($time) ?></span>
          <h3><?= e($t) ?></h3>
          <p><?= e($d) ?></p>
          <span class="road__out"><?= ico('check', 'lp-ck') ?><?= e($out) ?></span>
        </li>
        <?php endforeach; ?>
      </ol>
    </div>
  </section>

  <!-- 5 · Qué recibís y para quién -->
  <section class="lp-sec" aria-labelledby="recibis-title">
    <div class="wrap">
      <div class="head">
        <p class="label" data-reveal><span>●</span> Qué recibís</p>
        <h2 class="h2" id="recibis-title" data-reveal style="--d:60ms">Resultados que podés ver</h2>
      </div>
      <div class="lp-split">
        <ul class="lp-list" data-reveal>
          <?php foreach ($L['recibis'] as $r): ?><li><span class="lp-tick"><?= ico('check') ?></span><span><?= e($r) ?></span></li><?php endforeach; ?>
        </ul>
        <div class="lp-who" data-reveal style="--d:100ms">
          <p class="label"><span>●</span> Es para vos si…</p>
          <ul class="lp-who__list">
            <?php foreach ($L['para'] as $p): ?><li><span class="lp-tick lp-tick--dark"><?= ico('check') ?></span><span><?= e($p) ?></span></li><?php endforeach; ?>
          </ul>
          <a class="btn btn--dark" href="<?= e($selfPath) ?>#consulta">Quiero mi propuesta <?= ico('arrow', 'btn__ico') ?></a>
        </div>
      </div>
    </div>
  </section>

  <!-- 6 · Preguntas -->
  <section class="lp-sec" aria-labelledby="faq-title">
    <div class="wrap lp-faq">
      <div class="head">
        <p class="label" data-reveal><span>●</span> Preguntas</p>
        <h2 class="h2" id="faq-title" data-reveal style="--d:60ms">Lo que más nos preguntan</h2>
      </div>
      <div class="faq__list" data-reveal>
        <?php foreach ($L['faq'] as [$q, $a]): ?>
        <details class="lp-qa"><summary><?= e($q) ?></summary><p><?= e($a) ?></p></details>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <!-- 7 · Formulario -->
  <?php require dirname(__DIR__) . '/partials/landing-form.php'; ?>
</main>
<?php $year = date('Y'); require dirname(__DIR__) . '/partials/footer.php'; ?>
</body>
</html>
