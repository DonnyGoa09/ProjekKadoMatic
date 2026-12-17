<?php

use App\Http\Middleware\PublicSecurityHeaders;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->trustProxies(at: env('TRUSTED_PROXIES', '127.0.0.1'));
        $middleware->web(append: [Inertia\Middleware::class, PublicSecurityHeaders::class]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*') || $request->expectsJson(),
        );

        $exceptions->respond(function (Response $response, Throwable $exception, Request $request): Response {
            if ($response->getStatusCode() !== 404 || $request->is('api/*') || $request->expectsJson()) {
                return $response;
            }

            return Inertia\Inertia::render('NotFound', [
                'seo' => [
                    'title' => 'Halaman tidak ditemukan · KadoMatic',
                    'description' => 'Halaman yang dicari tidak tersedia.',
                    'robots' => 'noindex,nofollow',
                ],
            ])->toResponse($request)->setStatusCode(404);
        });
    })->create();
