<?php

namespace App\Services;

use App\Models\Inmueble;
use App\Models\PreferenciaUsuario;
use App\Models\Usuario;
use Illuminate\Support\Collection;

class RecomendacionService
{
    /**
     * Analyze a client's interactions and searches to recommend matching available properties.
     *
     * @return Collection<int, Inmueble>
     */
    public function forUser(Usuario $user, int $limit = 3): Collection
    {
        $prefs = PreferenciaUsuario::query()
            ->where('id_usuario', $user->id_usuario)
            ->latest('id_preferencia')
            ->take(20)
            ->get();

        $topCities = $prefs->pluck('ciudad')->filter()->countBy()->sortDesc()->keys()->take(2)->values();
        $topTypes = $prefs->pluck('tipo_inmueble')->filter()->countBy()->sortDesc()->keys()->take(1)->values();
        $maxBudget = $prefs->pluck('presupuesto_max')->filter()->max();

        $query = Inmueble::with('fotografias')
            ->where('estado', 'Disponible');

        if ($topCities->isNotEmpty() || $topTypes->isNotEmpty() || $maxBudget) {
            $query->where(function ($q) use ($topCities, $topTypes, $maxBudget): void {
                if ($topCities->isNotEmpty()) {
                    $q->orWhereIn('ciudad', $topCities->all());
                }
                if ($topTypes->isNotEmpty()) {
                    $q->orWhereIn('tipo_inmueble', $topTypes->all());
                }
                if ($maxBudget) {
                    $q->orWhere('precio', '<=', $maxBudget);
                }
            });
        }

        $matches = $query->orderByDesc('destacado')->orderByDesc('vistas_count')->take($limit)->get();

        if ($matches->isEmpty()) {
            return Inmueble::with('fotografias')
                ->where('estado', 'Disponible')
                ->orderByDesc('destacado')
                ->orderByDesc('id_inmueble')
                ->take($limit)
                ->get();
        }

        return $matches;
    }
}
