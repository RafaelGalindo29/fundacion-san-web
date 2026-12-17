<?php
/**
 * Contenidos del sitio. Estructura y textos base: Figma "Sitio web v2".
 * Datos reales: presentación de la fundación (12 nov 2026) y portafolio del DCS Alto del Nudo.
 */

declare(strict_types=1);

// Inicio · "¿Qué hacemos?" (documento "Texto para página web", nov. 2026)
const VALORES_INICIO = [
    ['titulo' => 'Conservación ambiental', 'texto' => 'Protección, recuperación y monitoreo de los ecosistemas y la biodiversidad.', 'icono' => 'arboles'],
    ['titulo' => 'Educación ambiental', 'texto' => 'Formación, sensibilización y apropiación social del conocimiento ambiental.', 'icono' => 'colegio'],
    ['titulo' => 'Turismo de naturaleza', 'texto' => 'Interpretación del patrimonio natural y cultural mediante experiencias de aprendizaje.', 'icono' => 'binoculares'],
    ['titulo' => 'Investigación y proyectos', 'texto' => 'Formulación, gestión y ejecución de iniciativas ambientales, sociales y culturales.', 'icono' => 'idea'],
];

// Experiencias: las del documento "Texto para página web" (sección B), en su mismo orden.
// Longitudes de los senderos: portafolio del DCS. Las descripciones cortas son de apoyo; ajustar si la fundación envía las suyas.
const FILTROS_EXPERIENCIAS = ['Todas', 'Recorridos guiados', 'Consultoría y proyectos', 'Monitoreo', 'Educación ambiental'];

const EXPERIENCIAS = [
    // 1. Recorridos guiados
    [
        'titulo' => 'Sendero Palo Santo',
        'categoria' => 'Recorridos guiados',
        'etiqueta' => 'Recorrido guiado',
        'meta' => 'Recorrido guiado · 5 km · Nivel medio',
        'texto' => 'Bosque de niebla con helechos arborescentes y árboles de Molinillo, especie amenazada.',
        'img' => 'senderos/sendero-palo-santo.jpg',
    ],
    [
        'titulo' => 'Sendero Mirador',
        'categoria' => 'Recorridos guiados',
        'etiqueta' => 'Recorrido guiado',
        'meta' => 'Recorrido guiado · 1,5 km · Nivel medio',
        'texto' => 'Sube a uno de los puntos panorámicos de la serranía, con vista a Dosquebradas y Pereira.',
        'img' => 'fotos/mirador-grupo.jpg',
    ],
    [
        'titulo' => 'Sendero La Nona',
        'categoria' => 'Recorridos guiados',
        'etiqueta' => 'Recorrido guiado',
        'meta' => 'Recorrido guiado',
        'texto' => 'Recorrido guiado por el Sendero La Nona, con interpretación del bosque y su biodiversidad.',
        'img' => 'senderos/puente-madera.jpg',
    ],
    [
        'titulo' => 'Miradores turísticos',
        'categoria' => 'Recorridos guiados',
        'etiqueta' => 'Recorrido guiado',
        'meta' => 'Recorrido guiado',
        'texto' => 'Visita guiada a los miradores de la serranía para contemplar el paisaje de nuestra región.',
        'img' => 'fotos/serrania-panoramica.jpg',
    ],
    // 2-3. Consultoría y proyectos
    [
        'titulo' => 'Consultoría ambiental',
        'categoria' => 'Consultoría y proyectos',
        'etiqueta' => 'Consultoría',
        'meta' => 'Consultoría y proyectos',
        'texto' => 'Asesoría y acompañamiento técnico a comunidades, instituciones y empresas en temas ambientales.',
        'img' => 'fotos/equipo-mapa.jpg',
    ],
    [
        'titulo' => 'Formulación y ejecución de proyectos ambientales y culturales',
        'categoria' => 'Consultoría y proyectos',
        'etiqueta' => 'Proyectos',
        'meta' => 'Consultoría y proyectos',
        'texto' => 'Diseño, gestión, administración y ejecución de iniciativas ambientales, sociales y culturales.',
        'img' => 'acciones/convenio-encuentro.jpg',
    ],
    // 4-5. Monitoreo
    [
        'titulo' => 'Monitoreo de fauna y flora',
        'categoria' => 'Monitoreo',
        'etiqueta' => 'Monitoreo',
        'meta' => 'Monitoreo',
        'texto' => 'Registro de especies para generar conocimiento sobre la biodiversidad y los ecosistemas.',
        'img' => 'fotos/monitoreo-planillas.jpg',
    ],
    [
        'titulo' => 'Monitoreo del índice de calidad del agua y caudal',
        'categoria' => 'Monitoreo',
        'etiqueta' => 'Monitoreo',
        'meta' => 'Monitoreo',
        'texto' => 'Medición de la calidad del agua y el caudal de las fuentes hídricas del territorio.',
        'img' => 'acciones/microcuenca-la-fria.jpg',
    ],
    // 6-8. Educación ambiental
    [
        'titulo' => 'Curso de ecosistemas',
        'categoria' => 'Educación ambiental',
        'etiqueta' => 'Educación',
        'meta' => 'Educación ambiental · Dosquebradas, Santa Rosa de Cabal, Marsella y La Virginia',
        'texto' => 'Formación sobre los ecosistemas de Dosquebradas, Santa Rosa de Cabal, Marsella y La Virginia.',
        'img' => 'fotos/lupa-insecto.jpg',
    ],
    [
        'titulo' => 'Talleres de educación ambiental con instituciones educativas',
        'categoria' => 'Educación ambiental',
        'etiqueta' => 'Educación',
        'meta' => 'Educación ambiental · Colegios',
        'texto' => 'Formación y sensibilización ambiental con estudiantes y docentes de instituciones educativas.',
        'img' => 'fotos/ninos-mascaras.jpg',
    ],
    [
        'titulo' => 'Charlas para empresas',
        'categoria' => 'Educación ambiental',
        'etiqueta' => 'Educación',
        'meta' => 'Educación ambiental · Empresas',
        'texto' => 'Charlas orientadas a empresas sobre educación ambiental y sistemas de gestión.',
        'img' => 'acciones/talleres.jpg',
    ],
    // 9. Proyectos estratégicos
    [
        'titulo' => 'Proyectos estratégicos (BAMBUSAL)',
        'categoria' => 'Consultoría y proyectos',
        'etiqueta' => 'Proyectos',
        'meta' => 'Proyecto estratégico',
        'texto' => 'BAMBUSAL, uno de los proyectos estratégicos que impulsa la fundación.',
        'img' => 'acciones/siembra.jpg',
    ],
];

