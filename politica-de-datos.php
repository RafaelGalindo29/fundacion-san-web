<?php
declare(strict_types=1);
$pagina = 'politica';
$titulo = 'Política de tratamiento de datos';
$descripcion = 'Cómo tratamos los datos personales que nos compartes en los formularios del sitio.';
require __DIR__ . '/includes/header.php';
/* BORRADOR: debe revisarlo y aprobarlo la fundación (Ley 1581 de 2012 y Decreto 1377 de 2013). */
?>

<section class="banner banner--interno">
    <div class="contenedor">
        <div class="banner__texto" data-entrada>
            <p class="antetitulo">Datos personales</p>
            <h1>Política de tratamiento de datos</h1>
        </div>
    </div>
</section>

<section class="seccion">
    <div class="contenedor legal">
        <p>Los datos que nos compartes en los formularios de este sitio (nombre, correo o teléfono, organización y mensaje) los recibe la <?= e(SITIO['firma']) ?>.</p>

        <h2>¿Para qué los usamos?</h2>
        <ul>
            <li>Responder tu solicitud sobre experiencias, talleres, el festival de aves u otros temas.</li>
            <li>Enviarte información sobre disponibilidad, condiciones y precios de lo que solicitaste.</li>
        </ul>
        <p>No vendemos ni compartimos tus datos con terceros para fines comerciales.</p>

        <h2>Tus derechos</h2>
        <p>Puedes conocer, actualizar, rectificar o pedir que eliminemos tus datos, y revocar la autorización que nos diste, conforme a la Ley 1581 de 2012.</p>

        <h2>¿Cómo ejercerlos?</h2>
        <p>Escríbenos a <a href="mailto:<?= e(SITIO['correo']) ?>"><?= e(SITIO['correo']) ?></a> o al WhatsApp <?= e(SITIO['telefono']) ?> / <?= e(SITIO['telefono2']) ?> indicando tu solicitud.</p>
    </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
