<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreJobApplicationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'job_posting_id' => 'required|exists:job_postings,id',
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'required|string|max:20',
            'message' => 'required|string|max:2000',
            'cv' => 'nullable|file|mimes:pdf,doc,docx|max:5120',
        ];
    }

    public function messages(): array
    {
        return [
            'job_posting_id.required' => 'La vacante es requerida.',
            'job_posting_id.exists' => 'La vacante no existe.',
            'name.required' => 'El nombre es obligatorio.',
            'email.required' => 'El correo es obligatorio.',
            'email.email' => 'Ingresa un correo válido.',
            'phone.required' => 'El teléfono es obligatorio.',
            'message.required' => 'El mensaje es obligatorio.',
            'message.max' => 'El mensaje no debe exceder 2000 caracteres.',
            'cv.file' => 'El CV debe ser un archivo.',
            'cv.mimes' => 'El CV debe ser PDF, DOC o DOCX.',
            'cv.max' => 'El CV no debe exceder 5MB.',
        ];
    }
}