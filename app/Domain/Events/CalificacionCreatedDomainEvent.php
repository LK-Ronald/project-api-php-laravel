<?php

declare(strict_types=1);

namespace App\Domain\Events;

use App\Domain\Models\CalificacionModel;

class CalificacionCreatedDomainEvent extends DomainEvent
{
    private CalificacionModel $calificacion;

    public function __construct(CalificacionModel $calificacion)
    {
        parent::__construct('calificacion.created');
        $this->calificacion = $calificacion;
    }

    public function calificacion(): CalificacionModel
    {
        return $this->calificacion;
    }

    #[Override]
    public function payload(): array
    {
        return [
            'id' => $this->calificacion->id()->value(),
            'estudiante' => $this->calificacion->estudiante()->value(),
            'docente' => $this->calificacion->docente()->value(),
            'asignatura' => $this->calificacion->asignatura()->value(),
            'carrera' => $this->calificacion->carrera()->value(),
            'universidad' => $this->calificacion->universidad()->value(),
            'periodo' => $this->calificacion->periodo()->value(),
            'actividad_evaluada' => $this->calificacion->actividadEvaluada()->value(),
            'nota' => $this->calificacion->nota()->value(),
            'fecha' => $this->calificacion->fecha()->format('Y-m-d H:i:s'),
        ];
    }
}