// Quiénes somos · propósito (documento "Texto para página web"). Reemplaza el objetivo y la
// misión/visión que eran propuesta.
const PROPOSITO_TEXTO = 'Promover la sostenibilidad ambiental mediante iniciativas integrales que articulen la conservación de la naturaleza, el conocimiento, la participación comunitaria y el desarrollo social y cultural, contribuyendo a la transformación positiva de los territorios.';

// Quiénes somos · líneas estratégicas de trabajo (documento "Texto para página web")
const LINEAS = [
    ['titulo' => 'Gestión y conservación ambiental', 'texto' => 'Conservación, restauración y recuperación de los recursos naturales.', 'icono' => 'arboles'],
    ['titulo' => 'Investigación y monitoreo', 'texto' => 'Generación de conocimiento sobre biodiversidad y ecosistemas.', 'icono' => 'binoculares'],
    ['titulo' => 'Educación y cultura ambiental', 'texto' => 'Formación, sensibilización y apropiación del conocimiento.', 'icono' => 'colegio'],
    ['titulo' => 'Desarrollo territorial y comunitario', 'texto' => 'Participación social, fortalecimiento comunitario e inclusión.', 'icono' => 'grupo'],
    ['titulo' => 'Gestión y formulación de proyectos', 'texto' => 'Diseño, gestión, administración y ejecución de iniciativas.', 'icono' => 'idea'],
    ['titulo' => 'Turismo de naturaleza', 'texto' => 'Interpretación del patrimonio natural y cultural.', 'icono' => 'montana'],
    ['titulo' => 'Cambio climático y sostenibilidad', 'texto' => 'Adaptación, mitigación y soluciones basadas en la naturaleza.', 'icono' => 'brote'],
];

