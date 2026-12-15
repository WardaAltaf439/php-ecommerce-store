<?php
class Controller
{
    // View ko header aur footer ke saath load karta hai
    protected function view(string $view, array $data = []): void
    {
        $file = APP_ROOT . "/views/$view.php";

        if (!file_exists($file)) {
            
            die('View not found: ' . e($file));
        }

        extract($data);

        require APP_ROOT . '/views/layouts/header.php';
        require $file;
        require APP_ROOT . '/views/layouts/footer.php';
    }
}