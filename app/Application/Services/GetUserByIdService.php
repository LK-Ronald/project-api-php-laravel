<?php

declare(strict_types=1);

namespace App\Application\Services;

use App\Application\Ports\In\GetUserByIdUseCase;
use App\Application\Ports\Out\GetUserByIdPort;
use App\Application\Services\Dto\Queries\GetUserByIdQuery;
use App\Application\Services\Mappers\UserApplicationMapper;
use App\Domain\Exceptions\UserNotFoundException;
use App\Domain\Models\UserModel;

final class GetUserByIdService implements GetUserByIdUseCase
{
    private GetUserByIdPort $getUserByIdPort;

    public function __construct(GetUserByIdPort $getUserByIdPort)
    {
        $this->getUserByIdPort = $getUserByIdPort;
    }

    public function execute(GetUserByIdQuery $query): UserModel
    {
        $userId = UserApplicationMapper::fromGetUserByIdQueryToUserId($query);
        $user = $this->getUserByIdPort->getById($userId);

        if ($user === null) {
            throw UserNotFoundException::becauseIdWasNotFound($userId->value());
        }

        return $user;
    }
}
