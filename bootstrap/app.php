<?php

use App\Domain\Exceptions\CalificacionNotFoundException;
use App\Domain\Exceptions\InvalidCredentialsException;
use App\Domain\Exceptions\UserAlreadyExistsException;
use App\Domain\Exceptions\UserNotFoundException;
use App\Infrastructure\Entrypoint\Http\Exceptions\ApiRouteNotFoundException;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Exception\HttpExceptionInterface;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        //
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request): bool => $request->is('api/*') || $request->expectsJson(),
        );

        $exceptions->map(function (NotFoundHttpException $error): NotFoundHttpException {
            $request = request();

            if ($request->is('api', 'api/*') && $request->route() === null) {
                return new ApiRouteNotFoundException(previous: $error);
            }

            return $error;
        });

        $exceptions->render(function (HttpExceptionInterface $error, Request $request): ?JsonResponse {
            $status = $error->getStatusCode();
            if (! $request->is('api', 'api/*') || $status >= 500) {
                return null;
            }

            $message = match ($status) {
                404 => 'Registro no encontrado.',
                405 => 'Método HTTP no permitido.',
                default => $error->getMessage() ?: (Response::$statusTexts[$status] ?? 'Error de la solicitud.'),
            };

            return response()->json(['message' => $message], $status, $error->getHeaders());
        });

        $exceptions->render(function (Throwable $error, Request $request): ?JsonResponse {
            if (! $request->is('api/v1/*')) {
                return null;
            }

            return match (true) {
                $error instanceof InvalidCredentialsException => response()->json(
                    ['message' => 'Credenciales incorrectas o cuenta no activa.'], 401, ['WWW-Authenticate' => 'Bearer'],
                ),
                $error instanceof UserNotFoundException,
                $error instanceof CalificacionNotFoundException => response()->json(['message' => $error->getMessage()], 404),
                $error instanceof UserAlreadyExistsException,
                $error instanceof UniqueConstraintViolationException => response()->json(['message' => 'El registro ya existe.'], 409),
                $error instanceof InvalidArgumentException
                    && str_starts_with($error::class, 'App\\Domain\\Exceptions\\') => response()->json(['message' => $error->getMessage()], 422),
                $error instanceof ValidationException => null,
                default => response()->json(['message' => 'Error interno del servidor.'], 500),
            };
        });
    })->create();
