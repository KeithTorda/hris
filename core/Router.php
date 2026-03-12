<?php

class Router {
    private static $routes = [];

    public static function get($uri, $action, $middleware = []) {
        self::addRoute('GET', $uri, $action, $middleware);
    }

    public static function post($uri, $action, $middleware = []) {
        self::addRoute('POST', $uri, $action, $middleware);
    }

    private static function addRoute($method, $uri, $action, $middleware) {
        // Normalize URI to have leading slash
        $uri = '/' . ltrim($uri, '/');
        self::$routes[$method][$uri] = [
            'action' => $action,
            'middleware' => $middleware
        ];
    }

    public static function dispatch($method, $uri) {
        // Provide spoofing for PUT/DELETE via hidden _method input
        if ($method === 'POST' && isset($_POST['_method'])) {
            $method = strtoupper($_POST['_method']);
        }

        if (isset(self::$routes[$method])) {
            foreach (self::$routes[$method] as $route => $routeData) {
                $action = $routeData['action'];
                $middlewares = $routeData['middleware'];

                // Convert {param} to regex capture groups
                $routeRegex = preg_replace('/\{([a-zA-Z0-9_]+)\}/', '([^/]+)', $route);
                
                // Match the current URI against the route regex
                if (preg_match('#^' . $routeRegex . '$#', $uri, $matches)) {
                    array_shift($matches); // Remove full match

                    // Ensure all middleware passes before firing the action
                    $next = function() use ($action, $matches) {
                        if (is_callable($action)) {
                            call_user_func_array($action, $matches);
                            return;
                        }

                        if (is_array($action)) {
                            $controllerName = $action[0];
                            $methodName = $action[1] ?? 'index';

                            if (class_exists($controllerName)) {
                                $controller = new $controllerName();
                                if (method_exists($controller, $methodName)) {
                                    call_user_func_array([$controller, $methodName], $matches);
                                    return;
                                }
                            }
                        }
                    };

                    // Process middlewares in sequence (onion style), or simple linear iteration
                    // For simplicity in a native skeleton, linear iteration checking for explicit breaks/returns
                    $passed = true;
                    foreach ($middlewares as $mwClass) {
                        // Could be class name or instantiated array like [RoleMiddleware::class, ['admin', 'secretary']]
                        $mwArgs = [];
                        if (is_array($mwClass)) {
                            $mwArgs = $mwClass[1];
                            $mwClass = $mwClass[0];
                        }

                        if (class_exists($mwClass)) {
                            $middlewareObj = new $mwClass();
                            
                            // Native simple approach: if handle() returns false, halt.
                            if ($middlewareObj->handle($next, $mwArgs) === false) {
                                $passed = false;
                                break;
                            }
                        }
                    }

                    // If all middlewares pass (or none exist), trigger the main controller action
                    if ($passed) {
                        $next();
                    }
                    return;
                }
            }
        }

        self::abort(404);
    }

    public static function abort($code = 404) {
        http_response_code($code);
        
        if (file_exists('../views/errors/' . $code . '.php')) {
            require_once '../views/errors/' . $code . '.php';
        } else {
            echo "<h1>{$code} Not Found</h1>";
        }
        exit();
    }
}
