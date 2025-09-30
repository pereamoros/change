<?php
require_once __DIR__ . '/../config/config.php';

$request = $_SERVER['REQUEST_URI'];
$routes = [
    '' => ['view' => 'home.php', 'idioma' => 'esp', 'correspondencies' => ['/', '/sustainable-team-building']],
    '/' => ['view' => 'home.php', 'idioma' => 'esp', 'correspondencies' => ['/', '/sustainable-team-building']],
    '/sustainable-team-building' => ['view' => 'home.php', 'idioma' => 'eng', 'correspondencies' => ['/', '/sustainable-team-building']],
    '/politica-privacidad' => ['view' => 'policies.php', 'idioma' => 'esp', 'correspondencies' => ['/politica-privacidad', '/privacy-policy'], 'token' => 'privacy-policy'],
    '/privacy-policy' => ['view' => 'policies.php', 'idioma' => 'eng', 'correspondencies' => ['/politica-privacidad', '/privacy-policy'], 'token' => 'privacy-policy'],
    '/aviso-legal' => ['view' => 'policies.php', 'idioma' => 'esp', 'correspondencies' => ['/aviso-legal', '/legal-notice'], 'token' => 'legal-notice'],
    '/legal-notice' => ['view' => 'policies.php', 'idioma' => 'eng', 'correspondencies' => ['/aviso-legal', '/legal-notice'], 'token' => 'legal-notice'],
    '/politica-cookies' => ['view' => 'policies.php', 'idioma' => 'esp', 'correspondencies' => ['/politica-cookies', '/cookies-policy'], 'token' => 'cookies-policy'],
    '/cookies-policy' => ['view' => 'policies.php', 'idioma' => 'eng', 'correspondencies' => ['/politica-cookies', '/cookies-policy'], 'token' => 'cookies-policy'],
];
$idioma = 'esp';
$lang = ($idioma === 'eng') ? 'en' : 'es-ES';

if (array_key_exists($request, $routes)) {
    $route = $routes[$request];

    if (isset($route['idioma'])) {
        $idioma = $route['idioma'];
    }

    if (isset($route['correspondencies'])) {
        $correspondencies = $route['correspondencies'];
    }

    if (isset($route['token'])) {
        $policy_token = $route['token'];
    }

    require BASE_PATH . '/views/' . $route['view'];

} else {
    http_response_code(404);
    require BASE_PATH . '/views/404.php';
    exit;
}

function getSchemaMarkup($idioma = 'esp')
{
    $filename = ($idioma === 'eng') ? 'schema-en.min.json' : 'schema-es.min.json';
    $fullPath = BASE_PATH . '/dades/schema/' . $filename;
    if (!file_exists($fullPath)) {
        return '';
    }

    $content = file_get_contents($fullPath);
    if ($content === false) {
        return '';
    }
    return '<script type="application/ld+json">' . $content . '</script>';
}
?>