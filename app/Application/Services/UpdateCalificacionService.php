<?php

declare(strict_types=1);

namespace App\Application\Services;

use App\Application\Ports\In\UpdateCalificacionUseCase;
use App\Application\Ports\Out\GetCalificacionByIdPort;
use App\Application\Ports\Out\UpdateCalificacionPort;
use App\Application\Services\Dto\Commands\UpdateCalificacionCommand;
use App\Application\Services\Mappers\CalificacionApplicationMapper;
use App\Domain\Exceptions\CalificacionNotFoundException;
use App\Domain\Models\CalificacionModel;
use App\Domain\ValueObjects\CalificacionId;

final class UpdateCalificacionService implements UpdateCalificacionUseCase
{
    private UpdateCalificacionPort $updateCalificacionPort;

    private GetCalificacionByIdPort $getCalificacionByIdPort;

    public function __construct(
        UpdateCalificacionPort $updateCalificacionPort,
        GetCalificacionByIdPort $getCalificacionByIdPort
    ) {
        $this->updateCalificacionPort = $updateCalificacionPort;
        $this->getCalificacionByIdPort = $getCalificacionByIdPort;
    }

    public function execute(UpdateCalificacionCommand $command): CalificacionModel
    {
        $calificacionId = new CalificacionId($command->id());
        $currentCalificacion = $this->getCalificacionByIdPort->getById($calificacionId);

        if ($currentCalificacion === null) {
            throw CalificacionNotFoundException::becauseIdWasNotFound($calificacionId->value());
        }

        $calificacionToUpdate = CalificacionApplicationMapper::fromUpdateCommandToModel($command);
        $updatedCalificacion = $this->updateCalificacionPort->update($calificacionToUpdate);

        return $updatedCalificacion;
    }
}
