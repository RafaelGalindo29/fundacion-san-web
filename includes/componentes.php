<?php
/** Bloques reutilizables (equivalen a los componentes de Figma v2). */

declare(strict_types=1);

/** Foto con recorte; si no hay imagen, muestra el degradado del diseño. */
function foto(?string $ruta, string $alt, string $clase = '', bool $ampliar = false): string
{
    if (!$ruta) {
        return '<div class="foto foto--vacia ' . e($clase) . '"><span>' . e($alt) . '</span></div>';
    }
    // Las fotos del banner se cargan de inmediato; el resto, al acercarse.
    $enBanner = str_starts_with($clase, 'c-') || str_contains($clase, 'composicion');
    $img = '<img src="' . e(img($ruta)) . '" alt="' . e($alt) . '"' . ($enBanner ? '' : ' loading="lazy"') . '>';
    if ($ampliar) {
        return '<button type="button" class="foto ' . e($clase) . '" data-ampliar="' . e(img($ruta)) . '" data-titulo="' . e($alt) . '">' . $img . '</button>';
    }
    return '<div class="foto ' . e($clase) . '">' . $img . '</div>';
}

/** Antetítulo + título + subtítulo de sección (centrado; 'encabezado--izq' si va junto a imagen o formulario). */
function encabezado(string $antetitulo, string $titulo, string $texto = '', string $clase = ''): void
{
    ?>
    <div class="encabezado <?= e($clase) ?>">
        <p class="antetitulo"><?= e($antetitulo) ?></p>
        <h2><?= $titulo ?></h2>
        <?php if ($texto !== ''): ?><p class="encabezado__texto"><?= e($texto) ?></p><?php endif; ?>
    </div>
    <?php
}

/** Botón / enlace con forma de píldora. Tipos: primario, brote, hoja, claro, contorno. */
function boton(string $texto, string $url, string $tipo = 'primario', bool $flecha = true, string $extra = ''): string
{
    $externo = str_starts_with($url, 'http') ? ' target="_blank" rel="noopener"' : '';
    return '<a class="boton boton--' . e($tipo) . '" href="' . e($url) . '"' . $externo . $extra . '>' . e($texto) . ($flecha ? icono('flecha', 18) : '') . '</a>';
}

/** Componente "Tarjeta / Valor". */
function tarjeta_valor(array $v): void
{
    ?>
    <article class="tarjeta-valor<?= isset($v['color']) ? ' tarjeta-valor--' . e($v['color']) : '' ?>">
        <span class="tarjeta-valor__circulo"><?= icono_tema($v['icono'] ?? 'brote') ?></span>
        <h3><?= e($v['titulo']) ?></h3>
        <p><?= e($v['texto']) ?></p>
    </article>
    <?php
}

/** Componente "Tarjeta / Experiencia". */
function tarjeta_experiencia(array $x, string $enlace, bool $oculta = false): void
{
    $etiqueta = $x['etiqueta'] ?? $x['categoria'] ?? '';
    ?>
    <article class="tarjeta-exp" data-categoria="<?= e($x['categoria'] ?? '') ?>"<?= $oculta ? ' hidden' : '' ?>>
        <div class="tarjeta-exp__foto">
            <?= foto($x['img'], $x['titulo']) ?>
            <span class="etiqueta-foto"><?= e($etiqueta) ?></span>
        </div>
        <div class="tarjeta-exp__contenido">
            <p class="tarjeta-exp__meta"><?= e($x['meta']) ?></p>
            <h3><?= e($x['titulo']) ?></h3>
            <p><?= e($x['texto']) ?></p>
            <a class="enlace-flecha" href="<?= e($enlace) ?>">Ver experiencia <?= icono('flecha', 18) ?></a>
        </div>
    </article>
    <?php
}

/** Fila de filtros (cambio instantáneo, sin animación). */
function filtros(array $opciones, string $grupo): void
{
    ?>
    <div class="filtros" role="group" aria-label="Filtrar" data-filtros="<?= e($grupo) ?>">
        <?php foreach ($opciones as $i => $op): ?>
            <button type="button" class="filtro" data-filtro="<?= $i === 0 ? 'todos' : e($op) ?>" aria-pressed="<?= $i === 0 ? 'true' : 'false' ?>"><?= e($op) ?></button>
        <?php endforeach; ?>
    </div>
    <?php
}

/**
 * Banner de páginas internas (como la v1): antetítulo, título y texto a la izquierda.
 * Con $foto: foto cuadrada a la derecha con espiral lima. Sin foto (null): solo espirales.
 * $posicion ajusta el encuadre de la foto (object-position); $extra admite botones o datos.
 */
function banner_interno(string $antetitulo, string $titulo, string $texto, ?string $foto = null, string $posicion = '50% 50%', string $extra = ''): void
{
    ?>
    <section class="banner banner--v1 banner--interno<?= $foto ? '' : ' banner--sin-foto' ?>">
        <?= espiral('espiral--esquina') ?>
        <?php if (!$foto) { echo espiral('espiral--derecha'); } ?>
        <div class="contenedor banner__fila">
            <div class="banner__texto" data-entrada>
                <p class="antetitulo"><?= e($antetitulo) ?></p>
                <h1><?= $titulo ?></h1>
                <p class="banner__parrafo"><?= e($texto) ?></p>
                <?= $extra ?>
            </div>
            <?php if ($foto): ?>
                <div class="banner__cuadro">
                    <div class="foto"><img src="<?= e(img($foto)) ?>" alt="<?= e(strip_tags($titulo)) ?>" fetchpriority="high" style="object-position: <?= e($posicion) ?>"></div>
                    <?= espiral() ?>
                </div>
            <?php endif; ?>
        </div>
    </section>
    <?php
}

/** Nota "IMPORTANTE". */
function nota(string $texto): void
{
    ?>
    <div class="nota"><span class="nota__etiqueta">IMPORTANTE</span><p><?= e($texto) ?></p></div>
    <?php
}

/** Iniciales para retratos pendientes. */
function iniciales(string $nombre): string
{
    $partes = preg_split('/\s+/', trim($nombre));
    return mb_strtoupper(mb_substr($partes[0], 0, 1) . (isset($partes[1]) ? mb_substr($partes[1], 0, 1) : ''));
}
