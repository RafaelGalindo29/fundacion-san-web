<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/formulario.php';
$form = procesar_formulario('festival');

$pagina = 'festival';
$titulo = 'Festival de aves';
$descripcion = 'Festival de aves de la Fundación SAN: avistamientos guiados, charlas, fotografía y actividades para niños y niñas.';
require __DIR__ . '/includes/header.php';

banner_interno(
    'Festival de aves',
    'Festival de <em>aves</em>',
    'Un encuentro para observar, fotografiar y celebrar la diversidad de aves de nuestra región.',
    'aves/colibri.jpg',
    '60% 50%',
    '<div class="datos-chips"><span>' . e(FESTIVAL_FECHA) . '</span><span>Alto del Nudo</span><span>Entrada: ' . e(FESTIVAL_ENTRADA) . '</span></div>'
    . '<div class="acciones">' . boton('Quiero participar', '#formulario', 'brote') . boton('Ver actividades', '#actividades', 'claro', false) . '</div>'
);
?>

<!-- Sobre el festival (Figma 5:817) -->
<section class="seccion">
    <div class="contenedor dos-col dos-col--invertida">
        <?= foto('acciones/observacion-aves.jpg', 'Asistentes observando aves') ?>
        <div class="texto-col">
            <p class="antetitulo">Sobre el festival</p>
            <h2>Una fiesta para la naturaleza y la comunidad</h2>
            <p>El festival reúne a visitantes, comunidad, fotógrafos y amantes de la naturaleza alrededor de las aves de nuestra región. Es un espacio para aprender, compartir y reconocer la importancia de conservar su hábitat.</p>
        </div>
    </div>
</section>

<!-- Actividades (Figma 5:829) -->
<section class="seccion seccion--suave" id="actividades">
    <div class="contenedor pila">
        <?php encabezado('Actividades', 'Lo que podrás vivir en el festival', 'Una jornada para observar, aprender y compartir alrededor de las aves. Prueba un poco de cada actividad aquí mismo.'); ?>
        <?php
        [$avist, $charla, $foto, $ninos] = ACTIVIDADES_FESTIVAL;
        // Fotos que rotan en el visor de la cámara (una por disparo)
        $fotosCamara = [
            ['src' => img('biodiversidad/reinita-gorginaranja.jpg'), 'alt' => 'Reinita gorginaranja'],
            ['src' => img('aves/colibri.jpg'), 'alt' => 'Colibrí'],
            ['src' => img('biodiversidad/gorrion-copeton.jpg'), 'alt' => 'Gorrión copetón'],
            ['src' => img('aves/ave-amarilla.jpg'), 'alt' => 'Ave de pecho amarillo'],
            ['src' => img('aves/tangara-hojas.jpg'), 'alt' => 'Ave entre las hojas'],
        ];
        // Adivinanzas "¿Quién soy?" (datos del portafolio del DCS Alto del Nudo)
        $adivinanzas = [
            ['pista' => 'Mido unos 11 cm, tengo un copete amarillo y soy el ave emblema de Dosquebradas.', 'nombre' => '¡El saltarín moñudo!', 'cientifico' => 'Masius chrysopterus', 'img' => img('biodiversidad/saltarin-monudo.jpg')],
            ['pista' => 'Soy un pequeño felino nocturno con manchas oscuras. Casi nadie me ve y estoy en peligro.', 'nombre' => '¡El tigrillo andino!', 'cientifico' => 'Leopardus pardinoides', 'img' => img('biodiversidad/tigrillo.jpg')],
            ['pista' => 'Tengo la garganta naranja y viajo miles de kilómetros desde Norteamérica para visitar la serranía.', 'nombre' => '¡La reinita gorginaranja!', 'cientifico' => 'Setophaga fusca', 'img' => img('biodiversidad/reinita-gorginaranja.jpg')],
            ['pista' => 'Soy un árbol que puede medir 30 metros y me llaman igual que un utensilio de cocina.', 'nombre' => '¡El molinillo!', 'cientifico' => 'Magnolia hernandezii', 'img' => img('biodiversidad/molinillo.jpg')],
            ['pista' => 'Bato mis alas tan rápido que zumbo, y soy capaz de volar hacia atrás.', 'nombre' => '¡El colibrí!', 'cientifico' => 'Familia Trochilidae', 'img' => img('aves/colibri.jpg')],
        ];
        $json = fn(array $d) => e(json_encode($d, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES));
        ?>
        <div class="actividades">

            <!-- 1. Avistamiento: una lupa de binoculares revela el ave escondida -->
            <article class="actividad">
                <div class="actividad__demo lupa" data-lupa>
                    <img class="lupa__base" src="<?= img('aves/barranquero.jpg') ?>" alt="" loading="lazy">
                    <img class="lupa__clara" src="<?= img('aves/barranquero.jpg') ?>" alt="Barranquero escondido en el bosque" loading="lazy">
                    <span class="actividad__pista"><?= icono_tema('binoculares') ?> Mueve el cursor o el dedo para buscar el ave</span>
                </div>
                <div class="actividad__texto">
                    <h3><?= e($avist['titulo']) ?></h3>
                    <p><?= e($avist['texto']) ?></p>
                </div>
            </article>

            <!-- 2. Charlas: mini conversación con preguntas reales -->
            <article class="actividad">
                <div class="actividad__demo charla" data-charla aria-live="polite">
                    <div class="charla__burbuja charla__burbuja--pregunta" data-pregunta></div>
                    <div class="charla__burbuja charla__burbuja--respuesta" data-respuesta></div>
                    <button type="button" class="charla__otra" data-otra>Otra pregunta <?= icono('flecha', 16) ?></button>
                </div>
                <div class="actividad__texto">
                    <h3><?= e($charla['titulo']) ?></h3>
                    <p><?= e($charla['texto']) ?></p>
                </div>
            </article>

            <!-- 3. Fotografía: visor de cámara con obturador -->
            <article class="actividad">
                <div class="actividad__demo visor-cam" data-camara data-fotos="<?= $json($fotosCamara) ?>">
                    <img src="<?= e($fotosCamara[0]['src']) ?>" alt="<?= e($fotosCamara[0]['alt']) ?>" loading="lazy" data-foto>
                    <span class="visor-cam__esquinas" aria-hidden="true"></span>
                    <span class="visor-cam__contador" data-contador>Listo para disparar</span>
                    <button type="button" class="visor-cam__obturador" data-obturador aria-label="Tomar foto"></button>
                    <span class="visor-cam__flash" aria-hidden="true"></span>
                </div>
                <div class="actividad__texto">
                    <h3><?= e($foto['titulo']) ?></h3>
                    <p><?= e($foto['texto']) ?></p>
                </div>
            </article>

            <!-- 4. Para niños: tarjeta "¿Quién soy?" que se voltea -->
            <article class="actividad">
                <?php $a = $adivinanzas[0]; ?>
                <button type="button" class="actividad__demo volteo" data-volteo data-adivinanzas="<?= $json($adivinanzas) ?>" aria-pressed="false" aria-label="Voltear la tarjeta para ver la respuesta">
                    <span class="volteo__cara volteo__frente">
                        <span class="volteo__contador" data-v-contador>1 / <?= count($adivinanzas) ?></span>
                        <span class="volteo__titulo">¿Quién soy?</span>
                        <span class="volteo__pista" data-v-pista><?= e($a['pista']) ?></span>
                        <span class="volteo__accion">Toca para descubrirlo</span>
                    </span>
                    <span class="volteo__cara volteo__reverso">
                        <img src="<?= e($a['img']) ?>" alt="" loading="lazy" data-v-img>
                        <span class="volteo__nombre"><span data-v-nombre><?= e($a['nombre']) ?></span> <em data-v-cientifico><?= e($a['cientifico']) ?></em></span>
                        <span class="volteo__siguiente">Toca para otra adivinanza</span>
                    </span>
                </button>
                <div class="actividad__texto">
                    <h3><?= e($ninos['titulo']) ?></h3>
                    <p><?= e($ninos['texto']) ?></p>
                </div>
            </article>
        </div>
    </div>
