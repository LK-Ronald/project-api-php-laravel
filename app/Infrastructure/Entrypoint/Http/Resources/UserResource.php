<?php

declare(strict_types=1);

namespace App\Infrastructure\Entrypoint\Http\Resources;

use App\Application\Services\Mappers\UserApplicationMapper;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

final class UserResource extends JsonResource
{
    /** @return array<string, int|float|string> */
    public function toArray(Request $request): array
    {
        $user = UserApplicationMapper::fromModelToArray($this->resource);
        unset($user['password']);

        return $user;
    }
}
