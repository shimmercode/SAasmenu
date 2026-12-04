<?php
/**
 * HTTP Router
 */

namespace App\Core\Http;

class Router {
    private array $routes = [];
    private array $currentGroup = [];

    public function get(string $path, $action, array $middleware = []): self {
        return $this->addRoute('GET', $path, $action, $middleware);
    }

    public function post(string $path, $action, array $middleware = []): self {
        return $this->addRoute('POST', $path, $action, $middleware);
    }

    public function put(string $path, $action, array $middleware = []): self {
        return $this->addRoute('PUT', $path, $action, $middleware);
    }

    public function patch(string $path, $action, array $middleware = []): self {
        return $this->addRoute('PATCH', $path, $action, $middleware);
    }

    public function delete(string $path, $action, array $middleware = []): self {
        return $this->addRoute('DELETE', $path, $action, $middleware);
    }

    public function options(string $path, $action, array $middleware = []): self {
        return $this->addRoute('OPTIONS', $path, $action, $middleware);
    }

    public function any(string $path, $action, array $middleware = []): self {
        foreach (['GET', 'POST', 'PUT', 'PATCH', 'DELETE'] as $method) {
            $this->addRoute($method, $path, $action, $middleware);
        }
        return $this;
    }

    private function addRoute(string $method, string $path, $action, array $middleware = []): self {
        $prefix = $this->currentGroup['prefix'] ?? '';
        $fullPath = '/' . trim(trim($prefix, '/') . '/' . trim($path, '/'), '/');
        if ($fullPath === '') {
            $fullPath = '/';
        }

        $groupMiddleware = $this->currentGroup['middleware'] ?? [];
        $allMiddleware = array_values(array_unique(array_merge($groupMiddleware, $middleware)));

        $this->routes[] = [
            'method' => strtoupper($method),
            'path' => $fullPath,
            'action' => $action,
            'middleware' => $allMiddleware,
        ];

        return $this;
    }

    public function group(array $attributes, callable $callback): void {
        $previousGroup = $this->currentGroup;

        $prevPrefix = $previousGroup['prefix'] ?? '';
        $newPrefix = $attributes['prefix'] ?? '';
        $mergedPrefix = trim(trim($prevPrefix, '/') . '/' . trim($newPrefix, '/'), '/');
        $mergedPrefix = $mergedPrefix !== '' ? '/' . $mergedPrefix : '';

        $prevMiddleware = $previousGroup['middleware'] ?? [];
        $newMiddleware = $attributes['middleware'] ?? [];
        $mergedMiddleware = array_merge($prevMiddleware, is_array($newMiddleware) ? $newMiddleware : [$newMiddleware]);

        $this->currentGroup = [
            'prefix' => $mergedPrefix,
            'middleware' => $mergedMiddleware,
        ];

        $callback($this);

        $this->currentGroup = $previousGroup;
    }

    public function dispatch(Request $request): Response {
        $method = $request->method();
        $uri = $request->uri();

        if ($request->hasInvalidJson()) {
            return Response::error('Invalid JSON request body', 400);
        }

        $allowedMethods = [];

        foreach ($this->routes as $route) {
            $pattern = $this->compilePattern($route['path']);

            if (preg_match($pattern, $uri, $matches)) {
                if ($route['method'] !== $method) {
                    $allowedMethods[] = $route['method'];
                    continue;
                }

                $namedParams = [];
                $positionalParams = [];
                foreach ($matches as $key => $value) {
                    if ($key === 0) {
                        continue;
                    }
                    if (is_string($key)) {
                        $namedParams[$key] = $value;
                    } else {
                        $positionalParams[] = $value;
                    }
                }

                $coreHandler = function (Request $req) use ($route, $namedParams, $positionalParams): Response {
                    $result = $this->callAction($route['action'], $req, $namedParams, $positionalParams);
                    if ($result instanceof Response) {
                        return $result;
                    }
                    if (is_string($result)) {
                        return Response::html($result);
                    }
                    return Response::json($result);
                };

                $pipeline = array_reduce(
                    array_reverse($route['middleware']),
                    function ($next, $middlewareClass) {
                        return function (Request $req) use ($middlewareClass, $next) {
                            $middleware = is_object($middlewareClass) ? $middlewareClass : new $middlewareClass();
                            $result = $middleware->handle($req, $next);
                            if ($result instanceof Response) {
                                return $result;
                            }
                            if ($result === false) {
                                return Response::forbidden('Access denied');
                            }
                            if ($result === true || $result === null) {
                                return $next($req);
                            }
                            return $next($req);
                        };
                    },
                    $coreHandler
                );

                return $pipeline($request);
            }
        }

        if (!empty($allowedMethods)) {
            if ($method === 'OPTIONS') {
                return new Response('', 204, [
                    'Allow' => implode(', ', array_unique(array_merge($allowedMethods, ['OPTIONS']))),
                ]);
            }
            return Response::methodNotAllowed($allowedMethods);
        }

        return Response::notFound('Route not found');
    }

