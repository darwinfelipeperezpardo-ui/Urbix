<?php

namespace App\Http\Controllers\Empresa;

use App\Http\Controllers\Controller;
use App\Models\Expediente;
use App\Models\Inmueble;
use App\Models\SimulacionCredito;
use App\Models\Visita;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();
        $user->loadMissing('roles');

        $properties = $user->propiedades()
            ->with('fotografias')
            ->orderByDesc('inmueble.id_inmueble')
            ->get();

        $propertyIds = $properties->pluck('id_inmueble');

        $visits = Visita::with(['inmueble', 'usuario'])
            ->whereIn('id_inmueble', $propertyIds)
            ->orderByDesc('id_visita')
            ->get();

        $processes = Expediente::with(['inmueble', 'usuarios', 'documentos'])
            ->whereIn('id_inmueble', $propertyIds)
            ->orderByDesc('id_proceso')
            ->get();

        $simulations = SimulacionCredito::with(['inmueble', 'usuario'])
            ->whereIn('id_inmueble', $propertyIds)
            ->orderByDesc('id_simulacion')
            ->get();

        $ciudadesCatalogo = collect(config('urbix.ciudades', []))
            ->merge(Inmueble::query()->select('ciudad')->distinct()->pluck('ciudad'))
            ->filter()
            ->unique()
            ->sort()
            ->values();

        return view('urbix.panels.empresa', [
            'user' => $user,
            'properties' => $properties,
            'visits' => $visits,
            'processes' => $processes,
            'simulations' => $simulations,
            'ciudadesCatalogo' => $ciudadesCatalogo,
        ]);
    }
}
