<?php
/**
 * Formularios del sitio (Figma: "Formulario de solicitud", "de cotización", "del festival" y "Envíanos un mensaje").
 * Uso en una página, ANTES de incluir header.php:
 *     $form = procesar_formulario('experiencia');
 * y luego, donde va el formulario:
 *     render_formulario('experiencia', $form);
 */

declare(strict_types=1);

require_once __DIR__ . '/config.php';
require_once __DIR__ . '/data.php';

function definiciones_formularios(): array
{
    $experiencias = array_merge(array_column(EXPERIENCIAS, 'titulo'), ['Aún no lo sé']);
    return [
        'experiencia' => [
            'titulo' => 'Formulario de solicitud',
            'boton'  => 'Enviar solicitud',
            'asunto' => 'Solicitud de experiencia',
            'campos' => [
                ['nombre', 'Nombre', 'texto', 'Tu nombre completo', true],
                ['contacto', 'Correo o teléfono', 'contacto', '¿Cómo te contactamos?', true],
                ['experiencia', 'Experiencia de interés', 'select', 'Selecciona una experiencia', true, $experiencias],
                ['mensaje', 'Mensaje', 'area', 'Fecha tentativa, número de personas y dudas', true],
            ],
        ],
        'taller' => [
            'titulo' => 'Formulario de cotización',
            'boton'  => 'Solicitar cotización',
            'asunto' => 'Cotización de taller',
            'campos' => [
                ['nombre', 'Nombre', 'texto', 'Tu nombre completo', true],
                ['organizacion', 'Institución u organización', 'texto', 'Colegio, empresa o grupo', true],
                ['contacto', 'Correo o teléfono', 'contacto', '¿Cómo te contactamos?', true],
                ['participantes', 'Número de participantes', 'numero', 'Cantidad aproximada', false],
                ['taller', 'Taller de interés', 'select', 'Selecciona un taller', true, array_merge(array_column(TALLERES, 'titulo'), ['Aún no lo sé'])],
                ['mensaje', 'Mensaje', 'area', 'Fecha tentativa y objetivos del grupo', true],
            ],
        ],
        'festival' => [
            'titulo' => 'Solicita información del festival',
            'boton'  => 'Enviar solicitud',
            'asunto' => 'Festival de aves',
            'campos' => [
                ['nombre', 'Nombre', 'texto', 'Tu nombre completo', true],
                ['contacto', 'Correo o teléfono', 'contacto', '¿Cómo te contactamos?', true],
                ['participacion', 'Tipo de participación', 'select', 'Asistente, fotógrafo, institución…', true, ['Asistente', 'Fotógrafo', 'Institución', 'Voluntario', 'Otro']],
                ['mensaje', 'Mensaje', 'area', 'Cuéntanos qué te interesa del festival', true],
            ],
        ],
        'contacto' => [
            'titulo' => 'Envíanos un mensaje',
            'boton'  => 'Enviar mensaje',
            'asunto' => 'Mensaje de contacto',
            'campos' => [
                ['nombre', 'Nombre', 'texto', 'Tu nombre completo', true],
                ['contacto', 'Correo o teléfono', 'contacto', '¿Cómo te contactamos?', true],
                ['tema', 'Tema de consulta', 'select', 'Experiencias, talleres, festival u otro', true, ['Experiencias', 'Talleres', 'Festival de aves', 'Voluntariado', 'Otro']],
                ['mensaje', 'Mensaje', 'area', 'Escribe tu mensaje', true],
            ],
        ],
    ];
}

