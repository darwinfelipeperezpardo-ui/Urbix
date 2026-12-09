<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Visita;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class VisitaController extends Controller
{
    public function updateStatus(Request $request, Visita $visita): RedirectResponse
    {
        $validated = $request->validate([
            'estado' => ['required', 'string', 'in:Pendiente,Confirmada,Realizada,Cancelada'],
        ]);

        $visita->update([
            'estado' => $validated['estado'],
        ]);

        return back()->with('success', 'Estado de la visita actualizado.');
    }
}
