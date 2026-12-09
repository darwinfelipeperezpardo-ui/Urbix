<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Documento;
use App\Models\Expediente;
use App\Models\Plantilla;
use App\Models\Usuario;
use App\Services\DocumentoService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DocumentoController extends Controller
{
    public function __construct(public DocumentoService $documentoService) {}

    public function store(Request $request, Expediente $expediente): RedirectResponse
    {
        $validated = $request->validate([
            'id_plantilla' => ['required', 'integer', 'exists:plantilla,id_plantilla'],
            'titulo' => ['required', 'string', 'max:200'],
            'notas' => ['nullable', 'string', 'max:2000'],
        ]);

        $plantilla = Plantilla::findOrFail($validated['id_plantilla']);

        $this->documentoService->generateFromTemplate(
            $expediente,
            $plantilla,
            $validated['titulo'],
            $validated['notas'] ?? null
        );

        return back()->with('success', 'Documento legal generado y vinculado al expediente.');
    }

    public function storeDirect(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'id_usuario' => ['required', 'integer', 'exists:usuario,id_usuario'],
            'id_inmueble' => ['required', 'integer', 'exists:inmueble,id_inmueble'],
            'id_plantilla' => ['required', 'integer', 'exists:plantilla,id_plantilla'],
            'tipo_proceso' => ['required', 'string', 'in:Compra,Arriendo,Visita Comercial'],
            'titulo' => ['required', 'string', 'max:200'],
            'notas' => ['nullable', 'string', 'max:2000'],
        ]);

        $cliente = Usuario::findOrFail($validated['id_usuario']);
        $plantilla = Plantilla::findOrFail($validated['id_plantilla']);

        DB::transaction(function () use ($validated, $cliente, $plantilla): void {
            $expediente = Expediente::query()
                ->where('id_inmueble', $validated['id_inmueble'])
                ->whereHas('usuarios', fn ($q) => $q->where('usuario.id_usuario', $cliente->id_usuario))
                ->latest('id_proceso')
                ->first();

            if (! $expediente) {
                $expediente = Expediente::create([
                    'id_inmueble' => (int) $validated['id_inmueble'],
                    'tipo_proceso' => $validated['tipo_proceso'],
                    'estado' => 'En Estudio',
                    'fecha_inicio' => now()->toDateString(),
                    'rol_expediente' => 'Cliente',
                ]);
                $cliente->expedientes()->syncWithoutDetaching([$expediente->id_proceso]);
            }

            $this->documentoService->generateFromTemplate(
                $expediente,
                $plantilla,
                $validated['titulo'],
                $validated['notas'] ?? null
            );
        });

        return redirect()->route('admin.dashboard', ['tab' => 'documentos'])
            ->with('success', 'Documento legal creado y asociado al cliente.');
    }

    public function destroy(Documento $documento): RedirectResponse
    {
        $documento->delete();

        return back()->with('success', 'Documento eliminado.');
    }
}
