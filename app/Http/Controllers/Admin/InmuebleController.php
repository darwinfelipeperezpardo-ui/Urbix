<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreInmuebleRequest;
use App\Http\Requests\UpdateInmuebleRequest;
use App\Models\Inmueble;
use App\Models\Usuario;
use App\Services\InmuebleService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class InmuebleController extends Controller
{
    public function __construct(public InmuebleService $inmuebleService) {}

    public function store(StoreInmuebleRequest $request): RedirectResponse
    {
        $validated = $request->validated();
        $owner = ! empty($validated['id_propietario'])
            ? Usuario::find($validated['id_propietario'])
            : null;

        $this->inmuebleService->createProperty($validated, $owner);

        return back()->with('success', 'Inmueble creado en la base de datos.');
    }

    public function update(UpdateInmuebleRequest $request, Inmueble $inmueble): RedirectResponse
    {
        $validated = $request->validated();
        $owner = ! empty($validated['id_propietario'])
            ? Usuario::find($validated['id_propietario'])
            : null;

        $this->inmuebleService->updateProperty(
            $inmueble,
            $validated,
            $owner,
            array_key_exists('id_propietario', $validated)
        );

        return back()->with('success', 'Inmueble actualizado correctamente.');
    }

    public function toggleStatus(Request $request, Inmueble $inmueble): RedirectResponse
    {
        $validated = $request->validate([
            'nuevo_estado' => ['required', 'string', 'in:Disponible,Borrador,Reservado,Vendido'],
        ]);

        $inmueble->update([
            'estado' => $validated['nuevo_estado'],
        ]);

        return back()->with('success', 'Estado actualizado correctamente.');
    }

    public function destroy(Inmueble $inmueble): RedirectResponse
    {
        $inmueble->delete();

        return back()->with('success', 'Inmueble eliminado de la base de datos.');
    }
}
