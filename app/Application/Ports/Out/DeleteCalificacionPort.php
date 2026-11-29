<?php

declare(strict_types=1);

namespace App\Application\Ports\Out;

use App\Domain\ValueObjects\CalificacionId;

interface DeleteCalificacionPort
{
    public function delete(CalificacionId $id): void;
}
