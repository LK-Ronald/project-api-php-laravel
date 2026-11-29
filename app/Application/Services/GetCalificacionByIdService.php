<?php

declare(strict_types=1);

namespace App\Application\Services;

use App\Application\Ports\In\GetCalificacionByIdUseCase;
use App\Application\Ports\Out\GetCalificacionByIdPort;
use App\Application\Services\Dto\Queries\GetCalificacionByIdQuery;
use App\Application\Services\Mappers\CalificacionApplicationMapper;
use App\Domain\Exceptions\CalificacionNotFoundException;
use App\Domain\Models\CalificacionModel;

final class GetCalificacionByIdService implements GetCalificacionByIdUseCase
{
    private GetCalificacionByIdPort $getCalificacionByIdPort;

    public function __construct(GetCalificacionByIdPort $getCalificacionByIdPort)
    {
        $this->getCalificacionByIdPort = $getCalificacionByIdPort;
    }

    public function execute(GetCalificacionByIdQuery $query): CalificacionModel
    {
        $calificacionId = CalificacionApplicationMapper::fromGetCalificacionByIdQueryToCalificacionId($query);
        $calificacion = $this->getCalificacionByIdPort->getById($calificacionId);

        if ($calificacion === null) {
            throw CalificacionNotFoundException::becauseIdWasNotFound($calificacionId->value());
        }

        return $calificacion;
    }
}
