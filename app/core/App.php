<?php

class App
{
    public function __construct()
    {
        // Mengambil URL
        $url = isset($_GET['url'])
            ? explode('/', trim($_GET['url'], '/'))
            : [];

        // Menentukan controller
        $name = $url[0] ?? 'auth';

        // Membuat nama class controller
        $class = ucfirst($name) . 'Controller';

        // Menentukan method
        $method = $url[1] ?? ($name == 'auth' ? 'login' : 'index');

        // Mengambil parameter URL
        $params = array_slice($url, 2);

        // Memeriksa controller dan method
        if (!class_exists($class) || !method_exists($class, $method)) {
            http_response_code(404);
            exit('Halaman tidak ditemukan');
        }

        // Menjalankan controller dan method
        call_user_func_array([new $class(), $method], $params);
    }
}