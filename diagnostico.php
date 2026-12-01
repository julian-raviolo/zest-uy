<?php
declare(strict_types=1);

require __DIR__ . '/includes/functions.php';
require __DIR__ . '/includes/icons.php';
$config  = require __DIR__ . '/includes/config.php';
$site    = $config['site'];
$contact = $config['contact'];
$services = $config['services'];
$email   = $contact['email_user'] . '@' . $contact['email_domain'];
$base    = rtrim($site['url'], '/');

$pageTitle = 'Diagnóstico gratis de tu web y tu negocio online | Zest';
$pageDesc  = 'Revisá tu página web en segundos y hacé el test de tu negocio online. Resultado gratis; el informe completo con qué mejorar te lo mandamos si nos contactás.';
$canonical = $base . '/diagnostico/';
$schema    = null;
$selfPath  = '/diagnostico/';

$formStatus = (string) ($_GET['form'] ?? '');
$formOrigen = 'diagnostico';
$formExtra  = [['resultado', 'text', 'Resultado del diagnóstico', []]];
$formTitulo = 'Pedí tu informe completo';
$formLead   = 'Te mandamos el detalle de todo lo que encontramos, ordenado por prioridad y con cómo se arregla cada cosa. Gratis y sin compromiso.';

zest_session();
$token = csrf_token();
require __DIR__ . '/partials/landing-top.php';
?>
<body>
<main class="lp" id="contenido">
  <section class="lp-hero dg-hero">
    <div class="wrap">
      <div class="dg-hero__copy">
        <p class="label" data-reveal><span>●</span> Herramientas gratis</p>
        <h1 class="lp-h1" data-reveal style="--d:60ms">Descubrí en segundos <em>qué le falta</em> a tu negocio online</h1>
        <p class="lp-lead" data-reveal style="--d:120ms">Revisá tu web o hacé el test de 1 minuto. El resultado es gratis; si querés el informe completo con qué mejorar y en qué orden, lo pedís y te lo mandamos.</p>
      </div>
    </div>
  </section>

  <section class="lp-sec dg-tools" aria-label="Herramientas">
    <div class="wrap">
      <div class="dg-tabs" role="tablist" data-reveal>
        <button class="dg-tab is-active" type="button" role="tab" aria-selected="true" aria-controls="dg-web" id="t-web"><?= ico('web') ?><span><b>Diagnóstico de tu web</b><small>Pegá tu dirección y listo</small></span></button>
        <button class="dg-tab" type="button" role="tab" aria-selected="false" aria-controls="dg-quiz" id="t-quiz"><?= ico('medir') ?><span><b>Test de tu negocio</b><small>8 preguntas, 1 minuto</small></span></button>
      </div>

      <!-- Diagnóstico web -->
      <div class="dg-panel" id="dg-web" role="tabpanel" aria-labelledby="t-web" data-reveal>
        <form class="dg-form" id="dg-form" novalidate>
          <input type="hidden" name="csrf" value="<?= e($token) ?>">
          <div class="hp" aria-hidden="true"><label>No completar<input type="text" name="website" tabindex="-1" autocomplete="off"></label></div>
          <label class="dg-url"><span class="sr-only">Dirección de tu web</span>
            <input class="field__input" type="text" name="url" inputmode="url" autocapitalize="none" autocorrect="off" placeholder="minegocio.com.uy" required>
          </label>
          <button class="btn" type="submit">Revisar mi web <?= ico('arrow', 'btn__ico') ?></button>
        </form>
        <p class="dg-hint">Revisamos 11 puntos: seguridad, velocidad, Google, celular, medición y contacto. No guardamos tu web.</p>
        <p class="notice notice--error" id="dg-err" role="alert" hidden></p>
        <div class="dg-loading" id="dg-loading" hidden><span class="dg-spin"></span><span id="dg-step">Conectando con tu web…</span></div>
        <div class="dg-result" id="dg-result" hidden></div>
      </div>

      <!-- Test del negocio -->
      <div class="dg-panel" id="dg-quiz" role="tabpanel" aria-labelledby="t-quiz" hidden>
        <div class="dg-q" id="q-box"></div>
        <div class="dg-result" id="q-result" hidden></div>
      </div>
    </div>
  </section>

  <?php require __DIR__ . '/partials/landing-form.php'; ?>
</main>
<script src="/assets/js/diagnostico.js" defer></script>
<?php $year = date('Y'); require __DIR__ . '/partials/footer.php'; ?>
</body>
</html>
