<section class="hero" id="inicio">
  <div class="wrap hero__grid">
    <div class="hero__copy">
      <h1 class="hero__title" data-reveal>
        <span class="sr-only">Agencia de marketing digital en Uruguay. </span>Más clientes para <span class="accent">tu negocio.</span>
      </h1>
      <p class="hero__lead" data-reveal style="--d:100ms">Un solo equipo para anuncios, redes, marca, web, ventas e IA, coordinado en un plan para que te escriban más consultas.</p>
      <?php $waHero = 'https://wa.me/' . preg_replace('/\D+/', '', (string) ($contact['whatsapp'] ?? '')) . '?text=' . rawurlencode('Hola, vi la web de Zest y quiero una propuesta.'); ?>
      <div class="hero__cta" data-reveal style="--d:180ms">
        <a class="btn" href="#contacto" data-want="diagnostico">Pedir diagnóstico gratis <?= ico('arrow', 'btn__ico') ?></a>
        <a class="btn btn--ghost" href="<?= e($waHero) ?>" target="_blank" rel="noopener" data-wa>Escribir por WhatsApp</a>
      </div>
      <p class="hero__micro" data-reveal style="--d:240ms">Respondemos en menos de 24 horas · Sin compromiso</p>
    </div>

    <div class="hero__visual" aria-hidden="true">
      <div class="orbit">
        <span class="orbit__ring orbit__ring--a"></span>
        <span class="orbit__ring orbit__ring--b"></span>
        <span class="orbit__glow"></span>
        <div class="orbit__spin">
          <?php foreach ($services as $i => $s): ?>
          <span class="orbit__node" style="--a: <?= round($i * 360 / count($services), 2) ?>deg"><span class="orbit__chip"><?= ico($s['icon']) ?></span></span>
          <?php endforeach; ?>
        </div>
        <?= zest_mark('#FF5B2E', '#F2EFE6', 'orbit__mark', '') ?>
      </div>
    </div>
  </div>
</section>
