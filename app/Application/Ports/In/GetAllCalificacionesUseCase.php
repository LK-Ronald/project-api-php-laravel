<?php

declare(strict_types=1);

namespace App\Application\Ports\In;

use App\Application\Services\Dto\Queries\GetAllCalificacionesQuery;
use App\Domain\Models\CalificacionModel;

interface GetAllCalificacionesUseCase
{
    /**
     * @return CalificacionModel[]
     */
    public function execute(GetAllCalificacionesQuery $query): array;
}
