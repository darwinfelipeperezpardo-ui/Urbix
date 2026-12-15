<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreInmuebleRequest;
use App\Http\Requests\UpdateInmuebleRequest;
use App\Models\Inmueble;
use App\Models\Usuario;
use App\Services\AuditoriaService;
use App\Services\InmuebleService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class InmuebleController extends Controller
{
    public function __construct(
        public InmuebleService $inmuebleService,
        public AuditoriaService $auditoriaService
    ) {}

    public function store(StoreInmuebleRequest $request): RedirectResponse
    {
        $validated = $request->validated();
        $owner = ! empty($validated['id_propietario'])
            ? Usuario::find($validated['id_propietario'])
            : null;

        $inmueble = $this->inmuebleService->createProperty($validated, $owner);
        $this->auditoriaService->log($request->user(), 'Crear Inmueble', 'Inmueble', $inmueble->id_inmueble, $inmueble->titulo);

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

        $this->auditoriaService->log($request->user(), 'Actualizar Inmueble', 'Inmueble', $inmueble->id_inmueble, $inmueble->titulo);

        return back()->with('success', 'Inmueble actualizado correctamente.');
    }

    public function toggleStatus(Request $request, Inmueble $inmueble): RedirectResponse
    {
        $validated = $request->validate([
            'nuevo_estado' => ['required', 'string', 'in:Disponible,Borrador,Reservado,Vendido,Arrendado'],
        ]);

        $inmueble->update([
            'estado' => $validated['nuevo_estado'],
        ]);

        $this->auditoriaService->log($request->user(), 'Cambiar Estado Inmueble', 'Inmueble', $inmueble->id_inmueble, "{$inmueble->titulo} -> {$validated['nuevo_estado']}");

        return back()->with('success', 'Estado actualizado correctamente.');
    }

    public function destroy(Request $request, Inmueble $inmueble): RedirectResponse
    {
        $titulo = $inmueble->titulo;
        $id = $inmueble->id_inmueble;
        $inmueble->delete();

        $this->auditoriaService->log($request->user(), 'Eliminar Inmueble', 'Inmueble', $id, $titulo);

        return back()->with('success', 'Inmueble eliminado de la base de datos.');
    }
}