/** Valida y envía (patrón POST → redirección → GET). Devuelve ['datos', 'errores', 'estado']. */
function procesar_formulario(string $id): array
{
    if (session_status() !== PHP_SESSION_ACTIVE) {
        session_start();
    }
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }

    $def = definiciones_formularios()[$id];
    $datos = [];
    foreach ($def['campos'] as $c) {
        $datos[$c[0]] = '';
    }
    // Valores iniciales desde enlaces del sitio, p. ej. ?experiencia=Sendero%20Palo%20Santo
    foreach ($def['campos'] as $c) {
        if ($c[2] === 'select' && isset($_GET[$c[0]]) && in_array($_GET[$c[0]], $c[5], true)) {
            $datos[$c[0]] = $_GET[$c[0]];
        }
    }

    $errores = [];
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['formulario'] ?? '') === $id) {
        foreach ($def['campos'] as [$nombre, $etiqueta, $tipo, , $requerido]) {
            $valor = trim((string)($_POST[$nombre] ?? ''));
            $datos[$nombre] = mb_substr($valor, 0, $tipo === 'area' ? 3000 : 200);
            $c = array_values(array_filter($def['campos'], fn($x) => $x[0] === $nombre))[0];

            if ($requerido && $valor === '') {
                $errores[$nombre] = 'Este campo es obligatorio.';
                continue;
            }
            if ($valor === '') {
                continue;
            }
            $ok = match ($tipo) {
                'contacto' => filter_var($valor, FILTER_VALIDATE_EMAIL) || preg_match('/^[0-9 +()-]{7,20}$/', $valor),
                'numero'   => ctype_digit($valor) && (int)$valor >= 1 && (int)$valor <= 1000,
                'select'   => in_array($valor, $c[5], true),
                'area'     => mb_strlen($valor) >= 10,
                default    => mb_strlen($valor) >= 2,
            };
            if (!$ok) {
                $errores[$nombre] = match ($tipo) {
                    'contacto' => 'Escribe un correo o un teléfono válido.',
                    'numero'   => 'Escribe un número entre 1 y 1.000.',
                    'select'   => 'Elige una opción de la lista.',
                    'area'     => 'Cuéntanos un poco más (mínimo 10 caracteres).',
                    default    => 'Revisa este campo.',
                };
            }
        }
        // Ley 1581 de 2012: autorización previa, expresa e informada para tratar los datos
        if (($_POST['autorizacion'] ?? '') !== 'si') {
            $errores['autorizacion'] = 'Para enviar el formulario necesitamos tu autorización.';
        }
        if (!hash_equals($_SESSION['csrf'], (string)($_POST['csrf'] ?? ''))) {
            $errores['general'] = 'La sesión expiró. Vuelve a enviar el formulario, por favor.';
        }

        if (!$errores) {
            $esBot = ($_POST['sitio_web'] ?? '') !== '';
            $_SESSION['estado_' . $id] = $esBot ? 'ok' : (enviar_formulario($def, $datos) ? 'ok' : 'error');
            $_SESSION['csrf'] = bin2hex(random_bytes(32));
            header('Location: ' . strtok($_SERVER['REQUEST_URI'], '?') . '#formulario', true, 303);
            exit;
        }
    }

    $estado = $_SESSION['estado_' . $id] ?? null;
    unset($_SESSION['estado_' . $id]);
    return ['datos' => $datos, 'errores' => $errores, 'estado' => $estado];
}

/** Envía por correo y guarda copia en storage/mensajes.log (respaldo si el servidor no envía correo). */
function enviar_formulario(array $def, array $datos): bool
{
    $etiquetas = array_column($def['campos'], 1, 0);
    $cuerpo = $def['asunto'] . " — enviado desde el sitio web\n\n";
    foreach ($datos as $k => $v) {
        $cuerpo .= $etiquetas[$k] . ': ' . ($v !== '' ? $v : '—') . "\n";
    }
    // Evidencia de la autorización (la valida procesar_formulario antes de llegar aquí)
    $autorizacion = 'Sí, ' . date('Y-m-d H:i:s');
    $cuerpo .= "\nAutorización de tratamiento de datos: " . $autorizacion . "\n";

    $dir = __DIR__ . '/../storage';
    if (!is_dir($dir)) {
        @mkdir($dir, 0755, true);
    }
    $guardado = @file_put_contents(
        $dir . '/mensajes.log',
        json_encode(['fecha' => date('c'), 'formulario' => $def['asunto'], 'autorizacion_datos' => $autorizacion] + $datos, JSON_UNESCAPED_UNICODE) . PHP_EOL,
        FILE_APPEND | LOCK_EX
    ) !== false;

    $limpio = fn(string $t) => str_replace(["\r", "\n"], ' ', $t);
    $asunto = '=?UTF-8?B?' . base64_encode('Sitio web · ' . $def['asunto'] . ' · ' . $limpio($datos['nombre'] ?? '')) . '?=';
    $cabeceras = [
        'MIME-Version: 1.0',
        'Content-Type: text/plain; charset=UTF-8',
        // Nombre del remitente codificado para que la tilde de "Fundación" se vea bien en cualquier correo
        'From: =?UTF-8?B?' . base64_encode('Sitio web Fundación SAN') . '?= <no-responder@' . preg_replace('/^www\./', '', $_SERVER['SERVER_NAME'] ?? 'localhost') . '>',
    ];
    if (filter_var($datos['contacto'] ?? '', FILTER_VALIDATE_EMAIL)) {
        $cabeceras[] = 'Reply-To: ' . $limpio($datos['contacto']);
    }
    $correo = @mail(CORREO_CONTACTO, $asunto, $cuerpo, implode("\r\n", $cabeceras));

    return $correo || $guardado;
}

