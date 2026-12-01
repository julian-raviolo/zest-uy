<?php
/**
 * Zest — descarga de la guía (solo después de completar el formulario en la misma sesión).
 */
declare(strict_types=1);

require __DIR__ . '/includes/functions.php';
zest_session();

$file = __DIR__ . '/privado/guia-lanzamiento-online.pdf';
if (empty($_SESSION['guia_ok']) || !is_file($file)) {
    header('Location: /herramientas/guia-lanzamiento/#consulta', true, 303);
    exit;
}
header('Content-Type: application/pdf');
header('Content-Disposition: attachment; filename="Zest-Guia-Lanzamiento-Online.pdf"');
header('Content-Length: ' . filesize($file));
header('Cache-Control: private, no-store');
readfile($file);
