<?php

declare(strict_types=1);

namespace App\Application\Ports\In;

use App\Application\Services\Dto\Commands\CreateCalificacionCommand;
use App\Domain\Models\CalificacionModel;

interface CreateCalificacionUseCase
{
    public function execute(CreateCalificacionCommand $request): CalificacionModel;
}
