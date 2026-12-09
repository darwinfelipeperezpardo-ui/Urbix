<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreExpedienteRequest extends FormRequest
{
    public function authorize(): bool
    {
        $user = $this->user();
        if (! $user) {
            return false;
        }

        $user->loadMissing('roles');

        return $user->isClient();
    }

    /**
     * @return array<string, list<string>>
     */
    public function rules(): array
    {
        return [
            'id_inmueble' => ['required', 'integer', 'exists:inmueble,id_inmueble'],
            'modalidad' => ['required', 'string', 'in:Compra,Arriendo'],
        ];
    }
}
