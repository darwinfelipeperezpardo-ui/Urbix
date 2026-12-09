<?php

namespace App\Http\Controllers\Empresa;

use App\Http\Controllers\Controller;
use App\Models\Expediente;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class ExpedienteController extends Controller
{
    public function updateStatus(Request $request, Expediente $expediente): RedirectResponse
    {
        $expediente->loadMissing('inmueble.propietarios');

        if (! $expediente->inmueble?->isOwnedBy($request->user())) {
            abort(403, 'No tienes permiso para gestionar procesos de este inmueble.');
        }

        $validated = $request->validate([
            'estado' => ['required', 'string', 'in:Activo,En Estudio,Aprobado,En Escrituración,Cerrado,Rechazado'],
        ]);

        $expediente->update([
            'estado' => $validated['estado'],
            'fecha_fin' => in_array($validated['estado'], ['Cerrado', 'Rechazado'], true) ? now()->toDateString() : null,
        ]);

        return back()->with('success', 'Estado del proceso actualizado.');
    }
}
