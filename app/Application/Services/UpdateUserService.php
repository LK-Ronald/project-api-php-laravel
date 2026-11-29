<?php

declare(strict_types=1);

namespace App\Application\Services;

use App\Application\Ports\In\UpdateUserUseCase;
use App\Application\Ports\Out\GetUserByEmailPort;
use App\Application\Ports\Out\GetUserByIdPort;
use App\Application\Ports\Out\UpdateUserPort;
use App\Application\Services\Dto\Commands\UpdateUserCommand;
use App\Domain\Exceptions\UserAlreadyExistsException;
use App\Domain\Exceptions\UserNotFoundException;
use App\Domain\Models\UserModel;
use App\Domain\ValueObjects\UserEmail;
use App\Domain\ValueObjects\UserId;
use App\Domain\ValueObjects\UserName;
use App\Domain\ValueObjects\UserPassword;

final class UpdateUserService implements UpdateUserUseCase
{
    public function __construct(
        private UpdateUserPort $updateUserPort,
        private GetUserByIdPort $getUserByIdPort,
        private GetUserByEmailPort $getUserByEmailPort,
    ) {}

    public function execute(UpdateUserCommand $command): UserModel
    {
        $userId = new UserId($command->getId());
        $currentUser = $this->getUserByIdPort->getById($userId);

        if ($currentUser === null) {
            throw UserNotFoundException::becauseIdWasNotFound($userId->value());
        }

        $newEmail = new UserEmail($command->getEmail());
        $userWithSameEmail = $this->getUserByEmailPort->getByEmail($newEmail);

        if ($userWithSameEmail !== null && ! $userWithSameEmail->id()->equals($userId)) {
            throw UserAlreadyExistsException::becauseEmailAlreadyExists($newEmail->value());
        }

        $password = ($command->getPassword() !== '')
            ? UserPassword::fromPlainText($command->getPassword())
            : $currentUser->password();

        $userToUpdate = new UserModel(
            $userId,
            new UserName($command->getName()),
            new UserEmail($command->getEmail()),
            $password,
            $command->getRole(),
            $command->getStatus()
        );

        return $this->updateUserPort->update($userToUpdate);
    }
}
