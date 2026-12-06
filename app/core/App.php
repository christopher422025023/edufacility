<?php
// Router sederhana: /controller-name/method/param  ->  ControllerNameController::method(param)
class App
{
    public function __construct()
    {
        $url = isset($_GET['url']) ? explode('/', trim($_GET['url'], '/')) : [];
        $name = $url[0] ?? 'auth';
        $method = $url[1] ?? ($name === 'auth' ? 'login' : 'index');
        $params = array_slice($url, 2);

        // Nama dari URL hanya boleh huruf (dan tanda hubung untuk controller)
        if (!preg_match('/^[a-z]+(-[a-z]+)*$/', $name) || !preg_match('/^[A-Za-z][A-Za-z0-9]*$/', $method)) {
            $this->notFound();
        }

        $class = str_replace(' ', '', ucwords(str_replace('-', ' ', $name))) . 'Controller';

        // Harus class controller dan method yang public
        if (!class_exists($class) || !is_subclass_of($class, 'Controller')
            || !method_exists($class, $method) || !(new ReflectionMethod($class, $method))->isPublic()) {
            $this->notFound();
        }

        call_user_func_array([new $class(), $method], $params);
    }

    private function notFound(): void
    {
        http_response_code(404);
        exit('Halaman tidak ditemukan');
    }
}