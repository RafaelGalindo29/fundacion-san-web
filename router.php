<?php
/**
 * Solo para probar en el computador (php -S localhost:8000 router.php).
 * Imita las URLs limpias del .htaccess: /quienes-somos sirve quienes-somos.php.
 * En el hosting no se usa (Apache lee el .htaccess y este archivo da 404).
 */
$ruta = rawurldecode(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?? '/');
$alias = ['/robots.txt' => 'robots', '/sitemap.xml' => 'sitemap', '/llms.txt' => 'llms'];

$nombre = $alias[$ruta] ?? trim($ruta, '/');
if ($nombre === '') {
    $nombre = 'index';
}

if (preg_match('/^[a-z0-9-]+$/', $nombre) === 1 && is_file(__DIR__ . "/$nombre.php")) {
    $_SERVER['SCRIPT_NAME'] = $_SERVER['PHP_SELF'] = "/$nombre.php";
    $_SERVER['SCRIPT_FILENAME'] = __DIR__ . "/$nombre.php";
    require __DIR__ . "/$nombre.php";
    return true;
}

return false; // archivos reales (css, js, imágenes) o .php con extensión
