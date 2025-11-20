<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Autoload class secara otomatis 
spl_autoload_register(function ($class) {
 $baseDir = __DIR__ . '/..';
$class = str_ireplace('\\', '/', $class); 
$paths = [ "$baseDir/src/$class.php", "$baseDir/$class.php" ]; foreach ($paths as $file) {
 if (file_exists($file)) { require $file; return; }
  }});

$cfg = require __DIR__ . '/../config/env.php';

use Src\Helpers\Response;
use Src\Middlewares\CorsMiddlewares;

CorsMiddlewares::handle($cfg);
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(204);
    exit;
}

$uri = strtok($_SERVER['REQUEST_URI'], '?');
$base = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/');
$path = '/' . trim(str_replace(['/api-php-native1/public', $base], '', $uri), '/');
$method = $_SERVER['REQUEST_METHOD'];

$routes = [
    ['GET', '/api/v1/health', 'Src\\Controllers\\HealtController@show'],
    ['GET','/api/v1/contract','Src\\Controllers\\HealthController@contract'],
    ['POST', '/api/v1/auth/login', 'Src\\Controllers\\AuthController@login'],
    ['GET', '/api/v1/users', 'Src\\Controllers\\UserController@index'],
    ['GET', '/api/v1/users/{id}', 'Src\\Controllers\\UserController@show'],
    ['POST', '/api/v1/users', 'Src\\Controllers\\UserController@store'],
    ['PUT', '/api/v1/users/{id}', 'Src\\Controllers\\UserController@update'],
    ['DELETE', '/api/v1/users/{id}', 'Src\\Controllers\\UserController@destroy'],
    ['POST', '/api/v1/upload', 'Src\\Controllers\\UploadController@store'],
    ['GET', '/api/v1/version', 'Src\\Controllers\\VersionController@show'],
];

function matchRoute(array $routes, string $method, string $path): array
{
    foreach ($routes as $route) {
        [$m, $p, $handler] = $route;
        if ($m !== $method) continue;

     
        $regex = preg_replace('#\{[^/]+\}#', '([\\w-]+)', $p);

        if (preg_match('#^' . $regex . '$#', $path, $matches)) {
            array_shift($matches);
            return [$handler, $matches];
        }
    }
    return [null, null];
}

[$handler, $params] = matchRoute($routes, $method, $path);


if (!$handler) {
    Response::jsonError(404, 'Route not found');
}

[$class, $action] = explode('@', $handler);
if (!class_exists($class)) {
    Response::jsonError(500, "Controller class '$class' not found");
}

if (!method_exists($class, $action)) {
    Response::jsonError(405, "Method '$action' not allowed in $class");
}

$controller = new $class($cfg);
call_user_func_array([$controller, $action], $params);
