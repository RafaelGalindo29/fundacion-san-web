<?php
/**
 * Encabezado común (Figma v2 "Header": barra de anuncio + menú en píldora).
 * Antes de incluirlo define: $pagina (slug de MENU o 'contacto'), $titulo y $descripcion (opcionales).
 */

declare(strict_types=1);

require_once __DIR__ . '/config.php';
require_once __DIR__ . '/data.php';
require_once __DIR__ . '/iconos.php';
require_once __DIR__ . '/componentes.php';

$pagina = $pagina ?? 'inicio';
$titulo = isset($titulo) ? $titulo . ' · ' . SITIO['nombre_corto'] : SITIO['nombre'] . ' · ' . SITIO['nombre_corto'];
$descripcion = $descripcion ?? 'Recorridos, talleres ambientales y experiencias guiadas por la Fundación SAN, organización sin ánimo de lucro que conoce y cuida los ecosistemas de Risaralda.';
// SEO: dirección canónica, imagen para compartir y datos estructurados (JSON-LD) opcionales por página
$archivo_actual = MENU[$pagina][0] ?? basename($_SERVER['SCRIPT_NAME'] ?? 'index.php', '.php');
$canonica = url_abs($archivo_actual);
$imagen_social = url_abs($imagen_social ?? 'assets/img/og/og-inicio.jpg');
$esquema = $esquema ?? null;
?>
<!doctype html>
<html lang="es-CO">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($titulo) ?></title>
    <meta name="description" content="<?= e($descripcion) ?>">
    <meta name="robots" content="index, follow, max-image-preview:large, max-snippet:-1">
    <link rel="canonical" href="<?= e($canonica) ?>">
    <meta name="theme-color" content="#015B2C">
    <meta name="author" content="<?= e(SITIO['firma']) ?>">
    <meta name="geo.region" content="CO-RIS">
    <meta name="geo.placename" content="Dosquebradas, Risaralda">
    <!-- Verificación de propiedad en Google Search Console -->
    <meta name="google-site-verification" content="rhs7XMWLc_tzU_iPS6aAYCdabz2JiASGOE6eFaxofOk">
    <link rel="icon" type="image/png" sizes="32x32" href="<?= e(asset('assets/img/logo/icono-32.png')) ?>">
    <link rel="icon" type="image/png" sizes="192x192" href="<?= e(asset('assets/img/logo/icono-192.png')) ?>">
    <link rel="apple-touch-icon" href="<?= e(asset('assets/img/logo/icono-180.png')) ?>">
    <!-- Vista previa al compartir en WhatsApp, Facebook, X, LinkedIn -->
    <meta property="og:site_name" content="<?= e(SITIO['firma']) ?>">
    <meta property="og:title" content="<?= e($titulo) ?>">
    <meta property="og:description" content="<?= e($descripcion) ?>">
    <meta property="og:type" content="website">
    <meta property="og:locale" content="es_CO">
    <meta property="og:url" content="<?= e($canonica) ?>">
    <meta property="og:image" content="<?= e($imagen_social) ?>">
    <meta property="og:image:width" content="1200">
    <meta property="og:image:height" content="630">
    <meta property="og:image:alt" content="<?= e($imagen_alt ?? 'Sendero de bosque de niebla en la Serranía Alto del Nudo') ?>">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="<?= e($titulo) ?>">
    <meta name="twitter:description" content="<?= e($descripcion) ?>">
    <meta name="twitter:image" content="<?= e($imagen_social) ?>">
    <?php if ($esquema): ?>
    <script type="application/ld+json"><?= json_encode($esquema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG) ?></script>
    <?php endif; ?>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@600;700&family=Poppins:wght@300;400;500&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= e(asset('assets/css/main.css')) ?>">
    <script src="<?= e(asset('assets/js/main.js')) ?>" defer></script>
</head>
<body class="pagina-<?= e($pagina) ?>">
<a class="saltar" href="#contenido">Saltar al contenido</a>

<div class="anuncio">
    <div class="anuncio__cinta">
        <div class="anuncio__pista">
            <p class="anuncio__mensaje"><span class="anuncio__punto" aria-hidden="true"></span>Festival de aves · <?= e(FESTIVAL_FECHA) ?></p>
            <?php /* copia para que el texto deslizante en móvil se repita sin cortes */ ?>
            <p class="anuncio__mensaje anuncio__copia" aria-hidden="true"><span class="anuncio__punto"></span>Festival de aves · <?= e(FESTIVAL_FECHA) ?></p>
        </div>
    </div>
    <a class="anuncio__boton" href="festival-de-aves#formulario">Inscríbete</a>
</div>

<header class="cabecera" data-cabecera>
    <div class="cabecera__barra">
        <nav class="menu" aria-label="Principal">
            <a class="marca" href="./" aria-label="Fundación SAN — inicio"><?= marca('verde') ?></a>

            <ul class="menu__enlaces" id="menu-enlaces" data-menu>
                <?php foreach (MENU as $slug => [$archivo, $texto]): ?>
                    <li><a href="<?= e($archivo) ?>"<?= $slug === $pagina ? ' aria-current="page"' : '' ?>><?= e($texto) ?></a></li>
                <?php endforeach; ?>
                <li class="menu__solo-movil"><a href="contacto"<?= $pagina === 'contacto' ? ' aria-current="page"' : '' ?>>Contacto</a></li>
            </ul>

            <a class="boton <?= $pagina === 'contacto' ? 'boton--hoja' : 'boton--primario' ?> menu__contacto" href="contacto">Contacto<?= icono('flecha', 18) ?></a>

            <button class="menu__abrir" type="button" aria-expanded="false" aria-controls="menu-enlaces" data-menu-btn>
                <span class="sr">Abrir menú</span><?= icono('menu') ?>
            </button>
        </nav>
    </div>
</header>

<main id="contenido">
