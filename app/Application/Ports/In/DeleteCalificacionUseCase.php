<?php

declare(strict_types=1);

namespace App\Application\Ports\In;

use App\Application\Services\Dto\Commands\DeleteCalificacionCommand;

interface DeleteCalificacionUseCase
{
    public function execute(DeleteCalificacionCommand $command): void;
}
