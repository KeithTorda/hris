<?php

// Load Config
require_once '../config/config.php';

session_start();

// Load Helpers
require_once '../helpers/functions.php';

// Autoload Core Libraries
spl_autoload_register(function ($className) {
    if (file_exists('../core/' . $className . '.php')) {
        require_once '../core/' . $className . '.php';
    } else if (file_exists('../app/controllers/' . $className . '.php')) {
        require_once '../app/controllers/' . $className . '.php';
    } else if (file_exists('../app/models/' . $className . '.php')) {
        require_once '../app/models/' . $className . '.php';
    } else if (file_exists('../app/middleware/' . $className . '.php')) {
        require_once '../app/middleware/' . $className . '.php';
    }
});

// Boot the application
$app = new App();
$app->run();
