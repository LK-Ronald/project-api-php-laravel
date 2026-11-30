<?php

declare(strict_types=1);

namespace App\Infrastructure\Adapters\Persistence\Repositories;

use App\Application\Ports\Out\DeleteCalificacionPort;
use App\Application\Ports\Out\GetAllCalificacionPort;
use App\Application\Ports\Out\GetCalificacionByIdPort;
use App\Application\Ports\Out\SaveCalificacionPort;
use App\Application\Ports\Out\UpdateCalificacionPort;
use App\Domain\Exceptions\CalificacionNotFoundException;
use App\Domain\Models\CalificacionModel;
use App\Domain\ValueObjects\CalificacionId;
use App\Infrastructure\Adapters\Persistence\Mappers\CalificacionPersistenceMapper;
use App\Infrastructure\Adapters\Persistence\Models\CalificacionEloquentModel;

final class CalificacionEloquentRepository implements DeleteCalificacionPort, GetAllCalificacionPort, GetCalificacionByIdPort, SaveCalificacionPort, UpdateCalificacionPort
{
    public function __construct(private readonly CalificacionPersistenceMapper $mapper) {}

    public function save(CalificacionModel $model): CalificacionModel
    {
        $record = new CalificacionEloquentModel;
        $record->id = $model->id()->value();
        $record->fecha = $model->fecha();

        return $this->persist($record, $model);
    }

    public function update(CalificacionModel $model): CalificacionModel
    {
        $record = CalificacionEloquentModel::query()->find($model->id()->value());
        if ($record === null) {
            throw CalificacionNotFoundException::becauseIdWasNotFound($model->id()->value());
        }

        return $this->persist($record, $model);
    }

    public function delete(CalificacionId $id): void
    {
        CalificacionEloquentModel::query()->whereKey($id->value())->delete();
    }

    public function getById(CalificacionId $id): ?CalificacionModel
    {
        $record = CalificacionEloquentModel::query()->find($id->value());

        return $record === null ? null : $this->mapper->toDomain($record);
    }

    public function getAll(): array
    {
        return CalificacionEloquentModel::query()->get()->map($this->mapper->toDomain(...))->all();
    }

    private function persist(CalificacionEloquentModel $record, CalificacionModel $model): CalificacionModel
    {
        $this->mapper->copyAttributes($record, $model);

        $record->save();

        return $this->mapper->toDomain($record->refresh());
    }
}
