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

$slug = preg_replace('/[^a-z0-9-]/', '', (string) ($_GET['slug'] ?? ''));
if (!isset($H['herramientas'][$slug])) { header('Location: /herramientas/', true, 302); exit; }
$T = $H['herramientas'][$slug];
$cat = $H['categorias'][$T['cat']];
$hl = static fn (string $t): string => preg_replace('/\*(.+?)\*/', '<em>$1</em>', e($t));

$pageTitle = $T['titulo'] . ' gratis | Zest';
$pageDesc  = $T['lead'];
$canonical = $base . '/herramientas/' . $slug . '/';
$selfPath  = '/herramientas/' . $slug . '/';
$schema    = ['@context' => 'https://schema.org', '@type' => 'WebApplication', 'name' => $T['titulo'], 'description' => $T['lead'], 'url' => $canonical,
              'applicationCategory' => 'BusinessApplication', 'offers' => ['@type' => 'Offer', 'price' => '0', 'priceCurrency' => 'UYU'], 'publisher' => ['@type' => 'Organization', 'name' => $site['name']]];

$formStatus = (string) ($_GET['form'] ?? '');
$formOrigen = 'h-' . $slug;
$formExtra  = [['resultado', 'text', 'Resultado de la herramienta', []]];
$formTitulo = 'Pedí tu informe completo';
$formLead   = 'Te mandamos el detalle de todo lo que encontramos, ordenado por prioridad y con cómo se arregla cada cosa. Gratis y sin compromiso.';

zest_session();
$token = csrf_token();
$cfg = ['tipo' => $T['tipo'], 'modo' => $T['modo'] ?? '', 'titulo' => $T['titulo'], 'pasos' => $T['pasos'] ?? [], 'preguntas' => $T['preguntas'] ?? [], 'areas' => $T['areas'] ?? []];
require __DIR__ . '/partials/landing-top.php';
?>
<body>
<main class="lp" id="contenido">
  <section class="lp-hero dg-hero">
    <div class="wrap">
      <div class="dg-hero__copy">
        <a class="lp-back" href="/herramientas/"><?= ico('arrow', 'lp-back__ico') ?> Herramientas · <?= e($cat[0]) ?></a>
        <h1 class="lp-h1" data-reveal><?= $hl($T['h1']) ?></h1>
        <p class="lp-lead" data-reveal style="--d:80ms"><?= e($T['lead']) ?></p>
      </div>
    </div>
  </section>

  <section class="lp-sec dg-tools" aria-label="<?= e($T['titulo']) ?>">
    <div class="wrap">
      <div class="dg-panel" data-reveal>
        <?php if ($T['tipo'] === 'url'): ?>
        <form class="dg-form" id="dg-form" novalidate>
          <input type="hidden" name="csrf" value="<?= e($token) ?>">
          <input type="hidden" name="modo" value="<?= e($T['modo']) ?>">
          <div class="hp" aria-hidden="true"><label>No completar<input type="text" name="website" tabindex="-1" autocomplete="off"></label></div>
          <label class="dg-url"><span class="sr-only">Dirección de tu web</span>
            <input class="field__input" type="text" name="url" inputmode="url" autocapitalize="none" autocorrect="off" placeholder="<?= e($T['placeholder']) ?>" required>
          </label>
          <button class="btn" type="submit"><?= e($T['boton']) ?> <?= ico('arrow', 'btn__ico') ?></button>
        </form>
        <p class="dg-hint">Es gratis y no guardamos la dirección que revisás.</p>
        <p class="notice notice--error" id="dg-err" role="alert" hidden></p>
        <div class="dg-loading" id="dg-loading" hidden><span class="dg-spin"></span><span id="dg-step"></span></div>
        <div class="dg-result" id="dg-result" hidden></div>
        <?php else: ?>
        <div class="dg-q" id="q-box"></div>
        <div class="dg-result" id="q-result" hidden></div>
        <?php endif; ?>
      </div>
      <p class="dg-more"><a href="/herramientas/">← Ver todas las herramientas</a></p>
    </div>
  </section>

  <?php require __DIR__ . '/partials/landing-form.php'; ?>
</main>
<script>window.ZEST_TOOL = <?= json_encode($cfg, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP) ?>; window.ZEST_FORM = <?= json_encode($selfPath) ?>;</script>
<script src="/assets/js/herramientas.js" defer></script>
<?php $year = date('Y'); require __DIR__ . '/partials/footer.php'; ?>
</body>
</html>
