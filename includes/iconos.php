<?php
/** Iconos SVG en línea (trazo, heredan el color del texto) y piezas gráficas del diseño. */

declare(strict_types=1);

function icono(string $nombre, int $tam = 24): string
{
    $paths = [
        'flecha'    => '<path d="M5 12h14M13 6l6 6-6 6"/>',
        'menu'      => '<path d="M4 7h16M4 12h16M4 17h16"/>',
        'cerrar'    => '<path d="M6 6l12 12M18 6 6 18"/>',
        'whatsapp'  => '<path d="M4 20l1.3-4A8 8 0 1 1 8 18.7L4 20Z"/><path d="M9 9.5c0 3 2.5 5.5 5.5 5.5l1-1.5-2-1-1 .8a4 4 0 0 1-1.8-1.8l.8-1-1-2L9 9.5Z"/>',
        'check'     => '<path d="m5 12 4.5 4.5L19 7"/>',
    ];
    $p = $paths[$nombre] ?? '';
    return '<svg class="icono" width="' . $tam . '" height="' . $tam . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">' . $p . '</svg>';
}

/** Iconos temáticos de la serranía para las tarjetas (trazo verde bosque, 34 px). */
function icono_tema(string $nombre): string
{
    $paths = [
        // binoculares: observación de aves
        'binoculares' => '<path d="M10 10h4"/><path d="M19 7V4a1 1 0 0 0-1-1h-2a1 1 0 0 0-1 1v3"/><path d="M20 21a2 2 0 0 0 2-2v-3.85c0-1.39-2-2.96-2-4.83V8a1 1 0 0 0-1-1h-4a1 1 0 0 0-1 1v11a2 2 0 0 0 2 2z"/><path d="M22 16H2"/><path d="M4 21a2 2 0 0 1-2-2v-3.85c0-1.39 2-2.96 2-4.83V8a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v11a2 2 0 0 1-2 2z"/><path d="M9 7V4a1 1 0 0 0-1-1H6a1 1 0 0 0-1 1v3"/>',
        // montaña con sendero: la serranía
        'montana' => '<path d="m8 3 4 8 5-5 5 15H2L8 3z"/><path d="M10.5 21c.5-2 2.5-3 3.5-5"/>',
        // ave
        'ave' => '<path d="M16 7h.01"/><path d="M3.4 18H12a8 8 0 0 0 8-8V7a4 4 0 0 0-7.28-2.3L2 20"/><path d="m20 7 2 .5-2 .5"/><path d="M10 18v3"/><path d="M14 17.75V21"/><path d="M7 18a6 6 0 0 0 3.84-10.61"/>',
        // árboles: bosque de niebla
        'arboles' => '<path d="M10 10v.2A3 3 0 0 1 8.9 16H5a3 3 0 0 1-1-5.8V10a3 3 0 0 1 6 0Z"/><path d="M7 16v6"/><path d="M13 19v3"/><path d="M12 19h8.3a1 1 0 0 0 .7-1.7L18 14h.3a1 1 0 0 0 .7-1.7L16 9h.2a1 1 0 0 0 .8-1.7L13 3l-1.4 1.5"/>',
        // brote: sostenibilidad
        'brote' => '<path d="M7 20h10"/><path d="M10 20c5.5-2.5.8-6.4 3-10"/><path d="M9.5 9.4c1.1.8 1.8 2.2 2.3 3.7-2 .4-3.5.4-4.8-.3-1.2-.6-2.3-1.9-3-4.2 2.8-.5 4.4 0 5.5.8z"/><path d="M14.1 6a7 7 0 0 0-1.1 4c1.9-.1 3.3-.6 4.3-1.4 1-1 1.6-2.3 1.7-4.6-2.7.1-4 1-4.9 2z"/>',
        // bombillo: innovación
        'idea' => '<path d="M15 14c.2-1 .7-1.7 1.5-2.5 1-.9 1.5-2.2 1.5-3.5A6 6 0 0 0 6 8c0 1 .2 2.2 1.5 3.5.7.7 1.3 1.5 1.5 2.5"/><path d="M9 18h6"/><path d="M10 22h4"/>',
        // apretón de manos: transparencia / alianzas
        'manos' => '<path d="m11 17 2 2a1 1 0 1 0 3-3"/><path d="m14 14 2.5 2.5a1 1 0 1 0 3-3l-3.88-3.88a3 3 0 0 0-4.24 0l-.88.88a1 1 0 1 1-3-3l2.81-2.81a5.79 5.79 0 0 1 7.06-.87l.47.28a2 2 0 0 0 1.42.25L21 4"/><path d="m21 3 1 11h-2"/><path d="M3 3 2 14l6.5 6.5a1 1 0 1 0 3-3"/><path d="M3 4h8"/>',
        // birrete: colegios
        'colegio' => '<path d="M21.42 10.92a1 1 0 0 0-.02-1.84L12.83 5.18a2 2 0 0 0-1.66 0L2.6 9.08a1 1 0 0 0 0 1.83l8.57 3.91a2 2 0 0 0 1.66 0z"/><path d="M22 10v6"/><path d="M6 12.5V16a6 3 0 0 0 12 0v-3.5"/>',
        // edificio: empresas
        'empresa' => '<path d="M6 22V4a2 2 0 0 1 2-2h8a2 2 0 0 1 2 2v18Z"/><path d="M6 12H4a2 2 0 0 0-2 2v6a2 2 0 0 0 2 2h2"/><path d="M18 9h2a2 2 0 0 1 2 2v9a2 2 0 0 1-2 2h-2"/><path d="M10 6h4M10 10h4M10 14h4M10 18h4"/>',
        // personas: grupos y comunidades
        'grupo' => '<path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/>',
        // conversación: charlas
        'charla' => '<path d="M7.9 20A9 9 0 1 0 4 16.1L2 22Z"/><path d="M8 12h.01M12 12h.01M16 12h.01"/>',
        // cámara: fotografía
        'camara' => '<path d="M14.5 4h-5L7 7H4a2 2 0 0 0-2 2v9a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2V9a2 2 0 0 0-2-2h-3l-2.5-3z"/><circle cx="12" cy="13" r="3"/>',
        // mano que sostiene un corazón: donaciones
        'donar' => '<path d="M11 14h2a2 2 0 1 0 0-4h-3c-.6 0-1.1.2-1.4.6L3 16"/><path d="m7 20 1.6-1.4c.3-.4.8-.6 1.4-.6h4c1.1 0 2.1-.4 2.8-1.2l4.6-4.4a2 2 0 0 0-2.75-2.91l-4.2 3.9"/><path d="m2 15 6 6"/><path d="M19.5 8.5c.7-.7 1.5-1.6 1.5-2.7A2.73 2.73 0 0 0 16 4a2.78 2.78 0 0 0-5 1.8c0 1.2.8 2 1.5 2.8L16 12Z"/>',
        // cara sonriente: para niños
        'ninos' => '<circle cx="12" cy="12" r="10"/><path d="M8 14s1.5 2 4 2 4-2 4-2"/><path d="M9 9h.01M15 9h.01"/>',
    ];
    $trazos = $paths[$nombre] ?? $paths['brote'];
    return '<svg class="tarjeta-valor__icono" width="30" height="30" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">' . $trazos . '</svg>';
}

