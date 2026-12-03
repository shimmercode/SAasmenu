<?php
namespace App\Core\Http;

class Router {
    private array $routes = [];
    private array $middleware = [];
    private array $groupStack = [];
    
    public function get(string $uri, $action): self {
        return $this->addRoute('GET', $uri, $action);
    }
    
    public function post(string $uri, $action): self {
        return $this->addRoute('POST', $uri, $action);
    }
    
    public function put(string $uri, $action): self {
        return $this->addRoute('PUT', $uri, $action);
    }
    
    public function delete(string $uri, $action): self {
        return $this->addRoute('DELETE', $uri, $action);
    }
    
    public function group(array $attributes, callable $callback): void {
        $this->groupStack[] = $attributes;
        $callback($this);
        array_pop($this->groupStack);
    }
    
    public function middleware(string $middleware): void {
        $lastIndex = count($this->groupStack) - 1;
        if ($lastIndex >= 0) {
            $this->groupStack[$lastIndex]['middleware'][] = $middleware;
        }
    }
    
    public function prefix(string $prefix): void {
        $lastIndex = count($this->groupStack) - 1;
        if ($lastIndex >= 0) {
            $this->groupStack[$lastIndex]['prefix'] = ($this->groupStack[$lastIndex]['prefix'] ?? '') . $prefix;
        }
    }
    
    private function addRoute(string $method, string $uri, $action): self {
        $prefix = '';
        $middleware = [];
        
        foreach ($this->groupStack as $group) {
            $prefix .= $group['prefix'] ?? '';
            $middleware = array_merge($middleware, $group['middleware'] ?? []);
        }
        
        $uri = $prefix . $uri;
        
        $this->routes[] = [
            'method' => $method,
            'uri' => $this->normalizeUri($uri),
            'action' => $action,
            'middleware' => $middleware,
        ];
        
        return $this;
    }
    
    private function normalizeUri(string $uri): string {
        return '/' . trim($uri, '/');
    }
    
    public function dispatch(Request $request): Response {
        $uri = $request->uri();
        $method = $request->method();
        
        foreach ($this->routes as $route) {
            if ($route['method'] !== $method) continue;
            
            $pattern = $this->compilePattern($route['uri']);
            if (preg_match($pattern, $uri, $matches)) {
                array_shift($matches);
                
                // Run middleware
                foreach ($route['middleware'] as $middlewareClass) {
                    $middleware = new $middlewareClass();
                    $result = $middleware->handle($request, function($req) { return true; });
                    if ($result === false) {
                        return Response::forbidden('Access denied');
                    }
                }
                
                return $this->callAction($route['action'], $matches);
            }
        }
        
        return Response::notFound('Route not found');
    }
    
    private function compilePattern(string $uri): string {
        $pattern = preg_replace('/\{([a-z_]+)\}/', '(?P<$1>[^/]+)', $uri);
        return '#^' . $pattern . '$#';
    }
    
    private function callAction($action, array $params): Response {
        if (is_string($action) && strpos($action, '@') !== false) {
            [$controller, $method] = explode('@', $action);
            $instance = new $controller();
            return call_user_func_array([$instance, $method], $params);
        }
        
        if (is_callable($action)) {
            return call_user_func_array($action, $params);
        }
        
        return Response::serverError('Invalid route action');
    }
}
