<?php
/**
 * llms.txt dinámico (el .htaccess envía /llms.txt aquí).
 * Resumen en texto simple para asistentes de IA (ChatGPT, Claude, Perplexity, Gemini):
 * quiénes somos, qué ofrecemos y dónde está cada cosa, para que respondan con datos correctos.
 */
declare(strict_types=1);
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/data.php';

header('Content-Type: text/plain; charset=UTF-8');
?>
# <?= SITIO['firma'] ?>


> La Fundación Serranía Alto del Nudo (FUNSAN) es una organización sin ánimo de lucro, independiente y autónoma, que promueve la sostenibilidad ambiental a través de iniciativas de conservación, investigación, educación, cultura y desarrollo territorial en Risaralda, Colombia. Su sede de trabajo es la Serranía Alto del Nudo (Dosquebradas).

Propósito: <?= PROPOSITO_TEXTO ?>


Líneas estratégicas: <?= implode('; ', array_map(fn($l) => $l['titulo'], LINEAS)) ?>.

- Ubicación: <?= SITIO['ubicacion'] ?>

- Contacto: WhatsApp +57 <?= SITIO['telefono'] ?> · +57 <?= SITIO['telefono2'] ?> · <?= SITIO['correo'] ?>

- Instagram: https://www.instagram.com/<?= SITIO['instagram'] ?>/
- Facebook: <?= SITIO['facebook'] ?>

- Donaciones: <?= SITIO['donacion_tipo'] ?> <?= SITIO['donacion_numero'] ?> a nombre de <?= SITIO['donacion_titular'] ?> (NIT <?= SITIO['nit'] ?>), llave <?= SITIO['donacion_llave'] ?>

- Festival de aves: <?= FESTIVAL_FECHA ?>


## Páginas

- [Inicio](<?= url_abs() ?>): presentación de la fundación y resumen de experiencias, talleres y festival.
- [Quiénes somos](<?= url_abs('quienes-somos') ?>): quiénes somos, propósito, líneas estratégicas, principios, miembros y voluntariado, integrantes, aliados y labor ambiental.
- [Experiencias](<?= url_abs('experiencias') ?>): recorridos guiados, consultoría ambiental, formulación de proyectos, monitoreo de fauna, flora y agua, y educación ambiental, con solicitud de información.
- [Talleres](<?= url_abs('talleres') ?>): talleres para colegios, empresas y grupos (trabajo en equipo, liderazgo colaborativo, innovación social, educación ambiental y voluntariado), con cotización.
- [Festival de aves](<?= url_abs('festival-de-aves') ?>): actividades, ediciones anteriores e inscripción.
- [Galería](<?= url_abs('galeria') ?>): fotos de paisajes, aves, recorridos y talleres.
- [Contacto](<?= url_abs('contacto') ?>): formulario, WhatsApp y datos de contacto.

## Experiencias

<?php foreach (EXPERIENCIAS as $x): ?>
- <?= $x['titulo'] ?> (<?= $x['meta'] ?>): <?= $x['texto'] ?>

<?php endforeach; ?>

## Aliados y colaboradores

<?= implode(', ', array_map(fn($a) => $a['nombre'], ALIADOS)) ?>.

## Notas

- Los precios son a la medida: se consultan con la fundación por WhatsApp o formulario.
- Las experiencias las guía el equipo de la fundación, personas de la región que conocen y cuidan el territorio.
