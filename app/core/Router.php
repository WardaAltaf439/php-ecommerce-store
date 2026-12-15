<?php
class Router
{
    private string $controller = 'HomeController';
    private string $method = 'index';

    public function __construct()
    {
        $url = $this->parseUrl();

        // 1) Controller dhoondo: /products -> ProductsController
        if (!empty($url[0])) {
            if (!preg_match('/^[a-zA-Z]+$/', $url[0])) {
                $this->notFound();
            }

            $name = ucfirst($url[0]) . 'Controller';

            if (!file_exists(APP_ROOT . "/controllers/$name.php")) {
                $this->notFound();
            }

            $this->controller = $name;
            unset($url[0]);
        }

        $controller = new $this->controller();

        // 2) Method dhoondo: /products/show -> show()
        if (isset($url[1])) {
            if (!preg_match('/^[a-zA-Z]+$/', $url[1]) || !is_callable([$controller, $url[1]])) {
                $this->notFound();
            }

            $this->method = $url[1];
            unset($url[1]);
        }

        // 3) Baaki sab parameters: /products/show/3 -> show(3)
        $params = $url ? array_values($url) : [];

        call_user_func_array([$controller, $this->method], $params);
    }

    private function parseUrl(): array
    {
        $url = trim($_GET['url'] ?? '', '/');
        $url = filter_var($url, FILTER_SANITIZE_URL);

        return $url === '' ? [] : explode('/', $url);
    }

    private function notFound(): void
    {
        http_response_code(404);
        require APP_ROOT . '/views/404.php';
        exit;
    }
}