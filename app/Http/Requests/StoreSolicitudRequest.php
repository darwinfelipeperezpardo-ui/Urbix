<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreSolicitudRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, list<string>>
     */
    public function rules(): array
    {
        return [
            'nombre' => ['required', 'string', 'min:3', 'max:150'],
            'email' => ['required', 'email', 'max:150'],
            'tipo' => ['required', 'string', 'max:100'],
            'mensaje' => ['required', 'string', 'min:5', 'max:2000'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'nombre.min' => 'Revisa tu nombre completo (mínimo 3 caracteres).',
            'email.email' => 'Ingresa un correo electrónico válido.',
            'mensaje.min' => 'Describe tu requerimiento con al menos 5 caracteres.',
        ];
    }
}
