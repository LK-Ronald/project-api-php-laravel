<?php

declare(strict_types=1);

namespace App\Application\Ports\In;

use App\Application\Services\Dto\Commands\UpdateCalificacionCommand;
use App\Domain\Models\CalificacionModel;

interface UpdateCalificacionUseCase
{
    public function execute(UpdateCalificacionCommand $command): CalificacionModel;
}
