<?php

declare(strict_types=1);

namespace App\Application\Ports\Out;

use App\Domain\Models\CalificacionModel;

interface GetAllCalificacionPort
{
    /**
     * @return CalificacionModel[]
     */
    public function getAll(): array;
}