/** Icono de hoja de las tarjetas de valor (asset de Figma "icono"). */
function icono_valor(): string
{
    return '<img class="tarjeta-valor__icono" src="assets/img/figma/icono-valor.svg" alt="" width="34" height="34">';
}

/** Espiral decorativa del diseño (Figma "Decoración / Espiral"); toma el color del texto. */
function espiral(string $clase = ''): string
{
    return '<svg class="espiral ' . e($clase) . '" viewBox="0 0 210 210" fill="none" aria-hidden="true">'
        . '<path d="M15 200C30 150 60 110 105 95C112.044 92.6519 118.721 91.284 124.934 90.762M124.934 90.762C158.412 87.9495 178.435 109.696 170 135C160 165 120 160 115 130C113.145 117.013 116.797 103.338 124.934 90.762ZM124.934 90.762C138.728 69.446 165.408 51.2894 200 45" stroke="currentColor" stroke-width="28" stroke-linecap="round" stroke-linejoin="round"/>'
        . '</svg>';
}

/** Logo de Fundación SAN (assets del componente "Logo" de Figma). */
function marca(string $version = 'verde'): string
{
    $archivo = $version === 'blanco' ? 'logo-blanco.png' : 'logo-verde.png';
    return '<img class="marca__logo" src="assets/img/figma/' . $archivo . '" alt="Fundación SAN" width="816" height="400">';
}
