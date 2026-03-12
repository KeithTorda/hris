<?php

class App {
    public function __construct() {
        // Load defined routes
        require_once '../app/routes.php';
    }

    public function run() {
        $url = $this->getUrl();
        $method = $_SERVER['REQUEST_METHOD'];

        // Delegate routing logic to the Router
        Router::dispatch($method, $url);
    }

    private function getUrl() {
        if (isset($_GET['url'])) {
            $url = rtrim($_GET['url'], '/');
            $url = filter_var($url, FILTER_SANITIZE_URL);
            return '/' . $url;
        }
        return '/';
    }
}
