<?php

declare(strict_types=1);

require dirname(__DIR__) . '/app/helpers.php';

spl_autoload_register(static function (string $class): void {
    $prefix = 'App\\';
    if (!str_starts_with($class, $prefix)) {
        return;
    }
    $relative = substr($class, strlen($prefix));
    $path = dirname(__DIR__) . '/app/' . str_replace('\\', '/', $relative) . '.php';
    if (is_file($path)) {
        require $path;
    }
});

$appConfig = require dirname(__DIR__) . '/config/app.php';
$appConfig['database'] = require dirname(__DIR__) . '/config/database.php';

ini_set('display_errors', $appConfig['debug'] ? '1' : '0');
error_reporting($appConfig['debug'] ? E_ALL : E_ALL & ~E_DEPRECATED & ~E_STRICT);

App\Core\App::boot($appConfig);

$scriptName = str_replace('\\', '/', $_SERVER['SCRIPT_NAME'] ?? '/index.php');
$scriptDir = dirname($scriptName);
$scriptDir = rtrim($scriptDir === '.' ? '' : $scriptDir, '/');
$uriPath = rawurldecode((string) parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH));
$baseUrl = ($scriptDir !== '' && str_starts_with($uriPath, $scriptDir)) ? $scriptDir : '';
define('BASE_URL', $baseUrl);

$secure = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off');
session_set_cookie_params([
    'lifetime' => 0,
    'path' => $baseUrl === '' ? '/' : $baseUrl,
    'domain' => '',
    'secure' => $secure,
    'httponly' => true,
    'samesite' => 'Lax',
]);
session_start();

App\Core\Response::noCache();

$router = require dirname(__DIR__) . '/app/routes.php';
$router->run();
