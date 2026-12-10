<?php

declare(strict_types=1);

$requestPath = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
if ($requestPath === '/api' || str_starts_with($requestPath, '/api/')) {
    require __DIR__ . '/../api/index.php';
    exit;
}

require __DIR__ . '/../app/bootstrap.php';

use App\Controllers\AccountController;
use App\Controllers\AiController;
use App\Controllers\AuthController;
use App\Controllers\BookingController;
use App\Controllers\ComboController;
use App\Controllers\HomeController;
use App\Controllers\MenuController;
use App\Controllers\Admin\BookingController as AdminBookingController;
use App\Controllers\Admin\DashboardController;
use App\Controllers\Admin\InventoryController;
use App\Controllers\Admin\MenuController as AdminMenuController;
use App\Controllers\Admin\OrderController as AdminOrderController;
use App\Controllers\Admin\ReportController;
use App\Controllers\Admin\StaffController;
use App\Controllers\Admin\SettingController;
use App\Core\Request;
use App\Core\Router;

$router = new Router();

$router->get('/', [HomeController::class, 'index']);
$router->get('/menu', [MenuController::class, 'index']);
$router->get('/menu/{id}', [MenuController::class, 'show']);
$router->get('/combos', [ComboController::class, 'index']);

$router->get('/bookings', [BookingController::class, 'my']);
$router->get('/bookings/create', [BookingController::class, 'create']);
$router->post('/bookings', [BookingController::class, 'store']);
$router->post('/bookings/{id}/cancel', [BookingController::class, 'cancel']);

$router->get('/ai', [AiController::class, 'index']);
$router->get('/ai/history', [AiController::class, 'history']);

$router->get('/login', [AuthController::class, 'login']);
$router->post('/login', [AuthController::class, 'authenticate']);
$router->get('/register', [AuthController::class, 'register']);
$router->post('/register', [AuthController::class, 'store']);
$router->post('/logout', [AuthController::class, 'logout']);

$router->get('/profile', [AccountController::class, 'profile']);
$router->post('/profile', [AccountController::class, 'updateProfile']);
$router->post('/profile/password', [AccountController::class, 'updatePassword']);

$router->get('/admin', [DashboardController::class, 'index']);
$router->get('/admin/menu', [AdminMenuController::class, 'index']);
$router->get('/admin/menu/create', [AdminMenuController::class, 'create']);
$router->post('/admin/menu', [AdminMenuController::class, 'store']);
$router->get('/admin/menu/{id}/edit', [AdminMenuController::class, 'edit']);
$router->post('/admin/menu/{id}', [AdminMenuController::class, 'update']);
$router->post('/admin/menu/{id}/toggle', [AdminMenuController::class, 'toggle']);

$router->get('/admin/bookings', [AdminBookingController::class, 'index']);
$router->get('/admin/bookings/{id}', [AdminBookingController::class, 'show']);
$router->post('/admin/bookings/{id}/status', [AdminBookingController::class, 'updateStatus']);

$router->get('/admin/orders', [AdminOrderController::class, 'index']);
$router->get('/admin/orders/{id}', [AdminOrderController::class, 'show']);
$router->post('/admin/orders/{id}/status', [AdminOrderController::class, 'updateStatus']);

$router->get('/admin/staff', [StaffController::class, 'index']);
$router->get('/admin/staff/shifts', [StaffController::class, 'shifts']);
$router->post('/admin/staff/shifts', [StaffController::class, 'storeShift']);
$router->get('/admin/staff/create', [StaffController::class, 'create']);
$router->post('/admin/staff', [StaffController::class, 'store']);
$router->get('/admin/staff/{id}/edit', [StaffController::class, 'edit']);
$router->post('/admin/staff/{id}', [StaffController::class, 'update']);

$router->get('/admin/inventory', [InventoryController::class, 'index']);
$router->get('/admin/inventory/movements', [InventoryController::class, 'movements']);
$router->post('/admin/inventory/movements', [InventoryController::class, 'storeMovement']);

$router->get('/admin/reports', [ReportController::class, 'index']);
$router->get('/admin/reports/export', [ReportController::class, 'export']);

$router->get('/admin/settings', [SettingController::class, 'index']);
$router->post('/admin/settings', [SettingController::class, 'update']);

$router->dispatch((new Request())->method(), (new Request())->path());
