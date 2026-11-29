<?php

declare(strict_types=1);

namespace App\Application\Ports\Out;

use App\Domain\Models\CalificacionModel;

interface SaveCalificacionPort
{
    public function save(CalificacionModel $model): CalificacionModel;
}
