<?php
declare(strict_types=1);
$pagina = 'galeria';
$titulo = 'Galería';
$descripcion = 'Paisajes, aves, recorridos, talleres y actividades de la Fundación Serranía Alto del Nudo.';
require __DIR__ . '/includes/header.php';

banner_interno(
    'Galería',
    'Paisajes, aves y momentos de la fundación',
    'Una colección organizada por recorridos, paisajes, aves, talleres y actividades.',
    null
);

/** Foto de la colección con etiqueta y filtro. */
function foto_coleccion(array $f, bool $extra = false): string
{
    return '<button type="button" class="foto" style="height:' . (int)$f['alto'] . 'px" data-categoria="' . e($f['cat']) . '"'
        . ($extra ? ' data-extra="true" hidden' : '')
        . ' data-ampliar="' . e(img($f['img'])) . '" data-titulo="' . e($f['alt']) . '">'
        . '<img src="' . e(img($f['img'])) . '" alt="' . e($f['alt']) . '" loading="lazy">'
        . '<span class="etiqueta-blanca">' . e($f['cat']) . '</span></button>';
}
?>

<!-- Colección (Figma 5:1082) -->
<section class="seccion">
    <div class="contenedor pila">
        <?php filtros(FILTROS_GALERIA, 'galeria'); ?>
        <div class="coleccion" data-filtrable="galeria">
            <?php foreach (GALERIA as $i => $columna): ?>
                <div class="coleccion__col">
                    <?php foreach ($columna as $f) { echo foto_coleccion($f); } ?>
                    <?php foreach (GALERIA_MAS as $j => $f) { if ($j % 3 === $i) { echo foto_coleccion($f, true); } } ?>
                </div>
            <?php endforeach; ?>
        </div>
        <div class="centrado"><button type="button" class="boton boton--contorno" data-cargar-mas>Cargar más fotos</button></div>
    </div>
</section>

<!-- Llamado (Figma 5:1186) -->
<section class="seccion" style="padding-top:0">
    <div class="contenedor">
        <div class="banda">
            <?= espiral() ?>
            <div>
                <h2>Estas fotos se viven mejor en persona</h2>
                <p>Conoce nuestras experiencias y planea tu visita.</p>
            </div>
            <div class="acciones">
                <?= boton('Ver experiencias', 'experiencias', 'brote') ?>
                <?= boton('Escríbenos', 'contacto', 'claro', false) ?>
            </div>
        </div>
    </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
