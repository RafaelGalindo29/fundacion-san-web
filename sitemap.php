<?php
/**
 * sitemap.xml dinámico (el .htaccess envía /sitemap.xml aquí).
 * Lista todas las páginas con su fecha real de última modificación.
 */
declare(strict_types=1);
require_once __DIR__ . '/includes/config.php';

header('Content-Type: application/xml; charset=UTF-8');

// Nombres de archivo (sin .php); url_abs() los publica como direcciones limpias.
$paginas = ['index', 'quienes-somos', 'experiencias', 'talleres', 'festival-de-aves', 'galeria', 'contacto', 'politica-de-datos'];
$prioridad = ['index' => '1.0', 'experiencias' => '0.9', 'festival-de-aves' => '0.9', 'talleres' => '0.8', 'politica-de-datos' => '0.2'];

echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
?>
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">
<?php foreach ($paginas as $p): if (!is_file(__DIR__ . "/$p.php")) continue; ?>
    <url>
        <loc><?= e(url_abs($p)) ?></loc>
        <?php /* Los textos viven en includes/data.php: si cambia, cuenta como cambio de la página */ ?>
        <lastmod><?= date('Y-m-d', max((int) filemtime(__DIR__ . "/$p.php"), (int) filemtime(__DIR__ . '/includes/data.php'))) ?></lastmod>
        <priority><?= $prioridad[$p] ?? '0.7' ?></priority>
    </url>
<?php endforeach; ?>
</urlset>
