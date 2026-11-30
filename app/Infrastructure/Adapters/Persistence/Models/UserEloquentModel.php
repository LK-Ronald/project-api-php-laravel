<?php

declare(strict_types=1);

namespace App\Infrastructure\Adapters\Persistence\Models;

use Illuminate\Database\Eloquent\Model;

final class UserEloquentModel extends Model
{
    protected $table = 'users';

    protected $keyType = 'string';

    public $incrementing = false;

    protected $hidden = ['password'];
}
