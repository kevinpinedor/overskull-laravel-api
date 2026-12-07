<?php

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
    ->withMiddleware(function (Middleware $middleware): void {
        //
    })
    ->withExceptions(function (Exceptions $exceptions): void {
    $exceptions->shouldRenderJsonWhen(
        fn (Request $request, Throwable $error) =>
            $request->is('api/*') || $request->expectsJson()
    );

    $exceptions->respond(function (Response $response): Response {
        $status = $response->getStatusCode();

        if (! request()->is('api/*') || $status < 400) {
            return $response;
        }

        $original = json_decode((string) $response->getContent(), true);

        $message = match ($status) {
            404 => 'El recurso solicitado no existe.',
            409 => $original['message'] ?? 'Hay un conflicto con los datos actuales.',
            422 => $original['message'] ?? 'Revisa los datos enviados.',
            default => $status >= 500
                ? 'Ocurrió un error interno.'
                : 'No se pudo procesar la solicitud.',
        };

        $headers = $response->headers->all();
        unset($headers['content-type'], $headers['content-length']);

        return response()->json([
            'success' => false,
            'message' => $message,
            'errors' => (object) ($original['errors'] ?? []),
        ], $status, $headers);
    });
})->create();
