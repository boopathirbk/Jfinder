<?php

namespace App\Core;

class View {
    public static function render($view, $data = []) {
        extract($data);
        
        $viewFile = __DIR__ . '/../../templates/' . str_replace('.', '/', $view) . '.php';
        
        if (!file_exists($viewFile)) {
            return "View not found: $viewFile";
        }
        
        ob_start();
        include $viewFile;
        return ob_get_clean();
    }
}
