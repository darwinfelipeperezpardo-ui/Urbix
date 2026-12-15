<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Mail\RecomendacionesInmueblesMail;
use App\Models\Documento;
use App\Models\Expediente;
use App\Models\Inmueble;
use App\Models\MensajeChat;
use App\Models\Notificacion;
use App\Models\PreferenciaUsuario;
use App\Models\Solicitud;
use App\Models\Usuario;
use App\Models\Visita;
use App\Services\AuditoriaService;
use App\Services\PdfGeneratorService;
use App\Services\RecomendacionService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Mail;

class ReporteController extends Controller
{
    public function __construct(
        public PdfGeneratorService $pdfGeneratorService,
        public RecomendacionService $recomendacionService,
        public AuditoriaService $auditoriaService
    ) {}

    public function exportCsv(Request $request): Response
    {
        $properties = Inmueble::orderByDesc('id_inmueble')->get();
        $processes = Expediente::with(['inmueble', 'usuarios'])->orderByDesc('id_proceso')->get();

        $lines = [];
        $lines[] = ['REPORTE COMERCIAL URBIX - INVENTARIO Y OPERACIONES', date('Y-m-d H:i')];
        $lines[] = ['ID Inmueble', 'Titulo', 'Tipo', 'Ciudad', 'Direccion', 'Precio COP', 'Estado', 'Destacado', 'Vistas'];

        foreach ($properties as $p) {
            $lines[] = [
                $p->id_inmueble,
                $p->titulo,
                $p->tipo_inmueble,
                $p->ciudad,
                $p->direccion,
                (int) $p->precio,
                $p->estado,
                $p->destacado ? 'Si' : 'No',
                $p->vistas_count,
            ];
        }

        $lines[] = [];
        $lines[] = ['EXPEDIENTES COMERCIALES (VENTAS Y ARRIENDOS)'];
        $lines[] = ['ID Proceso', 'Tipo Proceso', 'Estado', 'Inmueble', 'Ciudad', 'Cliente', 'Inicio', 'Fin'];

        foreach ($processes as $pr) {
            $lines[] = [
                $pr->id_proceso,
                $pr->tipo_proceso,
                $pr->estado,
                $pr->inmueble?->titulo ?? 'N/A',
                $pr->inmueble?->ciudad ?? 'N/A',
                $pr->usuarios->map(fn ($u) => $u->nombreCompleto())->implode(' / ') ?: 'Sin asignar',
                $pr->fecha_inicio?->format('Y-m-d') ?? '',
                $pr->fecha_fin?->format('Y-m-d') ?? '',
            ];
        }

        $csvContent = "\xEF\xBB\xBF";
        foreach ($lines as $row) {
            $escaped = array_map(
                fn ($cell): string => '"'.str_replace('"', '""', (string) $cell).'"',
                $row
            );
            $csvContent .= implode(',', $escaped)."\r\n";
        }

        $this->auditoriaService->log($request->user(), 'Exportar Reporte CSV', 'Reporte', null, 'Descarga de reporte comercial en CSV/Excel');

        return response($csvContent, 200, [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="urbix-reporte-comercial.csv"',
        ]);
    }

