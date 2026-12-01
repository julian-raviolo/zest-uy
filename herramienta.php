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
$formExtra  = $T['extra'] ?? [['resultado', 'text', 'Resultado de la herramienta', []]];
$formTitulo = 'Pedí tu informe completo';
$formLead   = 'Te mandamos el detalle de todo lo que encontramos, ordenado por prioridad y con cómo se arregla cada cosa. Gratis y sin compromiso.';
$formOkMsg  = null; $formOkHtml = ''; $formBoton = 'Enviar consulta';
$esPagina   = in_array($T['tipo'], ['auditoria', 'guia'], true);
if ($T['tipo'] === 'auditoria') {
    $formTitulo = 'Postulá tu negocio';
    $formLead   = 'Completá los datos y contanos por qué tu negocio. Elegimos 3 por mes y te avisamos por WhatsApp o email. Si este mes no sos elegido, seguís en la lista del próximo.';
    $formBoton  = 'Postular mi negocio';
    $formOkMsg  = '¡Postulación recibida! Elegimos 3 negocios por mes y te avisamos por WhatsApp o email.';
} elseif ($T['tipo'] === 'guia') {
    $formTitulo = 'Descargá la guía gratis';
    $formLead   = 'Dejanos tus datos y descargás la guía al instante. Te escribimos solo si tenemos algo útil para tu negocio.';
    $formBoton  = 'Descargar la guía';
    $formOkMsg  = '¡Listo! Tu guía ya está disponible para descargar.';
}

