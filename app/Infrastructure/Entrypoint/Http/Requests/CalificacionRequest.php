<?php

declare(strict_types=1);

namespace App\Infrastructure\Entrypoint\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

final class CalificacionRequest extends FormRequest
{
    /** @return array<string, mixed> */
    public function validationData(): array
    {
        return $this->post();
    }

    /** @return array<string, list<string>> */
    public function rules(): array
    {
        $rules = [
            'estudiante' => ['required', 'string'],
            'docente' => ['required', 'string'],
            'asignatura' => ['required', 'string', 'max:60'],
            'carrera' => ['required', 'string', 'max:60'],
            'universidad' => ['required', 'string', 'max:100'],
            'periodo' => ['required', 'string', 'max:20'],
            'actividadEvaluada' => ['required', 'string', 'max:100'],
            'nota' => ['required', 'numeric', 'decimal:0,2', 'between:0,5'],
        ];

        if ($this->isMethod('POST')) {
            $rules['id'] = ['required', 'integer', 'min:0'];
        }

        return $rules;
    }

    /** @return array{int, string, string, string, string, string, string, string, float} */
    public function commandArguments(int $id): array
    {
        $data = $this->validated();

        return [
            $id, $data['estudiante'], $data['docente'], $data['asignatura'],
            $data['carrera'], $data['universidad'], $data['periodo'],
            $data['actividadEvaluada'], (float) $data['nota'],
        ];
    }
}
