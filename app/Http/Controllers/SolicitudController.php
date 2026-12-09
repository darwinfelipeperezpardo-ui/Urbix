<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreSolicitudRequest;
use App\Models\Solicitud;
use Illuminate\Http\RedirectResponse;

class SolicitudController extends Controller
{
    public function store(StoreSolicitudRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        Solicitud::create([
            'id_usuario' => $request->user()?->id_usuario,
            'nombre' => trim($validated['nombre']),
            'email' => strtolower(trim($validated['email'])),
            'tipo' => trim($validated['tipo']),
            'mensaje' => trim($validated['mensaje']),
            'estado' => 'Recibida',
        ]);

        $whatsappText = sprintf(
            "Hola Urbix, soy *%s* (%s).\n*Tipo de solicitud:* %s\n*Mensaje:* %s",
            trim($validated['nombre']),
            trim($validated['email']),
            trim($validated['tipo']),
            trim($validated['mensaje'])
        );

        $whatsappNumber = (string) config('urbix.whatsapp_number');
        $whatsappUrl = 'https://wa.me/'.$whatsappNumber.'?text='.rawurlencode($whatsappText);

        return redirect(route('home').'#contacto')
            ->with('success', 'Solicitud guardada correctamente.')
            ->with('whatsapp_url', $whatsappUrl);
    }
}
