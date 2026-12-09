<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreSimulacionRequest;
use App\Models\Inmueble;
use App\Models\SimulacionCredito;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class SimulacionController extends Controller
{
    public function store(StoreSimulacionRequest $request): RedirectResponse
    {
        $validated = $request->validated();
        $inmueble = Inmueble::findOrFail($validated['id_inmueble']);

        $valorInmueble = (float) $inmueble->precio;
        $cuotaInicial = min((float) $validated['cuota_inicial'], $valorInmueble);
        $montoFinanciar = max($valorInmueble - $cuotaInicial, 0);
        $plazoMeses = (int) $validated['plazo_meses'];
        $tasaAnual = (float) $validated['tasa_interes'];
        $tasaMensual = ($tasaAnual / 100) / 12;

        if ($montoFinanciar <= 0) {
            $cuotaEstimada = 0.0;
        } elseif ($tasaMensual <= 0) {
            $cuotaEstimada = $montoFinanciar / $plazoMeses;
        } else {
            $factor = pow(1 + $tasaMensual, $plazoMeses);
            $cuotaEstimada = $montoFinanciar * (($tasaMensual * $factor) / ($factor - 1));
        }

        SimulacionCredito::create([
            'valor_inmueble' => $valorInmueble,
            'cuota_inicial' => $cuotaInicial,
            'plazo_meses' => $plazoMeses,
            'tasa_interes' => $tasaAnual,
            'cuota_estimada' => round($cuotaEstimada, 2),
            'fecha_simulacion' => now(),
            'id_usuario' => $request->user()->id_usuario,
            'id_inmueble' => $inmueble->id_inmueble,
        ]);

        return back()->with('success', 'Simulación de crédito guardada en tu historial.');
    }

    public function destroy(Request $request, SimulacionCredito $simulacion): RedirectResponse
    {
        $user = $request->user();
        $user->loadMissing('roles');

        if (! $user->isAdmin() && (int) $simulacion->id_usuario !== (int) $user->id_usuario) {
            abort(403, 'No tienes permiso para eliminar esta simulación.');
        }

        $simulacion->delete();

        return back()->with('success', 'Simulación eliminada.');
    }
}
