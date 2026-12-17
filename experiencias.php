<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/formulario.php';
$form = procesar_formulario('experiencia');

$pagina = 'experiencias';
$titulo = 'Recorridos guiados y experiencias en Risaralda';
$descripcion = 'Recorridos guiados por los senderos Palo Santo, Mirador y La Nona, consultoría ambiental, monitoreo de fauna, flora y agua, y educación ambiental en Risaralda.';
require __DIR__ . '/includes/header.php';

banner_interno(
    'Experiencias',
    'Recorridos y actividades en la naturaleza',
    'Elige la experiencia que más te guste y solicita información directamente a la fundación.',
    'fotos/sendero-bosque.jpg',
    '50% 55%'
);
?>

<!-- Catálogo (Figma 4:499) -->
<section class="seccion">
    <div class="contenedor pila">
        <?php filtros(FILTROS_EXPERIENCIAS, 'experiencias'); ?>
        <div class="rejilla rejilla--3 deslizador" data-filtrable="experiencias" data-deslizador>
            <?php foreach (EXPERIENCIAS as $x) {
                tarjeta_experiencia($x, '?experiencia=' . rawurlencode($x['titulo']) . '#formulario');
            } ?>
        </div>
    </div>
</section>

<!-- Ficha de experiencia (Figma 4:621) -->
<section class="seccion seccion--suave">
    <div class="contenedor pila">
        <?php encabezado('Así es cada ficha', 'Todo lo que necesitas saber antes de ir', 'Cada experiencia tiene sus detalles y recomendaciones. Este es un ejemplo con el Sendero Palo Santo.'); ?>
        <div class="ficha">
            <?= foto('senderos/sendero-palo-santo.jpg', 'Sendero Palo Santo', '', true) ?>
            <div class="ficha__detalle">
                <h3>Sendero Palo Santo</h3>
                <p>Caminata de 5 km por bosque de niebla, con helechos arborescentes, palmas y árboles de Molinillo, guiada por el equipo de la fundación.</p>
                <div class="ficha__datos">
                    <div class="ficha__dato"><strong>Duración aproximada</strong><span>Se acuerda con la fundación</span></div>
                    <div class="ficha__dato"><strong>Qué incluye</strong><span>Guianza e interpretación ambiental</span></div>
                    <div class="ficha__dato"><strong>Recomendaciones</strong><span>Calzado de montaña e impermeable</span></div>
                    <div class="ficha__dato"><strong>Precio orientativo</strong><span>A la medida: consulta con la fundación</span></div>
                </div>
                <div class="acciones">
                    <?= boton('Solicitar información', '?experiencia=' . rawurlencode('Sendero Palo Santo') . '#formulario') ?>
                    <?= boton('WhatsApp', whatsapp('Hola, me interesa el recorrido Sendero Palo Santo. ¿Me pueden dar más información?'), 'contorno', false) ?>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Solicitud (Figma 4:660) -->
<section class="seccion">
    <div class="contenedor solicitud">
        <div class="solicitud__texto">
            <?php encabezado('Solicita información', '¿Te interesa una experiencia?', 'Déjanos tus datos y la experiencia que te gustaría vivir. Te contactaremos pronto.', 'encabezado--izq'); ?>
            <div class="wa-tarjeta">
                <h3>¿Prefieres WhatsApp?</h3>
                <p>Escríbenos con este mensaje y te respondemos para revisar disponibilidad.</p>
                <div class="wa-tarjeta__mensaje">“Hola, me interesa el recorrido [nombre de la experiencia]. ¿Me pueden dar más información?”</div>
                <?= boton('Abrir WhatsApp', whatsapp('Hola, me interesa una de sus experiencias. ¿Me pueden dar más información?'), 'hoja') ?>
                <?= espiral() ?>
            </div>
            <?php nota('Enviar una consulta no representa una reserva confirmada. La fundación responderá con disponibilidad, condiciones y precios.'); ?>
        </div>
        <?php render_formulario('experiencia', $form); ?>
    </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
