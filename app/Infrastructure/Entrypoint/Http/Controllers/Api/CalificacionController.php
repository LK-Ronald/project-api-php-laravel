<?php

declare(strict_types=1);

namespace App\Infrastructure\Entrypoint\Http\Controllers\Api;

use App\Application\Ports\In\CreateCalificacionUseCase;
use App\Application\Ports\In\DeleteCalificacionUseCase;
use App\Application\Ports\In\GetAllCalificacionesUseCase;
use App\Application\Ports\In\GetCalificacionByIdUseCase;
use App\Application\Ports\In\UpdateCalificacionUseCase;
use App\Application\Services\Dto\Commands\CreateCalificacionCommand;
use App\Application\Services\Dto\Commands\DeleteCalificacionCommand;
use App\Application\Services\Dto\Commands\UpdateCalificacionCommand;
use App\Application\Services\Dto\Queries\GetAllCalificacionesQuery;
use App\Application\Services\Dto\Queries\GetCalificacionByIdQuery;
use App\Infrastructure\Entrypoint\Http\Requests\CalificacionRequest;
use App\Infrastructure\Entrypoint\Http\Resources\CalificacionResource;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Symfony\Component\HttpFoundation\Response;

final class CalificacionController
{
    public function index(GetAllCalificacionesUseCase $calificaciones): AnonymousResourceCollection
    {
        return CalificacionResource::collection($calificaciones->execute(new GetAllCalificacionesQuery));
    }

    public function show(string $calificacion, GetCalificacionByIdUseCase $calificaciones): CalificacionResource
    {
        return new CalificacionResource($calificaciones->execute(new GetCalificacionByIdQuery($this->id($calificacion))));
    }

    public function store(CalificacionRequest $request, CreateCalificacionUseCase $calificaciones): JsonResponse
    {
        $command = new CreateCalificacionCommand(...$request->commandArguments((int) $request->validated('id')));

        return (new CalificacionResource($calificaciones->execute($command)))->response()->setStatusCode(201);
    }

    public function update(CalificacionRequest $request, string $calificacion, UpdateCalificacionUseCase $calificaciones): CalificacionResource
    {
        $command = new UpdateCalificacionCommand(...$request->commandArguments($this->id($calificacion)));

        return new CalificacionResource($calificaciones->execute($command));
    }

    public function destroy(string $calificacion, DeleteCalificacionUseCase $calificaciones): Response
    {
        $calificaciones->execute(new DeleteCalificacionCommand($this->id($calificacion)));

        return response()->noContent();
    }

    private function id(string $value): int
    {
        $id = filter_var($value, FILTER_VALIDATE_INT, ['options' => ['min_range' => 0]]);
        abort_if($id === false, 404, 'Identificador de calificación inválido.');

        return $id;
    }
}
