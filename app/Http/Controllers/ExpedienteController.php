<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreExpedienteRequest;
use App\Models\Expediente;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;

class ExpedienteController extends Controller
{
    public function store(StoreExpedienteRequest $request): RedirectResponse
    {
        $validated = $request->validated();
        $user = $request->user();

        DB::transaction(function () use ($validated, $user): void {
            $expediente = Expediente::create([
                'id_inmueble' => (int) $validated['id_inmueble'],
                'tipo_proceso' => $validated['modalidad'],
                'estado' => 'En Estudio',
                'fecha_inicio' => now()->toDateString(),
                'rol_expediente' => 'Cliente',
            ]);

            $user->expedientes()->attach($expediente->id_proceso);
        });

        return back()->with('success', 'Proceso de compra/arriendo registrado.');
    }
}
