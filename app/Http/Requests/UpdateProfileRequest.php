<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateProfileRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    /**
     * @return array<string, list<mixed>>
     */
    public function rules(): array
    {
        $user = $this->user();
        $user->loadMissing('roles');

        return [
            'nombre' => ['required', 'string', 'min:2', 'max:100'],
            'apellido' => ['required', 'string', 'min:2', 'max:100'],
            'razon_social' => [
                'nullable',
                'string',
                'min:2',
                'max:150',
            ],
            'telefono' => ['required', 'string', 'min:7', 'max:20'],
            'tipo_documento' => ['required', 'string', 'in:CC,CE,PAS,NIT'],
            'n_documento' => [
                'required',
                'string',
                'min:4',
                'max:45',
                Rule::unique('usuario', 'n_documento')->ignore($user->id_usuario, 'id_usuario'),
            ],
        ];
    }
}
