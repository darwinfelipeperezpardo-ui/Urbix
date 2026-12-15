<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Notificacion;
use App\Models\Solicitud;
use App\Services\AuditoriaService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class SolicitudController extends Controller
{
    public function __construct(public AuditoriaService $auditoriaService) {}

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

        if ($solicitud->id_usuario) {
            Notificacion::create([
                'id_usuario' => $solicitud->id_usuario,
                'titulo' => "Solicitud {$validated['estado']}",
                'mensaje' => "Tu solicitud ({$solicitud->tipo}) cambió a estado: {$validated['estado']}."
                    .($respuesta ? " Respuesta: {$respuesta}" : ''),
                'tipo' => 'proceso',
                'leida' => false,
            ]);
        }

        $this->auditoriaService->log($request->user(), 'Actualizar Solicitud', 'Solicitud', $solicitud->id_solicitud, "Estado: {$validated['estado']}");

        return back()->with('success', 'Solicitud actualizada correctamente.');
    }

    public function destroy(Request $request, Solicitud $solicitud): RedirectResponse
    {
        $id = $solicitud->id_solicitud;
        $solicitud->delete();

        $this->auditoriaService->log($request->user(), 'Eliminar Solicitud', 'Solicitud', $id, null);

        return back()->with('success', 'Solicitud eliminada.');
    }
}
