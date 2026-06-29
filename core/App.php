<?php
class App {
    private $router;
    
    public function __construct() {
        $this->router = new Router();
    }
    
    public function run() {
        // 检查是否已安装
        if (!file_exists(__DIR__ . '/../config.php') || !defined('DB_NAME') || DB_NAME === '') {
            // 如果未安装，重定向到 setup.php
            if (strpos($_SERVER['REQUEST_URI'], 'setup.php') === false) {
                redirect('setup.php');
            }
        }
        
        $this->router->dispatch();
    }
}
