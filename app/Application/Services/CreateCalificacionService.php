<?php

declare(strict_types=1);

namespace App\Application\Services;

use App\Application\Ports\In\CreateCalificacionUseCase;
use App\Application\Ports\Out\SaveCalificacionPort;
use App\Application\Services\Dto\Commands\CreateCalificacionCommand;
use App\Application\Services\Mappers\CalificacionApplicationMapper;
use App\Domain\Models\CalificacionModel;

final class CreateCalificacionService implements CreateCalificacionUseCase
{
    private SaveCalificacionPort $saveCalificacionPort;

    public function __construct(SaveCalificacionPort $saveCalificacionPort)
    {
        $this->saveCalificacionPort = $saveCalificacionPort;
    }

    public function execute(CreateCalificacionCommand $command): CalificacionModel
    {
        $calificacion = CalificacionApplicationMapper::fromCreateCommandToModel($command);

        return $this->saveCalificacionPort->save($calificacion);
    }
}
