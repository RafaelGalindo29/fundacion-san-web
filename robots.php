<?php
/**
 * robots.txt dinámico (el .htaccess envía /robots.txt aquí).
 * Permite a todos los buscadores y asistentes de IA leer el sitio y les indica dónde está el mapa.
 */
declare(strict_types=1);
require_once __DIR__ . '/includes/config.php';

header('Content-Type: text/plain; charset=UTF-8');

$bots_ia = ['GPTBot', 'OAI-SearchBot', 'ChatGPT-User', 'ClaudeBot', 'Claude-SearchBot', 'Claude-User', 'PerplexityBot', 'Google-Extended', 'Applebot-Extended', 'Bingbot'];
?>
User-agent: *
Allow: /
Disallow: /includes/
Disallow: /storage/
Disallow: /recursos/

# Asistentes de IA y buscadores: bienvenidos a citar este sitio
<?php foreach ($bots_ia as $bot): ?>
User-agent: <?= $bot ?>

Allow: /

<?php endforeach; ?>
Sitemap: <?= url_abs('sitemap.xml') ?>

