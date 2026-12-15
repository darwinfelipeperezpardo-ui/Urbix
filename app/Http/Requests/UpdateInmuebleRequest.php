<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateInmuebleRequest extends FormRequest
{
    public function authorize(): bool
    {
        $user = $this->user();
        if (! $user) {
            return false;
        }

        $user->loadMissing('roles');

        return $user->isAdmin();
    }

    /**
     * @return array<string, list<string>>
     */
    public function rules(): array
    {
        return [
            'titulo' => ['required', 'string', 'max:200'],
            'tipo' => ['required', 'string', 'in:Casa,Apartamento'],
            'ciudad' => ['required', 'string', 'max:100'],
            'direccion' => ['required', 'string', 'max:200'],
            'precio' => ['required', 'numeric', 'min:500000'],
            'area_m2' => ['nullable', 'integer', 'min:10', 'max:50000'],
            'habitaciones' => ['nullable', 'integer', 'min:0', 'max:50'],
            'banos' => ['nullable', 'integer', 'min:0', 'max:50'],
            'garajes' => ['nullable', 'integer', 'min:0', 'max:30'],
            'estado' => ['required', 'string', 'in:Disponible,Borrador,Reservado,Vendido,Arrendado'],
            'destacado' => ['nullable', 'boolean'],
            'foto' => ['nullable', 'string', 'max:500'],
            'foto_archivo' => ['nullable', 'image', 'max:5120'],
            'galeria_urls' => ['nullable', 'string', 'max:2500'],
            'galeria_archivos' => ['nullable', 'array', 'max:10'],
            'galeria_archivos.*' => ['image', 'max:5120'],
            'descripcion' => ['required', 'string', 'max:2000'],
            'id_propietario' => ['nullable', 'integer', 'exists:usuario,id_usuario'],
        ];
    }
}
