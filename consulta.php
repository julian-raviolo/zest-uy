<?php
/**
 * Zest — formulario de las landings (servicios y pack mensual).
 * Mismas protecciones que contacto.php (CSRF, honeypot, un envío por minuto).
 * Manda el mail a hola@zest.uy con las respuestas y guarda una copia en storage/consultas.csv.
 */
declare(strict_types=1);

require __DIR__ . '/includes/functions.php';
$config   = require __DIR__ . '/includes/config.php';
$landings = require __DIR__ . '/includes/landings.php';
$pack     = require __DIR__ . '/includes/pack.php';

$origen = (string) ($_POST['origen'] ?? '');

if ($origen === 'pack') {
    $volver = '/pack-redes-y-web/';
    $titulo = 'Pack mensual de redes y web';
    $extra  = $pack['extra'];
    array_unshift($extra, ['plan', 'select', 'Plan que te interesa', array_merge(array_column($pack['planes'], 'nombre'), ['Plan a medida (a consultar)'])]);
} elseif (str_starts_with($origen, 'h-') && isset(($herr = require __DIR__ . '/includes/herramientas.php')['herramientas'][substr($origen, 2)])) {
    $slugH  = substr($origen, 2);
    $volver = '/herramientas/' . $slugH . '/';
    $titulo = 'Herramienta: ' . $herr['herramientas'][$slugH]['titulo'];
    $extra  = $herr['herramientas'][$slugH]['extra'] ?? [['resultado', 'text', 'Resultado de la herramienta', []]];
} elseif (isset($landings[$origen])) {
    $volver = '/servicios/' . $origen . '/';
    $titulo = $landings[$origen]['kicker'];
    $extra  = $landings[$origen]['extra'];
} else {
    header('Location: /', true, 303);
    exit;
}

function volver(string $url, string $status): never
{
    header('Location: ' . $url . '?form=' . rawurlencode($status) . '#consulta', true, 303);
    exit;
}

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST') {
    volver($volver, '');
}

zest_session();

$sent = (string) ($_POST['csrf'] ?? '');
if ($sent === '' || empty($_SESSION['csrf']) || !hash_equals($_SESSION['csrf'], $sent)) {
    volver($volver, 'error');
}
if (trim((string) ($_POST['website'] ?? '')) !== '') {
    volver($volver, 'ok'); // honeypot: fingimos éxito
}
if (!empty($_SESSION['last_sent']) && time() - (int) $_SESSION['last_sent'] < 60) {
    volver($volver, 'wait');
}

$clean = static fn (string $v, int $max): string => mb_substr(trim(str_replace(["\r", "\0"], '', $v)), 0, $max);
$post  = static fn (string $k): string => is_string($_POST[$k] ?? null) ? (string) $_POST[$k] : '';

$nombre   = str_replace("\n", ' ', $clean($post('nombre'), 120));
$email    = $clean($post('email'), 160);
$telefono = str_replace("\n", ' ', $clean($post('telefono'), 40));
$negocio  = str_replace("\n", ' ', $clean($post('negocio'), 120));
$mensaje  = $clean($post('mensaje'), 1500);

if ($nombre === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    volver($volver, 'error');
}

// Preguntas propias de cada landing: los select solo aceptan las opciones definidas
$respuestas = [];
$datos = is_array($_POST['extra'] ?? null) ? $_POST['extra'] : [];
foreach ($extra as [$clave, $tipo, $pregunta, $opciones]) {
    $valor = is_string($datos[$clave] ?? null) ? $clean($datos[$clave], $clave === 'resultado' ? 700 : 200) : '';
    if ($tipo === 'select' && !in_array($valor, $opciones, true)) {
        $valor = '';
    }
    $respuestas[$pregunta] = str_replace("\n", ' ', $valor) ?: '—';
}

// Copia de respaldo (CSV fuera del alcance público)
$saved = false;
if ($config['mail']['save_copy']) {
    $dir = __DIR__ . '/storage';
    if (is_dir($dir) || @mkdir($dir, 0750, true)) {
        $neutral = static fn (string $v): string => preg_match('/^[=+\-@]/', $v) ? "'" . $v : $v;
        $fh = @fopen($dir . '/consultas.csv', 'ab');
        if ($fh) {
            $fila = array_merge([date('c'), $titulo, $nombre, $email, $telefono, $negocio], array_values($respuestas), [$mensaje]);
            $saved = fputcsv($fh, array_map($neutral, $fila), ',', '"', '\\') !== false;
            fclose($fh);
        }
    }
}

$body = "Nueva consulta desde zest.uy\nPágina: {$titulo}\n\n"
      . "Nombre:    {$nombre}\n"
      . "Email:     {$email}\n"
      . 'WhatsApp:  ' . ($telefono ?: '—') . "\n"
      . 'Negocio:   ' . ($negocio ?: '—') . "\n\n";
foreach ($respuestas as $pregunta => $valor) {
    $body .= $pregunta . "\n  → " . $valor . "\n";
}
$body .= "\nMensaje:\n" . ($mensaje ?: '—') . "\n";

$headers = [
    'From'         => 'Zest Web <' . $config['mail']['from'] . '>',
    'Reply-To'     => $email,
    'Content-Type' => 'text/plain; charset=UTF-8',
];
$subject = '=?UTF-8?B?' . base64_encode('Consulta · ' . $titulo . ' · ' . $nombre) . '?=';
$ok = @mail($config['mail']['to'], $subject, $body, $headers, '-f' . $config['mail']['from']);

$_SESSION['last_sent'] = time();
if (($slugH ?? '') === 'guia-lanzamiento') { $_SESSION['guia_ok'] = true; }
unset($_SESSION['csrf']);

volver($volver, $ok || $saved ? 'ok' : 'fail');
