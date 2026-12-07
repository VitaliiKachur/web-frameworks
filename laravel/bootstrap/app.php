<?php

use Illuminate\Database\QueryException;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        // For API do not redirect guests to a non-existent login page:
        // AuthenticationException is rendered as JSON 401
        $middleware->redirectGuestsTo(
            fn (Request $request) => $request->is('api/*') ? null : '/login'
        );
    })
    ->withExceptions(function (Exceptions $exceptions) {
        $exceptions->shouldRenderJsonWhen(function (Request $request) {
            return $request->is('api/*');
        });

        $exceptions->render(function (QueryException $exception, Request $request) {
            if (!$request->is('api/*')) {
                return null;
            }

            $errorCode = $exception->errorInfo[1] ?? null;

            if ($errorCode === 1062) {
                return response()->json(
                    ['message' => 'Record with this unique value already exists'],
                    Response::HTTP_CONFLICT
                );
            }

            if ($errorCode === 1451) {
                return response()->json(
                    ['message' => 'Record is used by other records and can\'t be deleted'],
                    Response::HTTP_CONFLICT
                );
            }

            return null;
        });
    })->create();