/** Pinta la tarjeta del formulario (Figma: fondo blanco, radio 40, campos con radio 18). */
function render_formulario(string $id, array $form): void
{
    $def = definiciones_formularios()[$id];
    ['datos' => $datos, 'errores' => $errores, 'estado' => $estado] = $form;
    ?>
    <div class="formulario" id="formulario">
        <?php if ($estado === 'ok'): ?>
            <div class="aviso aviso--ok" role="status"><strong>¡Gracias por escribirnos!</strong> Recibimos tu mensaje y te contactaremos pronto.</div>
        <?php elseif ($estado === 'error'): ?>
            <div class="aviso aviso--error" role="alert">No pudimos enviar tu mensaje. Escríbenos a <a href="mailto:<?= e(SITIO['correo']) ?>"><?= e(SITIO['correo']) ?></a> o por WhatsApp.</div>
        <?php endif; ?>
        <?php if (isset($errores['general'])): ?>
            <div class="aviso aviso--error" role="alert"><?= e($errores['general']) ?></div>
        <?php elseif ($errores): ?>
            <div class="aviso aviso--error" role="alert">Revisa los campos marcados, por favor.</div>
        <?php endif; ?>

        <h2 class="formulario__titulo"><?= e($def['titulo']) ?></h2>
        <form method="post" action="#formulario" novalidate>
            <input type="hidden" name="formulario" value="<?= e($id) ?>">
            <input type="hidden" name="csrf" value="<?= e($_SESSION['csrf']) ?>">
            <div class="trampa" aria-hidden="true">
                <label for="<?= e($id) ?>-web">No llenes este campo</label>
                <input type="text" id="<?= e($id) ?>-web" name="sitio_web" tabindex="-1" autocomplete="off">
            </div>

            <?php foreach ($def['campos'] as $c):
                [$nombre, $etiqueta, $tipo, $placeholder, $requerido] = $c;
                $campoId = $id . '-' . $nombre;
                $error = $errores[$nombre] ?? null;
                $aria = $error ? ' aria-invalid="true" aria-describedby="' . e($campoId) . '-error"' : '';
                $req = $requerido ? ' required' : '';
                ?>
                <div class="campo<?= $error ? ' campo--error' : '' ?>">
                    <label for="<?= e($campoId) ?>"><?= e($etiqueta) ?><?= $requerido ? '' : ' <span>(opcional)</span>' ?></label>
                    <?php if ($tipo === 'area'): ?>
                        <textarea id="<?= e($campoId) ?>" name="<?= e($nombre) ?>" placeholder="<?= e($placeholder) ?>" maxlength="3000"<?= $req . $aria ?>><?= e($datos[$nombre]) ?></textarea>
                    <?php elseif ($tipo === 'select'): ?>
                        <select id="<?= e($campoId) ?>" name="<?= e($nombre) ?>"<?= $req . $aria ?>>
                            <option value=""><?= e($placeholder) ?></option>
                            <?php foreach ($c[5] as $op): ?>
                                <option value="<?= e($op) ?>"<?= $datos[$nombre] === $op ? ' selected' : '' ?>><?= e($op) ?></option>
                            <?php endforeach; ?>
                        </select>
                    <?php else: ?>
                        <input id="<?= e($campoId) ?>" name="<?= e($nombre) ?>" value="<?= e($datos[$nombre]) ?>" placeholder="<?= e($placeholder) ?>"
                            type="<?= $tipo === 'numero' ? 'number' : 'text' ?>"<?= $tipo === 'numero' ? ' inputmode="numeric" min="1" max="1000"' : '' ?><?= $nombre === 'nombre' ? ' autocomplete="name"' : '' ?><?= $req . $aria ?>>
                    <?php endif; ?>
                    <?php if ($error): ?><span class="campo__error" id="<?= e($campoId) ?>-error"><?= e($error) ?></span><?php endif; ?>
                </div>
            <?php endforeach; ?>

            <?php $errorAut = $errores['autorizacion'] ?? null; ?>
            <div class="autorizacion<?= $errorAut ? ' autorizacion--error' : '' ?>">
                <input type="checkbox" id="<?= e($id) ?>-autorizacion" name="autorizacion" value="si" required
                    <?= ($_POST['autorizacion'] ?? '') === 'si' ? ' checked' : '' ?><?= $errorAut ? ' aria-invalid="true" aria-describedby="' . e($id) . '-autorizacion-error"' : '' ?>>
                <label for="<?= e($id) ?>-autorizacion">Autorizo a la <?= e(SITIO['nombre']) ?> a tratar mis datos personales para responder mi solicitud, según su <a href="politica-de-datos" target="_blank" rel="noopener">política de tratamiento de datos</a>.</label>
                <?php if ($errorAut): ?><span class="campo__error" id="<?= e($id) ?>-autorizacion-error"><?= e($errorAut) ?></span><?php endif; ?>
            </div>

            <button class="boton boton--primario" type="submit"><?= e($def['boton']) ?><?= icono('flecha', 18) ?></button>
        </form>
    </div>
    <?php
}
