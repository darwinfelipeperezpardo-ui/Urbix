<?php

namespace App\Http\Controllers;

use App\Models\Inmueble;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CiudadController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $query = mb_strtolower(trim($request->string('q')->toString()));

        $dbCities = Inmueble::query()
            ->select('ciudad')
            ->distinct()
            ->pluck('ciudad');

        $ciudades = collect(config('urbix.ciudades', []))
            ->merge($dbCities)
            ->filter()
            ->unique()
            ->sort(SORT_NATURAL | SORT_FLAG_CASE)
            ->values();

        if ($query !== '') {
            $ciudades = $ciudades
                ->filter(fn (string $city): bool => str_contains(mb_strtolower($city), $query))
                ->values();
        }

        return response()->json([
            'ciudades' => $ciudades->all(),
            'total' => $ciudades->count(),
        ]);
    }
}
