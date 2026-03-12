<?php

class RoleMiddleware implements Middleware {
    /**
     * Handle an incoming request ensuring roles match
     */
    public function handle(callable $next, $args = []) {
        // First ensure user is logged in
        if (!isset($_SESSION['user_id']) || !isset($_SESSION['user_role'])) {
            header('Location: ' . URL_ROOT . '/login');
            exit();
            return false;
        }

        // $args contains the allowed roles
        $allowedRoles = $args;
        $userRole = $_SESSION['user_role'];

        if (!in_array($userRole, $allowedRoles)) {
            // Role not authorized, render 403
            Router::abort(403);
            return false;
        }

        return true;
    }
}
