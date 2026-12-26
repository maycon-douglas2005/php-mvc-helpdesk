<?php

declare(strict_types=1);

namespace Core;

final class MiddlewarePipeline
{
    /**
     * @param list<callable(Request, callable(Request): void): void> $middlewares
     * @param callable(Request): void $destination
     */
    public static function handle(Request $request, array $middlewares, callable $destination): void
    {
        $runner = array_reduce(
            array_reverse($middlewares),
            static fn(callable $next, callable $middleware): callable =>
            static function (Request $req) use ($middleware, $next): void {
                $middleware($req, $next);
            },
            $destination
        );

        $runner($request);
    }
}
