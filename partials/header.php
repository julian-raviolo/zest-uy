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
          <?php foreach ($__h['categorias'] as $__k => [$__n]): ?>
          <div class="dd__cat"><h4><?= e($__n) ?></h4>
            <?php foreach ($__h['herramientas'] as $__s => $__t): if ($__t['cat'] === $__k): ?><a href="/herramientas/<?= e($__s) ?>/"><?= e($__t['titulo']) ?></a><?php endif; endforeach; ?>
          </div>
          <?php endforeach; ?>
          <div class="dd__all"><a href="/herramientas/">Ver todas las herramientas →</a></div>
        </div>
      </div>
    </nav>
    <a class="btn btn--sm" href="#contacto">Contacto</a>
  </div>
</header>
