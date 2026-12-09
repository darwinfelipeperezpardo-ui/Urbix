<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Solicitud;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class SolicitudController extends Controller
{
    public function update(Request $request, Solicitud $solicitud): RedirectResponse
    {
        $validated = $request->validate([
            'estado' => ['required', 'string', 'in:Recibida,En Gestión,Respondida,Cerrada'],
            'respuesta' => ['nullable', 'string', 'max:2000'],
        ]);

        $respuesta = isset($validated['respuesta']) ? trim((string) $validated['respuesta']) : null;

        $solicitud->update([
            'estado' => $validated['estado'],
            'respuesta' => $respuesta !== '' ? $respuesta : $solicitud->respuesta,
            'respondida_at' => $respuesta !== '' ? now() : $solicitud->respondida_at,
        ]);

        return back()->with('success', 'Solicitud actualizada correctamente.');
    }

    public function destroy(Solicitud $solicitud): RedirectResponse
    {
        $solicitud->delete();

        return back()->with('success', 'Solicitud eliminada.');
    }
}
