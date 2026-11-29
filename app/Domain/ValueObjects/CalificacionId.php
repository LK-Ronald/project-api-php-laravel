<?php

declare(strict_types=1);

namespace App\Domain\ValueObjects;

use App\Domain\Exceptions\InvalidCalificacionIdException;

class CalificacionId
{
    private int $id;

    public function __construct(int $id)
    {
        self::validateId($id);
        $this->id = $id;
    }

    private function validateId(int $value): void
    {
        if ($value < 0) {
            throw InvalidCalificacionIdException::becauseIdIsNegative();
        }
    }

    public function value(): int
    {
        return $this->id;
    }

    public function __toString()
    {
        return $this->id;
    }
}
