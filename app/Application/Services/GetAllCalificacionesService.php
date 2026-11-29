<?php

declare(strict_types=1);

namespace App\Application\Services;

use App\Application\Ports\In\GetAllCalificacionesUseCase;
use App\Application\Ports\Out\GetAllCalificacionPort;
use App\Application\Services\Dto\Queries\GetAllCalificacionesQuery;
use App\Domain\Models\CalificacionModel;

final class GetAllCalificacionesService implements GetAllCalificacionesUseCase
{
    private GetAllCalificacionPort $getAllCalificacionPort;

    public function __construct(GetAllCalificacionPort $getAllCalificacionPort)
    {
        $this->getAllCalificacionPort = $getAllCalificacionPort;
    }

    /**
     * @return CalificacionModel[]
     */
    public function execute(GetAllCalificacionesQuery $query): array
    {
        return $this->getAllCalificacionPort->getAll();
    }
}
