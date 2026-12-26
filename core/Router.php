<?php

declare(strict_types=1);

namespace Core;

final class Router
{
    /**
     * @var list<array{
     *     method: string,
     *     regex: string,
     *     handler: callable(Request): void,
     *     middlewares: list<callable(Request, callable(Request): void): void>
     * }>
     */
    private array $routes = [];

    /**
     * @param list<callable(Request, callable(Request): void): void> $middlewares
     */
    public function get(string $pattern, callable $handler, array $middlewares = []): void
    {
        $this->add('GET', $pattern, $handler, $middlewares);
    }

    /**
     * @param list<callable(Request, callable(Request): void): void> $middlewares
     */
    public function post(string $pattern, callable $handler, array $middlewares = []): void
    {
        $this->add('POST', $pattern, $handler, $middlewares);
    }

    /**
     * @param list<callable(Request, callable(Request): void): void> $middlewares
     */
    public function put(string $pattern, callable $handler, array $middlewares = []): void
    {
        $this->add('PUT', $pattern, $handler, $middlewares);
    }

    /**
     * @param list<callable(Request, callable(Request): void): void> $middlewares
     */
    public function patch(string $pattern, callable $handler, array $middlewares = []): void
    {
        $this->add('PATCH', $pattern, $handler, $middlewares);
    }

    /**
     * @param list<callable(Request, callable(Request): void): void> $middlewares
     */
    public function delete(string $pattern, callable $handler, array $middlewares = []): void
    {
        $this->add('DELETE', $pattern, $handler, $middlewares);
    }

    /**
     * @param list<callable(Request, callable(Request): void): void> $middlewares
     */
    public function add(string $method, string $pattern, callable $handler, array $middlewares = []): void
    {
        $this->routes[] = [
            'method' => strtoupper($method),
            'regex' => $this->compilePattern($pattern),
            'handler' => $handler,
            'middlewares' => $middlewares,
        ];
    }

    public function dispatch(Request $request): void
    {
        $method = $request->method();
        $path = $this->normalizePath($request->path());
        $allowedMethods = [];

        foreach ($this->routes as $route) {
            if (preg_match($route['regex'], $path, $matches) !== 1) {
                continue;
            }

            $allowedMethods[] = $route['method'];

            if ($route['method'] !== $method) {
                continue;
            }

            $params = [];
            foreach ($matches as $key => $value) {
                if (is_string($key)) {
                    $params[$key] = rawurldecode($value);
                }
            }

            $requestWithParams = $request->withRouteParams($params);

            MiddlewarePipeline::handle(
                $requestWithParams,
                $route['middlewares'],
                static function (Request $req) use ($route): void {
                    ($route['handler'])($req);
                }
            );

            return;
        }

        if ($allowedMethods !== []) {
            $allowed = array_values(array_unique($allowedMethods));
            sort($allowed);
            Response::error('Method Not Allowed', 405, [], [
                'Allow' => implode(', ', $allowed),
            ]);
        }

        Response::error('Not Found', 404);
    }

    private function normalizePath(string $path): string
    {
        return rtrim('/' . ltrim($path, '/'), '/') ?: '/';
    }

    private function compilePattern(string $pattern): string
    {
        $normalized = $this->normalizePath($pattern);
        $parts = preg_split(
            '/(\{[a-zA-Z_][a-zA-Z0-9_]*\})/',
            $normalized,
            -1,
            PREG_SPLIT_DELIM_CAPTURE | PREG_SPLIT_NO_EMPTY
        );

        $regex = '';
        foreach ($parts ?: [] as $part) {
            if (preg_match('/^\{([a-zA-Z_][a-zA-Z0-9_]*)\}$/', $part, $matches) === 1) {
                $regex .= '(?P<' . $matches[1] . '>[^/]+)';
            } else {
                $regex .= preg_quote($part, '#');
            }
        }

        return '#^' . $regex . '$#';
    }
}