</section>

<!-- Novedades: línea de tiempo de las ediciones del festival -->
<section class="seccion seccion--suave">
    <div class="contenedor pila">
        <?php encabezado('Nuestra historia', 'El festival, edición tras edición', 'Así ha crecido nuestro Festival de Aves. Toca un afiche para verlo completo.'); ?>
        <ol class="linea-tiempo" data-linea-tiempo>
            <?php foreach (EDICIONES_FESTIVAL as $ed): ?>
                <li class="hito">
                    <span class="hito__anio"><?= e($ed['anio']) ?></span>
                    <span class="hito__punto" aria-hidden="true"></span>
                    <button type="button" class="hito__afiche" data-ampliar="<?= e(img($ed['img'])) ?>" data-titulo="<?= e($ed['titulo'] . ' · ' . $ed['fecha'] . ' de ' . $ed['anio']) ?>">
                        <img src="<?= e(img($ed['img'])) ?>" alt="Afiche del <?= e($ed['titulo']) ?>" loading="lazy">
                    </button>
                    <h3><?= e($ed['titulo']) ?></h3>
                    <p class="hito__lema"><?= e($ed['lema']) ?></p>
                    <p class="hito__fecha"><?= e($ed['fecha']) ?></p>
                </li>
            <?php endforeach; ?>
            <li class="hito hito--proximo">
                <span class="hito__anio">2026</span>
                <span class="hito__punto" aria-hidden="true"></span>
                <a class="hito__afiche hito__afiche--proximo" href="#formulario">
                    <span class="hito__proximo-ave" aria-hidden="true"><?= icono_tema('ave') ?></span>
                    <strong>¡Te esperamos este sábado!</strong>
                    <span><?= e(FESTIVAL_FECHA) ?></span>
                    <span class="boton boton--primario boton--chip">Inscríbete <?= icono('flecha', 16) ?></span>
                </a>
                <h3>6.º Festival de Aves</h3>
                <p class="hito__lema">Sé parte del festival</p>
                <p class="hito__fecha"><?= e(FESTIVAL_FECHA) ?></p>
            </li>
        </ol>
    </div>
</section>

<!-- Momentos (Figma 5:895) -->
<section class="seccion seccion--oscura">
    <?= espiral('espiral--decor') ?>
    <div class="contenedor pila">
        <?php encabezado('Material fotográfico', 'Momentos del festival', 'Algunas imágenes de las jornadas con la comunidad.'); ?>
        <div class="rejilla rejilla--4 momentos deslizador" data-deslizador>
            <?php foreach (MOMENTOS_FESTIVAL as $m) { echo foto($m['img'], $m['alt'], '', true); } ?>
        </div>
    </div>
</section>

<!-- Inscripción (Figma 5:931) -->
<section class="seccion">
    <div class="contenedor solicitud">
        <div class="solicitud__texto">
            <?php encabezado('Participa', '¿Quieres ser parte del festival?', 'Déjanos tus datos y te enviaremos información sobre inscripciones, agenda y actividades.', 'encabezado--izq'); ?>
            <?php nota('Enviar el formulario no confirma tu inscripción. La fundación te contactará con las condiciones de participación.'); ?>
        </div>
        <?php render_formulario('festival', $form); ?>
    </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
