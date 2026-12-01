<header class="header" data-header>
  <div class="wrap header__inner">
    <a class="brand" href="#inicio" aria-label="Zest, inicio">
      <?= zest_mark('#FF5B2E', '#F2EFE6', 'brand__mark', '') ?>
      <span class="brand__word">zest</span>
    </a>
    <nav class="nav" aria-label="Principal">
      <a href="#servicios">Servicios</a>
      <a href="#proceso">Proceso</a>
      <a href="#preguntas">Preguntas</a>
      <a href="blog/">Blog</a>
      <div class="nav__dd">
        <a class="nav__tools" href="/herramientas/" aria-haspopup="true">Herramientas gratuitas<svg class="nav__chev" viewBox="0 0 12 8" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M1.5 1.5L6 6l4.5-4.5"/></svg></a>
        <?php $__h = require dirname(__DIR__) . '/includes/herramientas.php'; ?>
        <div class="dd">
          <div class="dd__list">
            <?php $__i = 0; foreach ($__h['herramientas'] as $__s => $__t): $__feat = !empty($__t['destacada']); ?>
            <a class="dd__item<?= $__feat ? ' dd__item--feat' : '' ?>" href="/herramientas/<?= e($__s) ?>/" data-k="<?= e($__s) ?>">
              <span class="dd__ico"><?= ico($__t['icono']) ?></span>
              <span class="dd__txt"><b><?= e($__feat ? 'Guía gratis: lanzá tu negocio online' : $__t['titulo']) ?></b><small><?= e($__t['corto']) ?></small></span>
              <?php if ($__feat): ?><span class="dd__tag">Gratis · PDF</span><?php endif; ?>
            </a>
            <?php endforeach; ?>
            <a class="dd__all" href="/herramientas/">Ver todas las herramientas →</a>
          </div>
          <div class="dd__stage" aria-hidden="true">
            <div class="st st--guia"><div class="st-book"><span class="st-book__logo"><?= zest_mark('#FF5B2E', '#F2EFE6', 'st-book__mark', '') ?><i>zest</i></span><b>Lanzá tu negocio <em>online</em> en 30 días</b></div><span class="st-badge">16 páginas · PDF</span></div>
            <div class="st st--diagnostico-web"><svg class="st-ring" viewBox="0 0 120 120"><circle cx="60" cy="60" r="50" class="bg"/><circle cx="60" cy="60" r="50" class="fg"/></svg><div class="st-lines"><i></i><i></i><i></i></div></div>
            <div class="st st--chequeo-seo"><div class="st-search"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round"><circle cx="10.5" cy="10.5" r="6.5"/><path d="M15.5 15.5L21 21"/></svg><span class="q"></span><u></u></div><div class="st-serp"><div class="st-res a"><em></em><i></i><i></i></div><div class="st-res b"><em></em><i></i><i></i></div><div class="st-res c"><em></em><i></i><i></i><span class="st-rank">1</span></div></div><div class="st-chips"><b>Título</b><b>Descripción</b><b>H1</b></div></div>
            <div class="st st--seguridad-web"><svg class="st-shield" viewBox="0 0 100 120"><path class="s" d="M50 8l38 14v32c0 28-17 46-38 58C29 100 12 82 12 54V22z"/><path class="c" d="M32 60l14 14 24-28"/></svg><span class="st-pulse"></span></div>
            <div class="st st--calculadora-anuncios"><div class="st-bars"><i></i><i></i><i></i><i></i><i></i></div><svg class="st-trend" viewBox="0 0 200 100"><path d="M5 85 L55 62 L105 70 L155 30 L195 12"/></svg></div>
            <div class="st st--auditoria-gratis"><div class="st-audit"><p><i></i><u></u></p><p><i></i><u></u></p><p><i></i><u></u></p></div><svg class="st-lens" viewBox="0 0 80 80"><circle cx="32" cy="32" r="22"/><path d="M48 48l24 24"/></svg></div>
          </div>
        </div>
      </div>
    </nav>
    <a class="btn btn--sm" href="#contacto">Contacto</a>
    <button class="menu-btn" type="button" aria-expanded="false" aria-controls="mmenu" aria-label="Abrir menú" data-menu-btn><i></i><i></i><i></i></button>
  </div>
  <div class="mmenu" id="mmenu" hidden data-menu>
    <nav class="wrap mmenu__in" aria-label="Menú móvil">
      <a href="/#servicios">Servicios</a>
      <a href="/#proceso">Proceso</a>
      <a href="/#preguntas">Preguntas</a>
      <a href="/blog/">Blog</a>
      <p class="mmenu__h">Herramientas gratuitas</p>
      <?php foreach ($__h['herramientas'] as $__s => $__t): ?>
      <a class="mmenu__tool" href="/herramientas/<?= e($__s) ?>/"><span class="mmenu__ico"><?= ico($__t['icono']) ?></span><span><?= e(!empty($__t['destacada']) ? 'Guía gratis: lanzá tu negocio online' : $__t['titulo']) ?></span></a>
      <?php endforeach; ?>
      <a class="mmenu__all" href="/herramientas/">Ver todas las herramientas →</a>
      <a class="btn btn--block" href="/#contacto">Pedir diagnóstico gratis</a>
    </nav>
  </div>
</header>