    public function exportPdf(Request $request): Response
    {
        $properties = Inmueble::orderByDesc('id_inmueble')->get();
        $processes = Expediente::with(['inmueble', 'usuarios'])->orderByDesc('id_proceso')->get();

        $vendidos = $properties->where('estado', 'Vendido')->count();
        $arrendados = $properties->where('estado', 'Arrendado')->count();
        $disponibles = $properties->where('estado', 'Disponible')->count();
        $compras = $processes->where('tipo_proceso', 'Compra')->count();
        $arriendos = $processes->where('tipo_proceso', 'Arriendo')->count();

        $bodyLines = [
            'RESUMEN COMERCIAL DE VENTAS Y ARRENDAMIENTOS',
            'Fecha de generación: '.now()->format('Y-m-d H:i'),
            "Inmuebles Totales: {$properties->count()} | Disponibles: {$disponibles} | Vendidos: {$vendidos} | Arrendados: {$arrendados}",
            "Procesos de Compra: {$compras} | Procesos de Arriendo: {$arriendos} | Total Expedientes: {$processes->count()}",
            str_repeat('-', 72),
            'DETALLE DE INMUEBLES:',
        ];

        foreach ($properties as $p) {
            $bodyLines[] = "#{$p->id_inmueble} {$p->titulo} ({$p->tipo_inmueble}, {$p->ciudad}) - {$p->formattedPrice()} [{$p->estado}] | Vistas: {$p->vistas_count}";
        }

        $bodyLines[] = str_repeat('-', 72);
        $bodyLines[] = 'DETALLE DE NEGOCIACIONES / EXPEDIENTES:';

        foreach ($processes as $pr) {
            $clients = $pr->usuarios->map(fn ($u) => $u->nombreCompleto())->implode(', ') ?: 'N/A';
            $bodyLines[] = "Exp #{$pr->id_proceso} ({$pr->tipo_proceso}) - {$pr->estado} | {$pr->inmueble?->titulo} | Cliente: {$clients}";
        }

        $pdfBytes = $this->pdfGeneratorService->fromText(
            'Reporte Comercial Urbix',
            implode("\n", $bodyLines)
        );

        $this->auditoriaService->log($request->user(), 'Exportar Reporte PDF', 'Reporte', null, 'Descarga de reporte comercial en PDF');

        return response($pdfBytes, 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'attachment; filename="urbix-reporte-comercial.pdf"',
        ]);
    }

    public function exportBackup(Request $request): Response
    {
        $snapshot = [
            'generated_at' => now()->toIso8601String(),
            'usuarios' => Usuario::with('roles')->get()->toArray(),
            'inmuebles' => Inmueble::with('fotografias')->get()->toArray(),
            'expedientes' => Expediente::with('usuarios')->get()->toArray(),
            'visitas' => Visita::all()->toArray(),
            'documentos' => Documento::all()->toArray(),
            'solicitudes' => Solicitud::all()->toArray(),
            'mensajes_chat' => MensajeChat::all()->toArray(),
            'preferencias' => PreferenciaUsuario::all()->toArray(),
        ];

        $this->auditoriaService->log($request->user(), 'Respaldo de Base de Datos', 'Sistema', null, 'Exportación de respaldo JSON');

        return response(json_encode($snapshot, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE), 200, [
            'Content-Type' => 'application/json; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="urbix-respaldo-'.date('Ymd-His').'.json"',
        ]);
    }

    public function sendRecommendations(Request $request, Usuario $cliente): RedirectResponse
    {
        $recommended = $this->recomendacionService->forUser($cliente, 3);

        if ($recommended->isEmpty()) {
            return back()->with('error', 'No hay inmuebles disponibles para recomendar en este momento.');
        }

        Mail::to($cliente->correo)->send(new RecomendacionesInmueblesMail($cliente, $recommended));

        $titles = $recommended->pluck('titulo')->implode(', ');

        Notificacion::create([
            'id_usuario' => $cliente->id_usuario,
            'titulo' => 'Nuevas recomendaciones inmobiliarias para ti',
            'mensaje' => "Te enviamos al correo ({$cliente->correo}) sugerencias personalizadas: {$titles}.",
            'tipo' => 'recomendacion',
            'leida' => false,
        ]);

        $this->auditoriaService->log(
            $request->user(),
            'Enviar Recomendaciones por Correo',
            'Usuario',
            $cliente->id_usuario,
            "Recomendaciones enviadas a {$cliente->correo}: {$titles}"
        );

        return redirect()->route('admin.dashboard', ['tab' => 'analitica'])
            ->with('success', "Recomendaciones enviadas por correo a {$cliente->correo}.");
    }

    public function clientHistory(Usuario $cliente): JsonResponse
    {
        $cliente->loadMissing('roles');

        $processes = $cliente->expedientes()->with(['inmueble', 'documentos'])->orderByDesc('expediente.id_proceso')->get();
        $visits = $cliente->visitas()->with('inmueble')->orderByDesc('id_visita')->get();
        $inquiries = Solicitud::where('id_usuario', $cliente->id_usuario)->orWhere('email', $cliente->correo)->orderByDesc('id_solicitud')->get();
        $preferences = PreferenciaUsuario::with('inmueble')->where('id_usuario', $cliente->id_usuario)->latest('id_preferencia')->take(10)->get();

        return response()->json([
            'cliente' => [
                'id_usuario' => $cliente->id_usuario,
                'nombre' => $cliente->nombreCompleto(),
                'correo' => $cliente->correo,
                'telefono' => $cliente->telefono,
                'documento' => $cliente->tipo_documento.' '.$cliente->n_documento,
            ],
            'expedientes' => $processes->map(fn (Expediente $e): array => [
                'id_proceso' => $e->id_proceso,
                'inmueble' => $e->inmueble?->titulo ?? 'N/A',
                'tipo_proceso' => $e->tipo_proceso,
                'estado' => $e->estado,
                'observacion_admin' => $e->observacion_admin,
                'fecha_inicio' => $e->fecha_inicio?->format('Y-m-d'),
                'documentos' => $e->documentos->pluck('titulo'),
            ]),
            'visitas' => $visits->map(fn (Visita $v): array => [
                'inmueble' => $v->inmueble?->titulo ?? 'N/A',
                'fecha' => $v->fecha_visita?->format('Y-m-d h:i A'),
                'estado' => $v->estado,
                'observaciones' => $v->observaciones,
            ]),
            'solicitudes' => $inquiries->map(fn (Solicitud $s): array => [
                'tipo' => $s->tipo,
                'estado' => $s->estado,
                'mensaje' => $s->mensaje,
                'respuesta' => $s->respuesta,
            ]),
            'preferencias' => $preferences->map(fn (PreferenciaUsuario $p): array => [
                'evento' => $p->tipo_evento,
                'ciudad' => $p->ciudad,
                'tipo_inmueble' => $p->tipo_inmueble,
                'inmueble' => $p->inmueble?->titulo,
            ]),
        ]);
    }

    public function markAdminNotificationsRead(Request $request): RedirectResponse
    {
        Notificacion::where('id_usuario', $request->user()->id_usuario)
            ->where('leida', false)
            ->update(['leida' => true]);

        return back()->with('success', 'Alertas marcadas como leídas.');
    }
}
