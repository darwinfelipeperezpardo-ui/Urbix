<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreVisitaRequest extends FormRequest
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
            'fecha' => ['required', 'date', 'after_or_equal:today'],
            'hora' => ['required', 'string', 'in:09:00 AM,11:00 AM,02:00 PM,04:00 PM'],
            'notas' => ['nullable', 'string', 'max:1000'],
        ];
    }
}
