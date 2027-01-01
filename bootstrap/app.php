<?php

use App\Http\Middleware\HandleInertiaRequests;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Middleware\AddLinkHeadersForPreloadedAssets;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Symfony\Component\HttpFoundation\Response;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        // Read by the root template before the first paint; not secret.
        $middleware->encryptCookies(except: ['appearance']);

        $middleware->web(append: [
            HandleInertiaRequests::class,
            AddLinkHeadersForPreloadedAssets::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*') || $request->expectsJson(),
        );

        $exceptions->respond(function (Response $response, Throwable $exception, Request $request) {
            $status = $response->getStatusCode();

            if ($status === 419) {
                Inertia::flash('toast', ['kind' => 'error', 'message' => 'Your session expired. Try again.']);

                return back();
            }

            // Keep Laravel's debug page for server errors while developing.
            $handled = app()->hasDebugModeEnabled() ? [403, 404, 429] : [403, 404, 429, 500, 503];

            if (! in_array($status, $handled, true) || $request->is('api/*')) {
                return $response;
            }

            // Some errors, such as too many requests, happen before the
            // middleware has shared the user and the asset version.
            if (Inertia::getShared('auth') === null) {
                $middleware = app(HandleInertiaRequests::class);
                Inertia::version(fn () => $middleware->version($request));
                Inertia::share(rescue(fn () => $middleware->share($request), ['auth' => ['user' => null]], report: false));
            }

            return Inertia::render('Error', ['status' => $status])
                ->toResponse($request)
                ->setStatusCode($status);
        });
    })->create();
