<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreUpdateWorkoutLogRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'exercise_name' => ['required', 'string', 'max:120'],
            'sets' => ['required', 'integer', 'min:1', 'max:30'],
            'reps' => ['required', 'integer', 'min:1', 'max:200'],
            'weight_kg' => ['required', 'numeric', 'min:0', 'max:999.99'],
            'performed_at' => ['required', 'date'],
            'notes' => ['nullable', 'string', 'max:500'],
        ];
    }

    public function messages(): array
    {
        return [
            'exercise_name.required' => 'Escribe el nombre del ejercicio.',
            'sets.min' => 'Debe haber al menos 1 serie.',
            'reps.min' => 'Debe haber al menos 1 repetición.',
            'weight_kg.min' => 'La carga en kg no puede ser negativa.',
            'performed_at.required' => 'Selecciona la fecha de entrenamiento.',
        ];
    }
}
