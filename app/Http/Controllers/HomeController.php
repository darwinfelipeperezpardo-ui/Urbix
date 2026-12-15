<?php

namespace App\Http\Controllers;

use App\Models\Inmueble;
use Illuminate\Http\Request;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(Request $request): View
    {
        $publishedProperties = Inmueble::with('fotografias')
            ->published()
            ->orderByDesc('id_inmueble')
            ->get();

        $featuredProperties = $publishedProperties
            ->where('destacado', true)
            ->values();

        $ciudadesCatalogo = collect(config('urbix.ciudades', []))
            ->merge($publishedProperties->pluck('ciudad'))
            ->filter()
            ->unique()
            ->sort()
            ->values();

        $user = $request->user();
        $clientSummary = null;

        if ($user) {
            $user->loadMissing('roles');

            $clientSummary = [
                'role' => $user->primaryRoleName(),
                'dashboard_url' => route($user->dashboardRouteName()),
                'visitas_count' => $user->isClient() ? $user->visitas()->count() : null,
                'procesos_count' => $user->isClient() ? $user->expedientes()->count() : null,
            ];
        }

        return view('urbix.index', [
            'user' => $user,
            'publishedProperties' => $publishedProperties,
            'featuredProperties' => $featuredProperties,
            'ciudades' => $ciudadesCatalogo,
            'clientSummary' => $clientSummary,
        ]);
    }
}
