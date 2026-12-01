<footer class="footer">
  <div class="wrap">
    <p class="footer__ask">¿Hablamos de tu negocio?</p>
    <a class="footer__mail" href="mailto:<?= e($email) ?>"><?= e($email) ?></a>
    <?php $__wa = 'https://wa.me/' . preg_replace('/\D+/', '', (string) ($contact['whatsapp'] ?? '')) . '?text=' . rawurlencode('Hola, vi la web de Zest y quiero una propuesta.'); ?>
    <div class="footer__cta">
      <a class="btn" href="/#contacto">Pedir diagnóstico gratis</a>
      <a class="btn btn--ghost" href="<?= e($__wa) ?>" target="_blank" rel="noopener" data-wa>Escribir por WhatsApp</a>
    </div>
    <a class="footer__ig" href="https://instagram.com/<?= e($contact['instagram']) ?>" target="_blank" rel="noopener"><?= ico('instagram', 'footer__ig-ico') ?>@<?= e($contact['instagram']) ?></a>
    <div class="footer__row">
      <span class="brand">
        <?= zest_mark('#FF5B2E', '#F2EFE6', 'brand__mark', '') ?>
        <span class="brand__word">zest</span>
      </span>
      <p class="footer__claim">Agencia de marketing digital 360 en <?= e($contact['city']) ?>.</p>
      <nav class="footer__nav" aria-label="Pie de página">
        <a href="#servicios">Nuestros servicios</a>
        <a href="#proceso">Cómo trabajamos</a>
        <a href="#preguntas">Preguntas sobre Zest</a>
        <a href="/herramientas/">Herramientas gratuitas</a>
        <a href="blog/">Blog de marketing</a>
        <a href="#contacto">Pedí una propuesta</a>
      </nav>
    </div>
    <div class="footer__share">
      <span>Compartí Zest</span>
      <?php $shareUrl = rtrim($site['url'], '/') . '/'; $shareText = 'Zest, agencia de marketing digital en Uruguay'; $shareClass = 'share--mini'; require __DIR__ . '/compartir.php'; ?>
    </div>
    <div class="footer__meta">
      <span>© <?= e($year) ?> Zest. Todos los derechos reservados.</span>
      <span><a href="privacidad.php">Privacidad</a> · <button type="button" class="footer__cookies" data-cookies-open>Preferencias de cookies</button></span>
    </div>
  </div>
</footer>

<?php require __DIR__ . '/cookies.php'; ?>
<?php require __DIR__ . '/whatsapp.php'; ?>

<script src="<?= e(asset('js/main.js')) ?>" defer></script>
<script src="<?= e(asset('js/cookies.js')) ?>" defer></script>
<script src="<?= e(asset('js/eventos.js')) ?>" defer></script>
</body>
</html>