// Quiénes somos · principios (antes "valores", Figma 4:301)
const VALORES_GRUPO = [
    ['titulo' => 'Sostenibilidad', 'texto' => 'Cuidamos los ecosistemas para que las próximas generaciones también los disfruten.', 'icono' => 'brote'],
    ['titulo' => 'Participación comunitaria', 'texto' => 'Las decisiones sobre el territorio se construyen con quienes lo habitan y lo protegen.', 'icono' => 'grupo'],
    ['titulo' => 'Educación para la conservación', 'texto' => 'Compartimos lo que sabemos del bosque, el agua y las aves para que más personas los cuiden.', 'icono' => 'colegio'],
    ['titulo' => 'Innovación', 'texto' => 'Buscamos nuevas formas de enseñar y vivir la naturaleza, cercanas a niñas, niños, jóvenes y adultos.', 'icono' => 'idea'],
    ['titulo' => 'Trabajo colaborativo', 'texto' => 'Sumamos esfuerzos con instituciones, empresas y aliados que comparten nuestro propósito.', 'icono' => 'manos'],
    ['titulo' => 'Transparencia', 'texto' => 'Trabajamos de forma abierta con la comunidad, los visitantes y las organizaciones aliadas.', 'icono' => 'charla'],
];

// Quiénes somos · quiénes hacen parte de la fundación.
// Pendiente: confirmar con los estatutos las categorías de miembros y sus definiciones exactas.
const MIEMBROS = [
    ['titulo' => 'Miembros fundadores', 'texto' => 'Quienes dieron origen a la fundación y firmaron su acta de constitución: Camila Correa y Angélica Becerra.', 'icono' => 'arboles'],
    ['titulo' => 'Miembros adherentes', 'texto' => 'Personas que se vinculan después de la constitución, comparten el objetivo de la fundación y apoyan sus programas.', 'icono' => 'grupo'],
    ['titulo' => 'Voluntariado', 'texto' => 'Colaboradores, familias y aliados que donan su tiempo en siembras, monitoreos, festivales y jornadas educativas.', 'icono' => 'manos'],
];

// Quiénes somos · integrantes (documento "Texto para página web"). Primero la junta, luego asociados.
// 'foto' => ruta dentro de assets/img cuando lleguen los retratos (cuadrados); mientras, se ven las iniciales.
const EQUIPO = [
    ['nombre' => 'Andrea Sierra Restrepo', 'profesion' => 'Ingeniera electrónica', 'rol' => 'Representante legal', 'foto' => null],
    ['nombre' => 'Angélica María Becerra Méndez', 'profesion' => 'Administradora ambiental', 'rol' => 'Representante legal suplente', 'foto' => null],
    ['nombre' => 'Jeimi Tatiana Arias Varela', 'profesion' => 'Técnica en contabilidad y administración', 'rol' => 'Tesorera', 'foto' => null],
    ['nombre' => 'Laura Daniela Galindo Becerra', 'profesion' => 'Estudiante de comunicación e informática', 'rol' => 'Secretaria', 'foto' => null],
    ['nombre' => 'Harizon Spty Aguirre Florez', 'profesion' => 'Ingeniero industrial', 'rol' => 'Vocal', 'foto' => null],
    ['nombre' => 'Johnatan Suárez Rodríguez', 'profesion' => 'Administrador del turismo sostenible · Esp. en gerencia de proyectos', 'rol' => 'Asociado', 'foto' => null],
    ['nombre' => 'Octavio Antonio Cataño Salazar', 'profesion' => 'Estudiante de ingeniería agronómica', 'rol' => 'Asociado', 'foto' => null],
    ['nombre' => 'Wilson Muñoz Montoya', 'profesion' => 'Administrador ambiental', 'rol' => 'Asociado', 'foto' => null],
    ['nombre' => 'Marlon Alexander Patiño Hernández', 'profesion' => 'Administrador ambiental · Magíster en ecología humana', 'rol' => 'Asociado', 'foto' => null],
    ['nombre' => 'Lizette Daniela Gómez Rico', 'profesion' => 'Administradora del turismo sostenible y guía profesional', 'rol' => 'Asociada', 'foto' => null],
    ['nombre' => 'Nathaly Lopez Garcia', 'profesion' => 'Estudiante de derecho', 'rol' => 'Asociada', 'foto' => null],
    ['nombre' => 'Edwin Alejandro Hurtado', 'profesion' => 'Biólogo · Magíster en ciencias ambientales', 'rol' => 'Asociado', 'foto' => null],
];

