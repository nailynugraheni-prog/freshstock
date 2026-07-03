<?php
declare(strict_types=1);

require_once 'app/bootstrap.php';


use App\Controllers\AuthController;
use App\Controllers\DashboardController;
use App\Controllers\ProductionController;
use App\Core\Auth;

$page = $_GET['page'] ?? (Auth::check() ? 'dashboard' : 'login');

$authController = new AuthController();
$dashboardController = new DashboardController();
$productionController = new ProductionController();

switch ($page) {
    case 'login':
        if (Auth::check()) {
            redirect('index.php?page=dashboard');
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $authController->login();
            break;
        }

        $authController->showLogin();
        break;

    case 'dashboard':
        Auth::requireLogin();
        $dashboardController->index();
        break;

    case 'production':
        Auth::requireLogin();
        $productionController->index();
        break;

    case 'production-store':
        Auth::requireLogin();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            redirect('index.php?page=production');
        }

        $productionController->store();
        break;

    case 'history':
        Auth::requireLogin();
        $productionController->history();
        break;

    case 'logout':
        $authController->logout();
        break;

    default:
        if (Auth::check()) {
            redirect('index.php?page=dashboard');
        }
        redirect('index.php?page=login');
}
