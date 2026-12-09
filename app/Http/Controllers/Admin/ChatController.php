<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Inmueble;
use App\Models\MensajeChat;
use App\Models\Usuario;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class ChatController extends Controller
{
    public function messages(Request $request, Usuario $cliente): JsonResponse
    {
        MensajeChat::query()
            ->where('id_cliente', $cliente->id_usuario)
            ->where('leido_admin', false)
            ->update(['leido_admin' => true]);

        $messages = MensajeChat::query()
            ->with(['remitente', 'inmueble.fotografias'])
            ->where('id_cliente', $cliente->id_usuario)
            ->orderBy('id_mensaje')
            ->get()
            ->map(fn (MensajeChat $msg): array => [
                'id_mensaje' => $msg->id_mensaje,
                'remitente_rol' => $msg->remitente_rol,
                'remitente_nombre' => $msg->remitente?->nombreCompleto() ?? $msg->remitente_rol,
                'mensaje' => $msg->mensaje,
                'created_at' => $msg->created_at?->format('Y-m-d H:i'),
                'inmueble' => $msg->inmueble ? [
                    'id_inmueble' => $msg->inmueble->id_inmueble,
                    'titulo' => $msg->inmueble->titulo,
                    'ciudad' => $msg->inmueble->ciudad,
                    'precio_fmt' => $msg->inmueble->formattedPrice(),
                    'foto' => $msg->inmueble->coverPhotoUrl(),
                ] : null,
            ]);

        return response()->json([
            'cliente' => [
                'id_usuario' => $cliente->id_usuario,
                'nombre' => $cliente->nombreCompleto(),
                'correo' => $cliente->correo,
                'telefono' => $cliente->telefono,
                'whatsapp_url' => $cliente->whatsappUrl(),
            ],
            'messages' => $messages,
        ]);
    }

    public function store(Request $request, Usuario $cliente): JsonResponse|RedirectResponse
    {
        $validated = $request->validate([
            'mensaje' => ['nullable', 'string', 'max:2000', 'required_without:id_inmueble'],
            'id_inmueble' => ['nullable', 'integer', 'exists:inmueble,id_inmueble'],
        ]);

        $admin = $request->user();
        $inmueble = ! empty($validated['id_inmueble'])
            ? Inmueble::with('fotografias')->find($validated['id_inmueble'])
            : null;

        $texto = trim((string) ($validated['mensaje'] ?? ''));
        if ($texto === '' && $inmueble) {
            $texto = 'Te comparto esta ficha de inmueble que se ajusta a tu búsqueda:';
        }

        $msg = MensajeChat::create([
            'id_cliente' => $cliente->id_usuario,
            'id_remitente' => $admin->id_usuario,
            'remitente_rol' => 'Administrador',
            'mensaje' => $texto,
            'id_inmueble' => $inmueble?->id_inmueble,
            'leido_admin' => true,
            'leido_cliente' => false,
        ]);

        if ($request->expectsJson()) {
            return response()->json([
                'message' => [
                    'id_mensaje' => $msg->id_mensaje,
                    'remitente_rol' => $msg->remitente_rol,
                    'remitente_nombre' => $admin->nombreCompleto(),
                    'mensaje' => $msg->mensaje,
                    'created_at' => $msg->created_at?->format('Y-m-d H:i'),
                    'inmueble' => $inmueble ? [
                        'id_inmueble' => $inmueble->id_inmueble,
                        'titulo' => $inmueble->titulo,
                        'ciudad' => $inmueble->ciudad,
                        'precio_fmt' => $inmueble->formattedPrice(),
                        'foto' => $inmueble->coverPhotoUrl(),
                    ] : null,
                ],
            ], 201);
        }

        return redirect()->route('admin.dashboard', ['tab' => 'chat', 'chat_cliente' => $cliente->id_usuario])
            ->with('success', 'Mensaje enviado al cliente.');
    }
}
