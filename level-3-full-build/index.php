<?php
/**
 * Front controller — the SINGLE place routing lives. Both .htaccess (Apache)
 * and router.php (php -S) funnel non-file requests here, so clean URLs behave
 * identically in dev and production. Pages come from templates fed by data —
 * there are no per-page files for services or areas.
 */
require_once __DIR__ . '/includes/config.php';

function redirect301(string $to): void {
    header('Location: ' . $to, true, 301);
    exit;
}
function not_found(): void {
    http_response_code(404);
    require __DIR__ . '/templates/404.php';
    exit;
}

// ---- normalize path ----
$uri  = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);
$uri  = '/' . ltrim(rawurldecode($uri ?? '/'), '/');
$path = ($uri !== '/') ? rtrim($uri, '/') : '/';

// ---- trailing-slash canonicalization (no dup URLs) ----
if ($uri !== '/' && substr($uri, -1) === '/') {
    redirect301($path);
}

// ---- legacy 301 redirects (bonus) ----
$redirects = data('redirects');
if (isset($redirects[strtolower($path)])) {
    redirect301($redirects[strtolower($path)]);
}

// ---- route ----
$seg = $path === '/' ? [] : explode('/', trim($path, '/'));

switch (true) {

    case $seg === []:
        require __DIR__ . '/templates/home.php';
        break;

    case $seg === ['services']:
        require __DIR__ . '/templates/services-index.php';
        break;

    // /services/<service>
    case count($seg) === 2 && $seg[0] === 'services' && isset(services()[$seg[1]]):
        $serviceSlug = $seg[1];
        require __DIR__ . '/templates/service-hub.php';
        break;

    // /services/<service>/<area>  — the money page (one template)
    case count($seg) === 3 && $seg[0] === 'services'
         && isset(services()[$seg[1]]) && isset(areas()[$seg[2]]):
        $serviceSlug = $seg[1];
        $areaSlug    = $seg[2];
        require __DIR__ . '/templates/service-area.php';
        break;

    case $seg === ['areas']:
        require __DIR__ . '/templates/areas-index.php';
        break;

    case $seg === ['about']:
        require __DIR__ . '/templates/about.php';
        break;

    case $seg === ['contact']:
        require __DIR__ . '/templates/contact.php';
        break;

    case $seg === ['reviews']:
        require __DIR__ . '/templates/reviews.php';
        break;

    case $seg === ['blog']:
        require __DIR__ . '/templates/blog-index.php';
        break;

    case count($seg) === 2 && $seg[0] === 'blog' && isset(posts()[$seg[1]]):
        $postSlug = $seg[1];
        require __DIR__ . '/templates/post.php';
        break;

    case $seg === ['sitemap.xml']:
        require __DIR__ . '/templates/sitemap.php';
        break;

    case $seg === ['robots.txt']:
        require __DIR__ . '/templates/robots.php';
        break;

    default:
        not_found();
}
