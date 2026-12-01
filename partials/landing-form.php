<?php
/**
 * Formulario de las landings. Espera:
 *   $formOrigen  (slug de la landing o 'pack'), $formExtra (preguntas propias), $formStatus, $formTitulo, $formLead.
 */
$formMessages = [
    'ok'    => ['ok',    '¡Gracias! Recibimos tu consulta y te escribimos en menos de 24 horas hábiles.'],
    'error' => ['error', 'Revisá los datos: necesitamos tu nombre y un email válido.'],
    'fail'  => ['error', 'No pudimos enviar el mensaje. Escribinos a ' . $email . '.'],
    'wait'  => ['error', 'Ya recibimos un mensaje tuyo. Esperá un minuto antes de volver a enviar.'],
];
if (!empty($formOkMsg)) { $formMessages['ok'] = ['ok', $formOkMsg]; }
$formMsg = $formMessages[$formStatus] ?? null;
$formToken = csrf_token();
?>
<section class="lp-sec lp-sec--form" id="consulta" aria-labelledby="consulta-title">
  <div class="wrap">
    <div class="lp-form" data-reveal>
      <div class="lp-form__intro">
        <p class="label label--dark">Contacto</p>
        <h2 class="lp-form__title" id="consulta-title"><?= e($formTitulo) ?></h2>
        <p class="lp-form__lead"><?= e($formLead) ?></p>
        <ul class="lp-form__why">
          <li><?= ico('check', 'lp-ck') ?>Respondemos en menos de 24 horas hábiles</li>
          <li><?= ico('check', 'lp-ck') ?>Sin compromiso</li>
          <li><?= ico('check', 'lp-ck') ?>Te escribe la persona que va a trabajar con vos</li>
        </ul>
        <p class="lp-form__mail">Prefiero escribir un mail: <a href="mailto:<?= e($email) ?>"><?= e($email) ?></a></p>
      </div>

      <form class="lp-form__form" action="consulta.php" method="post">
        <?php if ($formMsg): ?>
        <p class="notice notice--<?= e($formMsg[0]) ?>" role="status"><?= e($formMsg[1]) ?></p>
        <?php endif; ?>
        <?php if ($formStatus === 'ok' && !empty($formOkHtml)) { echo $formOkHtml; } ?>
        <input type="hidden" name="csrf" value="<?= e($formToken) ?>">
        <input type="hidden" name="origen" value="<?= e($formOrigen) ?>">
        <div class="hp" aria-hidden="true">
          <label for="website">No completar</label>
          <input type="text" id="website" name="website" tabindex="-1" autocomplete="off">
        </div>

        <div class="lp-fields">
          <label class="field"><span class="field__label">Nombre *</span>
            <input class="field__input" type="text" name="nombre" required maxlength="120" autocomplete="name"></label>
          <label class="field"><span class="field__label">Email *</span>
            <input class="field__input" type="email" name="email" required maxlength="160" autocomplete="email" autocapitalize="none" autocorrect="off"></label>
          <label class="field"><span class="field__label">WhatsApp</span>
            <input class="field__input" type="tel" name="telefono" maxlength="40" autocomplete="tel" inputmode="tel" placeholder="099 123 456"></label>
          <label class="field"><span class="field__label">Tu negocio</span>
            <input class="field__input" type="text" name="negocio" maxlength="120" autocomplete="organization" placeholder="Nombre o rubro"></label>

          <?php foreach ($formExtra as [$clave, $tipo, $pregunta, $opciones]): ?>
          <label class="field"><span class="field__label"><?= e($pregunta) ?></span>
            <?php if ($tipo === 'select'): ?>
            <select class="field__input" name="extra[<?= e($clave) ?>]">
              <option value="">Elegí una opción</option>
              <?php foreach ($opciones as $op): ?><option value="<?= e($op) ?>"<?= ($formPreset ?? '') === $op ? ' selected' : '' ?>><?= e($op) ?></option><?php endforeach; ?>
            </select>
            <?php else: ?>
            <input class="field__input" type="text" name="extra[<?= e($clave) ?>]" maxlength="200">
            <?php endif; ?>
          </label>
          <?php endforeach; ?>

          <label class="field field--wide"><span class="field__label">Contanos qué necesitás</span>
            <textarea class="field__input" name="mensaje" rows="4" maxlength="1500" placeholder="Qué querés lograr, plazos, dudas…"></textarea></label>
        </div>
        <button class="btn btn--block" type="submit"><?= e($formBoton ?? 'Enviar consulta') ?> <?= ico('arrow', 'btn__ico') ?></button>
        <p class="lp-form__note">Usamos tus datos solo para responderte. <a href="privacidad.php">Política de privacidad</a>.</p>
      </form>
    </div>
  </div>
</section>
<?php if ($formStatus === 'ok'): ?>
<script>
  (function () {
    try { if (sessionStorage.getItem('zest_lead')) return; sessionStorage.setItem('zest_lead', '1'); } catch (e) {}
    if (window.fbq) fbq('track', 'Lead', { content_name: <?= json_encode($formTitulo, JSON_UNESCAPED_UNICODE) ?> });
    if (window.gtag) gtag('event', 'generate_lead', { origen: <?= json_encode($formOrigen) ?> });
  })();
</script>
<?php endif; ?>
<script src="/<?= e(asset('js/landings.js')) ?>" defer></script>
