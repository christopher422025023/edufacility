<?php
// Router sederhana: /controller-name/method/param  ->  ControllerNameController::method(param)
class App
{
    public function __construct()
    {
        $url = isset($_GET['url']) ? explode('/', trim($_GET['url'], '/')) : [];
        $name = $url[0] ?? 'auth';
        $class = str_replace(' ', '', ucwords(str_replace('-', ' ', $name))) . 'Controller';
        $method = $url[1] ?? ($name === 'auth' ? 'login' : 'index');
        $params = array_slice($url, 2);

        if (!class_exists($class) || !method_exists($class, $method)) {
            http_response_code(404);
            exit('Halaman tidak ditemukan');
        }
        call_user_func_array([new $class(), $method], $params);
    }
}
