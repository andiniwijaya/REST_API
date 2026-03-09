<?php

class Router {

    private $routes = [];

    public function get($path, $callback, $auth = true) {
        $this->routes['GET'][$this->normalize($path)] = [
            'callback' => $callback,
            'auth' => $auth
        ];
    }

    public function post($path, $callback, $auth = true) {
        $this->routes['POST'][$this->normalize($path)] = [
            'callback' => $callback,
            'auth' => $auth
        ];
    }

    public function put($path, $callback, $auth = true) {
        $this->routes['PUT'][$this->normalize($path)] = [
            'callback' => $callback,
            'auth' => $auth
        ];
    }

    public function delete($path, $callback, $auth = true) {
        $this->routes['DELETE'][$this->normalize($path)] = [
            'callback' => $callback,
            'auth' => $auth
        ];
    }

    private function normalize($path) {
        return '/' . trim($path, '/');
    }

    public function run() {
        $method = $_SERVER['REQUEST_METHOD'];
        $path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
        $path = '/' . trim($path, '/');

        if (!isset($this->routes[$method])) {
            $this->jsonError('Method not allowed', 405);
            return;
        }

        foreach ($this->routes[$method] as $route => $config) {
            $pattern = $this->toRegex($route);

            if (preg_match($pattern, $path, $matches)) {
                array_shift($matches);

                if ($config['auth']) {
                    $this->checkAuth();
                }

                $this->call($config['callback'], $matches);
                return;
            }
        }

        $this->jsonError('Endpoint not found', 404);
    }

    private function toRegex($route) {
        $pattern = preg_replace('/\{[a-zA-Z_]+\}/', '([0-9]+)', $route);
        return '#^' . $pattern . '$#';
    }

    private function call($callback, $params) {
        [$controller, $method] = explode('@', $callback);
        $file = __DIR__ . '/../app/controllers/' . $controller . '.php';
        
        if (!file_exists($file)) {
            $this->jsonError('Controller not found', 500);
            return;
        }

        require_once $file;
        $obj = new $controller();

        if (!method_exists($obj, $method)) {
            $this->jsonError('Method not found', 500);
            return;
        }

        call_user_func_array([$obj, $method], $params);
    }

    private function checkAuth() {
        $headers = getallheaders();
        if (!isset($headers['Authorization'])) {
            $this->jsonError('Unauthorized', 401);
            exit;
        }
    }

    private function jsonError($message, $code) {
        http_response_code($code);
        echo json_encode([
            'status' => 'error',
            'message' => $message
        ]);
    }
}