<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Expediente;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class ExpedienteController extends Controller
{
    public function updateStatus(Request $request, Expediente $expediente): RedirectResponse
    {
        $validated = $request->validate([
            'estado' => ['required', 'string', 'in:Activo,En Estudio,Aprobado,En Escrituración,Cerrado,Rechazado'],
        ]);

        $expediente->update([
            'estado' => $validated['estado'],
            'fecha_fin' => in_array($validated['estado'], ['Cerrado', 'Rechazado'], true) ? now()->toDateString() : null,
        ]);

        return back()->with('success', 'Estado del expediente actualizado.');
    }
}
