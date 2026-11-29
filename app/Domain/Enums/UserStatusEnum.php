<?php

namespace App\Domain\Enums;

use App\Domain\Exceptions\InvalidUserStatusException;

class UserStatusEnum
{
    const ACTIVE = 'ACTIVE';

    const INACTIVE = 'INACTIVE';

    const PENDING = 'PENDING';

    const BLOCKED = 'BLOCKED';

    public static function values()
    {
        return [
            self::ACTIVE,
            self::INACTIVE,
            self::PENDING,
            self::BLOCKED,
        ];
    }

    public static function isValid($value)
    {
        return in_array($value, self::values(), true);
    }

    public static function ensureIsValid($value)
    {
        if (! self::isValid($value)) {
            throw InvalidUserStatusException::becauseValueIsInvalid($value);
        }
    }
}
