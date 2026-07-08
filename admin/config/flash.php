<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!function_exists('bhcr_set_flash')) {
    function bhcr_set_flash(string $key, string $type, string $message): void
    {
        $_SESSION['bhcr_flash'][$key] = [
            'type' => $type,
            'message' => $message,
        ];
    }
}

if (!function_exists('bhcr_get_flash')) {
    function bhcr_get_flash(string $key): ?array
    {
        if (!isset($_SESSION['bhcr_flash'][$key]) || !is_array($_SESSION['bhcr_flash'][$key])) {
            return null;
        }

        $flash = $_SESSION['bhcr_flash'][$key];
        unset($_SESSION['bhcr_flash'][$key]);

        if (empty($_SESSION['bhcr_flash'])) {
            unset($_SESSION['bhcr_flash']);
        }

        return $flash;
    }
}
