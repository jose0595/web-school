<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreAdmissionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'parent_name' => 'required|string|max:255',
            'parent_email' => 'required|email|max:255',
            'parent_phone' => 'required|string|max:20',
            'student_name' => 'required|string|max:255',
            'student_age' => 'required|integer|min:1|max:18',
            'level' => 'required|in:Kinder,Primaria',
            'message' => 'nullable|string|max:1000',
        ];
    }

    public function messages(): array
    {
        return [
            'parent_name.required' => 'El nombre del padre o tutor es obligatorio.',
            'parent_email.required' => 'El correo electrónico es obligatorio.',
            'parent_email.email' => 'El correo electrónico no es válido.',
            'parent_phone.required' => 'El teléfono es obligatorio.',
            'student_name.required' => 'El nombre del estudiante es obligatorio.',
            'student_age.required' => 'La edad del estudiante es obligatoria.',
            'student_age.integer' => 'La edad debe ser un número entero.',
            'student_age.min' => 'La edad mínima es 1 año.',
            'student_age.max' => 'La edad máxima es 18 años.',
            'level.required' => 'Selecciona un nivel educativo.',
            'level.in' => 'El nivel seleccionado no es válido.',
        ];
    }
}
