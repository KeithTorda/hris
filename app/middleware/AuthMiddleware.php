<?php

class AuthMiddleware implements Middleware {
    /**
     * Handle an incoming request
     */
    public function handle(callable $next, $args = []) {
        if (!isset($_SESSION['user_id'])) {
            header('Location: ' . URL_ROOT . '/login');
            exit();
            return false;
        }

        return true;
    }
}
