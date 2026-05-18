<?php
declare(strict_types=1);

session_start();
header('Content-Type: text/html; charset=UTF-8');

require_once __DIR__ . '/config/config.php';

spl_autoload_register(function (string $class): void {
    $prefix = 'App\\';
    $baseDir = APP_ROOT . '/app/';
    $len = strlen($prefix);
    if (strncmp($prefix, $class, $len) !== 0) {
        return;
    }
    $relativeClass = substr($class, $len);
    $file = $baseDir . str_replace('\\', '/', $relativeClass) . '.php';
    if (is_file($file)) {
        require_once $file;
    }
});

require_once APP_ROOT . '/app/Core/helpers.php';

$requestPath = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
$scriptName = $_SERVER['SCRIPT_NAME'] ?? '/index.php';
$basePath = detect_base_path($requestPath, $scriptName);

\App\Core\App::init($basePath);

use App\Core\Router;

$router = new Router();

// Auth
$router->add('GET', '/', 'AuthController', 'login');
$router->add('POST', '/', 'AuthController', 'login');
$router->add('GET', '/auth/login', 'AuthController', 'login');
$router->add('POST', '/auth/login', 'AuthController', 'login');
$router->add('GET', '/auth/verify', 'AuthController', 'verify');
$router->add('POST', '/auth/verify', 'AuthController', 'verify');
$router->add('GET', '/auth/logout', 'AuthController', 'logout');
$router->add('GET', '/auth/register', 'AuthController', 'register');
$router->add('POST', '/auth/register', 'AuthController', 'register');
$router->add('GET', '/auth/activate', 'AuthController', 'activate');
$router->add('GET', '/health', 'HealthController', 'index');
$router->add('POST', '/health', 'HealthController', 'index');

// Admin
$router->add('GET', '/admin', 'AdminController', 'index');
$router->add('GET', '/admin/kurumlar', 'AdminController', 'institutions');
$router->add('POST', '/admin/kurumlar', 'AdminController', 'institutions');
$router->add('GET', '/admin/kullanicilar', 'AdminController', 'users');
$router->add('POST', '/admin/kullanicilar', 'AdminController', 'users');
$router->add('GET', '/admin/islemler', 'AdminController', 'transactions');

// Sef
$router->add('GET', '/sef', 'SefController', 'index');
$router->add('GET', '/sef/kullanicilar', 'SefController', 'users');
$router->add('POST', '/sef/kullanicilar', 'SefController', 'users');
$router->add('GET', '/sef/menu', 'SefController', 'menu');
$router->add('POST', '/sef/menu', 'SefController', 'menu');
  $router->add('GET', '/sef/hareketler', 'SefController', 'transactions');
  $router->add('GET', '/sef/qr', 'SefController', 'qr');
  $router->add('GET', '/sef/canli', 'SefController', 'live');
  $router->add('POST', '/sef/canli', 'SefController', 'live');
  $router->add('GET', '/sef/ayarlar', 'SefController', 'settings');
  $router->add('POST', '/sef/ayarlar', 'SefController', 'settings');
$router->add('GET', '/sef/arsiv', 'SefController', 'archive');
$router->add('POST', '/sef/arsiv', 'SefController', 'archive');

// Bakiye yoneticisi
$router->add('GET', '/bakiye_yoneticisi', 'BakiyeYoneticiController', 'index');
$router->add('POST', '/bakiye_yoneticisi', 'BakiyeYoneticiController', 'index');
$router->add('GET', '/bakiye_yoneticisi/gecmis', 'BakiyeYoneticiController', 'history');

// Kullanici
$router->add('GET', '/kullanici', 'KullaniciController', 'index');
$router->add('GET', '/kullanici/gecmis', 'KullaniciController', 'history');
$router->add('GET', '/kullanici/qr_tara', 'KullaniciController', 'qr');

// Odeme
$router->add('GET', '/odeme', 'PaymentController', 'process');

$router->dispatch($_SERVER['REQUEST_URI'] ?? '/');
