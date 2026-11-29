<?php

declare(strict_types=1);

namespace App\Application\Ports\Out;

use App\Domain\Models\CalificacionModel;
use App\Domain\ValueObjects\CalificacionId;

interface GetCalificacionByIdPort
{
    public function getById(CalificacionId $id): ?CalificacionModel;
}
