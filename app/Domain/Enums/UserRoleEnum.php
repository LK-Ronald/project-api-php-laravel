<?php

namespace App\Domain\Enums;

use App\Domain\Exceptions\InvalidUserRoleException;

class UserRoleEnum
{
    const ADMIN = 'ADMIN';

    const MEMBER = 'MEMBER';

    const REVIEWER = 'REVIEWER';

    public static function values()
    {
        return [
            self::ADMIN,
            self::MEMBER,
            self::REVIEWER,
        ];
    }

    public static function isValid($value)
    {
        return in_array($value, self::values(), true);
    }

    public static function ensureIsValid($value)
    {
        if (! self::isValid($value)) {
            throw InvalidUserRoleException::becauseValueIsInvalid($value);
        }
    }
}
