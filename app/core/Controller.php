
<?php

class Controller
{
    protected function view(string $path, array $data = []): void
    {
        extract($data);

        require APP_PATH . '/views/' . $path . '.php';
    }

    protected function redirect(string $url): void
    {
        header('Location: ' . BASE_URL . '/' . ltrim($url, '/'));
        exit;
    }
}
