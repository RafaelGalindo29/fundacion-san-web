<?php
declare(strict_types=1);
$pagina = 'quienes';
$titulo = 'Quiénes somos: fundación ambiental en Risaralda';
$descripcion = 'Conoce la Fundación Serranía Alto del Nudo (FUNSAN), organización sin ánimo de lucro: propósito, líneas estratégicas, integrantes, aliados y labor ambiental.';
require __DIR__ . '/includes/header.php';

banner_interno(
    'Quiénes somos',
    'Una organización sin ánimo de lucro al servicio de su territorio',
    'Conoce nuestra historia, lo que nos mueve y a las personas que hacen posible cada recorrido.',
    'fotos/equipo-kiosko.jpg',
    '60% 35%'
);
?>

<!-- ¿Quiénes somos? (textos del documento "Texto para página web") -->
<section class="seccion">
    <?php /* Título y entrada a todo lo ancho; texto a la izquierda y foto a la derecha; el último párrafo abajo, a todo lo ancho */ ?>
    <div class="contenedor quienes">
        <div class="encabezado quienes__cabeza">
            <p class="antetitulo">¿Quiénes somos?</p>
            <h2>Una fundación comprometida con los territorios</h2>
            <p class="encabezado__texto">La Fundación Serranía Alto del Nudo (FUNSAN) es una organización sin ánimo de lucro, de carácter independiente y autónomo, comprometida con la promoción de la sostenibilidad ambiental y el desarrollo integral de los territorios.</p>
        </div>
        <div class="texto-col quienes__texto">
            <p>Desde un enfoque participativo e interdisciplinario, promovemos iniciativas ambientales, sociales y culturales que articulan la conservación de la biodiversidad, la investigación, la educación, la participación comunitaria y el fortalecimiento de capacidades locales.</p>
            <p>Nuestra labor reconoce el papel fundamental de las juventudes, las mujeres, la población rural y las comunidades en la construcción de territorios sostenibles, impulsando procesos que integran el conocimiento técnico, los saberes locales y la participación ciudadana.</p>
        </div>
        <div class="quienes__foto">
            <?= foto('fotos/grupo-juvenil.jpg', 'Integrantes de la Fundación Serranía Alto del Nudo') ?>
            <?= espiral() ?>
        </div>
        <div class="quienes__capacidades">
            <span class="quienes__icono" aria-hidden="true"><?= icono_tema('manos') ?></span>
            <p>Contamos con capacidades para formular, gestionar y ejecutar proyectos, desarrollar procesos de asesoría y acompañamiento técnico, implementar estrategias de educación ambiental y establecer alianzas con entidades públicas, privadas, organizaciones sociales y actores de cooperación.</p>
        </div>
    </div>
</section>

<!-- Nuestro propósito -->
<?php
// Resalta las ideas clave del propósito (el texto es el oficial, solo se marca)
$propositoHtml = e(PROPOSITO_TEXTO);
foreach (['sostenibilidad ambiental', 'transformación positiva de los territorios'] as $clave) {
    $propositoHtml = str_replace($clave, '<mark>' . $clave . '</mark>', $propositoHtml);
}
?>
<section class="seccion seccion--suave proposito">
    <?= espiral('proposito__espiral proposito__espiral--izq') ?>
    <?= espiral('proposito__espiral proposito__espiral--der') ?>
    <div class="contenedor proposito__caja">
        <p class="antetitulo">Nuestro propósito</p>
        <p class="proposito__texto"><?= $propositoHtml ?></p>
        <ul class="proposito__pilares" aria-label="Lo que articula nuestro propósito">
            <li><?= icono_tema('arboles') ?>Conservación de la naturaleza</li>
            <li><?= icono_tema('idea') ?>Conocimiento</li>
            <li><?= icono_tema('grupo') ?>Participación comunitaria</li>
            <li><?= icono_tema('manos') ?>Desarrollo social y cultural</li>
        </ul>
    </div>
</section>

<!-- Líneas estratégicas de trabajo: banda oscura con lista numerada -->
<section class="seccion seccion--oscura">
    <?= espiral('espiral--decor') ?>
    <div class="contenedor lineas">
        <?php encabezado('Líneas estratégicas', 'Siete líneas para transformar el territorio', 'Los enfoques desde los que formulamos y ejecutamos cada iniciativa.'); ?>
        <ol class="lineas__lista">
            <?php foreach (LINEAS as $i => $l): ?>
                <li class="linea">
                    <span class="linea__num"><?= sprintf('%02d', $i + 1) ?></span>
                    <div class="linea__texto">
                        <h3><?= e($l['titulo']) ?></h3>
                        <p><?= e($l['texto']) ?></p>
                    </div>
                    <span class="linea__icono" aria-hidden="true"><?= icono_tema($l['icono']) ?></span>
                </li>
            <?php endforeach; ?>
        </ol>
    </div>
