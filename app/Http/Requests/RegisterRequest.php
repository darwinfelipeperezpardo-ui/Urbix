<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class RegisterRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, list<mixed>>
     */
    public function rules(): array
    {
        return [
            'account_type' => ['required', 'string', 'in:Cliente,Administrador'],
            'nombres' => ['required', 'string', 'min:2', 'max:100'],
            'apellidos' => ['required', 'string', 'min:2', 'max:100'],
            'tipo_doc' => ['required', 'string', 'in:CC,CE,PAS,NIT'],
            'n_doc' => ['required', 'string', 'min:4', 'max:45', Rule::unique('usuario', 'n_documento')],
            'telefono' => ['required', 'string', 'min:7', 'max:20'],
            'email' => ['required', 'email', 'max:150', Rule::unique('usuario', 'correo')],
            'password' => ['required', 'string', 'min:6', 'max:100'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'account_type.in' => 'Selecciona un tipo de cuenta válido (Cliente o Administrador).',
            'email.unique' => 'Ese correo ya está registrado.',
            'n_doc.unique' => 'Ese número de documento ya está registrado.',
            'nombres.required' => 'Ingresa tus nombres.',
            'apellidos.required' => 'Ingresa tus apellidos.',
            'n_doc.required' => 'Ingresa tu número de documento.',
            'telefono.required' => 'Ingresa tu teléfono de contacto.',
            'password.min' => 'La contraseña debe tener al menos 6 caracteres.',
        ];
    }
}
