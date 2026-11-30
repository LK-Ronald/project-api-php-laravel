<?php

declare(strict_types=1);

namespace App\Infrastructure\Entrypoint\Http\Exceptions;

use Illuminate\Http\JsonResponse;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

final class ApiRouteNotFoundException extends NotFoundHttpException
{
    public function render(): JsonResponse
    {
        return response()->json(['message' => 'Ruta de la API no encontrada.'], $this->getStatusCode());
    }
}
