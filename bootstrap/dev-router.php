<?php

/**
 * Development router for PHP's built-in web server.
 *
 * Usage (from the project root):
 *   php -S 127.0.0.1:8000 -t public bootstrap/dev-router.php
 *
 * This exists so the local server does not depend on the current working
 * directory or on Valet/Herd's global PHP configuration.
 */
$publicPath = dirname(__DIR__).'/public';

$uri = urldecode(
    parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?? ''
);

if ($uri !== '/' && file_exists($publicPath.$uri)) {
    return false;
}

require_once $publicPath.'/index.php';
