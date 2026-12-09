<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreVisitaRequest;
use App\Models\Expediente;
use App\Models\Visita;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class VisitaController extends Controller
{
    public function store(StoreVisitaRequest $request): RedirectResponse
    {
        $validated = $request->validated();
        $user = $request->user();

        $fechaHora = Carbon::parse($validated['fecha'].' '.$validated['hora']);

        DB::transaction(function () use ($validated, $user, $fechaHora): void {
            $expediente = Expediente::create([
                'id_inmueble' => (int) $validated['id_inmueble'],
                'tipo_proceso' => 'Visita Comercial',
                'estado' => 'Activo',
                'fecha_inicio' => now()->toDateString(),
                'rol_expediente' => 'Cliente',
            ]);

            $user->expedientes()->attach($expediente->id_proceso);

            Visita::create([
                'fecha_visita' => $fechaHora,
                'estado' => 'Pendiente',
                'observaciones' => $validated['notas'] ?? null,
                'id_inmueble' => (int) $validated['id_inmueble'],
                'id_usuario' => $user->id_usuario,
                'id_proceso' => $expediente->id_proceso,
            ]);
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

        return back()->with('success', 'Visita reprogramada correctamente.');
    }

    public function cancel(Request $request, Visita $visita): RedirectResponse
    {
        if ((int) $visita->id_usuario !== (int) $request->user()->id_usuario) {
            abort(403, 'No tienes permiso para cancelar esta visita.');
        }

        $visita->update(['estado' => 'Cancelada']);

        return back()->with('success', 'Visita cancelada.');
    }
}
