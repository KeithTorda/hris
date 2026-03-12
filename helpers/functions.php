<?php

/**
 * Global Helper Functions
 */

if (!function_exists('url')) {
    function url($path = '') {
        return URL_ROOT . '/' . ltrim($path, '/');
    }
}

if (!function_exists('asset')) {
    function asset($path) {
        return URL_ROOT . '/public/assets/' . ltrim($path, '/');
    }
}

if (!function_exists('redirect')) {
    function redirect($path) {
        header('Location: ' . url($path));
        exit();
    }
}

if (!function_exists('escape')) {
    function escape($string) {
        return htmlspecialchars($string, ENT_QUOTES, 'UTF-8');
    }
}

if (!function_exists('dd')) {
    function dd($data) {
        echo '<pre style="background: #1e1e1e; color: #d4d4d4; padding: 10px; border-radius: 5px; z-index: 9999; position: relative;">';
        print_r($data);
        echo '</pre>';
        die();
    }
}

if (!function_exists('hasRole')) {
    function hasRole($roles) {
        $userRole = $_SESSION['user_role'] ?? '';
        if (is_string($roles)) {
            $roles = [$roles];
        }
        return in_array($userRole, $roles);
    }
}
