<?php

declare(strict_types=1);

namespace App\Application\Ports\Out;

use App\Domain\Models\UserModel;
use App\Domain\ValueObjects\UserEmail;

interface GetUserByEmailPort
{
    public function getByEmail(UserEmail $email): ?UserModel;
}
