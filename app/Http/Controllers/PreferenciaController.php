<?php

namespace App\Http\Controllers;

use App\Models\Inmueble;
use App\Models\Notificacion;
use App\Models\PreferenciaUsuario;
use App\Models\Usuario;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PreferenciaController extends Controller
{
    public function trackView(Request $request, Inmueble $inmueble): JsonResponse
    {
        $inmueble->increment('vistas_count');
        $user = $request->user();

        PreferenciaUsuario::create([
            'id_usuario' => $user?->id_usuario,
            'id_inmueble' => $inmueble->id_inmueble,
            'tipo_evento' => 'vista',
            'ciudad' => $inmueble->ciudad,
            'tipo_inmueble' => $inmueble->tipo_inmueble,
            'presupuesto_max' => $inmueble->precio,
        ]);

        if ($user && $user->isClient()) {
            $recentViews = PreferenciaUsuario::query()
                ->where('id_usuario', $user->id_usuario)
                ->where('id_inmueble', $inmueble->id_inmueble)
                ->where('tipo_evento', 'vista')
                ->count();

            if ($recentViews === 3) {
                $this->notifyAdmins(
                    'Oportunidad comercial detectada',
                    "El cliente {$user->nombreCompleto()} ha consultado {$inmueble->titulo} ({$inmueble->ciudad}) 3 veces."
                );
            }
        }

        return response()->json([
            'vistas_count' => $inmueble->fresh()->vistas_count,
        ]);
    }

    public function trackSearch(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'ciudad' => ['nullable', 'string', 'max:100'],
            'tipo_inmueble' => ['nullable', 'string', 'max:50'],
            'presupuesto_max' => ['nullable', 'numeric', 'min:0'],
        ]);

        $city = ($validated['ciudad'] ?? 'all') !== 'all' ? $validated['ciudad'] : null;
        $type = ($validated['tipo_inmueble'] ?? 'all') !== 'all' ? $validated['tipo_inmueble'] : null;
        $budget = isset($validated['presupuesto_max']) && is_numeric($validated['presupuesto_max'])
            ? (float) $validated['presupuesto_max']
            : null;

        if ($city === null && $type === null && $budget === null) {
            return response()->json(['recorded' => false]);
        }

        PreferenciaUsuario::create([
            'id_usuario' => $request->user()?->id_usuario,
            'tipo_evento' => 'busqueda',
            'ciudad' => $city,
            'tipo_inmueble' => $type,
            'presupuesto_max' => $budget,
        ]);

        return response()->json(['recorded' => true]);
    }

    private function notifyAdmins(string $titulo, string $mensaje): void
    {
        $admins = Usuario::whereHas('roles', fn ($q) => $q->where('nombre', 'Administrador'))->get();
        foreach ($admins as $admin) {
            Notificacion::create([
                'id_usuario' => $admin->id_usuario,
                'titulo' => $titulo,
                'mensaje' => $mensaje,
                'tipo' => 'oportunidad',
                'leida' => false,
            ]);
        }
    }
}
