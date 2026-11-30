<?php

declare(strict_types=1);

namespace Tests\Unit;

use App\Infrastructure\Entrypoint\Http\Factories\UserRegistrationCommandFactory;
use Illuminate\Support\Str;
use PHPUnit\Framework\TestCase;

final class UserRegistrationCommandFactoryTest extends TestCase
{
    public function test_each_registration_command_gets_its_own_uuid_v4(): void
    {
        $factory = new UserRegistrationCommandFactory;

        $first = $factory->make('Ana Pérez', 'ana@example.test', 'example-password');
        $second = $factory->make('Luis Díaz', 'luis@example.test', 'example-password');

        self::assertTrue(Str::isUuid($first->getId(), 4));
        self::assertTrue(Str::isUuid($second->getId(), 4));
        self::assertNotSame($first->getId(), $second->getId());
    }
}
