<?php
class View {
    private static $layout = 'layouts/main';
    
    public static function render($view, $data = []) {
        $viewFile = __DIR__ . '/../views/' . $view . '.php';
        
        if (!file_exists($viewFile)) {
            throw new Exception("视图文件 {$view} 不存在");
        }
        
        extract($data);
        
        $content = self::capture($viewFile, $data);
        
        if (self::$layout) {
            $layoutFile = __DIR__ . '/../views/' . self::$layout . '.php';
            if (file_exists($layoutFile)) {
                require $layoutFile;
            } else {
                echo $content;
            }
        } else {
            echo $content;
        }
    }
    
    public static function renderWithoutLayout($view, $data = []) {
        $currentLayout = self::$layout;
        self::$layout = null;
        self::render($view, $data);
        self::$layout = $currentLayout;
    }
    
    private static function capture($viewFile, $data) {
        extract($data);
        ob_start();
        require $viewFile;
        return ob_get_clean();
    }
    
    public static function setLayout($layout) {
        self::$layout = $layout;
    }
    
    public static function partial($partial, $data = []) {
        $partialFile = __DIR__ . '/../views/' . $partial . '.php';
        if (file_exists($partialFile)) {
            extract($data);
            require $partialFile;
        }
    }
    
    public static function exists($view) {
        return file_exists(__DIR__ . '/../views/' . $view . '.php');
    }
}
