<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Expediente;
use App\Models\Notificacion;
use App\Services\AuditoriaService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class ExpedienteController extends Controller
{
    public function __construct(public AuditoriaService $auditoriaService) {}

    public function updateStatus(Request $request, Expediente $expediente): RedirectResponse
    {
        $validated = $request->validate([
            'estado' => ['required', 'string', 'in:Activo,En Estudio,Aprobado,En Escrituración,Cerrado,Rechazado'],
            'observacion_admin' => ['nullable', 'string', 'max:1000'],
        ]);

        $observacion = array_key_exists('observacion_admin', $validated)
            ? trim((string) ($validated['observacion_admin'] ?? ''))
            : $expediente->observacion_admin;

        $expediente->update([
            'estado' => $validated['estado'],
            'fecha_fin' => in_array($validated['estado'], ['Cerrado', 'Rechazado'], true) ? now()->toDateString() : null,
            'observacion_admin' => $observacion !== '' ? $observacion : null,
        ]);

        $expediente->loadMissing(['inmueble', 'usuarios']);
        $propTitle = $expediente->inmueble?->titulo ?? 'tu inmueble';

        foreach ($expediente->usuarios as $cliente) {
            $msg = "Tu proceso #{$expediente->id_proceso} ({$expediente->tipo_proceso}) sobre {$propTitle} ahora está en estado: {$validated['estado']}.";
            if ($observacion !== '') {
                $msg .= " Nota del administrador: {$observacion}";
            }

            Notificacion::create([
                'id_usuario' => $cliente->id_usuario,
                'titulo' => "Actualización de proceso #{$expediente->id_proceso}",
                'mensaje' => $msg,
                'tipo' => 'proceso',
                'leida' => false,
            ]);
        }

        $this->auditoriaService->log(
            $request->user(),
            'Actualizar Expediente',
            'Expediente',
            $expediente->id_proceso,
            "Estado: {$validated['estado']}"
        );

        return back()->with('success', 'Estado del expediente actualizado.');
    }
}
