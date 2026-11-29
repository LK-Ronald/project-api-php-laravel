<?php

declare(strict_types=1);

namespace App\Domain\ValueObjects;

use App\Domain\Exceptions\InvalidCalificacionActividadEvaluadaException;

class CalificacionActividadEvaluada
{
    private string $value;

    public function __construct(string $value)
    {
        $normalizedValue = trim($value);

        if ($normalizedValue === '') {
            throw InvalidCalificacionActividadEvaluadaException::becauseValueIsEmpty();
        }

        if (mb_strlen($normalizedValue) < 3) {
            throw InvalidCalificacionActividadEvaluadaException::becauseLengthIsTooShort(3);
        }

        if (mb_strlen($normalizedValue) > 100) {
            throw InvalidCalificacionActividadEvaluadaException::becauseLengthIsTooLong(100);
        }

        $this->value = $normalizedValue;
    }

    public function value(): string
    {
        return $this->value;
    }

    public function __toString(): string
    {
        return $this->value;
    }
}
