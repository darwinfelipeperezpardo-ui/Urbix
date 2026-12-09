<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreSimulacionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    /**
     * @return array<string, list<string>>
     */
    public function rules(): array
    {
        return [
            'id_inmueble' => ['required', 'integer', 'exists:inmueble,id_inmueble'],
            'cuota_inicial' => ['required', 'numeric', 'min:0'],
            'plazo_meses' => ['required', 'integer', 'min:12', 'max:360'],
            'tasa_interes' => ['required', 'numeric', 'min:1', 'max:50'],
        ];
    }
}
