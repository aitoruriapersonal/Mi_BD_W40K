<?php

class Router {
    private array $routes = [];

    public function add(string $method, string $pattern, callable $handler, bool $auth = false, bool $apiKey = false): void {
        $regex = preg_replace('/\{([a-zA-Z_][a-zA-Z0-9_]*)\}/', '(?P<$1>[^/]+)', $pattern);
        $regex = '#^' . $regex . '$#';

        $this->routes[] = [
            'method' => strtoupper($method),
            'regex' => $regex,
            'handler' => $handler,
            'auth' => $auth,
            'apiKey' => $apiKey,
        ];
    }

    public function dispatch(string $method, string $path): void {
        foreach ($this->routes as $route) {
            if ($route['method'] !== strtoupper($method)) {
                continue;
            }

            if (!preg_match($route['regex'], $path, $matches)) {
                continue;
            }

            $params = [];
            foreach ($matches as $key => $value) {
                if (!is_int($key)) {
                    $params[$key] = $value;
                }
            }

            if ($route['auth']) {
                AuthMiddleware::requireAuth();
            }

            if ($route['apiKey']) {
                $apiKey = $_SERVER['HTTP_X_API_KEY'] ?? '';
                $expected = $_ENV['API_KEY_APP_B'] ?? getenv('API_KEY_APP_B') ?: '';
                if ($expected === '' || !hash_equals($expected, $apiKey)) {
                    json_response(['error' => 'API key inválida'], 401);
                    return;
                }
            }

            call_user_func($route['handler'], $params);
            return;
        }

        json_response(['error' => 'Ruta no encontrada'], 404);
    }
}
