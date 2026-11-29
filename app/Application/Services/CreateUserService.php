<?php

declare(strict_types=1);

namespace App\Application\Services;

use App\Application\Ports\In\CreateUserUseCase;
use App\Application\Ports\Out\GetUserByEmailPort;
use App\Application\Ports\Out\SaveUserPort;
use App\Application\Services\Dto\Commands\CreateUserCommand;
use App\Application\Services\Mappers\UserApplicationMapper;
use App\Domain\Exceptions\UserAlreadyExistsException;
use App\Domain\Models\UserModel;
use App\Domain\ValueObjects\UserEmail;

final class CreateUserService implements CreateUserUseCase
{
    public function __construct(
        private SaveUserPort $saveUserPort,
        private GetUserByEmailPort $getUserByEmailPort,
    ) {}

    public function execute(CreateUserCommand $command): UserModel
    {
        $email = new UserEmail($command->getEmail());
        $existingUser = $this->getUserByEmailPort->getByEmail($email);

        if ($existingUser !== null) {
            throw UserAlreadyExistsException::becauseEmailAlreadyExists($email->value());
        }

        $user = UserApplicationMapper::fromCreateCommandToModel($command);

        return $this->saveUserPort->save($user);
    }
}
