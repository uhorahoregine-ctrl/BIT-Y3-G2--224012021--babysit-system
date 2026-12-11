<?php
session_start();

require_once __DIR__ . '/config/database.php';

spl_autoload_register(function (string $class): void {
    $prefix = 'App\\';
    if (strncmp($prefix, $class, strlen($prefix)) !== 0) {
        return;
    }
    $path = __DIR__ . '/src/' . str_replace('\\', '/', substr($class, strlen($prefix))) . '.php';
    if (is_file($path)) {
        require_once $path;
    }
});

use App\Controllers\AuthController;
use App\Controllers\BookingController;
use App\Controllers\DashboardController;

$pdo    = getDbConnection();
$route  = $_GET['route'] ?? 'home';
$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';

switch ($route) {
    case 'home':
        $pageTitle = 'Online Baby Sitting Service System';
        require __DIR__ . '/includes/header.php';
        require __DIR__ . '/pages/home.php';
        require __DIR__ . '/includes/footer.php';
        break;

    case 'login':
        $auth = new AuthController($pdo);
        $method === 'POST' ? $auth->login() : $auth->showLogin();
        break;

    case 'register':
        $auth = new AuthController($pdo);
        $method === 'POST' ? $auth->register() : $auth->showRegister();
        break;

    case 'logout':
        (new AuthController($pdo))->logout();
        break;

    case 'bookings':
        $bCtrl = new BookingController($pdo);
        $method === 'POST' ? $bCtrl->create() : $bCtrl->index();
        break;

    case 'dashboard':
        $dCtrl = new DashboardController($pdo);
        $method === 'POST' ? $dCtrl->handlePost() : $dCtrl->index();
        break;

    default:
        http_response_code(404);
        $pageTitle = '404 Not Found';
        require __DIR__ . '/includes/header.php';
        echo '<section class="box"><h2>404 - Page Not Found</h2><p>Route not found.</p></section>';
        require __DIR__ . '/includes/footer.php';
        break;
}