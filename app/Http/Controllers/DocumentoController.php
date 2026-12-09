<?php

namespace App\Http\Controllers;

use App\Models\Documento;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DocumentoController extends Controller
{
    public function show(Request $request, Documento $documento): View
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

        return view('urbix.documento', [
            'documento' => $documento,
            'user' => $user,
        ]);
    }
}
