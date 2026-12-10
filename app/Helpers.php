<?php

declare(strict_types=1);

use App\Core\Auth;
use App\Core\CSRF;
use App\Core\Env;
use App\Core\Flash;

if (!function_exists('e')) {
    function e(mixed $value): string
    {
        return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    }
}

if (!function_exists('url')) {
    function url(string $path = ''): string
    {
        $base = Env::get('APP_URL');
        $base = $base !== null ? rtrim($base, '/') : '';

        $isLocalBase = $base === ''
            || preg_match('#^https?://(localhost|127\.0\.0\.1|0\.0\.0\.0)(:\d+)?$#i', $base) === 1;

        if ($isLocalBase) {
            $scheme = 'http';
            if (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== '' && $_SERVER['HTTPS'] !== 'off') {
                $scheme = 'https';
            }
            if (isset($_SERVER['HTTP_X_FORWARDED_PROTO'])) {
                $forwarded = strtolower(trim(explode(',', (string) $_SERVER['HTTP_X_FORWARDED_PROTO'])[0]));
                if ($forwarded === 'https' || $forwarded === 'http') {
                    $scheme = $forwarded;
                }
            }
            if ((int) ($_SERVER['SERVER_PORT'] ?? 0) === 443) {
                $scheme = 'https';
            }

            $host = $_SERVER['HTTP_X_FORWARDED_HOST']
                ?? $_SERVER['HTTP_HOST']
                ?? $_SERVER['SERVER_NAME']
                ?? 'localhost';
            $host = trim(explode(',', (string) $host)[0]);

            $base = $scheme . '://' . $host;
        }

        return $base . '/' . ltrim($path, '/');
    }
}

if (!function_exists('asset')) {
    function asset(string $path): string
    {
        return url('assets/' . ltrim($path, '/'));
    }
}

if (!function_exists('format_money')) {
    function format_money(mixed $amount): string
    {
        return number_format((float) $amount, 0, ',', '.') . ' VND';
    }
}

if (!function_exists('format_money_short')) {
    function format_money_short(mixed $amount): string
    {
        $value = (float) $amount;
        if ($value >= 1000000) {
            return number_format($value / 1000000, 1, ',', '.') . 'tr';
        }
        if ($value >= 1000) {
            return number_format($value / 1000, 0, ',', '.') . 'k';
        }
        return number_format($value, 0, ',', '.');
    }
}

if (!function_exists('format_date')) {
    function format_date(mixed $value, string $format = 'd/m/Y'): string
    {
        if ($value === null || $value === '') {
            return '';
        }
        $timestamp = is_numeric($value) ? (int) $value : strtotime((string) $value);
        return $timestamp ? date($format, $timestamp) : (string) $value;
    }
}

if (!function_exists('format_datetime')) {
    function format_datetime(mixed $value, string $format = 'd/m/Y H:i'): string
    {
        return format_date($value, $format);
    }
}

if (!function_exists('old')) {
    function old(string $key, string $default = ''): string
    {
        return Flash::old($key, $default);
    }
}

if (!function_exists('csrf_field')) {
    function csrf_field(): string
    {
        return CSRF::field();
    }
}

if (!function_exists('csrf_token')) {
    function csrf_token(): string
    {
        return \App\Core\CSRF::token();
    }
}

if (!function_exists('selected')) {
    function selected(mixed $selected, mixed $current): string
    {
        return ((string) $selected === (string) $current) ? 'selected' : '';
    }
}

if (!function_exists('checked')) {
    function checked(mixed $checked, mixed $current): string
    {
        return ((int) $checked === (int) $current) ? 'checked' : '';
    }
}

if (!function_exists('status_badge')) {
    function status_badge(string $status): string
    {
        $map = [
            'pending' => 'bg-warning text-dark',
            'confirmed' => 'bg-info text-dark',
            'seated' => 'bg-primary text-white',
            'served' => 'bg-primary text-white',
            'preparing' => 'bg-warning text-dark',
            'completed' => 'bg-success text-white',
            'paid' => 'bg-success text-white',
            'cancelled' => 'bg-danger text-white',
            'no_show' => 'bg-secondary text-white',
            'failed' => 'bg-danger text-white',
            'open' => 'bg-warning text-dark',
            'active' => 'bg-success text-white',
            'inactive' => 'bg-secondary text-white',
            'scheduled' => 'bg-info text-dark',
            'worked' => 'bg-success text-white',
            'absent' => 'bg-danger text-white',
            'table' => 'bg-primary text-white',
            'party' => 'bg-success text-white',
            'dine_in' => 'bg-primary text-white',
            'takeaway' => 'bg-info text-dark',
            'event' => 'bg-success text-white',
            'sepay' => 'bg-dark text-white',
            'cash' => 'bg-success text-white',
            'transfer' => 'bg-info text-dark',
            'manual' => 'bg-secondary text-white',
            'sandbox' => 'bg-warning text-dark',
            'production' => 'bg-success text-white',
        ];
        $class = $map[strtolower($status)] ?? 'bg-secondary text-white';
        return '<span class="badge ' . $class . '">' . e($status) . '</span>';
    }
}

if (!function_exists('truncate')) {
    function truncate(string $text, int $length = 120): string
    {
        return mb_strlen($text) <= $length ? $text : mb_substr($text, 0, $length - 1) . '…';
    }
}

if (!function_exists('current_user_name')) {
    function current_user_name(): string
    {
        $user = Auth::user();
        return $user ? (string) $user['full_name'] : '';
    }
}

if (!function_exists('current_user_role')) {
    function current_user_role(): string
    {
        $user = Auth::user();
        return $user ? (string) $user['role'] : '';
    }
}

if (!function_exists('can')) {
    function can(string $permission): bool
    {
        return Auth::can($permission);
    }
}

if (!function_exists('nl2br_e')) {
    function nl2br_e(?string $text): string
    {
        return nl2br(e((string) $text), false);
    }
}
