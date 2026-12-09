<?php

namespace App\Http\Controllers\Cliente;

use App\Http\Controllers\Controller;
use App\Models\MensajeChat;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class ChatController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $user = $request->user();

        MensajeChat::query()
            ->where('id_cliente', $user->id_usuario)
            ->where('leido_cliente', false)
            ->update(['leido_cliente' => true]);

        $messages = MensajeChat::query()
            ->with(['remitente', 'inmueble.fotografias'])
            ->where('id_cliente', $user->id_usuario)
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

        return response()->json(['messages' => $messages]);
    }

    public function store(Request $request): JsonResponse|RedirectResponse
    {
        $validated = $request->validate([
            'mensaje' => ['required', 'string', 'max:2000'],
        ]);

        $user = $request->user();

        $msg = MensajeChat::create([
            'id_cliente' => $user->id_usuario,
            'id_remitente' => $user->id_usuario,
            'remitente_rol' => 'Cliente',
            'mensaje' => trim($validated['mensaje']),
            'leido_admin' => false,
            'leido_cliente' => true,
        ]);

        if ($request->expectsJson()) {
            return response()->json([
                'message' => [
                    'id_mensaje' => $msg->id_mensaje,
                    'remitente_rol' => $msg->remitente_rol,
                    'remitente_nombre' => $user->nombreCompleto(),
                    'mensaje' => $msg->mensaje,
                    'created_at' => $msg->created_at?->format('Y-m-d H:i'),
                    'inmueble' => null,
                ],
            ], 201);
        }

        return redirect()->route('cliente.dashboard', ['tab' => 'chat'])
            ->with('success', 'Mensaje enviado al asesor Urbix.');
    }
}
