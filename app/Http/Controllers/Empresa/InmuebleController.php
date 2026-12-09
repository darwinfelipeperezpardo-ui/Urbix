<?php

namespace App\Http\Controllers\Empresa;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreInmuebleRequest;
use App\Http\Requests\UpdateInmuebleRequest;
use App\Models\Inmueble;
use App\Services\InmuebleService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class InmuebleController extends Controller
{
    public function __construct(public InmuebleService $inmuebleService) {}

    public function store(StoreInmuebleRequest $request): RedirectResponse
    {
        $this->inmuebleService->createProperty($request->validated(), $request->user());

        return back()->with('success', 'Inmueble publicado y asociado a tu empresa.');
    }

    public function update(UpdateInmuebleRequest $request, Inmueble $inmueble): RedirectResponse
    {
        $inmueble->loadMissing('propietarios');
        if (! $inmueble->isOwnedBy($request->user())) {
            abort(403, 'No tienes permiso para modificar este inmueble.');
        }

        $this->inmuebleService->updateProperty($inmueble, $request->validated());

        return back()->with('success', 'Inmueble actualizado correctamente.');
    }

    public function toggleStatus(Request $request, Inmueble $inmueble): RedirectResponse
    {
        $inmueble->loadMissing('propietarios');
        if (! $inmueble->isOwnedBy($request->user())) {
            abort(403, 'No tienes permiso para modificar este inmueble.');
        }

        $validated = $request->validate([
            'nuevo_estado' => ['required', 'string', 'in:Disponible,Borrador,Reservado,Vendido'],
        ]);

        $inmueble->update(['estado' => $validated['nuevo_estado']]);

        return back()->with('success', 'Estado del inmueble actualizado.');
    }

    public function destroy(Request $request, Inmueble $inmueble): RedirectResponse
    {
        $inmueble->loadMissing('propietarios');
        if (! $inmueble->isOwnedBy($request->user())) {
            abort(403, 'No tienes permiso para eliminar este inmueble.');
        }

        $inmueble->delete();

        return back()->with('success', 'Inmueble eliminado del portafolio de tu empresa.');
    }
}