zest_session();
if ($T['tipo'] === 'guia' && $formStatus === 'ok' && !empty($_SESSION['guia_ok'])) {
    $formOkHtml = '<a class="btn btn--block dg-dl" href="/descargar-guia.php" download>Descargar la guía (PDF) ' . ico('arrow', 'btn__ico') . '</a>';
}
$token = csrf_token();
$cfg = ['calc' => $T['calc'] ?? null, 'tipo' => $T['tipo'], 'modo' => $T['modo'] ?? '', 'titulo' => $T['titulo'], 'pasos' => $T['pasos'] ?? [], 'preguntas' => $T['preguntas'] ?? [], 'areas' => $T['areas'] ?? []];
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

  <?php if ($esPagina): ?>
  <?php if ($T['tipo'] === 'auditoria'): ?>
  <section class="lp-sec" aria-labelledby="aud-title">
    <div class="wrap">
      <div class="head"><p class="label" data-reveal><span>●</span> Qué auditamos</p><h2 class="h2" id="aud-title" data-reveal style="--d:60ms">Tres frentes, un solo informe</h2></div>
      <div class="lp-cards lp-cards--3">
        <?php foreach ([['web', 'Tu web', 'Velocidad, SEO, celular, medición y si convierte visitas en consultas.'], ['redes', 'Tus redes', 'Constancia, contenido, perfil y cómo responden tus mensajes.'], ['ads', 'Google y Maps', 'Tu ficha, reseñas y cómo te encuentran cuando te buscan.']] as $i => [$ic, $t, $d]): ?>
        <article class="lp-card" data-reveal style="--d:<?= $i * 80 ?>ms"><span class="lp-ico"><?= ico($ic) ?></span><h3><?= e($t) ?></h3><p><?= e($d) ?></p></article>
        <?php endforeach; ?>
      </div>
    </div>
  </section>
  <section class="lp-sec lp-sec--road" aria-labelledby="como-title">
    <div class="wrap">
      <div class="head"><p class="label" data-reveal><span>●</span> Cómo funciona</p><h2 class="h2" id="como-title" data-reveal style="--d:60ms">Así es el proceso</h2></div>
      <ol class="road road--3" data-road>
        <?php foreach ([['escuchar', 'Postulás', 'Completás el formulario con los datos de tu negocio.', 'Te lleva 2 minutos', 'Postulación enviada'], ['planear', 'Elegimos 3 por mes', 'Revisamos las postulaciones y seleccionamos los negocios del mes.', 'Cada mes', 'Aviso por WhatsApp o email'], ['medir', 'Recibís tu informe', 'Auditamos tu web, redes y ficha, y te lo explicamos en una llamada corta.', 'Unos días después', 'Informe + llamada']] as $i => [$ic, $t, $d, $time, $out]): ?>
        <li class="road__step" style="--i:<?= $i ?>"><span class="road__dot"><?= ico($ic) ?></span><span class="road__time">Paso <?= $i + 1 ?> · <?= e($time) ?></span><h3><?= e($t) ?></h3><p><?= e($d) ?></p><span class="road__out"><?= ico('check', 'lp-ck') ?><?= e($out) ?></span></li>
        <?php endforeach; ?>
      </ol>
    </div>
  </section>
  <?php else: ?>
  <section class="lp-sec" aria-labelledby="guia-title">
    <div class="wrap dg-guia">
      <div class="dg-guia__cover" data-reveal aria-hidden="true">
        <div class="dg-cover"><span class="dg-cover__logo"><?= zest_mark('#FF5B2E', '#F2EFE6', 'dg-cover__mark', '') ?><i>zest</i></span><span class="dg-cover__k">Guía práctica · Uruguay</span><b>Lanzá tu negocio <em>online</em> en 30 días</b><small>zest.uy</small></div>
      </div>
      <div data-reveal style="--d:80ms">
        <p class="label"><span>●</span> Qué vas a encontrar</p>
        <h2 class="h2" id="guia-title">16 páginas, casos de ejemplo y cero relleno</h2>
        <ul class="dg-toc">
          <?php foreach (['Tu cliente y tu propuesta de valor', 'Marca mínima', 'Tu página web', 'Google y Maps', 'Redes sociales', 'Anuncios pagos', 'Medición', 'Ventas y seguimiento', 'Plan de 30 días, semana por semana', 'Tres casos completos: restaurante, tienda online y servicios', 'Errores que más cuestan y checklist final'] as $i => $c): ?>
          <li><span><?= $i + 1 ?></span><?= e($c) ?></li>
          <?php endforeach; ?>
        </ul>
      </div>
    </div>
  </section>
  <?php endif; ?>

  <?php else: ?>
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
        <p class="dg-hint">Es gratis y no guardamos la dirección que revisás. Podés pegar la página principal o cualquier página de tu web.</p>
        <details class="dg-how">
          <summary>¿Cómo copio el link de mi web?</summary>
          <div class="dg-how__grid">
            <div>
              <h4>Desde la computadora</h4>
              <ol>
                <li>Abrí tu página web en el navegador.</li>
                <li>Hacé clic en la barra de arriba, donde está la dirección: se selecciona sola.</li>
                <li>Copiá con <kbd>Ctrl</kbd> + <kbd>C</kbd> (en Mac <kbd>⌘</kbd> + <kbd>C</kbd>).</li>
                <li>Volvé acá, hacé clic en el recuadro y pegá con <kbd>Ctrl</kbd> + <kbd>V</kbd> (Mac <kbd>⌘</kbd> + <kbd>V</kbd>).</li>
              </ol>
            </div>
            <div>
              <h4>Desde el celular</h4>
              <ol>
                <li>Abrí tu página web en el navegador.</li>
                <li>Tocá la barra de arriba donde dice la dirección.</li>
                <li>Tocá <b>Copiar</b> (o mantené apretado el texto y elegí Copiar).</li>
                <li>Volvé acá, mantené apretado el recuadro y elegí <b>Pegar</b>.</li>
              </ol>
            </div>
          </div>
          <p class="dg-how__tip">No importa si tiene <b>https://</b> o <b>www</b>: con que se vea tu dirección alcanza.</p>
        </details>
        <p class="notice notice--error" id="dg-err" role="alert" hidden></p>
        <div class="dg-loading" id="dg-loading" hidden><span class="dg-spin"></span><span id="dg-step"></span></div>
        <div class="dg-result" id="dg-result" hidden></div>
        <?php elseif ($T['tipo'] === 'calc'): ?>
        <form class="dg-calc" id="calc-form" novalidate>
          <label class="field"><span class="field__label">¿Qué querés conseguir? *</span>
            <select class="field__input" name="objetivo">
              <option value="consultas">Consultas (WhatsApp, mensajes o formulario)</option>
              <option value="visitas">Llamadas o visitas al local</option>
              <option value="ventas">Ventas online (compras en tu tienda)</option>
            </select></label>
          <label class="field"><span class="field__label">¿Dónde anunciarías? *</span>
            <select class="field__input" name="canal">
              <option value="ambos">Google y Meta (Instagram y Facebook)</option>
              <option value="meta">Meta (Instagram y Facebook)</option>
              <option value="google">Google (búsqueda y Maps)</option>
            </select></label>
          <label class="field"><span class="field__label">Inversión mensual en anuncios ($ UYU)</span>
            <input class="field__input" type="text" name="presupuesto" inputmode="numeric" autocomplete="off" placeholder="Ej: 15000"></label>
          <label class="field"><span class="field__label">Meta de resultados por mes (opcional)</span>
            <input class="field__input" type="text" name="meta" inputmode="numeric" autocomplete="off" placeholder="Ej: 40 consultas"></label>
          <label class="field"><span class="field__label">Valor de una venta ($ UYU)</span>
            <input class="field__input" type="text" name="ticket" inputmode="numeric" autocomplete="off" placeholder="Ej: 3000"></label>
          <label class="field"><span class="field__label">¿Cuántas consultas terminan en venta?</span>
            <select class="field__input" name="cierre">
              <option value="0.1">1 de cada 10</option>
              <option value="0.2" selected>2 de cada 10</option>
              <option value="0.3">3 de cada 10</option>
              <option value="0.5">5 de cada 10</option>
            </select></label>
          <button class="btn btn--block field--wide" type="submit">Calcular <?= ico('arrow', 'btn__ico') ?></button>
        </form>
        <p class="dg-hint">Completá la inversión, la meta o ambas. Es una estimación con promedios del mercado local, no una garantía.</p>
        <p class="notice notice--error" id="dg-err" role="alert" hidden></p>
        <div class="dg-result" id="dg-result" hidden></div>
        <?php else: ?>
        <div class="dg-q" id="q-box"></div>
        <div class="dg-result" id="q-result" hidden></div>
        <?php endif; ?>
      </div>
      <p class="dg-more"><a href="/herramientas/">← Ver todas las herramientas</a></p>
    </div>
  </section>

  <?php endif; ?>

  <?php require __DIR__ . '/partials/landing-form.php'; ?>
</main>
<?php if (!$esPagina): ?><script>window.ZEST_TOOL = <?= json_encode($cfg, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP) ?>; window.ZEST_FORM = <?= json_encode($selfPath) ?>;</script>
<script src="/<?= e(asset('js/herramientas.js')) ?>" defer></script><?php endif; ?>
<?php $year = date('Y'); require __DIR__ . '/partials/footer.php'; ?>
</body>
</html>
