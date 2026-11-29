<?php

declare(strict_types=1);

namespace App\Application\Ports\Out;

use App\Domain\Models\CalificacionModel;

interface UpdateCalificacionPort
{
    public function update(CalificacionModel $model): CalificacionModel;
}
