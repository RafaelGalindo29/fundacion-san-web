<?php
declare(strict_types=1);
$pagina = 'inicio';
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/data.php';

// SEO de la página principal
$titulo = 'Ecoturismo y educación ambiental en Risaralda';
$descripcion = 'FUNSAN, organización sin ánimo de lucro: conservación, investigación, educación ambiental y turismo de naturaleza en Risaralda y el Alto del Nudo.';

// Datos estructurados: le explican a Google y a los asistentes de IA quiénes somos y qué ofrecemos
$org = url_abs() . '#organizacion';
$esquema = [
    '@context' => 'https://schema.org',
    '@graph' => [
        [
            '@type' => 'NGO',
            '@id' => $org,
            'name' => SITIO['nombre'],
            'alternateName' => ['FUNSAN', SITIO['nombre_corto']],
            'nonprofitStatus' => 'Nonprofit',
            'url' => url_abs(),
            'logo' => url_abs('assets/img/logo/logo-fundacion-san.png'),
            'image' => url_abs('assets/img/og/og-inicio.jpg'),
            'description' => 'Organización sin ánimo de lucro que promueve la sostenibilidad ambiental a través de iniciativas de conservación, investigación, educación, cultura y desarrollo territorial.',
            'taxID' => SITIO['nit'],
            'email' => SITIO['correo'],
            'telephone' => ['+57 ' . SITIO['telefono'], '+57 ' . SITIO['telefono2']],
            'address' => [
                '@type' => 'PostalAddress',
                'streetAddress' => 'Corregimiento Alto del Nudo',
                'addressLocality' => 'Dosquebradas',
                'addressRegion' => 'Risaralda',
                'addressCountry' => 'CO',
            ],
            'areaServed' => ['Dosquebradas', 'Pereira', 'Risaralda', 'Eje Cafetero'],
            'knowsAbout' => ['Conservación ambiental', 'Educación ambiental', 'Turismo de naturaleza', 'Monitoreo de fauna y flora', 'Calidad del agua', 'Consultoría ambiental', 'Formulación de proyectos', 'Avistamiento de aves', 'Cambio climático'],
            'member' => array_map(fn($p) => ['@type' => 'Person', 'name' => $p['nombre'], 'jobTitle' => $p['rol']], EQUIPO),            'sameAs' => array_values(array_filter([
                SITIO['instagram'] ? 'https://www.instagram.com/' . SITIO['instagram'] . '/' : '',
                SITIO['facebook'],
            ])),
        ],
        [
            '@type' => 'WebSite',
            '@id' => url_abs() . '#sitio',
            'url' => url_abs(),
            'name' => SITIO['firma'],
            'inLanguage' => 'es-CO',
            'publisher' => ['@id' => $org],
        ],
        [
            '@type' => 'WebPage',
            '@id' => url_abs() . '#inicio',
            'url' => url_abs(),
            'name' => $titulo,
            'description' => $descripcion,
            'inLanguage' => 'es-CO',
            'isPartOf' => ['@id' => url_abs() . '#sitio'],
            'about' => ['@id' => $org],
            'primaryImageOfPage' => url_abs('assets/img/og/og-inicio.jpg'),
        ],
        [
            '@type' => 'TouristAttraction',
            'name' => 'Serranía Alto del Nudo',
            'description' => 'Distrito de Conservación de Suelos con bosque de niebla, quebradas y gran diversidad de aves, entre Dosquebradas, Pereira, Marsella y Santa Rosa de Cabal.',
            'address' => ['@type' => 'PostalAddress', 'addressLocality' => 'Dosquebradas', 'addressRegion' => 'Risaralda', 'addressCountry' => 'CO'],
            'touristType' => ['Ecoturismo', 'Avistamiento de aves', 'Senderismo', 'Familias', 'Colegios'],
        ],
        [
            '@type' => 'ItemList',
            'name' => 'Experiencias guiadas en la naturaleza',
            'itemListElement' => array_map(fn($x, $i) => [
                '@type' => 'ListItem',
                'position' => $i + 1,
                'item' => [
                    '@type' => 'TouristTrip',
                    'name' => $x['titulo'],
                    'description' => $x['texto'],
                    'url' => url_abs('experiencias?experiencia=' . rawurlencode($x['titulo'])),
                    'provider' => ['@id' => $org],
                ],
            ], $recorridos = array_values(array_filter(EXPERIENCIAS, fn($x) => $x['categoria'] === 'Recorridos guiados')), array_keys($recorridos)),
        ],
    ],
];

require __DIR__ . '/includes/header.php';
?>

<!-- Banner (Figma 3:46) -->
<section class="banner banner--v1 banner--inicio">
    <?= espiral('espiral--esquina') ?>
    <div class="contenedor banner__fila">
        <div class="banner__texto" data-entrada>
            <span class="chip-blanco">Fundación SAN · Organización sin ánimo de lucro</span>
            <h1>Conectamos comunidades, <em>naturaleza</em> y conocimiento para construir territorios sostenibles</h1>
            <p class="banner__parrafo">Somos la Fundación Serranía Alto del Nudo (FUNSAN), una organización sin ánimo de lucro que promueve la sostenibilidad ambiental a través de iniciativas de conservación, investigación, educación, cultura y desarrollo territorial.</p>
            <div class="acciones">
                <?= boton('Ver experiencias', 'experiencias', 'brote') ?>
                <?= boton('Escríbenos por WhatsApp', whatsapp('Hola, quiero información sobre sus experiencias.'), 'claro', false) ?>
            </div>
        </div>
        <div class="banner__cuadro">
            <div class="foto"><img src="<?= img('senderos/sendero-palo-santo.jpg') ?>" alt="Sendero Palo Santo, bosque de niebla del Alto del Nudo" fetchpriority="high"></div>
            <?= espiral() ?>
        </div>
    </div>
