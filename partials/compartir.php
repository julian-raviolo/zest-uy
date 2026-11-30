<?php
// Enlaces para compartir (sin scripts de terceros). Espera $shareUrl y $shareText; $shareClass opcional.
$shU = rawurlencode($shareUrl);
$shT = rawurlencode($shareText);
$shRedes = [
    'linkedin' => ['LinkedIn', 'https://www.linkedin.com/sharing/share-offsite/?url=' . $shU],
    'whatsapp' => ['WhatsApp', 'https://wa.me/?text=' . $shT . '%20' . $shU],
    'facebook' => ['Facebook', 'https://www.facebook.com/sharer/sharer.php?u=' . $shU],
    'x'        => ['X', 'https://twitter.com/intent/tweet?url=' . $shU . '&text=' . $shT],
];
?>
<div class="share <?= e($shareClass ?? '') ?>">
  <?php foreach ($shRedes as $shId => [$shNombre, $shHref]): ?>
    <a class="share__btn" href="<?= e($shHref) ?>" target="_blank" rel="noopener" data-share="<?= e($shId) ?>"><?= ($shareClass ?? "") === "share--mini" ? e($shNombre) : "Compartir en " . e($shNombre) ?></a>
  <?php endforeach; ?>
</div>
