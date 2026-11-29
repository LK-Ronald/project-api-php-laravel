<?php

declare(strict_types=1);

namespace App\Application\Services\Mappers;

use App\Application\Services\Dto\Commands\CreateCalificacionCommand;
use App\Application\Services\Dto\Commands\DeleteCalificacionCommand;
use App\Application\Services\Dto\Commands\UpdateCalificacionCommand;
use App\Application\Services\Dto\Queries\GetCalificacionByIdQuery;
use App\Domain\Models\CalificacionModel;
use App\Domain\ValueObjects\CalificacionActividadEvaluada;
use App\Domain\ValueObjects\CalificacionAsignatura;
use App\Domain\ValueObjects\CalificacionCarrera;
use App\Domain\ValueObjects\CalificacionDocente;
use App\Domain\ValueObjects\CalificacionEstudiante;
use App\Domain\ValueObjects\CalificacionId;
use App\Domain\ValueObjects\CalificacionNota;
use App\Domain\ValueObjects\CalificacionPeriodo;
use App\Domain\ValueObjects\CalificacionUniversidad;

final class CalificacionApplicationMapper
{
    public static function fromCreateCommandToModel(CreateCalificacionCommand $command): CalificacionModel
    {
        return new CalificacionModel(
            id: new CalificacionId($command->id()),
            estudiante: new CalificacionEstudiante($command->estudiante()),
            docente: new CalificacionDocente($command->docente()),
            asignatura: new CalificacionAsignatura($command->asignatura()),
            carrera: new CalificacionCarrera($command->carrera()),
            universidad: new CalificacionUniversidad($command->universidad()),
            periodo: new CalificacionPeriodo($command->periodo()),
            actividadEvaluada: new CalificacionActividadEvaluada($command->actividad()),
            nota: new CalificacionNota($command->nota())
        );
    }

    public static function fromUpdateCommandToModel(UpdateCalificacionCommand $command): CalificacionModel
    {
        return new CalificacionModel(
            id: new CalificacionId($command->id()),
            estudiante: new CalificacionEstudiante($command->estudiante()),
            docente: new CalificacionDocente($command->docente()),
            asignatura: new CalificacionAsignatura($command->asignatura()),
            carrera: new CalificacionCarrera($command->carrera()),
            universidad: new CalificacionUniversidad($command->universidad()),
            periodo: new CalificacionPeriodo($command->periodo()),
            actividadEvaluada: new CalificacionActividadEvaluada($command->actividad()),
            nota: new CalificacionNota($command->nota())
        );
    }

    public static function fromGetCalificacionByIdQueryToCalificacionId(GetCalificacionByIdQuery $query): CalificacionId
    {
        return new CalificacionId($query->id());
    }

    public static function fromDeleteCommandToCalificacionId(DeleteCalificacionCommand $command): CalificacionId
    {
        return new CalificacionId($command->id());
    }

    public static function fromModelToArray(CalificacionModel $calificacion): array
    {
        return [
            'id' => $calificacion->id()->value(),
            'estudiante' => $calificacion->estudiante()->value(),
            'docente' => $calificacion->docente()->value(),
            'asignatura' => $calificacion->asignatura()->value(),
            'carrera' => $calificacion->carrera()->value(),
            'universidad' => $calificacion->universidad()->value(),
            'periodo' => $calificacion->periodo()->value(),
            'actividadEvaluada' => $calificacion->actividadEvaluada()->value(),
            'nota' => $calificacion->nota()->value(),
        ];
    }

    public static function fromModelsToArray(array $calificaciones): array
    {
        $result = [];

        foreach ($calificaciones as $calificacion) {
            $result[] = self::fromModelToArray($calificacion);
        }

        return $result;
    }
}
