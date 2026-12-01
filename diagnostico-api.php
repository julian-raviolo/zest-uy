<?php
/**
 * Zest — diagnóstico web express (gratis). Recibe una dirección, la revisa y devuelve puntaje + 3 hallazgos.
 * El detalle completo no se muestra: se pide por contacto. Responde JSON.
 */
declare(strict_types=1);

require __DIR__ . '/includes/functions.php';
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');

function salir(array $d, int $code = 200): never { http_response_code($code); echo json_encode($d, JSON_UNESCAPED_UNICODE); exit; }

if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') { salir(['error' => 'Método no permitido'], 405); }
zest_session();
$sent = (string) ($_POST['csrf'] ?? '');
if ($sent === '' || empty($_SESSION['csrf']) || !hash_equals($_SESSION['csrf'], $sent)) { salir(['error' => 'Recargá la página e intentá de nuevo.'], 400); }
if (trim((string) ($_POST['website'] ?? '')) !== '') { salir(['error' => 'No se pudo revisar.'], 400); }

// Límite: 1 revisión cada 8 segundos y 8 por hora por visitante
$now = time();
$_SESSION['diag'] = array_values(array_filter($_SESSION['diag'] ?? [], static fn ($t) => $now - $t < 3600));
if (count($_SESSION['diag']) >= 8 || ($_SESSION['diag'] && $now - end($_SESSION['diag']) < 8)) { salir(['error' => 'Esperá unos segundos antes de revisar otra web.'], 429); }
$_SESSION['diag'][] = $now;

$allowLocal = getenv('ZEST_DIAG_ALLOW_LOCAL') === '1'; // solo para pruebas locales

/** Normaliza y valida una dirección; evita apuntar a redes internas. */
function url_segura(string $u, bool $allowLocal): ?string
{
    $u = trim($u);
    if ($u === '' || strlen($u) > 300) { return null; }
    if (!preg_match('#^https?://#i', $u)) { $u = 'https://' . $u; }
    $p = parse_url($u);
    if (!$p || empty($p['host']) || !in_array(strtolower($p['scheme'] ?? ''), ['http', 'https'], true)) { return null; }
    if (isset($p['user']) || isset($p['pass'])) { return null; }
    $port = $p['port'] ?? null;
    if ($port !== null && !$allowLocal && !in_array((int) $port, [80, 443], true)) { return null; }
    $host = $p['host'];
    $ips = filter_var($host, FILTER_VALIDATE_IP) ? [$host] : (gethostbynamel($host) ?: []);
    if (!$ips) { return null; }
    foreach ($ips as $ip) {
        if (!$allowLocal && !filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE)) { return null; }
    }
    return $u;
}

/** Descarga una página (máx. 600 KB), siguiendo hasta 3 redirecciones validadas. */
function bajar(string $url, bool $allowLocal): ?array
{
    for ($i = 0; $i < 4; $i++) {
        $ok = url_segura($url, $allowLocal);
        if (!$ok) { return null; }
        $buf = ''; $hdr = [];
        $ch = curl_init($ok);
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => false, CURLOPT_FOLLOWLOCATION => false, CURLOPT_TIMEOUT => 9, CURLOPT_CONNECTTIMEOUT => 5,
            CURLOPT_PROTOCOLS => CURLPROTO_HTTP | CURLPROTO_HTTPS, CURLOPT_USERAGENT => 'ZestDiagnostico/1.0 (+https://zest.uy)',
            CURLOPT_HTTPHEADER => ['Accept: text/html'], CURLOPT_ENCODING => '',
            CURLOPT_HEADERFUNCTION => static function ($c, $l) use (&$hdr) { $p = explode(':', $l, 2); if (count($p) === 2) { $hdr[strtolower(trim($p[0]))] = trim($p[1]); } return strlen($l); },
            CURLOPT_WRITEFUNCTION => static function ($c, $d) use (&$buf) { $buf .= $d; return strlen($buf) > 600000 ? 0 : strlen($d); },
        ]);
        $t0 = microtime(true);
        curl_exec($ch);
        $tiempo = microtime(true) - $t0;
        $code = (int) curl_getinfo($ch, CURLINFO_RESPONSE_CODE);
        $loc = (string) curl_getinfo($ch, CURLINFO_REDIRECT_URL);
        curl_close($ch);
        if ($code >= 300 && $code < 400 && $loc !== '') { $url = $loc; continue; }
        return ['url' => $ok, 'code' => $code, 'html' => $buf, 'tiempo' => $tiempo, 'headers' => $hdr];
    }
    return null;
}