// Quiénes somos · aliados y colaboradores. Logos en assets/img/aliados (WebP, generados desde recursos/LOGOS ALIADOS).
const ALIADOS = [
    ['nombre' => 'CARDER', 'logo' => '01-carder.webp'],
    ['nombre' => 'FECOMAR', 'logo' => '02-fecomar.webp'],
    ['nombre' => 'Alcaldía de Dosquebradas', 'logo' => '03-alcaldia-dosquebradas.webp'],
    ['nombre' => 'Universidad Tecnológica de Pereira (UTP)', 'logo' => '04-utp.webp'],
    ['nombre' => 'Jardín Botánico UTP', 'logo' => '05-jardin-botanico-utp.webp'],
    ['nombre' => 'DELSA', 'logo' => '06-delsa.webp'],
    ['nombre' => 'Efigas', 'logo' => '07-efigas.webp'],
    ['nombre' => 'Audifarma', 'logo' => '08-audifarma.webp'],
    ['nombre' => 'Cámara de Comercio de Dosquebradas', 'logo' => '09-camara-comercio-dosquebradas.webp'],
    ['nombre' => 'EcoAgriculture Partners', 'logo' => '10-ecoagriculture-partners.webp'],
    ['nombre' => 'Bosque Modelo Risaralda', 'logo' => '11-bosque-modelo-risaralda.webp'],
    ['nombre' => 'Clúster Turístico del Eje Cafetero', 'logo' => '12-cluster-turistico-eje-cafetero.webp'],
    ['nombre' => 'Fundación La Ofrenda', 'logo' => '13-fundacion-la-ofrenda.webp'],
    ['nombre' => 'Fundación Águilas de los Andes (FADA)', 'logo' => '14-fada.webp'],
    ['nombre' => 'Ricardo Valencia, intérprete', 'logo' => '15-ricardo-valencia.webp'],
    ['nombre' => 'Camila Correa', 'logo' => '16-camila-correa.webp'],
    ['nombre' => 'Laura Ramos', 'logo' => '17-laura-ramos.webp'],
    ['nombre' => 'Fungi House', 'logo' => '18-fungi-house.webp'],
    ['nombre' => 'NAXXA', 'logo' => '19-naxxa.webp'],
    ['nombre' => 'Manto Verde Hospedaje', 'logo' => '20-mantoverde.webp'],
    ['nombre' => 'Dayana Agudelo', 'logo' => '21-dayana-agudelo.webp'],
    ['nombre' => 'Mariposario Bonita Farm', 'logo' => '22-bonita-farm.webp'],
    ['nombre' => 'Cattleya', 'logo' => '23-cattleya.webp'],
    ['nombre' => 'Aviario Ilustrado', 'logo' => '24-aviario-ilustrado.webp'],
];

// Quiénes somos · labor ambiental (Figma 4:367)
const LABOR = [
    ['titulo' => 'Restauración', 'texto' => 'Jornadas de siembra y recuperación de bosque junto a la comunidad.', 'img' => 'acciones/siembra.jpg', 'color' => 'blanco'],
    ['titulo' => 'Educación ambiental', 'texto' => 'Talleres y charlas para colegios, empresas y grupos.', 'img' => 'acciones/talleres.jpg', 'color' => 'hoja'],
    ['titulo' => 'Monitoreo de aves', 'texto' => 'Registro de especies para proteger la biodiversidad local.', 'img' => 'acciones/observacion-aves.jpg', 'color' => 'blanco'],
];

// Talleres (Figma 4:805, 4:826, 4:885)
const PUBLICOS_TALLER = [
    ['titulo' => 'Colegios', 'texto' => 'Salidas pedagógicas con aprendizaje práctico sobre ecosistemas y conservación.', 'icono' => 'colegio'],
    ['titulo' => 'Empresas', 'texto' => 'Trabajo en equipo, liderazgo colaborativo e innovación social en la naturaleza, más jornadas de responsabilidad ambiental.', 'icono' => 'empresa'],
    ['titulo' => 'Grupos y comunidades', 'texto' => 'Actividades para familias, fundaciones, grupos juveniles y organizaciones.', 'icono' => 'grupo'],
];

