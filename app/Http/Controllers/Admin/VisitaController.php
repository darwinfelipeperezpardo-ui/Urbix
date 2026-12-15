<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Notificacion;
use App\Models\Visita;
use App\Services\AuditoriaService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class VisitaController extends Controller
{
    public function __construct(public AuditoriaService $auditoriaService) {}

    public function updateStatus(Request $request, Visita $visita): RedirectResponse
    {
        $validated = $request->validate([
            'estado' => ['required', 'string', 'in:Pendiente,Confirmada,Realizada,Cancelada'],
        ]);

        $visita->update([
            'estado' => $validated['estado'],
        ]);

        $visita->loadMissing('inmueble');
        $propTitle = $visita->inmueble?->titulo ?? 'inmueble';

        Notificacion::create([
            'id_usuario' => $visita->id_usuario,
            'titulo' => "Visita {$validated['estado']}",
            'mensaje' => "Tu visita a {$propTitle} ({$visita->fecha_visita?->format('Y-m-d h:i A')}) fue actualizada a: {$validated['estado']}.",
            'tipo' => 'cita',
            'leida' => false,
        ]);

        $this->auditoriaService->log(
            $request->user(),
            'Actualizar Visita',
            'Visita',
            $visita->id_visita,
            "{$propTitle} -> {$validated['estado']}"
        );

        return back()->with('success', 'Estado de la visita actualizado.');
    }
}
