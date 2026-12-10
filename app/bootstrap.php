<?php

declare(strict_types=1);

define('ROOT', dirname(__DIR__));

require ROOT . '/vendor/autoload.php';

use App\Core\Env;
use App\Core\DatabaseSessionHandler;

Env::load(ROOT . '/.env');

require ROOT . '/app/Helpers.php';

date_default_timezone_set(Env::get('APP_TIMEZONE', 'Asia/Ho_Chi_Minh') ?? 'Asia/Ho_Chi_Minh');
error_reporting(E_ALL);
ini_set('display_errors', Env::getBool('APP_DEBUG', true) ? '1' : '0');

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_set_save_handler(new DatabaseSessionHandler(), true);
    session_set_cookie_params([
        'httponly' => true,
        'samesite' => 'Lax',
        'secure' => Env::getBool('APP_HTTPS', false),
        'path' => '/',
    ]);
    session_start();
}

header('X-Content-Type-Options: nosniff');
header('X-Frame-Options: SAMEORIGIN');
header('Referrer-Policy: strict-origin-when-cross-origin');
