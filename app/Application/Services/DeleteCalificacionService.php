<?php

declare(strict_types=1);

namespace App\Application\Services;

use App\Application\Ports\In\DeleteCalificacionUseCase;
use App\Application\Ports\Out\DeleteCalificacionPort;
use App\Application\Ports\Out\GetCalificacionByIdPort;
use App\Application\Services\Dto\Commands\DeleteCalificacionCommand;
use App\Application\Services\Mappers\CalificacionApplicationMapper;
use App\Domain\Exceptions\CalificacionNotFoundException;

final class DeleteCalificacionService implements DeleteCalificacionUseCase
{
    private DeleteCalificacionPort $deleteCalificacionPort;

    private GetCalificacionByIdPort $getCalificacionByIdPort;

    public function __construct(
        DeleteCalificacionPort $deleteCalificacionPort,
        GetCalificacionByIdPort $getCalificacionByIdPort
    ) {
        $this->deleteCalificacionPort = $deleteCalificacionPort;
        $this->getCalificacionByIdPort = $getCalificacionByIdPort;
    }

    public function execute(DeleteCalificacionCommand $command): void
    {
        $calificacionId = CalificacionApplicationMapper::fromDeleteCommandToCalificacionId($command);
        $existingCalificacion = $this->getCalificacionByIdPort->getById($calificacionId);

        if ($existingCalificacion === null) {
            throw CalificacionNotFoundException::becauseIdWasNotFound($calificacionId->value());
        }

        $this->deleteCalificacionPort->delete($calificacionId);
    }
}
