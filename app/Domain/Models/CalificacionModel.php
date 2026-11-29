<?php

declare(strict_types=1);

namespace App\Domain\Models;

use App\Domain\ValueObjects\CalificacionActividadEvaluada;
use App\Domain\ValueObjects\CalificacionAsignatura;
use App\Domain\ValueObjects\CalificacionCarrera;
use App\Domain\ValueObjects\CalificacionDocente;
use App\Domain\ValueObjects\CalificacionEstudiante;
use App\Domain\ValueObjects\CalificacionId;
use App\Domain\ValueObjects\CalificacionNota;
use App\Domain\ValueObjects\CalificacionPeriodo;
use App\Domain\ValueObjects\CalificacionUniversidad;
use DateTime;

class CalificacionModel
{
    private CalificacionId $id;

    private CalificacionEstudiante $estudiante;

    private CalificacionDocente $docente;

    private CalificacionAsignatura $asignatura;

    private CalificacionCarrera $carrera;

    private CalificacionUniversidad $universidad;

    private CalificacionPeriodo $periodo;

    private CalificacionActividadEvaluada $actividadEvaluada;

    private CalificacionNota $nota;

    private DateTime $fecha;

    public function __construct(
        CalificacionId $id,
        CalificacionEstudiante $estudiante,
        CalificacionDocente $docente,
        CalificacionAsignatura $asignatura,
        CalificacionCarrera $carrera,
        CalificacionUniversidad $universidad,
        CalificacionPeriodo $periodo,
        CalificacionActividadEvaluada $actividadEvaluada,
        CalificacionNota $nota
    ) {
        $this->id = $id;
        $this->estudiante = $estudiante;
        $this->docente = $docente;
        $this->asignatura = $asignatura;
        $this->carrera = $carrera;
        $this->universidad = $universidad;
        $this->periodo = $periodo;
        $this->actividadEvaluada = $actividadEvaluada;
        $this->nota = $nota;
        $this->fecha = new DateTime;
    }

    public function create(
        CalificacionId $id,
        CalificacionEstudiante $estudiante,
        CalificacionDocente $docente,
        CalificacionAsignatura $asignatura,
        CalificacionCarrera $carrera,
        CalificacionUniversidad $universidad,
        CalificacionPeriodo $periodo,
        CalificacionActividadEvaluada $actividadEvaluada,
        CalificacionNota $nota
    ): self {
        return new self(
            $id,
            $estudiante,
            $docente,
            $asignatura,
            $carrera,
            $universidad,
            $periodo,
            $actividadEvaluada,
            $nota
        );
    }

    public function id(): CalificacionId
    {
        return $this->id;
    }

    public function estudiante(): CalificacionEstudiante
    {
        return $this->estudiante;
    }

    public function docente(): CalificacionDocente
    {
        return $this->docente;
    }

    public function asignatura(): CalificacionAsignatura
    {
        return $this->asignatura;
    }

    public function carrera(): CalificacionCarrera
    {
        return $this->carrera;
    }

    public function universidad(): CalificacionUniversidad
    {
        return $this->universidad;
    }

    public function periodo(): CalificacionPeriodo
    {
        return $this->periodo;
    }

    public function actividadEvaluada(): CalificacionActividadEvaluada
    {
        return $this->actividadEvaluada;
    }

    public function nota(): CalificacionNota
    {
        return $this->nota;
    }

    public function fecha(): DateTime
    {
        return $this->fecha;
    }
}
