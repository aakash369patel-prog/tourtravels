<?php

/**
 * Router for PHP's built-in server. Uses __DIR__ so index.php is always public/,
 * even when the process cwd is the project root (e.g. XAMPP or manual php -S).
 */
$publicPath = __DIR__.DIRECTORY_SEPARATOR.'public';

$uri = urldecode(
    parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?? ''
);

if ($uri !== '/' && file_exists($publicPath.$uri)) {
    return false;
}

if (PHP_SAPI === 'cli-server') {
    $formattedDateTime = date('D M j H:i:s Y');
    $requestMethod = $_SERVER['REQUEST_METHOD'];
    $remoteAddress = $_SERVER['REMOTE_ADDR'].':'.$_SERVER['REMOTE_PORT'];
    @file_put_contents('php://stdout', "[$formattedDateTime] $remoteAddress [$requestMethod] URI: $uri\n");
}

require_once $publicPath.DIRECTORY_SEPARATOR.'index.php';