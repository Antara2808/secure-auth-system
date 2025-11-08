<?php

class Router {
    private $routes = [];

    public function addRoute($route, $callback) {
        $this->routes[$route] = $callback;
    }

    public function resolve($uri) {
        if (array_key_exists($uri, $this->routes)) {
            return call_user_func($this->routes[$uri]);
        } else {
            // Handle 404
            http_response_code(404);
            echo "Page not found";
        }
    }
}