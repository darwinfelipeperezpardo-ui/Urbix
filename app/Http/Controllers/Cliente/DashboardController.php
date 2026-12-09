<?php

namespace App\Http\Controllers\Cliente;

use App\Http\Controllers\Controller;
use App\Models\Inmueble;
use App\Models\MensajeChat;
use App\Models\Solicitud;
use App\Models\Visita;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();
        $user->loadMissing('roles');

        $visits = Visita::with('inmueble.fotografias')
            ->where('id_usuario', $user->id_usuario)
            ->orderByDesc('id_visita')
            ->get();

        $processes = $user->expedientes()
            ->with(['inmueble.fotografias', 'documentos'])
            ->orderByDesc('expediente.id_proceso')
            ->get();

        $inquiries = Solicitud::query()
            ->where('id_usuario', $user->id_usuario)
            ->orWhere('email', $user->correo)
            ->orderByDesc('id_solicitud')
            ->get();

        $availableProperties = Inmueble::published()
            ->orderBy('titulo')
            ->get(['id_inmueble', 'titulo', 'ciudad', 'precio', 'tipo_inmueble']);

        $chatMessages = MensajeChat::query()
            ->with(['remitente', 'inmueble.fotografias'])
            ->where('id_cliente', $user->id_usuario)
            ->orderBy('id_mensaje')
            ->get();

        $unreadChatCount = $chatMessages->where('leido_cliente', false)->count();

        if ($request->query('tab') === 'chat' && $unreadChatCount > 0) {
            MensajeChat::query()
                ->where('id_cliente', $user->id_usuario)
                ->where('leido_cliente', false)
                ->update(['leido_cliente' => true]);
            $unreadChatCount = 0;
        }

        return view('urbix.panels.cliente', [
            'user' => $user,
            'visits' => $visits,
            'processes' => $processes,
            'inquiries' => $inquiries,
            'availableProperties' => $availableProperties,
            'chatMessages' => $chatMessages,
            'unreadChatCount' => $unreadChatCount,
        ]);
    }
}
