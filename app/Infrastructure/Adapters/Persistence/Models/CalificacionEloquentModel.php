<?php

declare(strict_types=1);

namespace App\Infrastructure\Adapters\Persistence\Models;

use Illuminate\Database\Eloquent\Model;

final class CalificacionEloquentModel extends Model
{
    protected $table = 'calificaciones';

    public $incrementing = false;

    public $timestamps = false;

    protected function casts(): array
    {
        return ['fecha' => 'datetime'];
    }
}
