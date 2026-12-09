<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Plantilla;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class PlantillaController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nombre' => ['required', 'string', 'max:150'],
            'tipo_documento' => ['required', 'string', 'max:50'],
            'archivo' => ['required', 'string', 'max:255'],
        ]);

        Plantilla::create([
            'nombre' => trim($validated['nombre']),
            'tipo_documento' => trim($validated['tipo_documento']),
            'archivo' => trim($validated['archivo']),
            'es_predeterminada' => false,
            'id_administrador' => $request->user()->id_usuario,
        ]);

        return back()->with('success', 'Plantilla documental registrada.');
    }

    public function destroy(Plantilla $plantilla): RedirectResponse
    {
        $plantilla->delete();

        return back()->with('success', 'Plantilla eliminada.');
    }
}
