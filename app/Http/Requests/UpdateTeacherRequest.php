<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateTeacherRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => 'required|string|max:255',
            'position' => 'required|string|max:255',
            'bio' => 'nullable|string|max:2000',
            'photo' => 'nullable|url|max:500',
            'email' => 'nullable|email|max:255',
            'level' => 'nullable|string|in:Kinder,Primaria,Ambos',
            'order' => 'nullable|integer|min:0|max:999',
            'is_active' => 'boolean',
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'El nombre del maestro es obligatorio.',
            'position.required' => 'La posición es obligatoria.',
            'photo.url' => 'La foto debe ser una URL válida.',
            'email.email' => 'El correo electrónico no es válido.',
            'level.in' => 'El nivel debe ser Kinder, Primaria o Ambos.',
        ];
    }
}
