<?php
use App\Controllers\AdminController;
use App\Controllers\AuthController;
use App\Controllers\CommentController;
use App\Controllers\FavoriteController;
use App\Controllers\HomeController;
use App\Controllers\LocationController;
use App\Core\Router;

const APP_ROOT = __DIR__ . '/..';
require APP_ROOT . '/app/config/config.php';
require APP_ROOT . '/app/core/helpers.php';

date_default_timezone_set(APP_TIMEZONE);
if (function_exists('mb_internal_encoding')) {
    mb_internal_encoding('UTF-8');
}

$scriptDir = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '/')), '/');
$requestPath = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
$projectBase = preg_replace('#/public$#', '', $scriptDir) ?? '';

if ($scriptDir !== '' && ($requestPath === $scriptDir || str_starts_with($requestPath, $scriptDir . '/'))) {
    $baseUrl = $scriptDir;
} elseif ($projectBase !== '' && ($requestPath === $projectBase || str_starts_with($requestPath, $projectBase . '/'))) {
    $baseUrl = $projectBase;
} else {
    $baseUrl = '';
}
define('BASE_URL', $baseUrl === '.' ? '' : $baseUrl);

session_set_cookie_params([
    'lifetime' => 0,
    'path' => BASE_URL !== '' ? BASE_URL . '/' : '/',
    'secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
    'httponly' => true,
    'samesite' => 'Lax',
]);
session_start();

spl_autoload_register(function (string $class): void {
    $prefix = 'App\\';
    if (!str_starts_with($class, $prefix)) return;
    $relative = substr($class, strlen($prefix));
    $file = APP_ROOT . '/app/' . str_replace('\\', '/', $relative) . '.php';
    if (is_file($file)) require $file;
});

$router = new Router();
$router->get('/', [HomeController::class, 'index']);
$router->get('/location', [LocationController::class, 'index']);
$router->get('/location/show/{id}', [LocationController::class, 'show']);
$router->get('/auth/register', [AuthController::class, 'register']);
$router->post('/auth/register', [AuthController::class, 'register']);
$router->get('/auth/login', [AuthController::class, 'login']);
$router->post('/auth/login', [AuthController::class, 'login']);
$router->post('/auth/logout', [AuthController::class, 'logout']);
$router->post('/comment/store', [CommentController::class, 'store']);
$router->get('/favorite', [FavoriteController::class, 'index']);
$router->post('/favorite/toggle/{id}', [FavoriteController::class, 'toggle']);
$router->get('/admin/location', [AdminController::class, 'index']);
$router->get('/admin/location/create', [AdminController::class, 'create']);
$router->post('/admin/location/store', [AdminController::class, 'store']);
$router->get('/admin/location/edit/{id}', [AdminController::class, 'edit']);
$router->post('/admin/location/update/{id}', [AdminController::class, 'update']);
$router->post('/admin/location/delete/{id}', [AdminController::class, 'delete']);

if (BASE_URL !== '' && str_starts_with($requestPath, BASE_URL)) {
    $requestPath = substr($requestPath, strlen(BASE_URL));
}
$requestPath = '/' . trim($requestPath, '/');
if (str_starts_with($requestPath, '/index.php/')) {
    $requestPath = substr($requestPath, strlen('/index.php'));
} elseif ($requestPath === '/index.php' || $requestPath === '//') {
    $requestPath = '/';
}

try {
    $router->dispatch($_SERVER['REQUEST_METHOD'] ?? 'GET', $requestPath);
} catch (Throwable $exception) {
    error_log('Application error: ' . $exception->getMessage());
    http_response_code(500);
    echo '<!doctype html><html lang="vi"><meta charset="utf-8"><title>Lỗi hệ thống</title>';
    echo '<body style="font-family:Arial,sans-serif;padding:40px"><h1>Có lỗi xảy ra</h1>';
    echo '<p>Ứng dụng gặp lỗi khi xử lý yêu cầu. Hãy kiểm tra cấu hình cơ sở dữ liệu và nhật ký PHP.</p>';
    echo '<p><a href="' . e(url()) . '">Quay về trang chủ</a></p></body></html>';
}
