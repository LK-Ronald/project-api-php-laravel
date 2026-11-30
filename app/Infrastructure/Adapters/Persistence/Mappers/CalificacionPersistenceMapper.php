<?php

declare(strict_types=1);

namespace App\Infrastructure\Adapters\Persistence\Mappers;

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
use App\Infrastructure\Adapters\Persistence\Models\CalificacionEloquentModel;

final class CalificacionPersistenceMapper
{
    public function copyAttributes(CalificacionEloquentModel $record, CalificacionModel $model): void
    {
        $record->estudiante = $model->estudiante()->value();
        $record->docente = $model->docente()->value();
        $record->asignatura = $model->asignatura()->value();
        $record->carrera = $model->carrera()->value();
        $record->universidad = $model->universidad()->value();
        $record->periodo = $model->periodo()->value();
        $record->actividad_evaluada = $model->actividadEvaluada()->value();
        $record->nota = $model->nota()->value();
    }

    public function toDomain(CalificacionEloquentModel $record): CalificacionModel
    {
        $calificacion = new CalificacionModel(
            new CalificacionId($record->id),
            new CalificacionEstudiante($record->estudiante),
            new CalificacionDocente($record->docente),
            new CalificacionAsignatura($record->asignatura),
            new CalificacionCarrera($record->carrera),
            new CalificacionUniversidad($record->universidad),
            new CalificacionPeriodo($record->periodo),
            new CalificacionActividadEvaluada($record->actividad_evaluada),
            new CalificacionNota((float) $record->nota),
        );

        $calificacion->fecha()->setTimestamp($record->fecha->getTimestamp());

        return $calificacion;
    }
}