</section>

<!-- Principios (Figma 4:297, antes "valores") -->
<section class="seccion">
    <div class="contenedor principios">
        <div class="principios__foto">
            <?= foto('fotos/monitoreo-libreta.jpg', 'Integrantes de la fundación registrando datos en campo') ?>
            <?= espiral() ?>
        </div>
        <div class="pila">
            <?php encabezado('Nuestros principios', 'Conservar, educar y compartir el territorio', 'Lo que guía cada recorrido, cada taller y cada jornada en el territorio.'); ?>
            <ul class="principios__lista">
                <?php foreach (VALORES_GRUPO as $v): ?>
                    <li class="principio">
                        <span class="principio__icono" aria-hidden="true"><?= icono_tema($v['icono']) ?></span>
                        <div>
                            <h3><?= e($v['titulo']) ?></h3>
                            <p><?= e($v['texto']) ?></p>
                        </div>
                    </li>
                <?php endforeach; ?>
            </ul>
        </div>
    </div>
</section>

<!-- Miembros y voluntariado -->
<section class="seccion" id="voluntariado">
    <div class="contenedor pila">
        <?php encabezado('Quiénes hacen parte', 'Una fundación que crece con su gente', 'La fundación está conformada por sus miembros y la acompaña una red de voluntarios que cuidan el territorio.'); ?>
        <div class="rejilla rejilla--3 deslizador" data-deslizador>
            <?php foreach (MIEMBROS as $v) { tarjeta_valor($v); } ?>
        </div>
        <div class="acciones">
            <?= boton('Únete al voluntariado','contacto?tema=Voluntariado#formulario', 'primario') ?>
            <?= boton('Escríbenos por WhatsApp', whatsapp('Hola, quiero unirme al voluntariado de la Fundación SAN.'), 'contorno') ?>
        </div>
    </div>
</section>

<!-- Integrantes (Figma 4:317): retrato pequeño + nombre, profesión y rol -->
<section class="seccion seccion--suave">
    <div class="contenedor pila">
        <?php encabezado('Integrantes', 'Las personas detrás de la fundación', 'Profesionales y líderes que hacen posible cada proyecto, recorrido y jornada en el territorio.'); ?>
        <div class="rejilla rejilla--equipo">
            <?php foreach (EQUIPO as $p): ?>
                <article class="integrante">
                    <?php if ($p['foto']): ?>
                        <?= foto($p['foto'], $p['nombre'], 'integrante__foto') ?>
                    <?php else: ?>
                        <div class="foto foto--vacia integrante__foto" aria-hidden="true"><span><?= e(iniciales($p['nombre'])) ?></span></div>
                    <?php endif; ?>
                    <div class="integrante__texto">
                        <h3><?= e($p['nombre']) ?></h3>
                        <p><?= e($p['profesion']) ?></p>
                    </div>
                    <span class="integrante__rol"><?= e($p['rol']) ?></span>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Aliados y colaboradores -->
<section class="seccion">
    <div class="contenedor pila">
        <?php encabezado('Aliados y colaboradores', 'Quienes caminan con nosotros', 'Entidades, organizaciones y personas que se suman a nuestro trabajo por el territorio.'); ?>
        <?php /* Carrusel automático: 4 logos a la vista (2 en celular); se pausa al pasar el mouse */ ?>
        <div class="carrusel" data-carrusel>
            <button class="carrusel__flecha carrusel__flecha--ant" type="button" data-carrusel-ant aria-label="Aliado anterior"><?= icono('flecha', 20) ?></button>
            <div class="aliados">
                <ul class="aliados__pista">
                    <?php foreach (ALIADOS as $a): ?>
                        <li><img src="<?= e(img('aliados/' . $a['logo'])) ?>" alt="<?= e($a['nombre']) ?>" title="<?= e($a['nombre']) ?>"></li>
                    <?php endforeach; ?>
                </ul>
            </div>
            <button class="carrusel__flecha carrusel__flecha--sig" type="button" data-carrusel-sig aria-label="Aliado siguiente"><?= icono('flecha', 20) ?></button>
        </div>
    </div>
</section>

<!-- Labor ambiental (Figma 4:363) -->
<section class="seccion seccion--oscura">
    <?= espiral('espiral--decor') ?>
    <div class="contenedor pila">
        <?php encabezado('Labor ambiental', 'Lo que hacemos por la naturaleza', 'Acciones de conservación que realizamos junto a la comunidad y nuestros aliados.'); ?>
        <div class="rejilla rejilla--3 deslizador" data-deslizador>
            <?php foreach (LABOR as $l): ?>
                <article class="labor labor--<?= e($l['color']) ?>">
                    <?= foto($l['img'], $l['titulo']) ?>
                    <div class="labor__texto">
                        <h3><?= e($l['titulo']) ?></h3>
                        <p><?= e($l['texto']) ?></p>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
