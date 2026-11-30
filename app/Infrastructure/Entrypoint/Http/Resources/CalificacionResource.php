<?php

declare(strict_types=1);

namespace App\Infrastructure\Entrypoint\Http\Resources;

use App\Application\Services\Mappers\CalificacionApplicationMapper;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

final class CalificacionResource extends JsonResource
{
    /** @return array<string, int|float|string> */
    public function toArray(Request $request): array
    {
        return CalificacionApplicationMapper::fromModelToArray($this->resource);
    }
}