// Los tres primeros responden a lo que más piden las empresas; el resto, a los programas
// educativos de la presentación (pág. 18).
const TALLERES = [
    [
        'titulo' => 'Trabajo en equipo en la naturaleza',
        'etiqueta' => 'Empresas',
        'meta' => 'Público: empresas y grupos · Duración por definir',
        'texto' => 'Retos al aire libre en los senderos que fortalecen la comunicación, la confianza y la cooperación del equipo.',
        'img' => 'fotos/encuentro-grupal-2.jpg',
    ],
    [
        'titulo' => 'Liderazgo colaborativo',
        'etiqueta' => 'Empresas',
        'meta' => 'Público: empresas y líderes · Duración por definir',
        'texto' => 'Dinámicas en el bosque para decidir en grupo, repartir roles y liderar desde la escucha, como funciona un ecosistema.',
        'img' => 'fotos/grupo-bosque.jpg',
    ],
    [
        'titulo' => 'Innovación social',
        'etiqueta' => 'Empresas',
        'meta' => 'Público: empresas y organizaciones · Duración por definir',
        'texto' => 'Conocemos retos reales del territorio y la comunidad para idear, en equipo, soluciones sociales y ambientales.',
        'img' => 'fotos/equipo-salon.jpg',
    ],
    [
        'titulo' => 'Guardianes del bosque',
        'etiqueta' => 'Colegios',
        'meta' => 'Público: colegios · Duración por definir',
        'texto' => 'Reconocimiento de flora, fauna y servicios del bosque de niebla.',
        'img' => 'fotos/institucion-educativa.jpg',
    ],
    [
        'titulo' => 'Aves y biodiversidad',
        'etiqueta' => 'Todo público',
        'meta' => 'Público: todos · Duración por definir',
        'texto' => 'Introducción al avistamiento de aves y su importancia ecológica.',
        'img' => 'fotos/kit-observacion.jpg',
    ],
    [
        'titulo' => 'Agua y territorio',
        'etiqueta' => 'Empresas',
        'meta' => 'Público: empresas · Duración por definir',
        'texto' => 'El ciclo del agua y el cuidado de las fuentes hídricas de la serranía.',
        'img' => 'acciones/salida-campo.jpg',
    ],
    [
        'titulo' => 'Residuos y cambio climático',
        'etiqueta' => 'Colegios',
        'meta' => 'Público: colegios y comunidades · Duración por definir',
        'texto' => 'Manejo de residuos sólidos, ecosistemas estratégicos y cambio climático, con actividades prácticas.',
        'img' => 'fotos/taller-aula.jpg',
    ],
    [
        'titulo' => 'Interpretación del territorio',
        'etiqueta' => 'Todo público',
        'meta' => 'Público: todos · Duración por definir',
        'texto' => 'Recorrido guiado para reconocer la serranía, su historia y su cultura, y apropiarse del territorio.',
        'img' => 'senderos/valla-sendero.jpg',
    ],
    [
        'titulo' => 'Voluntariado ambiental',
        'etiqueta' => 'Empresas',
        'meta' => 'Público: colaboradores y familias · Duración por definir',
        'texto' => 'Jornadas de siembra y recuperación de ecosistemas que suman a los programas de responsabilidad social de tu empresa.',
        'img' => 'acciones/siembra.jpg',
    ],
];

const PASOS_TALLER = [
    ['titulo' => 'Solicita', 'texto' => 'Envía el formulario con los datos de tu grupo y el taller de interés.'],
    ['titulo' => 'Recibe tu cotización', 'texto' => 'La fundación revisa disponibilidad y te comparte condiciones y valor.'],
    ['titulo' => 'Vive la experiencia', 'texto' => 'Confirmamos la fecha y preparamos el taller para tu grupo.'],
];

// Festival de aves (Figma 5:833, 5:858)
const ACTIVIDADES_FESTIVAL = [
    ['titulo' => 'Avistamiento guiado', 'texto' => 'Salidas al amanecer con guías de la fundación para reconocer especies.', 'icono' => 'binoculares'],
    ['titulo' => 'Charlas', 'texto' => 'Conversatorios con conocedores de las aves y la conservación.', 'icono' => 'charla'],
    ['titulo' => 'Fotografía', 'texto' => 'Actividades para capturar la belleza de las aves y el paisaje.', 'icono' => 'camara'],
    ['titulo' => 'Para niños y niñas', 'texto' => 'Juegos y talleres para que las infancias se enamoren de las aves.', 'icono' => 'ninos'],
];

