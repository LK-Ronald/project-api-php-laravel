<?php

declare(strict_types=1);

namespace App\Application\Services\Dto\Queries;

final class GetCalificacionByIdQuery
{
    public function __construct(
        private int $id
    ) {}

    public function id(): int
    {
        return $this->id;
    }
}
