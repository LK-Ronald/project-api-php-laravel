<?php

declare(strict_types=1);

namespace App\Infrastructure\Adapters\Persistence\Repositories;

use App\Application\Ports\Out\DeleteUserPort;
use App\Application\Ports\Out\GetAllUsersPort;
use App\Application\Ports\Out\GetUserByEmailPort;
use App\Application\Ports\Out\GetUserByIdPort;
use App\Application\Ports\Out\SaveUserPort;
use App\Application\Ports\Out\UpdateUserPort;
use App\Domain\Exceptions\UserAlreadyExistsException;
use App\Domain\Exceptions\UserNotFoundException;
use App\Domain\Models\UserModel;
use App\Domain\ValueObjects\UserEmail;
use App\Domain\ValueObjects\UserId;
use App\Infrastructure\Adapters\Persistence\Mappers\UserPersistenceMapper;
use App\Infrastructure\Adapters\Persistence\Models\UserEloquentModel;
use Illuminate\Database\UniqueConstraintViolationException;

final class UserEloquentRepository implements DeleteUserPort, GetAllUsersPort, GetUserByEmailPort, GetUserByIdPort, SaveUserPort, UpdateUserPort
{
    public function __construct(private readonly UserPersistenceMapper $mapper) {}

    public function save(UserModel $user): UserModel
    {
        $model = $user;
        $record = new UserEloquentModel;
        $record->id = $model->id()->value();

        return $this->persist($record, $model);
    }

    public function update(UserModel $user): UserModel
    {
        $model = $user;
        $record = UserEloquentModel::query()->find($model->id()->value());
        if ($record === null) {
            throw UserNotFoundException::becauseIdWasNotFound($model->id()->value());
        }

        return $this->persist($record, $model);
    }

    public function delete(UserId $userId): void
    {
        UserEloquentModel::query()->whereKey($userId->value())->delete();
    }

    public function getById(UserId $userId): ?UserModel
    {
        $record = UserEloquentModel::query()->find($userId->value());

        return $record === null ? null : $this->mapper->toDomain($record);
    }

    public function getByEmail(UserEmail $email): ?UserModel
    {
        $record = UserEloquentModel::query()->where('email', $email->value())->first();

        return $record === null ? null : $this->mapper->toDomain($record);
    }

    public function getAll(): array
    {
        return UserEloquentModel::query()->get()->map($this->mapper->toDomain(...))->all();
    }

    private function persist(UserEloquentModel $record, UserModel $model): UserModel
    {
        $this->mapper->copyAttributes($record, $model);

        try {
            $record->save();
        } catch (UniqueConstraintViolationException $exception) {
            $detail = $exception->errorInfo[2] ?? '';
            if (str_contains($detail, '"users_email_unique"')) {
                throw UserAlreadyExistsException::becauseEmailAlreadyExists($model->email()->value());
            }

            throw $exception;
        }

        return $this->mapper->toDomain($record->refresh());
    }
}
