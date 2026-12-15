<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreExpedienteRequest;
use App\Models\Expediente;
use App\Models\Inmueble;
use App\Models\Notificacion;
use App\Models\PreferenciaUsuario;
use App\Models\Usuario;
use App\Services\AuditoriaService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;

class ExpedienteController extends Controller
{
    public function __construct(public AuditoriaService $auditoriaService) {}

    public function store(StoreExpedienteRequest $request): RedirectResponse
    {
        $validated = $request->validated();
        $user = $request->user();
        $inmueble = Inmueble::findOrFail((int) $validated['id_inmueble']);

        DB::transaction(function () use ($validated, $user, $inmueble): void {
            $expediente = Expediente::create([
                'id_inmueble' => $inmueble->id_inmueble,
                'tipo_proceso' => $validated['modalidad'],
                'estado' => 'En Estudio',
                'fecha_inicio' => now()->toDateString(),
                'rol_expediente' => 'Cliente',
            ]);

            $user->expedientes()->attach($expediente->id_proceso);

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
                    'titulo' => "Nueva oportunidad de {$validated['modalidad']}",
                    'mensaje' => "{$user->nombreCompleto()} inició proceso #{$expediente->id_proceso} para {$inmueble->titulo} ({$inmueble->ciudad}).",
                    'tipo' => 'oportunidad',
                    'leida' => false,
                ]);
            }

            $this->auditoriaService->log($user, 'Iniciar Proceso', 'Expediente', $expediente->id_proceso, "{$validated['modalidad']} - {$inmueble->titulo}");
        });

        return back()->with('success', 'Proceso de compra/arriendo registrado.');
    }
}