function existe(string $url, bool $allowLocal): bool
{
    $r = bajar($url, $allowLocal);
    return $r !== null && $r['code'] === 200 && $r['html'] !== '';
}

$modo = in_array($_POST['modo'] ?? 'web', ['web', 'seguridad', 'compartir', 'seo'], true) ? (string) ($_POST['modo'] ?? 'web') : 'web';
$entrada = (string) ($_POST['url'] ?? '');
if (!url_segura($entrada, $allowLocal)) { salir(['error' => 'No pudimos acceder a esa dirección. Revisá que esté bien escrita (por ejemplo: minegocio.com.uy).'], 422); }
$r = bajar($entrada, $allowLocal);
if (!$r || $r['code'] < 200 || $r['code'] >= 400 || $r['html'] === '') { salir(['error' => 'Esa web no respondió. ¿Está en línea?'], 422); }

$html = $r['html'];
$u    = parse_url($r['url']);
$orig = $u['scheme'] . '://' . $u['host'] . (isset($u['port']) ? ':' . $u['port'] : '');
$dom  = new DOMDocument();
@$dom->loadHTML('<?xml encoding="utf-8">' . $html, LIBXML_NOERROR | LIBXML_NOWARNING);
$xp = new DOMXPath($dom);
$txt = static fn (string $q): string => trim(preg_replace('/\s+/', ' ', (string) ($xp->query($q)->item(0)?->textContent ?? '')));
$attr = static fn (string $q): string => trim((string) ($xp->query($q)->item(0)?->nodeValue ?? ''));

$title = $txt('//title');
$desc  = $attr('//meta[@name="description"]/@content');
$h1    = $xp->query('//h1')->length;
$imgs  = $xp->query('//img'); $conAlt = 0;
foreach ($imgs as $im) { if (trim((string) $im->getAttribute('alt')) !== '') { $conAlt++; } }
$altOk = $imgs->length === 0 || $conAlt / $imgs->length >= 0.8;

