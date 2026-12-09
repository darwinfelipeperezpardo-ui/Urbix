<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Documento;
use App\Models\Expediente;
use App\Models\Inmueble;
use App\Models\MensajeChat;
use App\Models\Plantilla;
use App\Models\Rol;
use App\Models\Solicitud;
use App\Models\Usuario;
use App\Models\Visita;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();
        $user->loadMissing('roles');

        $properties = Inmueble::with('fotografias')
            ->orderByDesc('id_inmueble')
            ->get();

        $visits = Visita::with(['inmueble', 'usuario'])
            ->orderByDesc('id_visita')
            ->get();

        $processes = Expediente::with(['inmueble', 'usuarios', 'documentos.plantilla'])
            ->orderByDesc('id_proceso')
            ->get();

        $inquiries = Solicitud::with('usuario')
            ->orderByDesc('id_solicitud')
            ->get();

        $users = Usuario::with('roles')
            ->orderByDesc('id_usuario')
            ->get();

        $clients = $users->filter(fn (Usuario $u): bool => $u->isClient())->values();

        $roles = Rol::query()
            ->whereIn('nombre', ['Cliente', 'Administrador'])
            ->orderBy('id_rol')
            ->get();

        $templates = Plantilla::orderByDesc('id_plantilla')->get();
        $documents = Documento::with(['expediente.inmueble', 'expediente.usuarios', 'plantilla'])
            ->orderByDesc('id_documento')
            ->get();

        $ciudadesCatalogo = collect(config('urbix.ciudades', []))
            ->merge($properties->pluck('ciudad'))
            ->filter()
            ->unique()
            ->sort()
            ->values();

        $allMessages = MensajeChat::query()
            ->with(['remitente', 'inmueble.fotografias'])
            ->orderBy('id_mensaje')
            ->get()
            ->groupBy('id_cliente');

        $chatClients = $clients->map(function (Usuario $client) use ($allMessages): array {
            $thread = $allMessages->get($client->id_usuario, collect());
            $lastMessage = $thread->last();
            $unreadCount = $thread->where('leido_admin', false)->count();

            return [
                'client' => $client,
                'last_message' => $lastMessage,
                'unread_count' => $unreadCount,
                'messages' => $thread->values(),
            ];
        })->sortByDesc(function (array $item): int {
            return $item['last_message']?->id_mensaje ?? 0;
        })->values();

        $totalUnreadChat = (int) $chatClients->sum('unread_count');

        return view('urbix.panels.admin', [
            'user' => $user,
            'properties' => $properties,
            'visits' => $visits,
            'processes' => $processes,
            'inquiries' => $inquiries,
            'users' => $users,
            'clients' => $clients,
            'companies' => collect(),
            'roles' => $roles,
            'templates' => $templates,
            'documents' => $documents,
            'ciudadesCatalogo' => $ciudadesCatalogo,
            'chatClients' => $chatClients,
            'totalUnreadChat' => $totalUnreadChat,
        ]);
    }
}
