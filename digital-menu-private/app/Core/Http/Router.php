<?php
/**
 * HTTP Router
 * PHP 7.4 compatible
 */

class Router
{
    /** @var array */
    private $routes = array();

    /** @var array */
    private $middleware = array();

    /**
     * Register a GET route.
     *
     * @param string $path
     * @param string|array $handler Controller@method or callback
     * @param array $middleware
     * @return void
     */
    public function get($path, $handler, $middleware = array())
    {
        $this->addRoute('GET', $path, $handler, $middleware);
    }

    /**
     * Register a POST route.
     *
     * @param string $path
     * @param string|array $handler
     * @param array $middleware
     * @return void
     */
    public function post($path, $handler, $middleware = array())
    {
        $this->addRoute('POST', $path, $handler, $middleware);
    }

    /**
     * Register a route.
     *
     * @param string $method
     * @param string $path
     * @param string|array $handler
     * @param array $middleware
     * @return void
     */
    private function addRoute($method, $path, $handler, $middleware)
    {
        $this->routes[] = array(
            'method' => $method,
            'path' => $path,
            'handler' => $handler,
            'middleware' => $middleware,
        );
    }

    /**
     * Dispatch the current request.
     *
     * @param string $requestUri
     * @param string $requestMethod
     * @return void
     */
    public function dispatch($requestUri, $requestMethod)
    {
        // Remove query string
        $path = parse_url($requestUri, PHP_URL_PATH);
        $path = rtrim($path, '/') ?: '/';

        foreach ($this->routes as $route) {
            if ($route['method'] !== $requestMethod) {
                continue;
            }

            $params = $this->matchRoute($route['path'], $path);

            if ($params !== false) {
                // Run middleware
                foreach ($route['middleware'] as $mw) {
                    if (is_callable($mw)) {
                        $result = call_user_func($mw);
                        if ($result === false) {
                            return;
                        }
                    }
                }

                // Call handler
                if (is_array($route['handler'])) {
                    list($controller, $method) = $route['handler'];
                    $instance = new $controller();
                    call_user_func_array(array($instance, $method), $params);
                } elseif (is_string($route['handler']) && strpos($route['handler'], '@') !== false) {
                    list($controller, $method) = explode('@', $route['handler'], 2);
                    $instance = new $controller();
                    call_user_func_array(array($instance, $method), $params);
                } elseif (is_callable($route['handler'])) {
                    call_user_func_array($route['handler'], $params);
                }

                return;
            }
        }

        // No route matched
        http_response_code(404);
        echo '404 Not Found';
    }

    /**
     * Match a route pattern against a path.
     *
     * @param string $pattern
     * @param string $path
     * @return array|false
     */
    private function matchRoute($pattern, $path)
    {
        // Convert :param to regex
        $regex = preg_replace('/:(\w+)/', '(?P<$1>[^/]+)', $pattern);
        $regex = '#^' . $regex . '$#';

        if (preg_match($regex, $path, $matches)) {
            $params = array();
            foreach ($matches as $key => $value) {
                if (is_string($key)) {
                    $params[$key] = $value;
                }
            }
            return $params;
        }

        return false;
    }
}
