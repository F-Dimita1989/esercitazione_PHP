<?php

class Router
{
    private $routes = [];

    public function get($path, $callback, $middleware = null)
    {
        $this->routes['GET'][] = [$path, $callback, $middleware];
    }

    public function post($path, $callback, $middleware = null)
    {
        $this->routes['POST'][] = [$path, $callback, $middleware];
    }

    public function resolve()
    {
        $method = $_SERVER['REQUEST_METHOD'];

        // Normalizza il path richiesto rispetto alla base dell'app.
        $uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
        $uri = trim($uri, '/');

        $basePath = trim(BASE_URL ?? '', '/');

        if ($basePath !== '') {
            if ($uri === $basePath) {
                $uri = '';
            } elseif (str_starts_with($uri, $basePath . '/')) {
                $uri = substr($uri, strlen($basePath) + 1);
            }

            $uri = trim($uri, '/');
        }

        if ($uri === 'index.php' || str_ends_with($uri, '/index.php')) {
            $uri = trim(str_replace('/index.php', '', $uri), '/');
        }

        foreach ($this->routes[$method] as [$route, $callback, $middleware]) {

            $routePattern = preg_replace('#\{[a-zA-Z0-9_]+\}#', '([0-9]+)', $route);
            $routePattern = "#^" . trim($routePattern, '/') . "$#";

            if (preg_match($routePattern, $uri, $matches)) {

                array_shift($matches);

                if ($middleware) {
                    $middleware::handle();
                }

                return call_user_func_array($callback, $matches);
            }
        }

        http_response_code(404);
        echo "404 - route non trovata: " . $uri;
    }
}