</section>

<!-- Propósito (Figma 3:122) -->
<section class="seccion">
    <div class="contenedor pila">
        <div class="encabezado">
            <p class="antetitulo">¿Qué hacemos?</p>
            <h2>Trabajamos por la naturaleza y las comunidades</h2>
            <p class="encabezado__texto">Trabajamos articulando conocimientos, experiencias y capacidades para impulsar procesos que generen transformaciones positivas en las comunidades y contribuyan a la construcción de un futuro sostenible y equitativo.</p>
        </div>
        <div class="rejilla rejilla--4 deslizador" data-deslizador>
            <?php foreach (VALORES_INICIO as $v) { tarjeta_valor($v); } ?>
        </div>
    </div>
</section>

<!-- Experiencias (Figma 3:147) -->
<section class="seccion seccion--suave">
    <div class="contenedor pila">
        <?php encabezado('Experiencias', 'Conoce y cuida el territorio con nosotros', 'Recorridos guiados, consultoría, monitoreo y educación ambiental.'); ?>
        <div class="fila-filtros">
            <?php filtros(FILTROS_EXPERIENCIAS, 'inicio-exp'); ?>
            <?= boton('Ver todas', 'experiencias', 'contorno boton--chip') ?>
        </div>
        <?php /* Se muestran máximo 3; al filtrar aparecen las de esa categoría (p. ej. "Monitoreo") */ ?>
        <div class="rejilla rejilla--3 deslizador" data-filtrable="inicio-exp" data-limite="3" data-deslizador>
            <?php foreach (EXPERIENCIAS as $i => $x) {
                tarjeta_experiencia($x, 'experiencias?experiencia=' . rawurlencode($x['titulo']) . '#formulario', $i > 2);
            } ?>
        </div>
    </div>
</section>

<!-- Talleres y Festival (Figma 3:222) -->
<section class="seccion seccion--suave">
    <div class="contenedor rejilla rejilla--2">
        <article class="promo promo--bosque">
            <?= foto('acciones/talleres.jpg', 'Taller con estudiantes') ?>
            <div class="promo__texto">
                <p class="antetitulo">Talleres ambientales</p>
                <h3>Aprender al aire libre, a la medida de tu grupo</h3>
                <p>Para colegios, empresas y grupos. Cuéntanos tus objetivos y lo diseñamos juntos.</p>
                <?= boton('Solicitar cotización', 'talleres#formulario', 'brote') ?>
            </div>
        </article>
        <article class="promo promo--hoja">
            <?= foto('biodiversidad/saltarin-monudo.jpg', 'Saltarín moñudo, ave emblemática de Dosquebradas') ?>
            <div class="promo__texto">
                <p class="antetitulo">Festival de aves · <?= e(FESTIVAL_FECHA) ?></p>
                <h3>Celebra la diversidad de aves de nuestra región</h3>
                <p>Avistamientos guiados, charlas y fotografía para toda la familia.</p>
                <?= boton('Quiero participar', 'festival-de-aves#formulario', 'primario') ?>
            </div>
        </article>
    </div>
</section>

<!-- Quiénes somos (Figma 3:255) -->
<section class="seccion">
    <div class="contenedor dos-col dos-col--invertida">
        <div class="collage">
            <?= foto('fotos/equipo-bosque.jpg', 'Integrantes de la fundación', 'c-1') ?>
            <?= foto('fotos/sendero-bosque.jpg', 'Guía en el sendero', 'c-2') ?>
        </div>
        <div class="texto-col">
            <p class="antetitulo">Quiénes somos</p>
            <h2>Cuidar el territorio también es una forma de conocerlo.</h2>
            <p>La Fundación Serranía Alto del Nudo (FUNSAN) es una organización sin ánimo de lucro, de carácter independiente y autónomo, comprometida con la promoción de la sostenibilidad ambiental y el desarrollo integral de los territorios.</p>
            <div><?= boton('Conoce la fundación', 'quienes-somos') ?></div>
        </div>
    </div>
</section>

<!-- Galería (Figma 3:279) -->
<section class="seccion seccion--oscura">
    <div class="contenedor pila">
        <?php encabezado('Galería', 'Así se vive la naturaleza con nosotros', 'Paisajes, aves, recorridos y momentos de la fundación.'); ?>
        <div class="mosaico">
            <div class="foto m-grande"><img src="<?= img('fotos/serrania-panoramica.jpg') ?>" alt="Paisaje de la serranía" loading="lazy"><span class="etiqueta-blanca etiqueta-blanca--izq">Paisajes</span></div>
            <div class="mosaico__col">
                <div class="foto m-290"><img src="<?= img('aves/colibri.jpg') ?>" alt="Ave en su hábitat" loading="lazy"><span class="etiqueta-blanca etiqueta-blanca--izq">Aves</span></div>
                <div class="foto m-290"><img src="<?= img('fotos/grupo-casa.jpg') ?>" alt="Recorrido guiado" loading="lazy"><span class="etiqueta-blanca etiqueta-blanca--izq">Recorridos</span></div>
            </div>
            <div class="mosaico__col">
                <div class="foto m-380"><img src="<?= img('acciones/salida-campo.jpg') ?>" alt="Taller con estudiantes" loading="lazy"><span class="etiqueta-blanca etiqueta-blanca--izq">Talleres</span></div>
                <a class="ver-galeria" href="galeria">
                    <span class="ver-galeria__flecha" aria-hidden="true"><?= icono('flecha', 20) ?></span>
                    <strong>Ver toda la galería</strong>
                    <span>Recorridos, paisajes, aves y talleres</span>
                </a>
            </div>
        </div>
    </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
