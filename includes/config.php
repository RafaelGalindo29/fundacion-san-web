<?php
/**
 * Configuración general del sitio — Fundación Serranía Alto del Nudo (Fundación SAN)
 * Organización sin ánimo de lucro. Edita aquí los datos de contacto; se usan en todo el sitio.
 */

declare(strict_types=1);

const SITIO = [
    'nombre'       => 'Fundación Serranía Alto del Nudo',
    'nombre_corto' => 'Fundación SAN',
    'tipo'         => 'Organización sin ánimo de lucro',
    'dominio'      => 'https://fundacionsan.com/',   // dirección oficial (Google, redes y asistentes de IA)
    'firma'        => 'Fundación Serranía Alto del Nudo (Fundación SAN)',
    'ubicacion'    => 'Corregimiento Alto del Nudo · Dosquebradas, Risaralda',
    'telefono'     => '313 334 8795',
    'whatsapp'     => '573133348795',
    'telefono2'    => '320 732 3374',   // segunda línea de contacto
    'whatsapp2'    => '573207323374',
    'correo'       => 'gruposan23@gmail.com',
    'instagram'    => 'fundacion_san',   // confirmado en la presentación (pág. 21)
    'facebook'     => 'https://www.facebook.com/Funsan23',
    // Donaciones: cuenta oficial de la fundación (documento "Texto para página web", nov. 2026).
    'donacion_tipo'   => 'Cuenta de ahorros',
    'donacion_titular'=> 'Fundación Serranía Alto del Nudo',
    'donacion_numero' => '127400058641',
    'donacion_llave'  => '@9011349853',
    'nit'             => '901.134.985-3',
    'horario'      => 'Te respondemos por WhatsApp o correo',  // pendiente: horario oficial
];

// Festival de aves: cambia este texto cuando haya fecha confirmada.
const FESTIVAL_FECHA = 'Sábado 28 de noviembre';
const FESTIVAL_ENTRADA = 'Por definir';
// Día del festival (AAAA-MM-DD). El aviso emergente de Inicio se muestra hasta ese día inclusive.
const FESTIVAL_DIA = '2026-11-28';

/** ¿Todavía no ha pasado el festival? (hora de Colombia) */
function festival_vigente(): bool
{
    $hoy = (new DateTimeImmutable('now', new DateTimeZone('America/Bogota')))->format('Y-m-d');
    return $hoy <= FESTIVAL_DIA;
}

// Correo que recibe los mensajes de todos los formularios.
const CORREO_CONTACTO = SITIO['correo'];

// Menú principal (Figma v2): slug => [dirección limpia, texto]. './' es el inicio.
// Las direcciones van sin ".php": el .htaccess (o router.php en local) las resuelve.
const MENU = [
    'inicio'       => ['./', 'Inicio'],
    'quienes'      => ['quienes-somos', 'Quiénes somos'],
    'experiencias' => ['experiencias', 'Experiencias'],
    'talleres'     => ['talleres', 'Talleres'],
    'festival'     => ['festival-de-aves', 'Festival de aves'],
    'galeria'      => ['galeria', 'Galería'],
];

/** Escapa texto para HTML. */
function e(?string $texto): string
{
    return htmlspecialchars($texto ?? '', ENT_QUOTES, 'UTF-8');
}

/** Ruta a una imagen dentro de assets/img. */
function img(string $ruta): string
{
    return 'assets/img/' . $ruta;
}

/** Enlace de WhatsApp con mensaje opcional (por defecto a la línea principal). */
function whatsapp(string $mensaje = '', string $numero = SITIO['whatsapp']): string
{
    $url = 'https://wa.me/' . $numero;
    return $mensaje !== '' ? $url . '?text=' . rawurlencode($mensaje) : $url;
}

/**
 * Dirección pública del sitio. Publicado siempre es https://fundacionsan.com/ (sin www),
 * así Google no ve copias duplicadas; en el computador local usa localhost para poder probar.
 */
function url_base(): string
{
    $host = $_SERVER['HTTP_HOST'] ?? 'localhost';
    if (preg_match('/^(localhost|127\.0\.0\.1)(:\d+)?$/', $host) !== 1) {
        return SITIO['dominio'];
    }
    $carpeta = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '/')), '/');
    return 'http://' . $host . $carpeta . '/';
}

/** Convierte una ruta del sitio en dirección completa (para buscadores y redes). */
function url_abs(string $ruta = ''): string
{
    $ruta = preg_replace('/(^|\/)index(\.php)?(?=$|[?#])|^\.\/|\.php(?=$|[?#])/', '$1', $ruta);
    return url_base() . ltrim($ruta, '/');
}

/** Versión de archivos estáticos para evitar caché vieja tras cambios. */
function asset(string $ruta): string
{
    $archivo = __DIR__ . '/../' . $ruta;
    $v = is_file($archivo) ? filemtime($archivo) : 1;
    return $ruta . '?v=' . $v;
}
