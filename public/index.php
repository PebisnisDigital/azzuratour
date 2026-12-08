<?php
// The PHP development server is the Railway staging router.
// Serve only real files within the public image directory directly.
if (PHP_SAPI === 'cli-server') {
    $uri = rawurldecode(parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?? '/');
    if (preg_match('~^/videos/[A-Za-z0-9_-]+\\.(?:mp4|webm|vtt)$~i', $uri) && is_file(__DIR__ . $uri)) {
        return false;
    }
    if (preg_match('~^/images/[A-Za-z0-9_.-]+\\.(?:webp|png|jpe?g|gif|svg)$~i', $uri) && is_file(__DIR__ . $uri)) {
        return false;
    }
}
define('LARAVEL_START', microtime(true));
require __DIR__.'/../vendor/autoload.php';
(require_once __DIR__.'/../bootstrap/app.php')->handleRequest(Illuminate\Http\Request::capture());
