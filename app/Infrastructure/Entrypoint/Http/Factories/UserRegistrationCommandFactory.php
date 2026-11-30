<?php

declare(strict_types=1);

namespace App\Infrastructure\Entrypoint\Http\Factories;

use App\Application\Services\Dto\Commands\CreateUserCommand;
use App\Domain\Enums\UserRoleEnum;
use Illuminate\Support\Str;

final class UserRegistrationCommandFactory
{
    public function make(string $name, string $email, string $password): CreateUserCommand
    {
        return new CreateUserCommand((string) Str::uuid(), $name, $email, $password, UserRoleEnum::MEMBER);
    }
}
