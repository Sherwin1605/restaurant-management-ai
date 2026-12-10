<?php

declare(strict_types=1);

namespace App\Core;

/**
 * Response helpers: JSON, redirect, view and HTTP errors.
 */
final class Response
{
    public static function json(mixed $data, int $status = 200): void
    {
        http_response_code($status);
        header('Content-Type: application/json; charset=utf-8');
        header('X-Content-Type-Options: nosniff');
        echo json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        exit;
    }

    public static function redirect(string $url, int $status = 302): void
    {
        header('Location: ' . $url, true, $status);
        exit;
    }

    public static function view(string $view, array $data = [], string $layout = 'main'): void
    {
        echo View::render($view, $data, $layout);
        exit;
    }

    public static function abort(int $status, string $message = 'Error', array $extra = []): void
    {
        $accept = $_SERVER['HTTP_ACCEPT'] ?? '';
        $wantsJson = str_contains($accept, 'application/json')
            || str_contains($_SERVER['HTTP_X_REQUESTED_WITH'] ?? '', 'XMLHttpRequest')
            || str_contains($_SERVER['CONTENT_TYPE'] ?? '', 'application/json');
        if ($wantsJson) {
            Response::json(['success' => false, 'error' => $message] + $extra, $status);
        }
        http_response_code($status);
        header('Content-Type: text/html; charset=utf-8');
        echo '<!doctype html><html lang="vi"><head><meta charset="utf-8"><title>' . $status . '</title>'
            . '<style>body{font-family:system-ui,sans-serif;max-width:640px;margin:15vh auto;padding:0 20px;color:#222}'
            . 'h1{font-size:2rem}.box{border:1px solid #ddd;border-radius:12px;padding:24px;background:#fff}'
            . '</style></head><body><div class="box"><h1>' . $status . '</h1><p>' . htmlspecialchars($message, ENT_QUOTES, 'UTF-8') . '</p>'
            . '<p><a href="/">Về trang chủ</a></p></div></body></html>';
        exit;
    }
}