// Línea de tiempo del festival (fechas tomadas de los afiches; el año del 4.º y 5.º se deduce del día de la semana)
const EDICIONES_FESTIVAL = [
    ['anio' => '2022', 'titulo' => '2.º Festival de Aves', 'lema' => 'Observando aves en el DCS Alto del Nudo', 'fecha' => '3 y 4 de diciembre', 'img' => 'festival/festival-2022.jpg'],
    ['anio' => '2023', 'titulo' => '3.ª edición', 'lema' => 'Observando aves en el DCS Alto del Nudo', 'fecha' => '3 de diciembre', 'img' => 'festival/observando-aves-2023.jpg'],
    ['anio' => '2024', 'titulo' => '4.º Festival de Aves', 'lema' => 'Naturaleza en vuelo', 'fecha' => '30 de noviembre y 1 de diciembre', 'img' => 'festival/festival-4.jpg'],
    ['anio' => '2025', 'titulo' => '5.º Festival de Aves', 'lema' => 'El vuelo continúa', 'fecha' => '29 y 30 de noviembre', 'img' => 'festival/festival-5.jpg'],
];

const MOMENTOS_FESTIVAL = [
    ['img' => 'aves/colibri.jpg', 'alt' => 'Aves'],
    ['img' => 'fotos/festival-pancarta.jpg', 'alt' => 'Asistentes'],
    ['img' => 'fotos/serrania-panoramica.jpg', 'alt' => 'Paisaje'],
    ['img' => 'fotos/festival-ciudad.jpg', 'alt' => 'Actividades'],
];

// Galería (Figma 5:1083 y 5:1096)
const FILTROS_GALERIA = ['Todo', 'Recorridos', 'Paisajes', 'Aves', 'Talleres', 'Actividades'];

// Tres columnas, con las alturas del diseño (440/300/360 · 300/440/360 · 360/300/440)
const GALERIA = [
    [
        ['img' => 'fotos/serrania-panoramica.jpg', 'alt' => 'Paisaje de la serranía', 'cat' => 'Paisajes', 'alto' => 440],
        ['img' => 'aves/barranquero.jpg', 'alt' => 'Ave en su hábitat', 'cat' => 'Aves', 'alto' => 300],
        ['img' => 'fotos/sendero-bosque.jpg', 'alt' => 'Recorrido guiado', 'cat' => 'Recorridos', 'alto' => 360],
    ],
    [
        ['img' => 'senderos/sendero-kiosko.jpg', 'alt' => 'Sendero de bosque', 'cat' => 'Recorridos', 'alto' => 300],
        ['img' => 'fotos/taller-aula.jpg', 'alt' => 'Taller con estudiantes', 'cat' => 'Talleres', 'alto' => 440],
        ['img' => 'fotos/mirador-grupo.jpg', 'alt' => 'Vista desde el alto', 'cat' => 'Paisajes', 'alto' => 360],
    ],
    [
        ['img' => 'biodiversidad/glossoloma.jpg', 'alt' => 'Detalle de flora', 'cat' => 'Paisajes', 'alto' => 360],
        ['img' => 'aves/colibri.jpg', 'alt' => 'Avistamiento de aves', 'cat' => 'Aves', 'alto' => 300],
        ['img' => 'fotos/encuentro-grupal.jpg', 'alt' => 'Actividad comunitaria', 'cat' => 'Actividades', 'alto' => 440],
    ],
];

// Fotos que aparecen con "Cargar más fotos"
const GALERIA_MAS = [
    ['img' => 'aves/ave-amarilla.jpg', 'alt' => 'Ave de pecho amarillo', 'cat' => 'Aves', 'alto' => 300],
    ['img' => 'fotos/ninos-mascaras.jpg', 'alt' => 'Niños y niñas en una salida pedagógica con máscaras de aves', 'cat' => 'Talleres', 'alto' => 360],
    ['img' => 'senderos/puente-madera.jpg', 'alt' => 'Puente de madera en el sendero', 'cat' => 'Recorridos', 'alto' => 300],
    ['img' => 'fotos/festival-pancarta.jpg', 'alt' => 'Festival de aves', 'cat' => 'Actividades', 'alto' => 360],
    ['img' => 'aves/tangara-hojas.jpg', 'alt' => 'Ave entre hojas', 'cat' => 'Aves', 'alto' => 300],
    ['img' => 'aves/hongos.jpg', 'alt' => 'Hongos sobre musgo', 'cat' => 'Paisajes', 'alto' => 360],
];
