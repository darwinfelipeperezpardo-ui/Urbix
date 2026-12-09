@extends('urbix.layouts.app')

@section('title', 'Panel Cliente | Urbix')

@section('nav')
    <nav class="hidden lg:flex items-center gap-6">
        <a href="{{ route('home') }}" class="text-sm font-medium text-ub-navy hover:text-ub-primary">Catálogo Público</a>
        <a href="{{ route('cliente.dashboard') }}" class="text-sm font-semibold text-ub-primary">Mi Panel Cliente</a>
    </nav>
@endsection

@section('content')
    <section class="pt-28 pb-16 bg-ub-surface min-h-[85vh]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col gap-6">
            <div class="bg-ub-navy text-white rounded-3xl p-6 sm:p-8 flex flex-wrap items-center justify-between gap-4 shadow-lg">
                <div>
                    <span class="text-[11px] uppercase tracking-[0.2em] text-ub-turquoise font-semibold">Portal de Cliente Urbix</span>
                    <h1 class="font-serif text-3xl mt-1">Hola, {{ $user->nombreCompleto() }}</h1>
                    <p class="text-xs text-ub-sky-soft/80 mt-1">{{ $user->correo }} &bull; {{ $user->tipo_documento }} {{ $user->n_documento }}</p>
                </div>
                <a href="{{ route('home') }}#propiedades" class="px-5 py-2.5 rounded-xl bg-ub-turquoise text-ub-navy text-xs font-bold hover:bg-ub-sky-accent">
                    Explorar Catálogo
                </a>
            </div>

            <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
                <div class="bg-ub-white p-4 rounded-2xl border border-ub-sky-border">
                    <p class="text-[11px] uppercase text-ub-navy-light font-semibold">Mis Procesos</p>
                    <p class="font-serif text-3xl text-ub-primary mt-1">{{ $processes->count() }}</p>
                </div>
                <div class="bg-ub-white p-4 rounded-2xl border border-ub-sky-border">
                    <p class="text-[11px] uppercase text-ub-navy-light font-semibold">Visitas Agendadas</p>
                    <p class="font-serif text-3xl text-ub-navy mt-1">{{ $visits->count() }}</p>
                </div>
                <div class="bg-ub-white p-4 rounded-2xl border border-ub-sky-border">
                    <p class="text-[11px] uppercase text-ub-navy-light font-semibold">Solicitudes</p>
                    <p class="font-serif text-3xl text-ub-turquoise-dark mt-1">{{ $inquiries->count() }}</p>
                </div>
                <div class="bg-ub-white p-4 rounded-2xl border border-ub-sky-border">
                    <p class="text-[11px] uppercase text-ub-navy-light font-semibold">Mensajes sin leer</p>
                    <p id="client-chat-kpi" class="font-serif text-3xl text-ub-navy mt-1">{{ $unreadChatCount }}</p>
                </div>
            </div>

            <div class="flex flex-wrap gap-2">
                <button type="button" data-panel-tab="procesos">Procesos y Documentos</button>
                <button type="button" data-panel-tab="chat">
                    Chat con Asesor
                    @if ($unreadChatCount > 0)
                        <span id="client-chat-badge" class="ml-1 px-2 py-0.5 rounded-full text-[10px] bg-ub-turquoise text-ub-navy font-bold">{{ $unreadChatCount }}</span>
                    @endif
                </button>
                <button type="button" data-panel-tab="visitas">Mis Visitas</button>
                <button type="button" data-panel-tab="solicitudes">Mis Solicitudes</button>
                <button type="button" data-panel-tab="perfil">Mi Perfil</button>
            </div>

            <!-- PROCESOS Y DOCUMENTOS -->
            <div data-panel-section="procesos" class="flex flex-col gap-4">
                <div class="bg-ub-white p-6 rounded-3xl border border-ub-sky-border shadow-sm">
                    <h2 class="font-serif text-xl text-ub-navy mb-4">Iniciar Nuevo Proceso Inmobiliario</h2>
                    <form action="{{ route('procesos.store') }}" method="POST" class="grid grid-cols-1 sm:grid-cols-4 gap-3 text-xs">
                        @csrf
                        <select name="id_inmueble" required class="sm:col-span-2 px-3 py-2.5 rounded-xl bg-ub-surface border border-ub-sky-border">
                            @foreach ($availableProperties as $prop)
                                <option value="{{ $prop->id_inmueble }}">{{ $prop->titulo }} — {{ $prop->ciudad }} ({{ $prop->formattedPrice() }})</option>
                            @endforeach
                        </select>
                        <select name="modalidad" required class="px-3 py-2.5 rounded-xl bg-ub-surface border border-ub-sky-border">
                            <option value="Compra">Compra</option>
                            <option value="Arriendo">Arriendo</option>
                        </select>
                        <button type="submit" class="py-2.5 px-4 rounded-xl bg-ub-primary text-white font-semibold">Iniciar Proceso</button>
                    </form>
                </div>

                <div class="bg-ub-white p-6 rounded-3xl border border-ub-sky-border shadow-sm flex flex-col gap-3">
                    <h2 class="font-serif text-xl text-ub-navy">Historial de Expedientes</h2>
                    @forelse ($processes as $process)
                        <div class="p-4 rounded-2xl bg-ub-surface border border-ub-sky-border flex flex-col gap-3">
                            <div class="flex flex-wrap justify-between items-center gap-2">
                                <div>
                                    <p class="font-semibold text-sm text-ub-navy">
                                        Expediente #{{ $process->id_proceso }} &bull; {{ $process->inmueble?->titulo }} ({{ $process->tipo_proceso }})
                                    </p>
                                    <p class="text-xs text-ub-navy-light">
                                        {{ $process->inmueble?->ciudad }} &bull; {{ $process->inmueble?->formattedPrice() }} &bull; Inicio: {{ $process->fecha_inicio?->format('Y-m-d') }}
                                    </p>
                                </div>
                                <span class="px-3 py-1 rounded-full text-xs font-semibold bg-ub-sky-soft text-ub-primary">{{ $process->estado }}</span>
                            </div>

                            @if ($process->documentos->isNotEmpty())
                                <div class="pt-3 border-t border-ub-sky-border/70 flex flex-wrap gap-2 items-center">
                                    <span class="text-[11px] font-semibold text-ub-navy-light">Documentos asociados:</span>
                                    @foreach ($process->documentos as $doc)
                                        <a href="{{ route('documentos.show', $doc) }}" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-ub-white border border-ub-sky-border hover:border-ub-primary text-xs font-semibold text-ub-navy">
                                            <i data-lucide="file-text" class="w-3.5 h-3.5 text-ub-primary"></i>
                                            <span>{{ $doc->titulo }}</span>
                                        </a>
                                    @endforeach
                                </div>
                            @endif
                        </div>
                    @empty
                        <p class="text-xs text-ub-navy-light">Todavía no has iniciado procesos de compra o arriendo.</p>
                    @endforelse
                </div>
            </div>

            <!-- CHAT CON ASESOR -->
            <div data-panel-section="chat" class="hidden bg-ub-white p-6 rounded-3xl border border-ub-sky-border shadow-sm flex flex-col gap-4">
                <div class="flex flex-wrap items-center justify-between gap-2 pb-3 border-b border-ub-sky-border">
                    <div>
                        <h2 class="font-serif text-xl text-ub-navy">Chat Directo con Asesor Urbix</h2>
                        <p class="text-xs text-ub-navy-light">Conversación en tiempo real sobre tus visitas, procesos y documentos legales.</p>
                    </div>
                    <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-emerald-50 text-emerald-700 text-[11px] font-semibold">
                        <span class="w-2 h-2 rounded-full bg-emerald-500"></span> Asesoría en línea
                    </span>
                </div>

                <div id="client-chat-messages" data-fetch-url="{{ route('cliente.chat.index') }}" class="h-80 overflow-y-auto p-4 rounded-2xl bg-ub-surface border border-ub-sky-border flex flex-col gap-3">
                    @forelse ($chatMessages as $msg)
                        @php($isClientMsg = $msg->remitente_rol === 'Cliente')
                        <div class="flex flex-col {{ $isClientMsg ? 'items-end' : 'items-start' }}">
                            <div class="max-w-lg rounded-2xl px-4 py-2.5 text-xs shadow-sm {{ $isClientMsg ? 'bg-ub-primary text-white' : 'bg-white border border-ub-sky-border text-ub-navy' }}">
                                <p class="text-[10px] font-bold opacity-80 mb-1">
                                    {{ $isClientMsg ? 'Tú' : 'Asesor Urbix ('.$msg->remitente?->nombreCompleto().')' }} &bull; {{ $msg->created_at?->format('Y-m-d H:i') }}
                                </p>
                                <p class="whitespace-pre-line">{{ $msg->mensaje }}</p>
                                @if ($msg->inmueble)
                                    <div class="mt-2 p-2.5 rounded-xl bg-ub-surface border border-ub-sky-border text-ub-navy flex items-center gap-3">
                                        <img src="{{ $msg->inmueble->coverPhotoUrl() }}" alt="{{ $msg->inmueble->titulo }}" class="w-14 h-12 rounded-lg object-cover shrink-0">
                                        <div>
                                            <p class="font-bold text-xs">{{ $msg->inmueble->titulo }}</p>
                                            <p class="text-[11px] text-ub-navy-light">{{ $msg->inmueble->ciudad }} &bull; {{ $msg->inmueble->formattedPrice() }}</p>
                                        </div>
                                    </div>
                                @endif
                            </div>
                        </div>
                    @empty
                        <p class="text-xs text-ub-navy-light text-center my-auto">Aún no hay mensajes. Escribe al asesor Urbix para iniciar la conversación.</p>
                    @endforelse
                </div>

                <form id="client-chat-form" action="{{ route('cliente.chat.store') }}" method="POST" class="flex flex-col sm:flex-row gap-2 text-xs">
                    @csrf
                    <input type="text" id="client-chat-input" name="mensaje" required placeholder="Escribe tu mensaje para el administrador / asesor..." class="flex-1 px-4 py-3 rounded-xl bg-ub-surface border border-ub-sky-border">
                    <button type="submit" class="px-6 py-3 rounded-xl bg-ub-primary hover:bg-ub-primary-dark text-white font-semibold">Enviar Mensaje</button>
                </form>
            </div>

            <!-- MIS VISITAS -->
            <div data-panel-section="visitas" class="hidden flex flex-col gap-4">
                <div class="bg-ub-white p-6 rounded-3xl border border-ub-sky-border shadow-sm">
                    <h2 class="font-serif text-xl text-ub-navy mb-4">Agendar Nueva Visita</h2>
                    <form action="{{ route('visitas.store') }}" method="POST" class="grid grid-cols-1 sm:grid-cols-4 gap-3 text-xs">
                        @csrf
                        <select name="id_inmueble" required class="sm:col-span-2 px-3 py-2.5 rounded-xl bg-ub-surface border border-ub-sky-border">
                            @foreach ($availableProperties as $prop)
                                <option value="{{ $prop->id_inmueble }}">{{ $prop->titulo }} — {{ $prop->ciudad }}</option>
                            @endforeach
                        </select>
                        <input type="date" name="fecha" required min="{{ date('Y-m-d') }}" class="px-3 py-2.5 rounded-xl bg-ub-surface border border-ub-sky-border">
                        <select name="hora" class="px-3 py-2.5 rounded-xl bg-ub-surface border border-ub-sky-border">
                            <option value="09:00 AM">09:00 AM</option>
                            <option value="11:00 AM">11:00 AM</option>
                            <option value="02:00 PM">02:00 PM</option>
                            <option value="04:00 PM">04:00 PM</option>
                        </select>
                        <input type="text" name="notas" placeholder="Observaciones opcionales..." class="sm:col-span-3 px-3 py-2.5 rounded-xl bg-ub-surface border border-ub-sky-border">
                        <button type="submit" class="py-2.5 px-4 rounded-xl bg-ub-navy text-white font-semibold">Confirmar Visita</button>
                    </form>
                </div>

                <div class="bg-ub-white p-6 rounded-3xl border border-ub-sky-border shadow-sm flex flex-col gap-3">
                    <h2 class="font-serif text-xl text-ub-navy">Agenda de Visitas</h2>
                    @forelse ($visits as $visit)
                        <div class="p-4 rounded-2xl bg-ub-surface border border-ub-sky-border flex flex-wrap justify-between items-center gap-3">
                            <div>
                                <p class="font-semibold text-sm text-ub-navy">{{ $visit->inmueble?->titulo }}</p>
                                <p class="text-xs text-ub-navy-light">
                                    {{ $visit->fecha_visita?->format('Y-m-d') }} &bull; {{ $visit->fecha_visita?->format('h:i A') }} &bull; Estado: <strong>{{ $visit->estado }}</strong>
                                </p>
                                @if ($visit->observaciones)
                                    <p class="text-[11px] text-ub-navy-light mt-1">Nota: {{ $visit->observaciones }}</p>
                                @endif
                            </div>
                            <div class="flex flex-wrap items-center gap-2">
                                @if ($visit->estado !== 'Cancelada' && $visit->estado !== 'Realizada')
                                    <form action="{{ route('visitas.reschedule', $visit) }}" method="POST" class="flex flex-wrap items-center gap-1.5 text-xs">
                                        @csrf
                                        @method('PATCH')
                                        <input type="date" name="fecha" required min="{{ date('Y-m-d') }}" value="{{ $visit->fecha_visita?->format('Y-m-d') }}" class="px-2.5 py-1.5 rounded-lg bg-white border border-ub-sky-border">
                                        <select name="hora" class="px-2.5 py-1.5 rounded-lg bg-white border border-ub-sky-border">
                                            @foreach (['09:00 AM', '11:00 AM', '02:00 PM', '04:00 PM'] as $slot)
                                                <option value="{{ $slot }}">{{ $slot }}</option>
                                            @endforeach
                                        </select>
                                        <button type="submit" class="px-3 py-1.5 rounded-lg bg-ub-sky-soft text-ub-navy font-semibold">Reprogramar</button>
                                    </form>
                                    <form action="{{ route('visitas.cancel', $visit) }}" method="POST">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="px-3 py-1.5 rounded-lg bg-red-50 text-red-600 text-xs font-semibold">Cancelar</button>
                                    </form>
                                @endif
                            </div>
                        </div>
                    @empty
                        <p class="text-xs text-ub-navy-light">No tienes visitas programadas.</p>
                    @endforelse
                </div>
            </div>

            <!-- MIS SOLICITUDES -->
            <div data-panel-section="solicitudes" class="hidden bg-ub-white p-6 rounded-3xl border border-ub-sky-border shadow-sm flex flex-col gap-3">
                <h2 class="font-serif text-xl text-ub-navy">Solicitudes Enviadas</h2>
                @forelse ($inquiries as $inq)
                    <div class="p-4 rounded-2xl bg-ub-surface border border-ub-sky-border text-xs flex flex-col gap-2">
                        <div class="flex justify-between items-center gap-2">
                            <span class="font-bold text-ub-navy">{{ $inq->tipo }}</span>
                            <span class="px-2.5 py-1 rounded-full bg-ub-sky-soft text-ub-primary font-semibold">{{ $inq->estado }}</span>
                        </div>
                        <p class="text-ub-navy-light">{{ $inq->mensaje }}</p>
                        @if ($inq->respuesta)
                            <div class="p-3 rounded-xl bg-ub-white border border-ub-turquoise/50">
                                <p class="font-semibold text-ub-navy">Respuesta Urbix:</p>
                                <p class="text-ub-navy-light mt-0.5">{{ $inq->respuesta }}</p>
                            </div>
                        @endif
                    </div>
                @empty
                    <p class="text-xs text-ub-navy-light">No tienes solicitudes de contacto registradas.</p>
                @endforelse
            </div>

            <!-- PERFIL -->
            <div data-panel-section="perfil" class="hidden">
                @include('urbix.partials.profile-forms', ['user' => $user])
            </div>
        </div>
    </section>
@endsection
