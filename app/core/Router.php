<?php
namespace App\Core;

class Router
{
    private array $routes = [];

    public function get(string $pattern, array $handler): void
    {
        $this->add('GET', $pattern, $handler);
    }

    public function post(string $pattern, array $handler): void
    {
        $this->add('POST', $pattern, $handler);
    }

    private function add(string $method, string $pattern, array $handler): void
    {
        $quoted = preg_quote($pattern, '#');
        $regex = preg_replace('/\\\\\{([a-zA-Z_][a-zA-Z0-9_]*)\\\\\}/', '(?P<$1>[0-9]+)', $quoted);
        $this->routes[] = [
            'method' => $method,
            'regex' => '#^' . $regex . '/?$#',
            'handler' => $handler,
        ];
    }

    public function dispatch(string $method, string $path): void
    {
        foreach ($this->routes as $route) {
            if ($route['method'] !== $method) {
                continue;
            }

            if (preg_match($route['regex'], $path, $matches)) {
                [$controllerClass, $action] = $route['handler'];
                $controller = new $controllerClass();
                $parameters = [];
                foreach ($matches as $key => $value) {
                    if (is_string($key)) {
                        $parameters[] = (int) $value;
                    }
                }
                call_user_func_array([$controller, $action], $parameters);
                return;
            }
        }

        http_response_code(404);
        $controller = new BaseController();
        $controller->render('errors/404', ['pageTitle' => 'Không tìm thấy trang']);
    }
}
