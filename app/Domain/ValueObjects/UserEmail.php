<?php

namespace App\Domain\ValueObjects;

use App\Domain\Exceptions\InvalidUserEmailException;

class UserEmail
{
    private $value;

    public function __construct($value)
    {
        $normalizedValue = trim((string) $value);

        if ($normalizedValue === '') {
            throw InvalidUserEmailException::becauseValueIsEmpty();
        }

        if (! filter_var($normalizedValue, FILTER_VALIDATE_EMAIL)) {
            throw InvalidUserEmailException::becauseFormatIsInvalid($normalizedValue);
        }

        $this->value = strtolower($normalizedValue);
    }

    public function value()
    {
        return $this->value;
    }

    public function equals(UserEmail $other)
    {
        return $this->value === $other->value();
    }

    public function __toString()
    {
        return $this->value;
    }
}
