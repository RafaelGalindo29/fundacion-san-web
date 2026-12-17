<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/formulario.php';
$form = procesar_formulario('taller');

$pagina = 'talleres';
$titulo = 'Talleres ambientales';
$descripcion = 'Talleres para empresas, colegios y grupos: trabajo en equipo, liderazgo colaborativo, innovación social y educación ambiental. Solicita tu cotización.';
require __DIR__ . '/includes/header.php';

banner_interno(
    'Talleres ambientales',
    'Aprender en la naturaleza, a la medida de tu grupo',
    'Trabajo en equipo, liderazgo colaborativo, innovación social y educación ambiental para empresas, colegios y grupos. Cuéntanos tus objetivos y diseñamos la experiencia.',
    null
);
?>

<!-- Para quién (Figma 4:801) -->
<section class="seccion">
    <div class="contenedor pila">
        <?php encabezado('¿Para quién?', 'Talleres para cada tipo de grupo', 'Adaptamos cada taller a la edad, los intereses y los objetivos de quienes nos visitan.'); ?>
        <div class="rejilla rejilla--3 deslizador" data-deslizador>
            <?php foreach (PUBLICOS_TALLER as $v) { tarjeta_valor($v); } ?>
        </div>
    </div>
</section>

<!-- Talleres disponibles (Figma 4:821) -->
<section class="seccion seccion--suave">
    <div class="contenedor pila">
        <?php encabezado('Oferta educativa', 'Talleres disponibles', 'Cada taller define objetivos, público, duración y el canal para solicitar cotización.'); ?>
        <div class="rejilla rejilla--3 deslizador" data-deslizador>
            <?php foreach (TALLERES as $t) { tarjeta_experiencia($t, '?taller=' . rawurlencode($t['titulo']) . '#formulario'); } ?>
        </div>
    </div>
</section>

<!-- Cómo funciona (Figma 4:881) -->
<section class="seccion seccion--suave">
    <div class="contenedor pila">
        <?php encabezado('Cómo funciona', 'Tres pasos para agendar tu taller', 'Un proceso sencillo para que tu grupo llegue preparado.'); ?>
        <ol class="pasos">
            <?php foreach (PASOS_TALLER as $i => $p): ?>
                <li class="paso">
                    <span class="paso__numero" aria-hidden="true"><?= $i + 1 ?></span>
                    <div class="paso__texto">
                        <h3><?= e($p['titulo']) ?></h3>
                        <p><?= e($p['texto']) ?></p>
                    </div>
                </li>
            <?php endforeach; ?>
        </ol>
    </div>
</section>

<!-- Cotización (Figma 4:898) -->
<section class="seccion">
    <div class="contenedor solicitud">
        <div class="solicitud__texto">
            <?php encabezado('Solicita tu cotización', 'Diseñemos juntos el taller de tu grupo', 'Entre más detalles nos compartas, más fácil será preparar una propuesta adecuada.', 'encabezado--izq'); ?>
            <?= foto('fotos/ninos-mascaras.jpg', 'Taller con estudiantes') ?>
            <?php nota('La solicitud no representa una reserva confirmada. La fundación responderá con disponibilidad, condiciones y valor.'); ?>
        </div>
        <?php render_formulario('taller', $form); ?>
    </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
