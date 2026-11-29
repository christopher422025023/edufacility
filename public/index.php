<?php
// Front controller: semua request masuk lewat file ini
session_start();
define('APP_PATH', dirname(__DIR__) . '/app');
require_once APP_PATH . '/config/config.php';

spl_autoload_register(function ($class) {
    foreach (['core', 'models', 'controllers'] as $dir) {
        $file = APP_PATH . "/$dir/$class.php";
        if (file_exists($file)) { require_once $file; return; }
    }
});

new App();
