<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/formulario.php';
$form = procesar_formulario('contacto');

$pagina = 'contacto';
$titulo = 'Contacto';
$descripcion = 'Escríbenos por formulario, WhatsApp o redes sociales para planear tu próxima visita o actividad.';
require __DIR__ . '/includes/header.php';
?>

<!-- Banner (Figma 5:1280) -->
<section class="banner banner--contacto">
    <div class="contenedor banner__fila">
        <div class="banner__texto" data-entrada>
            <p class="antetitulo">Contacto</p>
            <h1>Hablemos de tu próxima visita</h1>
            <p class="banner__parrafo">Escríbenos por el formulario, WhatsApp o redes sociales. Con gusto resolvemos tus dudas.</p>
        </div>
        <div class="wa-destacado">
            <?= espiral() ?>
            <p class="antetitulo">La forma más rápida</p>
            <h2>Escríbenos por WhatsApp</h2>
            <p><?= e(SITIO['telefono']) ?> · <a href="<?= e(whatsapp('Hola, quiero información sobre sus experiencias.', SITIO['whatsapp2'])) ?>" target="_blank" rel="noopener"><?= e(SITIO['telefono2']) ?></a></p>
            <?= boton('Abrir WhatsApp', whatsapp('Hola, quiero información sobre sus experiencias.'), 'primario') ?>
        </div>
    </div>
</section>

<!-- Contacto (Figma 5:1297) -->
<section class="seccion" style="padding-bottom:56px">
    <div class="contenedor solicitud">
        <?php render_formulario('contacto', $form); ?>
        <div class="datos-grupo">
            <a class="dato" href="mailto:<?= e(SITIO['correo']) ?>">
                <span class="dato__icono"><img src="assets/img/figma/icono-correo.svg" alt=""></span>
                <span><strong>Correo electrónico</strong><span><?= e(SITIO['correo']) ?></span></span>
            </a>
            <div class="dato">
                <span class="dato__icono"><img src="assets/img/figma/icono-ubicacion.svg" alt=""></span>
                <span><strong>Ubicación</strong><span><?= e(SITIO['ubicacion']) ?></span></span>
            </div>
            <div class="dato">
                <span class="dato__icono"><img src="assets/img/figma/icono-redes.svg" alt=""></span>
                <span><strong>Redes sociales</strong><span><a href="https://www.instagram.com/<?= e(SITIO['instagram']) ?>/" target="_blank" rel="noopener">Instagram @<?= e(SITIO['instagram']) ?></a> · <a href="<?= e(SITIO['facebook']) ?>" target="_blank" rel="noopener">Facebook</a></span></span>
            </div>
            <div class="dato">
                <span class="dato__icono"><img src="assets/img/figma/icono-horario.svg" alt=""></span>
                <span><strong>Horario de atención</strong><span><?= e(SITIO['horario']) ?></span></span>
            </div>
        </div>
    </div>
</section>

<!-- Mapa y nota (Figma 5:1356) -->
<section class="seccion" style="padding-top:0">
    <div class="contenedor pila" style="gap:20px">
        <iframe class="mapa" title="Mapa de ubicación del Alto del Nudo" loading="lazy" referrerpolicy="no-referrer-when-downgrade"
            src="https://www.google.com/maps?q=Alto+del+Nudo,+Dosquebradas,+Risaralda&amp;output=embed"></iframe>
        <?php nota('El envío de una consulta no representa una reserva confirmada. La fundación responderá para revisar disponibilidad, condiciones y precios directamente contigo.'); ?>
    </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
