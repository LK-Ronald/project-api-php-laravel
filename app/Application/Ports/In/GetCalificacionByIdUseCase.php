<?php

declare(strict_types=1);

namespace App\Application\Ports\In;

use App\Application\Services\Dto\Queries\GetCalificacionByIdQuery;
use App\Domain\Models\CalificacionModel;

interface GetCalificacionByIdUseCase
{
    public function execute(GetCalificacionByIdQuery $command): CalificacionModel;
}