if ($modo === 'seguridad') {
    $h = $r['headers'];
    $c = [];
    $c[] = ['https', 'Conexión segura (HTTPS)', 20, $u['scheme'] === 'https' ? 1 : 0, 'La web no usa HTTPS: el navegador la marca “no segura” y los datos viajan sin cifrar.', ''];
    $redir = 1;
    if (empty($u['port']) || $allowLocal) {
        $httpUrl = 'http://' . $u['host'] . (isset($u['port']) ? ':' . $u['port'] : '') . '/';
        $rr = $u['scheme'] === 'https' ? bajar($httpUrl, $allowLocal) : null;
        $redir = $rr === null ? 0 : (str_starts_with($rr['url'], 'https://') ? 1 : 0);
    }
    $c[] = ['redireccion', 'Redirige http a https', 12, $redir, 'Entrar por http no te lleva automáticamente a la versión segura.', ''];
    $c[] = ['hsts', 'Fuerza HTTPS (HSTS)', 12, isset($h['strict-transport-security']) ? 1 : 0, 'Falta la cabecera que obliga al navegador a usar siempre la versión segura.', ''];
    $c[] = ['nosniff', 'Protección de tipos de archivo', 12, strtolower($h['x-content-type-options'] ?? '') === 'nosniff' ? 1 : 0, 'Falta la protección contra archivos disfrazados (X-Content-Type-Options).', ''];
    $c[] = ['clickjacking', 'Protección contra clickjacking', 14, isset($h['x-frame-options']) || stripos($h['content-security-policy'] ?? '', 'frame-ancestors') !== false ? 1 : 0, 'Otra web podría incrustar la tuya y engañar a tus visitantes.', ''];
    $c[] = ['referrer', 'Privacidad al enlazar (Referrer-Policy)', 8, isset($h['referrer-policy']) ? 1 : 0, 'No limitás qué datos de navegación se envían a otras webs al hacer clic.', ''];
    $c[] = ['csp', 'Política de contenido (CSP)', 12, isset($h['content-security-policy']) ? 1 : 0.0, 'No hay una política que limite qué scripts pueden ejecutarse en tu página.', ''];
    $tech = ($h['x-powered-by'] ?? '') . ' ' . ($h['server'] ?? '');
    $c[] = ['tecnologia', 'No revela tecnología', 10, preg_match('/\d+\.\d+/', $tech) || isset($h['x-powered-by']) ? 0 : 1, 'El servidor muestra qué tecnología y versión usa, lo que facilita ataques dirigidos.', ''];
} elseif ($modo === 'seo') {
    $c = [];
    $lt = mb_strlen($title);
    $c[] = ['titulo', 'Título de la página', 12, $lt >= 15 && $lt <= 65 ? 1 : ($lt > 0 ? 0.5 : 0), $lt === 0 ? 'La página no tiene título: Google muestra algo genérico y pierde clics.' : 'El título tiene ' . $lt . ' caracteres; lo ideal es entre 15 y 65 para que no se corte.', ''];
    $ld = mb_strlen($desc);
    $c[] = ['descripcion', 'Descripción para Google', 12, $ld >= 70 && $ld <= 170 ? 1 : ($ld > 0 ? 0.5 : 0), $ld === 0 ? 'No hay descripción: Google arma un texto al azar al mostrar tu página.' : 'La descripción tiene ' . $ld . ' caracteres; lo ideal es entre 70 y 170.', ''];
    $c[] = ['h1', 'Un título principal (H1)', 10, $h1 === 1 ? 1 : ($h1 > 1 ? 0.5 : 0), $h1 === 0 ? 'No hay un título principal: Google no sabe de qué trata la página.' : 'Hay ' . $h1 . ' títulos principales; debería haber uno solo.', ''];
    $c[] = ['h2', 'Subtítulos ordenados (H2)', 6, $xp->query('//h2')->length >= 2 ? 1 : ($xp->query('//h2')->length === 1 ? 0.5 : 0), 'Faltan subtítulos: la página es difícil de leer y de interpretar para Google.', ''];
    $tieneSchema = $xp->query('//script[@type="application/ld+json"]')->length > 0;
    foreach ($xp->query('//script|//style|//noscript') as $n) { $n->parentNode?->removeChild($n); }
    $palabras = str_word_count(preg_replace('/[^\p{L}\p{N}\s]+/u', ' ', (string) ($xp->query('//body')->item(0)?->textContent ?? '')), 0, 'áéíóúñüÁÉÍÓÚÑÜ');
    $c[] = ['contenido', 'Cantidad de contenido', 10, $palabras >= 300 ? 1 : ($palabras >= 150 ? 0.5 : 0), 'La página tiene unas ' . $palabras . ' palabras; con menos de 300 cuesta posicionar.', ''];
    $canon = $attr('//link[@rel="canonical"]/@href');
    $c[] = ['canonical', 'Dirección canónica', 8, $canon !== '' ? 1 : 0, 'Falta la etiqueta canonical: Google puede tomar versiones duplicadas de la misma página.', ''];
    $noidx = stripos($attr('//meta[@name="robots"]/@content'), 'noindex') !== false || stripos($r['headers']['x-robots-tag'] ?? '', 'noindex') !== false;
    $c[] = ['indexable', 'Permite que Google la indexe', 12, $noidx ? 0 : 1, 'La página tiene “noindex”: le dice a Google que NO la muestre en los resultados.', ''];
    $c[] = ['idioma', 'Idioma declarado', 4, $attr('//html/@lang') !== '' ? 1 : 0, 'No se declara el idioma de la página.', ''];
    $imgs2 = $xp->query('//img'); $alt2 = 0;
    foreach ($imgs2 as $im) { if (trim((string) $im->getAttribute('alt')) !== '') { $alt2++; } }
    $c[] = ['imagenes', 'Imágenes con descripción (alt)', 8, $imgs2->length === 0 || $alt2 / $imgs2->length >= 0.8 ? 1 : ($alt2 > 0 ? 0.5 : 0), 'Muchas imágenes no tienen texto alternativo: pierden posicionamiento en Google Imágenes.', ''];
    $c[] = ['schema', 'Datos estructurados', 8, $tieneSchema ? 1 : 0, 'No hay datos estructurados: Google no puede mostrar resultados enriquecidos.', ''];
    $c[] = ['robots', 'Archivo robots.txt', 5, existe($orig . '/robots.txt', $allowLocal) ? 1 : 0, 'No hay robots.txt para guiar a los buscadores.', ''];
    $c[] = ['sitemap', 'Mapa del sitio (sitemap)', 5, existe($orig . '/sitemap.xml', $allowLocal) ? 1 : 0, 'No hay sitemap.xml: Google tarda más en encontrar todas tus páginas.', ''];
} elseif ($modo === 'compartir') {
    $img = $attr('//meta[@property="og:image"]/@content');
    if ($img !== '' && !preg_match('#^https?://#i', $img)) { $img = $img[0] === '/' ? $orig . $img : $orig . '/' . $img; }
    $ogt = $attr('//meta[@property="og:title"]/@content') ?: $title;
    $ogd = $attr('//meta[@property="og:description"]/@content') ?: $desc;
    $probs = [];
    if ($attr('//meta[@property="og:title"]/@content') === '') { $probs[] = ['Falta el título para compartir (og:title)', 'Sin él, cada red elige un texto cualquiera de tu página.']; }
    if ($attr('//meta[@property="og:description"]/@content') === '') { $probs[] = ['Falta la descripción (og:description)', 'La tarjeta queda sin texto o con un fragmento al azar.']; }
    if ($img === '') { $probs[] = ['Falta la imagen (og:image)', 'Un link sin imagen recibe muchos menos clics.']; }
    salir(['modo' => 'compartir', 'host' => $u['host'], 'titulo' => mb_substr($ogt, 0, 90), 'descripcion' => mb_substr($ogd, 0, 160), 'imagen' => $img, 'problemas' => array_map(static fn ($p) => ['titulo' => $p[0], 'detalle' => $p[1]], $probs),
        'resumen' => 'Vista previa de ' . $u['host'] . ' · Problemas: ' . ($probs ? implode(', ', array_column($probs, 0)) : 'ninguno')]);
} else {
    // [id, título, peso, estado (1 ok, 0.5 mejorable, 0 falla), qué pasa, cómo se arregla]
    $c = [];
    $c[] = ['https', 'Conexión segura (HTTPS)', 10, $u['scheme'] === 'https' ? 1 : 0, 'La web no usa HTTPS: los navegadores la marcan como “no segura” y Google la posiciona peor.', 'Activar el certificado SSL del hosting y redirigir todo a https.'];
    $c[] = ['velocidad', 'Velocidad de respuesta', 10, $r['tiempo'] < 1.2 ? 1 : ($r['tiempo'] < 2.5 ? 0.5 : 0), 'La web tarda ' . number_format($r['tiempo'], 1, ',', '') . ' segundos en responder; arriba de 2 s se pierden visitas.', 'Cache, imágenes más livianas y un hosting mejor dimensionado.'];
    $lt = mb_strlen($title);
    $c[] = ['titulo', 'Título para Google', 10, $lt >= 15 && $lt <= 65 ? 1 : ($lt > 0 ? 0.5 : 0), $lt === 0 ? 'La página no tiene título: Google muestra algo genérico.' : 'El título tiene ' . $lt . ' caracteres; lo ideal es entre 15 y 65.', 'Escribir un título claro con el rubro y la ciudad.'];
    $ld = mb_strlen($desc);
    $c[] = ['descripcion', 'Descripción en Google', 10, $ld >= 70 && $ld <= 170 ? 1 : ($ld > 0 ? 0.5 : 0), $ld === 0 ? 'No hay descripción: Google arma un texto al azar al mostrar tu web.' : 'La descripción tiene ' . $ld . ' caracteres; lo ideal es entre 70 y 170.', 'Resumir qué ofrecés y a quién en una frase que invite a hacer clic.'];
    $c[] = ['h1', 'Un título principal (H1)', 8, $h1 === 1 ? 1 : ($h1 > 1 ? 0.5 : 0), $h1 === 0 ? 'No hay un título principal visible para Google.' : 'Hay ' . $h1 . ' títulos principales; debería haber uno solo.', 'Dejar un H1 con lo más importante del negocio.'];
    $vp = $attr('//meta[@name="viewport"]/@content');
    $c[] = ['celular', 'Preparada para celular', 12, stripos($vp, 'width=device-width') !== false ? 1 : 0, 'La web no declara versión para celular: probablemente se ve diminuta en el teléfono.', 'Rediseñar con diseño adaptable (responsive).'];
    $c[] = ['imagenes', 'Imágenes con descripción (alt)', 8, $altOk ? 1 : ($conAlt > 0 ? 0.5 : 0), 'Muchas imágenes no tienen texto alternativo: pierden posicionamiento y accesibilidad.', 'Describir cada imagen importante con el alt.'];
    $og = $attr('//meta[@property="og:title"]/@content') !== '' && $attr('//meta[@property="og:image"]/@content') !== '';
    $c[] = ['compartir', 'Vista previa al compartir', 6, $og ? 1 : 0, 'Al compartir el link en WhatsApp o redes no se arma una vista previa atractiva.', 'Agregar las etiquetas Open Graph con una imagen de marca.'];
    $med = (bool) preg_match('/googletagmanager\.com|gtag\(|google-analytics\.com|fbq\(|connect\.facebook\.net/i', $html);
    $c[] = ['medicion', 'Medición instalada', 10, $med ? 1 : 0, 'No detectamos Google Analytics ni Pixel de Meta: no sabés cuánta gente entra ni de dónde.', 'Instalar Analytics y el Pixel con eventos de contacto.'];
    $cta = (bool) preg_match('#wa\.me/|api\.whatsapp\.com|href=["\']tel:|href=["\']mailto:|<form#i', $html);
    $c[] = ['contacto', 'Forma de contacto visible', 10, $cta ? 1 : 0, 'No encontramos WhatsApp, teléfono, mail ni formulario en la página principal.', 'Sumar un botón de WhatsApp y un formulario simple.'];
    $c[] = ['sitemap', 'Mapa del sitio (sitemap)', 6, existe($orig . '/sitemap.xml', $allowLocal) ? 1 : 0, 'No hay sitemap.xml: Google tarda más en encontrar todas tus páginas.', 'Generar el sitemap y enviarlo a Search Console.'];
}

$puntaje = 0; $fallas = [];
foreach ($c as $x) { $puntaje += (int) round($x[2] * $x[3]); if ($x[3] < 1) { $fallas[] = $x; } }
usort($fallas, static fn ($a, $b) => ($b[2] * (1 - $b[3])) <=> ($a[2] * (1 - $a[3])));
$visibles = array_slice($fallas, 0, 3);
$resumen = 'Web: ' . $u['host'] . ' · Puntaje ' . $puntaje . '/100 · Puntos a mejorar: ' . count($fallas) . ' de ' . count($c) . ' (' . implode(', ', array_map(static fn ($f) => $f[1], $fallas)) . ')';

salir([
    'host'      => $u['host'],
    'puntaje'   => $puntaje,
    'total'     => count($c),
    'ok'        => count($c) - count($fallas),
    'mejorar'   => count($fallas),
    'hallazgos' => array_map(static fn ($f) => ['titulo' => $f[1], 'estado' => $f[3] > 0 ? 'warn' : 'fail', 'detalle' => $f[4]], $visibles),
    'ocultos'   => max(0, count($fallas) - 3),
    'resumen'   => $resumen,
]);
