<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreUpdateRoutineRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $routine = $this->route('routine');
        $routineId = $routine?->id;
        $ownerId = $routine ? $routine->user_id : $this->user()->id;

        return [
            'name' => [
                'required',
                'string',
                'max:120',
                Rule::unique('routines', 'name')
                    ->where(fn ($query) => $query->where('user_id', $ownerId))
                    ->ignore($routineId),
            ],
            'focus' => ['required', 'string', 'max:120'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'El nombre de la rutina es obligatorio.',
            'name.unique' => 'Ya tienes una rutina registrada con ese nombre.',
            'focus.required' => 'Indica el enfoque principal (ej. Fuerza, Hipertrofia, Pierna).',
        ];
    }
}
