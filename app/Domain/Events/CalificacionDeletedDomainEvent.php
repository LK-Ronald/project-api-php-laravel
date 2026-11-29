<?php

declare(strict_types=1);

namespace App\Domain\Events;

use App\Domain\ValueObjects\CalificacionId;

class CalificacionDeletedDomainEvent extends DomainEvent
{
    private CalificacionId $calificacionId;

    public function __construct(CalificacionId $calificacionId)
    {
        parent::__construct('calificacion.deleted');
        $this->calificacionId = $calificacionId;
    }

    public function calificacionId(): CalificacionId
    {
        return $this->calificacionId;
    }

    #[Override]
    public function payload(): array
    {
        return [
            'id' => $this->calificacionId->value(),
        ];
    }
}
