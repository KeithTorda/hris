<?php

class Controller {
    /**
     * Load a model
     */
    protected function model($model) {
        // Require model file
        require_once '../app/models/' . $model . '.php';
        
        // Return instantiated model
        return new $model();
    }

    /**
     * Load a view, rendering within the master layout
     */
    protected function view($view, $data = [], $layout = 'main') {
        View::render($view, $data, $layout);
    }

    /**
     * Return JSON response
     */
    protected function json($data, $status = 200) {
        header('Content-Type: application/json');
        http_response_code($status);
        echo json_encode($data);
        exit();
    }

    /**
     * Redirect helper
     */
    protected function redirect($url) {
        header('Location: ' . URL_ROOT . '/' . ltrim($url, '/'));
        exit();
    }
}
