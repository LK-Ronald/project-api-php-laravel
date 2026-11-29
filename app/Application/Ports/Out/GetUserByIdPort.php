<?php

declare(strict_types=1);

namespace App\Application\Ports\Out;

use App\Domain\Models\UserModel;
use App\Domain\ValueObjects\UserId;

interface GetUserByIdPort
{
    public function getById(UserId $userId): ?UserModel;
}
