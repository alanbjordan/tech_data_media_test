<?php
/**
 * Dev-server router for the PHP built-in server (the .htaccess equivalent).
 *
 *   php -S localhost:8000 router.php
 *
 * Serves real files (assets, real .php endpoints) directly; everything else is
 * handed to the front controller (index.php), so clean URLs work in dev exactly
 * as they will under Apache + .htaccess in production.
 */
$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$file = __DIR__ . $path;

// Let the built-in server serve real, existing files (but never index.php itself).
if ($path !== '/' && file_exists($file) && !is_dir($file) && basename($file) !== 'index.php') {
    return false;
}

require __DIR__ . '/index.php';
