<?php
class Router
{
    private array $routes = [];

    public function addRoute(string $method, string $path, callable $handler): void
    {
        // У навчальному роутері є лише один параметр — додатний {id}.
        $pattern = preg_quote($path, '~');
        $pattern = str_replace('\{id\}', '([1-9][0-9]*)', $pattern);
        $this->routes[] = [$method, '~\A' . $pattern . '\z~', $handler];
    }

    public function handleRequest(string $method, string $path): void
    {
        $allowed = [];
        foreach ($this->routes as [$routeMethod, $pattern, $handler]) {
            if (!preg_match($pattern, $path, $matches)) {
                continue;
            }
            if ($method !== $routeMethod) {
                $allowed[] = $routeMethod;
                continue;
            }
            if (isset($matches[1])) {
                $id = filter_var($matches[1], FILTER_VALIDATE_INT);
                if ($id === false) {
                    http_response_code(404);
                    echo 'Запис не знайдено.';
                    return;
                }
                $handler($id);
            } else {
                $handler();
            }
            return;
        }
        if ($allowed !== []) {
            http_response_code(405);
            header('Allow: ' . implode(', ', array_unique($allowed)));
            echo 'Метод запиту не підтримується.';
        } else {
            http_response_code(404);
            echo 'Маршрут не знайдено.';
        }
    }
}
