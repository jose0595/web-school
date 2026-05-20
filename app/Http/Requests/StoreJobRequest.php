<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreJobRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'title' => 'required|string|max:255',
            'description' => 'required|string|max:5000',
            'requirements' => 'nullable|string|max:5000',
            'location' => 'nullable|string|max:255',
            'type' => 'required|string|in:Tiempo completo,Medio tiempo,Por horas,Prácticas',
            'closing_date' => 'nullable|date|after_or_equal:today',
        ];
    }

    public function messages(): array
    {
        return [
            'title.required' => 'El título de la vacante es obligatorio.',
            'description.required' => 'La descripción es obligatoria.',
            'type.in' => 'El tipo de vacante no es válido.',
            'closing_date.after_or_equal' => 'La fecha de cierre debe ser hoy o una fecha futura.',
        ];
    }
}
