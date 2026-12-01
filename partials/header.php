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
      <div class="nav__dd">
        <a href="/herramientas/" aria-haspopup="true">Herramientas</a>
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
      <a href="blog/">Blog</a>
    </nav>
    <a class="btn btn--sm" href="#contacto">Contacto</a>
  </div>
</header>
