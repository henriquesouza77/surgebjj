<?php
declare(strict_types=1);
ini_set('display_errors', '0');
error_reporting(E_ALL);

// --- REQUIRES DO PHPMAILER (Detecta automaticamente a pasta real) ---
$phpMailerDirs = [
    __DIR__ . '/../vendor/phpmailer/scr',
    __DIR__ . '/../vendor/phpmailer/src',
    __DIR__ . '/../vendor/phpmailer/src/PHPMailer-master/src',
    __DIR__ . '/../vendor/phpmailer/phpmailer/src',
];

foreach ($phpMailerDirs as $dir) {
    if (file_exists($dir . '/PHPMailer.php')) {
        require_once $dir . '/Exception.php';
        require_once $dir . '/PHPMailer.php';
        require_once $dir . '/SMTP.php';
        break;
    }
}

// --- AUTOLOADER NATIVO ---
spl_autoload_register(function ($class) {
    $prefixes = ['App\\' => __DIR__ . '/../app/', 'Config\\' => __DIR__ . '/../config/'];
    foreach ($prefixes as $prefix => $base_dir) {
        $len = strlen($prefix);
        if (strncmp($prefix, $class, $len) === 0) {
            $relative_class = substr($class, $len);
            $file = $base_dir . str_replace('\\', '/', $relative_class) . '.php';
            if (file_exists($file)) require $file;
            break;
        }
    }
});

use App\Helpers\Env;
use App\Controllers\ProductController;
use App\Controllers\CartController;
use App\Controllers\OrderController;
use App\Controllers\AuthController;
use App\Controllers\Admin\AuthController as AdminAuthController;
use App\Controllers\Admin\ProductController as AdminProductController;
use App\Controllers\Admin\OrderController as AdminOrderController;
use App\Controllers\Admin\DashboardController;
use App\Controllers\Admin\CategoryController;

header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization');

$method = $_SERVER['REQUEST_METHOD'];
if ($method === 'OPTIONS') { http_response_code(200); exit; }

try {
    Env::load(__DIR__ . '/../.env');
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }

    // --- ROTA DINÂMICA (Funciona com qualquer nome de pasta no htdocs) ---
    $requestUri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?: '/';
    $scriptDir = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'])), '/');

    if ($scriptDir !== '' && stripos($requestUri, $scriptDir) === 0) {
        $route = substr($requestUri, strlen($scriptDir));
    } else {
        $route = $requestUri;
    }

    if (stripos($route, '/index.php') === 0) {
        $route = substr($route, strlen('/index.php'));
    }

    $route = rtrim($route, '/');
    if ($route === '') $route = '/';

    // Auth Cliente
    if ($route === '/api/auth/register' && $method === 'POST') (new AuthController())->register();
    elseif ($route === '/api/auth/login' && $method === 'POST') (new AuthController())->login();
    elseif ($route === '/api/auth/logout' && $method === 'POST') (new AuthController())->logout();
    elseif ($route === '/api/auth/me' && $method === 'GET') (new AuthController())->me();

    // Produtos
    elseif ($route === '/api/products/featured' && $method === 'GET') (new ProductController())->featured();
    elseif ($route === '/api/products' && $method === 'GET') (new ProductController())->index();
    elseif (preg_match('/^\/api\/products\/(\d+)$/', $route, $matches) && $method === 'GET') (new ProductController())->show((int)$matches[1]);
    
    // Carrinho
    elseif ($route === '/api/cart' && $method === 'GET') (new CartController())->index();
    elseif ($route === '/api/cart/add' && $method === 'POST') (new CartController())->add();
    elseif ($route === '/api/cart/remove' && $method === 'POST') (new CartController())->remove();
    
    // Checkout
    elseif ($route === '/api/checkout' && $method === 'POST') (new OrderController())->checkout();

    // Admin
    elseif ($route === '/api/admin/login' && $method === 'POST') (new AdminAuthController())->login();
    elseif ($route === '/api/admin/dashboard' && $method === 'GET') (new DashboardController())->index();
    elseif ($route === '/api/admin/products' && $method === 'GET') (new AdminProductController())->index();
    elseif ($route === '/api/admin/products' && $method === 'POST') (new AdminProductController())->store();
    elseif ($route === '/api/admin/products/featured' && $method === 'POST') (new AdminProductController())->toggleFeatured();
    elseif ($route === '/api/admin/stock' && $method === 'GET') (new AdminProductController())->stock();
    elseif ($route === '/api/admin/orders' && $method === 'GET') (new AdminOrderController())->index();
    elseif ($route === '/api/admin/orders/status' && $method === 'POST') (new AdminOrderController())->updateStatus();
    
    // Sub_Admin - Categorias
    elseif ($route === '/api/admin/categories' && $method === 'GET') (new CategoryController())->index();
    elseif ($route === '/api/admin/categories' && $method === 'POST') (new CategoryController())->store();
    elseif (preg_match('/^\/api\/admin\/categories\/(\d+)$/', $route, $matches) && $method === 'DELETE') (new CategoryController())->delete((int)$matches[1]);

    else {
        http_response_code(404);
        echo json_encode(['error' => 'Rota não encontrada: ' . $route]);
    }
} catch (\Throwable $e) {
    http_response_code(500);
    echo json_encode([
        'error' => 'Erro interno: ' . $e->getMessage(),
        'file' => $e->getFile(),
        'line' => $e->getLine()
    ]);
}