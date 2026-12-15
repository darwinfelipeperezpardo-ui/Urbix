<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditoriaActividad;
use App\Models\Documento;
use App\Models\Expediente;
use App\Models\Inmueble;
use App\Models\MensajeChat;
use App\Models\Notificacion;
use App\Models\Plantilla;
use App\Models\PreferenciaUsuario;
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
            ->withCount(['expedientes', 'visitas'])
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

        // Analítica y preferencias (RF-25, RF-31, RF-33, RF-35, RF-39, RNF-15)
        $preferences = PreferenciaUsuario::with(['usuario', 'inmueble'])->latest('id_preferencia')->take(100)->get();
        $topCities = $preferences->pluck('ciudad')->filter()->countBy()->sortDesc()->take(5);
        $topTypes = $preferences->pluck('tipo_inmueble')->filter()->countBy()->sortDesc();
        $viewStats = $properties->sortByDesc('vistas_count')->values();
        $lowInteractionProperties = $properties
            ->filter(fn (Inmueble $p): bool => $p->estado !== 'Borrador' && $p->vistas_count < 3 && $p->expedientes_count === 0 && $p->visitas_count === 0)
            ->values();

        $commercialStats = [
            'disponibles' => $properties->where('estado', 'Disponible')->count(),
            'vendidos' => $properties->where('estado', 'Vendido')->count(),
            'arrendados' => $properties->where('estado', 'Arrendado')->count(),
            'reservados' => $properties->where('estado', 'Reservado')->count(),
            'compras' => $processes->where('tipo_proceso', 'Compra')->count(),
            'arriendos' => $processes->where('tipo_proceso', 'Arriendo')->count(),
            'valor_portafolio' => (float) $properties->sum('precio'),
        ];

        $adminAlerts = Notificacion::query()
            ->where('id_usuario', $user->id_usuario)
            ->orderByDesc('id_notificacion')
            ->take(20)
            ->get();

        $unreadAlertsCount = $adminAlerts->where('leida', false)->count();

        $auditLogs = AuditoriaActividad::with('usuario')
            ->orderByDesc('id_auditoria')
            ->take(30)
            ->get();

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
            'topCities' => $topCities,
            'topTypes' => $topTypes,
            'viewStats' => $viewStats,
            'lowInteractionProperties' => $lowInteractionProperties,
            'commercialStats' => $commercialStats,
            'adminAlerts' => $adminAlerts,
            'unreadAlertsCount' => $unreadAlertsCount,
            'auditLogs' => $auditLogs,
        ]);
    }
}
