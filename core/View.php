<?php

class View {
    /**
     * Render a view wrapped in a layout
     */
    public static function render($view, $data = [], $layout = 'main') {
        // Extract data to variables for use in view
        extract($data);

        // Path to the view file
        $viewFile = '../views/' . $view . '.php';

        if (file_exists($viewFile)) {
            // Start output buffering
            ob_start();
            
            // Require view file, its output goes to the buffer
            require $viewFile;
            
            // Get content and clean buffer
            $content = ob_get_clean();

            // Load the layout and inject the content
            if ($layout && file_exists('../views/layouts/' . $layout . '.php')) {
                require '../views/layouts/' . $layout . '.php';
            } else {
                // If no layout, just echo the content
                echo $content;
            }
        } else {
            die("View does not exist: {$view}");
        }
    }

    /**
     * Render a reusable component
     */
    public static function component($name, $props = []) {
        extract($props);
        $componentFile = '../views/components/' . $name . '.php';

        if (file_exists($componentFile)) {
            require $componentFile;
        } else {
            echo "<!-- Component missing: {$name} -->";
        }
    }

    /**
     * Render a partial view directly
     */
    public static function partial($name, $data = []) {
        extract($data);
        $partialFile = '../views/partials/' . $name . '.php';

        if (file_exists($partialFile)) {
            require $partialFile;
        } else {
            echo "<!-- Partial missing: {$name} -->";
        }
    }
}
