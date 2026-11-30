<?php

declare(strict_types=1);

namespace App\Infrastructure\Adapters\Persistence\Mappers;

use App\Domain\Models\UserModel;
use App\Domain\ValueObjects\UserEmail;
use App\Domain\ValueObjects\UserId;
use App\Domain\ValueObjects\UserName;
use App\Domain\ValueObjects\UserPassword;
use App\Infrastructure\Adapters\Persistence\Models\UserEloquentModel;

final class UserPersistenceMapper
{
    public function copyAttributes(UserEloquentModel $record, UserModel $model): void
    {
        $record->name = $model->name()->value();
        $record->email = $model->email()->value();
        $record->password = $model->password()->value();
        $record->role = $model->role();
        $record->status = $model->status();
    }

    public function toDomain(UserEloquentModel $record): UserModel
    {
        return new UserModel(
            new UserId($record->id),
            new UserName($record->name),
            new UserEmail($record->email),
            UserPassword::fromHash($record->password),
            $record->role,
            $record->status,
        );
    }
}
