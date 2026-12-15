<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreVisitaRequest;
use App\Models\Expediente;
use App\Models\Inmueble;
use App\Models\Notificacion;
use App\Models\PreferenciaUsuario;
use App\Models\Usuario;
use App\Models\Visita;
use App\Services\AuditoriaService;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class VisitaController extends Controller
{
    public function __construct(public AuditoriaService $auditoriaService) {}

    public function store(StoreVisitaRequest $request): RedirectResponse
    {
        $validated = $request->validated();
        $user = $request->user();
        $inmueble = Inmueble::findOrFail((int) $validated['id_inmueble']);

        $fechaHora = Carbon::parse($validated['fecha'].' '.$validated['hora']);

        DB::transaction(function () use ($validated, $user, $inmueble, $fechaHora): void {
            $expediente = Expediente::create([
                'id_inmueble' => $inmueble->id_inmueble,
                'tipo_proceso' => 'Visita Comercial',
                'estado' => 'Activo',
                'fecha_inicio' => now()->toDateString(),
                'rol_expediente' => 'Cliente',
            ]);

            $user->expedientes()->attach($expediente->id_proceso);

            $visita = Visita::create([
                'fecha_visita' => $fechaHora,
                'estado' => 'Pendiente',
                'observaciones' => $validated['notas'] ?? null,
                'id_inmueble' => $inmueble->id_inmueble,
                'id_usuario' => $user->id_usuario,
                'id_proceso' => $expediente->id_proceso,
            ]);

            PreferenciaUsuario::create([
                'id_usuario' => $user->id_usuario,
                'id_inmueble' => $inmueble->id_inmueble,
                'tipo_evento' => 'solicitud',
                'ciudad' => $inmueble->ciudad,
                'tipo_inmueble' => $inmueble->tipo_inmueble,
                'presupuesto_max' => $inmueble->precio,
            ]);

            $admins = Usuario::whereHas('roles', fn ($q) => $q->where('nombre', 'Administrador'))->get();
            foreach ($admins as $admin) {
                Notificacion::create([
                    'id_usuario' => $admin->id_usuario,
                    'titulo' => 'Nueva visita agendada',
                    'mensaje' => "{$user->nombreCompleto()} agendó visita a {$inmueble->titulo} para el {$fechaHora->format('Y-m-d h:i A')}.",
                    'tipo' => 'oportunidad',
                    'leida' => false,
                ]);
            }

            $this->auditoriaService->log($user, 'Agendar Visita', 'Visita', $visita->id_visita, $inmueble->titulo);
        });

        return back()->with('success', 'Visita agendada correctamente.');
    }

    public function reschedule(Request $request, Visita $visita): RedirectResponse
    {
        if ((int) $visita->id_usuario !== (int) $request->user()->id_usuario) {
            abort(403, 'No tienes permiso para reprogramar esta visita.');
        }

        $validated = $request->validate([
            'fecha' => ['required', 'date', 'after_or_equal:today'],
            'hora' => ['required', 'string', 'in:09:00 AM,11:00 AM,02:00 PM,04:00 PM'],
        ]);

        $visita->update([
            'fecha_visita' => Carbon::parse($validated['fecha'].' '.$validated['hora']),
            'estado' => 'Pendiente',
        ]);

        $this->auditoriaService->log($request->user(), 'Reprogramar Visita', 'Visita', $visita->id_visita, $visita->fecha_visita->format('Y-m-d H:i'));

        return back()->with('success', 'Visita reprogramada correctamente.');
    }

    public function cancel(Request $request, Visita $visita): RedirectResponse
    {
        if ((int) $visita->id_usuario !== (int) $request->user()->id_usuario) {
            abort(403, 'No tienes permiso para cancelar esta visita.');
        }

        $visita->update(['estado' => 'Cancelada']);
        $this->auditoriaService->log($request->user(), 'Cancelar Visita', 'Visita', $visita->id_visita, null);

        return back()->with('success', 'Visita cancelada.');
    }
}
