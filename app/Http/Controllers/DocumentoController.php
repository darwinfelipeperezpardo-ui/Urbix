<?php

namespace App\Http\Controllers;

use App\Models\Documento;
use App\Models\Usuario;
use App\Services\PdfGeneratorService;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Str;
use Illuminate\View\View;

class DocumentoController extends Controller
{
    public function __construct(public PdfGeneratorService $pdfGeneratorService) {}

    public function show(Request $request, Documento $documento): View
    {
        $user = $this->authorizeAccess($request, $documento);

        return view('urbix.documento', [
            'documento' => $documento,
            'user' => $user,
        ]);
    }

    public function downloadPdf(Request $request, Documento $documento): Response
    {
        $this->authorizeAccess($request, $documento);

        $header = implode("\n", [
            "Documento: {$documento->titulo}",
            "Tipo: {$documento->tipo_documento} | Estado: {$documento->estado}",
            'Plantilla: '.($documento->plantilla?->nombre ?? 'Urbix')." | Expediente #{$documento->id_proceso}",
            'Fecha de creación: '.($documento->fecha_creacion?->format('Y-m-d H:i') ?? now()->format('Y-m-d H:i')),
            str_repeat('-', 72),
        ]);

        $pdfBytes = $this->pdfGeneratorService->fromText(
            $documento->titulo,
            $header."\n\n".(string) $documento->contenido
        );

        $filename = Str::slug($documento->titulo ?: 'documento-urbix').'.pdf';

        return response($pdfBytes, 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'attachment; filename="'.$filename.'"',
        ]);
    }

    private function authorizeAccess(Request $request, Documento $documento): Usuario
    {
        $user = $request->user();
        $user->loadMissing('roles');

        $documento->load(['expediente.inmueble', 'expediente.usuarios', 'plantilla']);
        $expediente = $documento->expediente;

        $isParticipant = $expediente?->usuarios->contains(
            fn ($u): bool => (int) $u->id_usuario === (int) $user->id_usuario
        ) ?? false;

        if (! $user->isAdmin() && ! $isParticipant) {
            abort(403, 'No tienes autorización para consultar este documento.');
        }

        return $user;
    }
}