    private function compilePattern(string $path): string {
        $pattern = preg_replace('/\{([a-zA-Z_][a-zA-Z0-9_]*)\}/', '(?P<$1>[^/]+)', $path);
        return '#^' . $pattern . '$#';
    }

    private function callAction($action, Request $request, array $namedParams, array $positionalParams) {
        if (is_string($action) && str_contains($action, '@')) {
            [$controller, $method] = explode('@', $action, 2);
            $controllerClass = str_contains($controller, '\\') ? $controller : "App\\Controllers\\{$controller}";
            $action = [$controllerClass, $method];
        }

        if (is_array($action) && count($action) === 2) {
            [$classOrObj, $method] = $action;
            $instance = is_object($classOrObj) ? $classOrObj : new $classOrObj();
            if (!method_exists($instance, $method)) {
                throw new \RuntimeException("Controller method {$method} not found");
            }
            $reflection = new \ReflectionMethod($instance, $method);
            $args = $this->resolveParameters($reflection->getParameters(), $request, $namedParams, $positionalParams);
            return $reflection->invokeArgs($instance, $args);
        }

        if ($action instanceof \Closure || (is_string($action) && function_exists($action))) {
            $reflection = new \ReflectionFunction($action);
            $args = $this->resolveParameters($reflection->getParameters(), $request, $namedParams, $positionalParams);
            return $reflection->invokeArgs($args);
        }

        if (is_callable($action)) {
            return $action($request, ...$positionalParams);
        }

        throw new \RuntimeException('Invalid route action');
    }

    private function resolveParameters(
        array $parameters,
        Request $request,
        array $namedParams,
        array $positionalParams
    ): array {
        $args = [];
        $posIndex = 0;

        foreach ($parameters as $param) {
            $type = $param->getType();
            if ($type instanceof \ReflectionNamedType && !$type->isBuiltin() && $type->getName() === Request::class) {
                $args[] = $request;
                continue;
            }

            $name = $param->getName();
            if (array_key_exists($name, $namedParams)) {
                $rawValue = $namedParams[$name];
            } elseif (array_key_exists($posIndex, $positionalParams)) {
                $rawValue = $positionalParams[$posIndex++];
            } elseif ($param->isDefaultValueAvailable()) {
                $args[] = $param->getDefaultValue();
                continue;
            } else {
                $rawValue = null;
            }

            if ($type instanceof \ReflectionNamedType && $type->isBuiltin() && $rawValue !== null) {
                $rawValue = match ($type->getName()) {
                    'int' => (int)$rawValue,
                    'float' => (float)$rawValue,
                    'bool' => filter_var($rawValue, FILTER_VALIDATE_BOOLEAN),
                    'string' => (string)$rawValue,
                    default => $rawValue,
                };
            }

            $args[] = $rawValue;
        }

        return $args;
    }

    public function getRoutes(): array {
        return $this->routes;
    }
}
