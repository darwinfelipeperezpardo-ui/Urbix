@extends('urbix.layouts.app')

@section('title', 'Panel Administrador | Urbix')

@section('nav')
    <nav class="hidden lg:flex items-center gap-6">
        <a href="{{ route('home') }}" class="text-sm font-medium text-ub-navy hover:text-ub-primary">Catálogo Público</a>
        <a href="{{ route('admin.dashboard') }}" class="text-sm font-semibold text-ub-primary">Panel Administrador</a>
    </nav>
@endsection

@section('content')
    <section class="pt-28 pb-16 bg-ub-surface min-h-[85vh]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col gap-6">
            <div class="bg-ub-navy text-white rounded-3xl p-6 sm:p-8 flex flex-wrap items-center justify-between gap-4 shadow-lg">
                <div>
                    <span class="text-[11px] uppercase tracking-[0.2em] text-ub-turquoise font-semibold">Centro de Control Administrativo</span>
                    <h1 class="font-serif text-3xl mt-1">Gestión Operativa Urbix</h1>
                    <p class="text-xs text-ub-sky-soft/80 mt-1">{{ $user->nombreCompleto() }} &bull; {{ $user->correo }}</p>
                </div>
                <a href="{{ route('home') }}#propiedades" class="px-5 py-2.5 rounded-xl bg-ub-turquoise text-ub-navy text-xs font-bold hover:bg-ub-sky-accent">
                    Ver Sitio Público
                </a>
            </div>

            <div class="grid grid-cols-2 lg:grid-cols-6 gap-4">
                <div class="bg-ub-white p-4 rounded-2xl border border-ub-sky-border">
                    <p class="text-[11px] uppercase text-ub-navy-light font-semibold">Inmuebles</p>
                    <p class="font-serif text-3xl text-ub-primary mt-1">{{ $properties->count() }}</p>
                </div>
                <div class="bg-ub-white p-4 rounded-2xl border border-ub-sky-border">
                    <p class="text-[11px] uppercase text-ub-navy-light font-semibold">Visitas</p>
                    <p class="font-serif text-3xl text-ub-navy mt-1">{{ $visits->count() }}</p>
                </div>
                <div class="bg-ub-white p-4 rounded-2xl border border-ub-sky-border">
                    <p class="text-[11px] uppercase text-ub-navy-light font-semibold">Expedientes</p>
                    <p class="font-serif text-3xl text-ub-turquoise-dark mt-1">{{ $processes->count() }}</p>
                </div>
                <div class="bg-ub-white p-4 rounded-2xl border border-ub-sky-border">
                    <p class="text-[11px] uppercase text-ub-navy-light font-semibold">Doc. Legales</p>
                    <p class="font-serif text-3xl text-ub-navy mt-1">{{ $documents->count() }}</p>
                </div>
                <div class="bg-ub-white p-4 rounded-2xl border border-ub-sky-border">
                    <p class="text-[11px] uppercase text-ub-navy-light font-semibold">Chat sin leer</p>
                    <p id="admin-chat-kpi" class="font-serif text-3xl text-amber-600 mt-1">{{ $totalUnreadChat }}</p>
                </div>
                <div class="bg-ub-white p-4 rounded-2xl border border-ub-sky-border">
                    <p class="text-[11px] uppercase text-ub-navy-light font-semibold">Alertas</p>
                    <p class="font-serif text-3xl text-ub-navy mt-1">{{ $unreadAlertsCount }}</p>
                </div>
            </div>

            <div class="flex flex-wrap gap-2">
                <button type="button" data-panel-tab="inmuebles">Inmuebles</button>
                <button type="button" data-panel-tab="chat">
                    Chat con Clientes
                    @if ($totalUnreadChat > 0)
                        <span id="admin-chat-badge" class="ml-1 px-2 py-0.5 rounded-full text-[10px] bg-amber-400 text-ub-navy font-bold">{{ $totalUnreadChat }}</span>
                    @endif
                </button>
                <button type="button" data-panel-tab="documentos">Documentos Legales</button>
                <button type="button" data-panel-tab="expedientes">Expedientes</button>
                <button type="button" data-panel-tab="visitas">Visitas</button>
                <button type="button" data-panel-tab="solicitudes">Solicitudes</button>
                <button type="button" data-panel-tab="usuarios">Usuarios y Clientes</button>
                <button type="button" data-panel-tab="analitica">
                    Reportes y Analítica
                    @if ($unreadAlertsCount > 0)
                        <span class="ml-1 px-2 py-0.5 rounded-full text-[10px] bg-ub-turquoise text-ub-navy font-bold">{{ $unreadAlertsCount }}</span>
                    @endif
                </button>
                <button type="button" data-panel-tab="perfil">Mi Perfil</button>
            </div>

            <!-- INMUEBLES -->
            <div data-panel-section="inmuebles" class="flex flex-col gap-6">
                <div class="bg-ub-white p-6 rounded-3xl border border-ub-sky-border shadow-sm">
                    <h2 class="font-serif text-xl text-ub-navy mb-4">+ Publicar Nuevo Inmueble</h2>
                    <form action="{{ route('admin.inmuebles.store') }}" method="POST" enctype="multipart/form-data" class="grid grid-cols-1 sm:grid-cols-3 gap-3 text-xs">
                        @csrf
                        <input type="text" name="titulo" required placeholder="Título del inmueble *" class="px-3 py-2.5 rounded-xl bg-ub-surface border border-ub-sky-border">
                        <select name="tipo" class="px-3 py-2.5 rounded-xl bg-ub-surface border border-ub-sky-border">
                            <option value="Casa">Casa</option>
                            <option value="Apartamento">Apartamento</option>
                        </select>
                        <select name="ciudad" data-city-select="required" required class="px-3 py-2.5 rounded-xl bg-ub-surface border border-ub-sky-border">
                            <option value="">Selecciona una ciudad *</option>
                            @foreach ($ciudadesCatalogo as $ciudadOption)
                                <option value="{{ $ciudadOption }}">{{ $ciudadOption }}</option>
                            @endforeach
                        </select>
                        <input type="text" name="direccion" required placeholder="Dirección *" class="px-3 py-2.5 rounded-xl bg-ub-surface border border-ub-sky-border">
                        <input type="number" name="precio" required min="500000" step="100000" placeholder="Precio COP (mín. 500.000) *" class="px-3 py-2.5 rounded-xl bg-ub-surface border border-ub-sky-border">
                        <select name="estado" class="px-3 py-2.5 rounded-xl bg-ub-surface border border-ub-sky-border">
                            <option value="Disponible">Disponible (Publicado)</option>
                            <option value="Borrador">Borrador (Oculto)</option>
                            <option value="Reservado">Reservado</option>
                            <option value="Vendido">Vendido</option>
                            <option value="Arrendado">Arrendado</option>
                        </select>
                        <div class="sm:col-span-3 grid grid-cols-2 sm:grid-cols-4 gap-3">
                            <input type="number" name="area_m2" min="10" placeholder="Área m²" class="px-3 py-2.5 rounded-xl bg-ub-surface border border-ub-sky-border">
                            <input type="number" name="habitaciones" min="0" placeholder="Habitaciones" class="px-3 py-2.5 rounded-xl bg-ub-surface border border-ub-sky-border">
                            <input type="number" name="banos" min="0" placeholder="Baños" class="px-3 py-2.5 rounded-xl bg-ub-surface border border-ub-sky-border">
                            <input type="number" name="garajes" min="0" placeholder="Garajes" class="px-3 py-2.5 rounded-xl bg-ub-surface border border-ub-sky-border">
                        </div>

                        <label class="sm:col-span-3 flex items-center gap-2 px-3.5 py-2.5 rounded-xl bg-ub-surface border border-ub-sky-border cursor-pointer">
                            <input type="checkbox" name="destacado" value="1" class="rounded border-ub-sky-border text-ub-primary">
                            <span class="font-semibold text-ub-navy">Marcar como inmueble destacado en el portal público</span>
                        </label>

                        <label for="create-foto-archivo" class="sm:col-span-3 cursor-pointer rounded-2xl border-2 border-dashed border-ub-sky-border hover:border-ub-primary bg-ub-surface p-4 flex flex-wrap items-center justify-between gap-4 transition-colors">
                            <div class="flex items-center gap-3">
                                <span class="w-10 h-10 rounded-xl bg-ub-sky-soft text-ub-primary flex items-center justify-center shrink-0">
                                    <i data-lucide="image-plus" class="w-5 h-5"></i>
                                </span>
                                <div>
                                    <p class="font-semibold text-ub-navy">Subir imagen de portada *</p>
                                    <p id="create-cover-filename" class="text-[11px] text-ub-navy-light">Haz clic aquí para abrir el explorador de archivos (JPG, PNG, WEBP)</p>
                                </div>
                            </div>
                            <img id="create-cover-preview" src="" alt="Vista previa portada" class="hidden w-16 h-12 rounded-lg object-cover border border-ub-sky-border">
                            <input id="create-foto-archivo" type="file" name="foto_archivo" accept="image/*" class="sr-only">
                        </label>

                        <label for="create-galeria-archivos" class="sm:col-span-3 cursor-pointer rounded-2xl border-2 border-dashed border-ub-sky-border hover:border-ub-primary bg-ub-surface p-4 flex flex-wrap items-center justify-between gap-4 transition-colors">
                            <div class="flex items-center gap-3">
                                <span class="w-10 h-10 rounded-xl bg-ub-sky-soft text-ub-primary flex items-center justify-center shrink-0">
                                    <i data-lucide="images" class="w-5 h-5"></i>
                                </span>
                                <div>
                                    <p class="font-semibold text-ub-navy">Subir imágenes adicionales de galería (opcional)</p>
                                    <p id="create-gallery-count" class="text-[11px] text-ub-navy-light">Haz clic aquí para seleccionar varias imágenes desde tu equipo</p>
                                </div>
                            </div>
                            <input id="create-galeria-archivos" type="file" name="galeria_archivos[]" accept="image/*" multiple class="sr-only">
                        </label>

                        <textarea name="descripcion" rows="2" required placeholder="Descripción *" class="sm:col-span-3 px-3 py-2.5 rounded-xl bg-ub-surface border border-ub-sky-border"></textarea>
                        <button type="submit" class="sm:col-span-3 py-3 rounded-xl bg-ub-primary text-white font-semibold">Guardar Inmueble</button>
                    </form>
                </div>

                <div class="bg-ub-white p-6 rounded-3xl border border-ub-sky-border shadow-sm flex flex-col gap-3">
                    <h2 class="font-serif text-xl text-ub-navy">Inventario Global ({{ $properties->count() }})</h2>
                    @foreach ($properties as $prop)
                        @php($extraGallery = $prop->fotografias->skip(1)->pluck('url')->implode("\n"))
                        <div
                            class="admin-prop-row p-4 rounded-2xl bg-ub-surface border border-ub-sky-border flex flex-wrap items-center justify-between gap-3"
                            data-id="{{ $prop->id_inmueble }}"
                            data-update-url="{{ route('admin.inmuebles.update', $prop) }}"
                            data-titulo="{{ $prop->titulo }}"
                            data-type="{{ $prop->tipo_inmueble }}"
                            data-city="{{ $prop->ciudad }}"
                            data-direccion="{{ $prop->direccion }}"
                            data-price="{{ (int) $prop->precio }}"
                            data-estado="{{ $prop->estado }}"
                            data-destacado="{{ $prop->destacado ? '1' : '0' }}"
                            data-foto="{{ $prop->coverPhotoUrl() }}"
                            data-galeria="{{ $extraGallery }}"
                            data-area="{{ $prop->area_m2 }}"
                            data-hab="{{ $prop->habitaciones }}"
                            data-banos="{{ $prop->banos }}"
                            data-garajes="{{ $prop->garajes }}"
                            data-desc="{{ $prop->descripcion }}"
                        >
                            <div>
                                <div class="flex flex-wrap items-center gap-2">
                                    <span class="px-2 py-0.5 rounded-full text-[10px] font-semibold bg-ub-sky-soft text-ub-primary">{{ $prop->estado }}</span>
                                    @if ($prop->destacado)
                                        <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-ub-turquoise text-ub-navy">Destacado</span>
                                    @endif
                                    <span class="px-2 py-0.5 rounded-full text-[10px] font-medium bg-white border border-ub-sky-border text-ub-navy-light">{{ $prop->vistas_count }} vistas</span>
                                </div>
                                <p class="font-semibold text-sm text-ub-navy mt-1">{{ $prop->titulo }}</p>
                                <p class="text-xs text-ub-navy-light">{{ $prop->tipo_inmueble }} &bull; {{ $prop->ciudad }} &bull; {{ $prop->formattedPrice() }}</p>
                            </div>
                            <div class="flex flex-wrap items-center gap-2">
                                <form action="{{ route('admin.inmuebles.toggle-status', $prop) }}" method="POST" class="flex items-center gap-1">
                                    @csrf
                                    @method('PATCH')
                                    <select name="nuevo_estado" class="px-2 py-1.5 rounded-xl bg-white border border-ub-sky-border text-xs font-semibold">
                                        @foreach (['Disponible', 'Borrador', 'Reservado', 'Vendido', 'Arrendado'] as $estOpt)
                                            <option value="{{ $estOpt }}" @selected($prop->estado === $estOpt)>{{ $estOpt }}</option>
                                        @endforeach
                                    </select>
                                    <button type="submit" class="px-3 py-1.5 rounded-xl bg-ub-sky-soft text-ub-navy text-xs font-semibold">Estado</button>
                                </form>
                                <button type="button" onclick="openEditFromRow(this)" class="px-3 py-1.5 rounded-xl bg-ub-primary text-white text-xs font-semibold">Editar</button>
                                <form action="{{ route('admin.inmuebles.destroy', $prop) }}" method="POST" onsubmit="return confirm('¿Eliminar este inmueble?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="px-3 py-1.5 rounded-xl bg-red-50 text-red-600 text-xs font-semibold">Eliminar</button>
                                </form>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- CHAT CON CLIENTES -->
            @php($requestedClientId = (int) request()->query('chat_cliente', 0))
            @php($activeThread = $chatClients->first(fn ($t) => $t['client']->id_usuario === $requestedClientId) ?? $chatClients->first())
            <div data-panel-section="chat" class="hidden bg-ub-white p-6 rounded-3xl border border-ub-sky-border shadow-sm">
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-5">
                    <div class="lg:col-span-4 flex flex-col gap-3 border-r-0 lg:border-r lg:border-ub-sky-border lg:pr-4">
                        <h2 class="font-serif text-xl text-ub-navy">Conversaciones</h2>
                        <input type="text" id="admin-chat-search" placeholder="Buscar cliente por nombre o correo..." class="w-full px-3 py-2 rounded-xl bg-ub-surface border border-ub-sky-border text-xs">
                        <div class="flex flex-col gap-2 max-h-[420px] overflow-y-auto">
                            @forelse ($chatClients as $thread)
                                @php($c = $thread['client'])
                                @php($isActiveThread = $activeThread && $activeThread['client']->id_usuario === $c->id_usuario)
                                <button
                                    type="button"
                                    class="admin-chat-thread-btn w-full text-left p-3 rounded-2xl border transition-all {{ $isActiveThread ? 'bg-ub-sky-soft border-ub-primary' : 'bg-ub-surface border-ub-sky-border hover:border-ub-primary' }}"
                                    data-client-id="{{ $c->id_usuario }}"
                                    data-client-name="{{ $c->nombreCompleto() }}"
                                    data-client-meta="{{ $c->correo }} • Tel: {{ $c->telefono }}"
                                    data-client-whatsapp="{{ $c->whatsappUrl() }}"
                                    data-fetch-url="{{ route('admin.chat.messages', $c) }}"
                                    data-post-url="{{ route('admin.chat.store', $c) }}"
                                    data-search="{{ mb_strtolower($c->nombreCompleto().' '.$c->correo) }}"
                                >
                                    <div class="flex items-center justify-between gap-2">
                                        <span class="font-bold text-xs text-ub-navy">{{ $c->nombreCompleto() }}</span>
                                        @if ($thread['unread_count'] > 0)
                                            <span class="thread-unread px-2 py-0.5 rounded-full bg-amber-400 text-ub-navy text-[10px] font-bold">{{ $thread['unread_count'] }}</span>
                                        @endif
                                    </div>
                                    <p class="text-[11px] text-ub-navy-light truncate mt-0.5">
                                        {{ $thread['last_message']?->mensaje ?? 'Sin mensajes aún' }}
                                    </p>
                                </button>
                            @empty
                                <p class="text-xs text-ub-navy-light">No hay clientes registrados todavía.</p>
                            @endforelse
                        </div>
                    </div>

                    <div class="lg:col-span-8 flex flex-col gap-3">
                        @if ($activeThread)
                            @php($activeClient = $activeThread['client'])
                            <div class="pb-3 border-b border-ub-sky-border flex flex-wrap items-center justify-between gap-2">
                                <div>
                                    <h3 id="admin-chat-client-name" class="font-serif text-xl text-ub-navy">{{ $activeClient->nombreCompleto() }}</h3>
                                    <p id="admin-chat-client-meta" class="text-xs text-ub-navy-light">{{ $activeClient->correo }} &bull; Tel: {{ $activeClient->telefono }}</p>
                                </div>
                                <a id="admin-chat-whatsapp" href="{{ $activeClient->whatsappUrl() }}" target="_blank" rel="noopener noreferrer" class="px-3 py-1.5 rounded-xl bg-ub-navy text-white text-xs font-semibold">
                                    Abrir WhatsApp
                                </a>
                            </div>

                            <div id="admin-chat-messages" data-fetch-url="{{ route('admin.chat.messages', $activeClient) }}" class="h-80 overflow-y-auto p-4 rounded-2xl bg-ub-surface border border-ub-sky-border flex flex-col gap-3">
                                @forelse ($activeThread['messages'] as $msg)
                                    @php($isAdminMsg = $msg->remitente_rol === 'Administrador')
                                    <div class="flex flex-col {{ $isAdminMsg ? 'items-end' : 'items-start' }}">
                                        <div class="max-w-lg rounded-2xl px-4 py-2.5 text-xs shadow-sm {{ $isAdminMsg ? 'bg-ub-navy text-white' : 'bg-white border border-ub-sky-border text-ub-navy' }}">
                                            <p class="text-[10px] font-bold opacity-80 mb-1">
                                                {{ $isAdminMsg ? 'Administrador Urbix' : $activeClient->nombreCompleto() }} &bull; {{ $msg->created_at?->format('Y-m-d H:i') }}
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
                                    <p class="text-xs text-ub-navy-light text-center my-auto">No hay mensajes con este cliente. Inicia la conversación abajo.</p>
                                @endforelse
                            </div>

                            <div class="flex flex-wrap gap-1.5 text-[11px]">
                                <button type="button" class="admin-quick-reply px-2.5 py-1 rounded-lg bg-ub-sky-soft text-ub-navy font-semibold" data-text="¡Hola! Soy tu asesor Urbix, ¿en qué propiedad estás interesado?">Saludo inicial</button>
                                <button type="button" class="admin-quick-reply px-2.5 py-1 rounded-lg bg-ub-sky-soft text-ub-navy font-semibold" data-text="Tu visita fue confirmada. Te esperamos en el inmueble en el horario acordado.">Confirmar visita</button>
                                <button type="button" class="admin-quick-reply px-2.5 py-1 rounded-lg bg-ub-sky-soft text-ub-navy font-semibold" data-text="Tu documento legal ya está emitido y disponible en la pestaña Procesos y Documentos.">Documento listo</button>
                            </div>

                            <form id="admin-chat-form" action="{{ route('admin.chat.store', $activeClient) }}" method="POST" class="grid grid-cols-1 sm:grid-cols-4 gap-2 text-xs">
                                @csrf
                                <select id="admin-chat-property" name="id_inmueble" class="px-3 py-2.5 rounded-xl bg-ub-surface border border-ub-sky-border">
                                    <option value="">Adjuntar ficha inmueble (opcional)</option>
                                    @foreach ($properties as $prop)
                                        <option value="{{ $prop->id_inmueble }}">{{ $prop->titulo }} ({{ $prop->ciudad }})</option>
                                    @endforeach
                                </select>
                                <input type="text" id="admin-chat-input" name="mensaje" placeholder="Escribe un mensaje al cliente..." class="sm:col-span-2 px-3 py-2.5 rounded-xl bg-ub-surface border border-ub-sky-border">
                                <button type="submit" class="px-4 py-2.5 rounded-xl bg-ub-primary text-white font-semibold">Enviar</button>
                            </form>
                        @endif
                    </div>
                </div>
            </div>

            <!-- DOCUMENTOS LEGALES -->
            <div data-panel-section="documentos" class="hidden flex flex-col gap-6">
                <div class="bg-ub-white p-6 rounded-3xl border border-ub-sky-border shadow-sm">
                    <h2 class="font-serif text-xl text-ub-navy mb-2">Crear Documento Legal</h2>
                    <p class="text-xs text-ub-navy-light mb-4">Genera contratos, promesas de compraventa, actas o documentos jurídicos directamente vinculados a un cliente y un inmueble.</p>
                    <form action="{{ route('admin.documentos.store-direct') }}" method="POST" class="grid grid-cols-1 sm:grid-cols-3 gap-3 text-xs">
                        @csrf
                        <select name="id_usuario" required class="px-3 py-2.5 rounded-xl bg-ub-surface border border-ub-sky-border">
                            <option value="">Selecciona un cliente *</option>
                            @foreach ($clients as $c)
                                <option value="{{ $c->id_usuario }}">{{ $c->nombreCompleto() }} ({{ $c->tipo_documento }} {{ $c->n_documento }})</option>
                            @endforeach
                        </select>
                        <select name="id_inmueble" required class="px-3 py-2.5 rounded-xl bg-ub-surface border border-ub-sky-border">
                            <option value="">Selecciona un inmueble *</option>
                            @foreach ($properties as $prop)
                                <option value="{{ $prop->id_inmueble }}">{{ $prop->titulo }} — {{ $prop->ciudad }}</option>
                            @endforeach
                        </select>
                        <select name="id_plantilla" required class="px-3 py-2.5 rounded-xl bg-ub-surface border border-ub-sky-border">
                            @foreach ($templates as $tpl)
                                <option value="{{ $tpl->id_plantilla }}">{{ $tpl->nombre }} ({{ $tpl->tipo_documento }})</option>
                            @endforeach
                        </select>
                        <select name="tipo_proceso" required class="px-3 py-2.5 rounded-xl bg-ub-surface border border-ub-sky-border">
                            <option value="Compra">Compra</option>
                            <option value="Arriendo">Arriendo</option>
                            <option value="Visita Comercial">Visita Comercial</option>
                        </select>
                        <input type="text" name="titulo" required placeholder="Título del documento legal *" class="sm:col-span-2 px-3 py-2.5 rounded-xl bg-ub-surface border border-ub-sky-border">
                        <textarea name="notas" rows="3" placeholder="Cláusulas especiales, linderos, forma de pago u observaciones legales..." class="sm:col-span-3 px-3 py-2.5 rounded-xl bg-ub-surface border border-ub-sky-border"></textarea>
                        <button type="submit" class="sm:col-span-3 py-3 rounded-xl bg-ub-navy text-white font-semibold">Generar Documento Legal</button>
                    </form>
                </div>

                <div class="bg-ub-white p-6 rounded-3xl border border-ub-sky-border shadow-sm flex flex-col gap-3">
                    <div class="flex flex-wrap justify-between items-center gap-3">
                        <h2 class="font-serif text-xl text-ub-navy">Documentos Legales Emitidos ({{ $documents->count() }})</h2>
                        <input type="text" id="admin-docs-search" data-filter-target=".admin-doc-row" placeholder="Buscar contrato por título, cliente o inmueble..." class="px-3 py-2 rounded-xl bg-ub-surface border border-ub-sky-border text-xs w-full sm:w-72">
                    </div>
                    @forelse ($documents as $doc)
                        @php($docClients = $doc->expediente?->usuarios->map(fn ($u) => $u->nombreCompleto())->implode(', ') ?: 'N/A')
                        <div class="admin-doc-row p-4 rounded-2xl bg-ub-surface border border-ub-sky-border flex flex-wrap justify-between items-center gap-3 text-xs" data-search="{{ mb_strtolower($doc->titulo.' '.$doc->tipo_documento.' '.$docClients.' '.$doc->expediente?->inmueble?->titulo) }}">
                            <div>
                                <p class="font-bold text-sm text-ub-navy">{{ $doc->titulo }}</p>
                                <p class="text-ub-navy-light">
                                    {{ $doc->tipo_documento }} &bull; Expediente #{{ $doc->id_proceso }} ({{ $doc->expediente?->inmueble?->titulo }}) &bull;
                                    Cliente: {{ $docClients }}
                                </p>
                            </div>
                            <div class="flex flex-wrap items-center gap-2">
                                <a href="{{ route('documentos.show', $doc) }}" class="px-3 py-1.5 rounded-xl bg-ub-primary text-white font-semibold">Ver</a>
                                <a href="{{ route('documentos.pdf', $doc) }}" class="px-3 py-1.5 rounded-xl bg-ub-navy text-white font-semibold">Descargar PDF</a>
                                <form action="{{ route('admin.documentos.destroy', $doc) }}" method="POST" onsubmit="return confirm('¿Eliminar este documento legal?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="px-3 py-1.5 rounded-xl bg-red-50 text-red-600 font-semibold">Eliminar</button>
                                </form>
                            </div>
                        </div>
                    @empty
                        <p class="text-xs text-ub-navy-light">No hay documentos legales emitidos todavía.</p>
                    @endforelse
                </div>

                <div class="bg-ub-white p-6 rounded-3xl border border-ub-sky-border shadow-sm flex flex-col gap-4">
                    <h2 class="font-serif text-xl text-ub-navy">Plantillas Documentales ({{ $templates->count() }})</h2>
                    <form action="{{ route('admin.plantillas.store') }}" method="POST" class="grid grid-cols-1 sm:grid-cols-4 gap-3 text-xs">
                        @csrf
                        <input type="text" name="nombre" required placeholder="Nombre plantilla *" class="px-3 py-2.5 rounded-xl bg-ub-surface border border-ub-sky-border">
                        <input type="text" name="tipo_documento" required placeholder="Tipo (ej. Otrosí) *" class="px-3 py-2.5 rounded-xl bg-ub-surface border border-ub-sky-border">
                        <input type="text" name="archivo" required placeholder="Ruta / referencia *" class="px-3 py-2.5 rounded-xl bg-ub-surface border border-ub-sky-border">
                        <button type="submit" class="py-2.5 px-4 rounded-xl bg-ub-primary text-white font-semibold">Crear Plantilla</button>
                    </form>
                    <div class="flex flex-wrap gap-2">
                        @foreach ($templates as $tpl)
                            <div class="px-3 py-2 rounded-xl bg-ub-surface border border-ub-sky-border text-xs flex items-center gap-2">
                                <span class="font-semibold text-ub-navy">{{ $tpl->nombre }}</span>
                                <span class="text-ub-navy-light">({{ $tpl->tipo_documento }})</span>
                                <form action="{{ route('admin.plantillas.destroy', $tpl) }}" method="POST" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-600 font-bold">✕</button>
                                </form>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>

            <!-- EXPEDIENTES -->
            <div data-panel-section="expedientes" class="hidden flex flex-col gap-6">
                <div class="bg-ub-white p-6 rounded-3xl border border-ub-sky-border shadow-sm flex flex-col gap-4">
                    <div class="flex flex-wrap justify-between items-center gap-3">
                        <h2 class="font-serif text-xl text-ub-navy">Expedientes y Seguimiento con el Cliente</h2>
                        <input type="text" id="admin-processes-search" data-filter-target=".admin-process-row" placeholder="Buscar expediente por cliente, inmueble o estado..." class="px-3 py-2 rounded-xl bg-ub-surface border border-ub-sky-border text-xs w-full sm:w-72">
                    </div>
                    @forelse ($processes as $process)
                        @php($procParticipants = $process->usuarios->map(fn ($u) => $u->nombreCompleto().' ('.$u->correo.')')->implode(', ') ?: 'Sin asignar')
                        <div class="admin-process-row p-4 rounded-2xl bg-ub-surface border border-ub-sky-border flex flex-col gap-3 text-xs" data-search="{{ mb_strtolower('#'.$process->id_proceso.' '.$process->inmueble?->titulo.' '.$process->tipo_proceso.' '.$process->estado.' '.$procParticipants) }}">
                            <div class="flex flex-wrap justify-between items-start gap-3">
                                <div>
                                    <p class="font-bold text-sm text-ub-navy">#{{ $process->id_proceso }} &bull; {{ $process->inmueble?->titulo }} ({{ $process->tipo_proceso }})</p>
                                    <p class="text-ub-navy-light">Participantes: {{ $procParticipants }}</p>
                                </div>
                                <form action="{{ route('admin.expedientes.update-status', $process) }}" method="POST" class="flex flex-wrap items-center gap-2">
                                    @csrf
                                    @method('PATCH')
                                    <select name="estado" class="px-2.5 py-1.5 rounded-lg bg-white border border-ub-sky-border font-semibold">
                                        @foreach (['Activo', 'En Estudio', 'Aprobado', 'En Escrituración', 'Cerrado', 'Rechazado'] as $st)
                                            <option value="{{ $st }}" @selected($process->estado === $st)>{{ $st }}</option>
                                        @endforeach
                                    </select>
                                    <input type="text" name="observacion_admin" value="{{ $process->observacion_admin }}" placeholder="Nota de avance visible al cliente..." class="px-2.5 py-1.5 rounded-lg bg-white border border-ub-sky-border w-56">
                                    <button type="submit" class="px-3 py-1.5 rounded-lg bg-ub-primary text-white font-semibold">Actualizar</button>
                                </form>
                            </div>

                            @if ($templates->isNotEmpty())
                                <form action="{{ route('admin.documentos.store', $process) }}" method="POST" class="grid grid-cols-1 sm:grid-cols-4 gap-2 pt-2 border-t border-ub-sky-border/70">
                                    @csrf
                                    <select name="id_plantilla" required class="px-2.5 py-2 rounded-lg bg-white border border-ub-sky-border">
                                        @foreach ($templates as $tpl)
                                            <option value="{{ $tpl->id_plantilla }}">{{ $tpl->nombre }}</option>
                                        @endforeach
                                    </select>
                                    <input type="text" name="titulo" required placeholder="Título documento *" class="px-2.5 py-2 rounded-lg bg-white border border-ub-sky-border">
                                    <input type="text" name="notas" placeholder="Cláusulas / notas opcionales" class="px-2.5 py-2 rounded-lg bg-white border border-ub-sky-border">
                                    <button type="submit" class="px-3 py-2 rounded-lg bg-ub-navy text-white font-semibold">Generar Documento</button>
                                </form>
                            @endif

                            @if ($process->documentos->isNotEmpty())
                                <div class="flex flex-wrap gap-2 items-center pt-1">
                                    @foreach ($process->documentos as $doc)
                                        <div class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-white border border-ub-sky-border">
                                            <a href="{{ route('documentos.show', $doc) }}" class="font-semibold text-ub-primary hover:underline">{{ $doc->titulo }}</a>
                                            <a href="{{ route('documentos.pdf', $doc) }}" class="text-[10px] font-bold text-ub-navy underline ml-1">PDF</a>
                                            <form action="{{ route('admin.documentos.destroy', $doc) }}" method="POST" class="inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="text-red-500 ml-1" title="Eliminar documento">✕</button>
                                            </form>
                                        </div>
                                    @endforeach
                                </div>
                            @endif
                        </div>
                    @empty
                        <p class="text-xs text-ub-navy-light">No hay expedientes registrados todavía.</p>
                    @endforelse
                </div>
            </div>

            <!-- VISITAS -->
            <div data-panel-section="visitas" class="hidden bg-ub-white p-6 rounded-3xl border border-ub-sky-border shadow-sm flex flex-col gap-3">
                <h2 class="font-serif text-xl text-ub-navy">Visitas Agendadas ({{ $visits->count() }})</h2>
                @forelse ($visits as $visit)
                    <div class="p-4 rounded-2xl bg-ub-surface border border-ub-sky-border flex flex-wrap justify-between items-center gap-3 text-xs">
                        <div>
                            <p class="font-bold text-sm text-ub-navy">{{ $visit->inmueble?->titulo }}</p>
                            <p class="text-ub-navy-light">{{ $visit->usuario?->nombreCompleto() }} ({{ $visit->usuario?->correo }}) &bull; {{ $visit->fecha_visita?->format('Y-m-d h:i A') }}</p>
                        </div>
                        <form action="{{ route('admin.visitas.update-status', $visit) }}" method="POST" class="flex items-center gap-2">
                            @csrf
                            @method('PATCH')
                            <select name="estado" class="px-2.5 py-1.5 rounded-lg bg-white border border-ub-sky-border font-semibold">
                                @foreach (['Pendiente', 'Confirmada', 'Realizada', 'Cancelada'] as $opt)
                                    <option value="{{ $opt }}" @selected($visit->estado === $opt)>{{ $opt }}</option>
                                @endforeach
                            </select>
                            <button type="submit" class="px-3 py-1.5 rounded-lg bg-ub-primary text-white font-semibold">Actualizar</button>
                        </form>
                    </div>
                @empty
                    <p class="text-xs text-ub-navy-light">No hay visitas agendadas.</p>
                @endforelse
            </div>

            <!-- SOLICITUDES -->
            <div data-panel-section="solicitudes" class="hidden bg-ub-white p-6 rounded-3xl border border-ub-sky-border shadow-sm flex flex-col gap-3">
                <h2 class="font-serif text-xl text-ub-navy">Solicitudes y Clientes Potenciales ({{ $inquiries->count() }})</h2>
                @forelse ($inquiries as $inq)
                    <div class="p-4 rounded-2xl bg-ub-surface border border-ub-sky-border flex flex-col gap-3 text-xs">
                        <div class="flex flex-wrap justify-between items-center gap-2">
                            <div>
                                <p class="font-bold text-sm text-ub-navy">{{ $inq->nombre }} ({{ $inq->email }}) — {{ $inq->tipo }}</p>
                                <p class="text-ub-navy-light mt-1">{{ $inq->mensaje }}</p>
                            </div>
                            <form action="{{ route('admin.solicitudes.destroy', $inq) }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="px-3 py-1 rounded-lg bg-red-50 text-red-600 font-semibold">Eliminar</button>
                            </form>
                        </div>
                        <form action="{{ route('admin.solicitudes.update', $inq) }}" method="POST" class="grid grid-cols-1 sm:grid-cols-4 gap-2">
                            @csrf
                            @method('PATCH')
                            <select name="estado" class="px-2.5 py-2 rounded-lg bg-white border border-ub-sky-border font-semibold">
                                @foreach (['Recibida', 'En Gestión', 'Respondida', 'Cerrada'] as $st)
                                    <option value="{{ $st }}" @selected($inq->estado === $st)>{{ $st }}</option>
                                @endforeach
                            </select>
                            <input type="text" name="respuesta" value="{{ $inq->respuesta }}" placeholder="Escribe respuesta oficial para el cliente..." class="sm:col-span-2 px-3 py-2 rounded-lg bg-white border border-ub-sky-border">
                            <button type="submit" class="px-3 py-2 rounded-lg bg-ub-primary text-white font-semibold">Guardar Respuesta</button>
                        </form>
                    </div>
                @empty
                    <p class="text-xs text-ub-navy-light">No hay solicitudes registradas.</p>
                @endforelse
            </div>

            <!-- USUARIOS Y CLIENTES -->
            <div data-panel-section="usuarios" class="hidden flex flex-col gap-6">
                <div class="bg-ub-white p-6 rounded-3xl border border-ub-sky-border shadow-sm">
                    <h2 class="font-serif text-xl text-ub-navy mb-4">+ Crear Cuenta (Cliente / Administrador)</h2>
                    <form action="{{ route('admin.usuarios.store') }}" method="POST" class="grid grid-cols-1 sm:grid-cols-3 gap-3 text-xs">
                        @csrf
                        <select name="rol" required class="px-3 py-2.5 rounded-xl bg-ub-surface border border-ub-sky-border">
                            <option value="Cliente">Cliente</option>
                            <option value="Administrador">Administrador</option>
                        </select>
                        <input type="text" name="nombre" required placeholder="Nombre *" class="px-3 py-2.5 rounded-xl bg-ub-surface border border-ub-sky-border">
                        <input type="text" name="apellido" required placeholder="Apellido *" class="px-3 py-2.5 rounded-xl bg-ub-surface border border-ub-sky-border">
                        <select name="tipo_documento" class="px-3 py-2.5 rounded-xl bg-ub-surface border border-ub-sky-border">
                            <option value="CC">CC</option>
                            <option value="CE">CE</option>
                            <option value="PAS">PAS</option>
                            <option value="NIT">NIT</option>
                        </select>
                        <input type="text" name="n_documento" required placeholder="N° Documento *" class="px-3 py-2.5 rounded-xl bg-ub-surface border border-ub-sky-border">
                        <input type="tel" name="telefono" required placeholder="Teléfono *" class="px-3 py-2.5 rounded-xl bg-ub-surface border border-ub-sky-border">
                        <input type="email" name="correo" required placeholder="Correo electrónico *" class="px-3 py-2.5 rounded-xl bg-ub-surface border border-ub-sky-border">
                        <input type="password" name="password" required minlength="6" placeholder="Contraseña *" class="sm:col-span-2 px-3 py-2.5 rounded-xl bg-ub-surface border border-ub-sky-border">
                        <button type="submit" class="sm:col-span-3 py-3 rounded-xl bg-ub-primary text-white font-semibold">Registrar Cuenta</button>
                    </form>
                </div>

                <div class="bg-ub-white p-6 rounded-3xl border border-ub-sky-border shadow-sm flex flex-col gap-3">
                    <div class="flex flex-wrap justify-between items-center gap-3">
                        <h2 class="font-serif text-xl text-ub-navy">Cuentas Registradas e Historial Comercial ({{ $users->count() }})</h2>
                        <input type="text" id="admin-users-search" data-filter-target=".admin-user-row" placeholder="Buscar usuario por nombre, documento o correo..." class="px-3 py-2 rounded-xl bg-ub-surface border border-ub-sky-border text-xs w-full sm:w-72">
                    </div>
                    @foreach ($users as $u)
                        <div class="admin-user-row p-4 rounded-2xl bg-ub-surface border border-ub-sky-border flex flex-wrap justify-between items-center gap-3 text-xs" data-search="{{ mb_strtolower($u->nombreCompleto().' '.$u->correo.' '.$u->n_documento) }}">
                            <div>
                                <p class="font-bold text-sm text-ub-navy">{{ $u->nombreCompleto() }}</p>
                                <p class="text-ub-navy-light">{{ $u->correo }} &bull; {{ $u->tipo_documento }} {{ $u->n_documento }} &bull; Tel: {{ $u->telefono }}</p>
                            </div>
                            <div class="flex flex-wrap items-center gap-2">
                                @if ($u->isClient())
                                    <button type="button" onclick="openClientHistoryModal('{{ route('admin.clientes.historial', $u) }}')" class="px-3 py-1.5 rounded-lg bg-ub-sky-soft text-ub-navy font-semibold">
                                        Historial Comercial
                                    </button>
                                    <form action="{{ route('admin.clientes.recomendar', $u) }}" method="POST">
                                        @csrf
                                        <button type="submit" class="px-3 py-1.5 rounded-lg bg-emerald-600 text-white font-semibold">
                                            Recomendar por Correo
                                        </button>
                                    </form>
                                @endif
                                <form action="{{ route('admin.usuarios.update', $u) }}" method="POST" class="flex flex-wrap items-center gap-2">
                                    @csrf
                                    @method('PATCH')
                                    <select name="rol" class="px-2.5 py-1.5 rounded-lg bg-white border border-ub-sky-border font-semibold">
                                        @foreach ($roles as $r)
                                            <option value="{{ $r->nombre }}" @selected($u->primaryRoleName() === $r->nombre)>{{ $r->nombre }}</option>
                                        @endforeach
                                    </select>
                                    <select name="estado" class="px-2.5 py-1.5 rounded-lg bg-white border border-ub-sky-border font-semibold">
                                        <option value="1" @selected($u->estado)>Activo</option>
                                        <option value="0" @selected(! $u->estado)>Inactivo</option>
                                    </select>
                                    <button type="submit" class="px-3 py-1.5 rounded-lg bg-ub-navy text-white font-semibold">Guardar</button>
                                </form>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- REPORTES, ANALÍTICA Y TRAZABILIDAD -->
            <div data-panel-section="analitica" class="hidden flex flex-col gap-6">
                <div class="bg-ub-white p-6 rounded-3xl border border-ub-sky-border shadow-sm flex flex-col gap-4">
                    <div class="flex flex-wrap justify-between items-center gap-3">
                        <div>
                            <h2 class="font-serif text-xl text-ub-navy">Reportes Comerciales y Respaldos</h2>
                            <p class="text-xs text-ub-navy-light">Ventas, arrendamientos, inventario y copia de seguridad de la base de datos.</p>
                        </div>
                        <div class="flex flex-wrap gap-2 text-xs font-semibold">
                            <a href="{{ route('admin.reportes.csv') }}" class="px-4 py-2 rounded-xl bg-emerald-600 text-white">Descargar Excel (.csv)</a>
                            <a href="{{ route('admin.reportes.pdf') }}" class="px-4 py-2 rounded-xl bg-ub-primary text-white">Descargar Reporte (.pdf)</a>
                            <a href="{{ route('admin.respaldos.export') }}" class="px-4 py-2 rounded-xl bg-ub-navy text-white">Respaldo BD (.json)</a>
                        </div>
                    </div>

                    <div class="grid grid-cols-2 sm:grid-cols-4 lg:grid-cols-7 gap-3 text-xs">
                        <div class="p-3 rounded-2xl bg-ub-surface border border-ub-sky-border"><p class="text-ub-navy-light">Disponibles</p><p class="font-serif text-2xl text-ub-primary">{{ $commercialStats['disponibles'] }}</p></div>
                        <div class="p-3 rounded-2xl bg-ub-surface border border-ub-sky-border"><p class="text-ub-navy-light">Vendidos</p><p class="font-serif text-2xl text-emerald-700">{{ $commercialStats['vendidos'] }}</p></div>
                        <div class="p-3 rounded-2xl bg-ub-surface border border-ub-sky-border"><p class="text-ub-navy-light">Arrendados</p><p class="font-serif text-2xl text-ub-navy">{{ $commercialStats['arrendados'] }}</p></div>
                        <div class="p-3 rounded-2xl bg-ub-surface border border-ub-sky-border"><p class="text-ub-navy-light">Reservados</p><p class="font-serif text-2xl text-amber-600">{{ $commercialStats['reservados'] }}</p></div>
                        <div class="p-3 rounded-2xl bg-ub-surface border border-ub-sky-border"><p class="text-ub-navy-light">Proc. Compra</p><p class="font-serif text-2xl text-ub-navy">{{ $commercialStats['compras'] }}</p></div>
                        <div class="p-3 rounded-2xl bg-ub-surface border border-ub-sky-border"><p class="text-ub-navy-light">Proc. Arriendo</p><p class="font-serif text-2xl text-ub-navy">{{ $commercialStats['arriendos'] }}</p></div>
                        <div class="p-3 rounded-2xl bg-ub-surface border border-ub-sky-border"><p class="text-ub-navy-light">Portafolio</p><p class="font-serif text-sm font-bold text-ub-primary mt-1">${{ number_format($commercialStats['valor_portafolio'], 0, ',', '.') }}</p></div>
                    </div>
                </div>

                <!-- Alertas de Oportunidades Comerciales -->
                <div class="bg-ub-white p-6 rounded-3xl border border-ub-sky-border shadow-sm flex flex-col gap-3">
                    <div class="flex flex-wrap justify-between items-center gap-2">
                        <h2 class="font-serif text-xl text-ub-navy">Alertas de Oportunidades Comerciales</h2>
                        @if ($unreadAlertsCount > 0)
                            <form action="{{ route('admin.notificaciones.leer') }}" method="POST">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="px-3 py-1.5 rounded-xl bg-ub-sky-soft text-ub-navy text-xs font-semibold">Marcar alertas como leídas</button>
                            </form>
                        @endif
                    </div>
                    @forelse ($adminAlerts as $alert)
                        <div class="p-3.5 rounded-2xl border text-xs flex justify-between items-start gap-2 {{ $alert->leida ? 'bg-ub-surface border-ub-sky-border' : 'bg-amber-50 border-amber-300' }}">
                            <div>
                                <p class="font-bold text-ub-navy">{{ $alert->titulo }}</p>
                                <p class="text-ub-navy-light mt-0.5">{{ $alert->mensaje }}</p>
                            </div>
                            <span class="text-[11px] text-ub-navy-light">{{ $alert->created_at?->format('Y-m-d H:i') }}</span>
                        </div>
                    @empty
                        <p class="text-xs text-ub-navy-light">Aún no se han generado alertas automáticas de oportunidades.</p>
                    @endforelse
                </div>

                <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                    <!-- Análisis de Preferencias -->
                    <div class="bg-ub-white p-6 rounded-3xl border border-ub-sky-border shadow-sm flex flex-col gap-3 text-xs">
                        <h2 class="font-serif text-xl text-ub-navy">Análisis de Preferencias de Clientes</h2>
                        <div>
                            <p class="font-bold text-ub-navy mb-1">Ciudades más buscadas / vistas:</p>
                            <div class="flex flex-wrap gap-2">
                                @forelse ($topCities as $city => $qty)
                                    <span class="px-3 py-1 rounded-full bg-ub-sky-soft text-ub-primary font-semibold">{{ $city }} ({{ $qty }})</span>
                                @empty
                                    <span class="text-ub-navy-light">Sin búsquedas registradas todavía.</span>
                                @endforelse
                            </div>
                        </div>
                        <div>
                            <p class="font-bold text-ub-navy mb-1">Tipologías preferidas:</p>
                            <div class="flex flex-wrap gap-2">
                                @forelse ($topTypes as $type => $qty)
                                    <span class="px-3 py-1 rounded-full bg-ub-navy text-white font-semibold">{{ $type }} ({{ $qty }})</span>
                                @empty
                                    <span class="text-ub-navy-light">Sin interacciones registradas todavía.</span>
                                @endforelse
                            </div>
                        </div>
                    </div>

                    <!-- Detección de Baja Interacción -->
                    <div class="bg-ub-white p-6 rounded-3xl border border-ub-sky-border shadow-sm flex flex-col gap-3 text-xs">
                        <h2 class="font-serif text-xl text-ub-navy">Inmuebles con Baja Interacción</h2>
                        @forelse ($lowInteractionProperties as $low)
                            <div class="p-3 rounded-xl bg-amber-50 border border-amber-200 flex justify-between items-center">
                                <div>
                                    <p class="font-bold text-ub-navy">{{ $low->titulo }}</p>
                                    <p class="text-ub-navy-light">{{ $low->ciudad }} &bull; {{ $low->formattedPrice() }}</p>
                                </div>
                                <span class="px-2.5 py-1 rounded-full bg-amber-200 text-amber-900 font-bold">{{ $low->vistas_count }} vistas</span>
                            </div>
                        @empty
                            <p class="text-ub-navy-light">Todos los inmuebles publicados tienen buena interacción.</p>
                        @endforelse
                    </div>
                </div>

                <!-- Estadísticas de Visualización -->
                <div class="bg-ub-white p-6 rounded-3xl border border-ub-sky-border shadow-sm flex flex-col gap-3 text-xs">
                    <h2 class="font-serif text-xl text-ub-navy">Estadísticas de Visualización por Inmueble</h2>
                    @foreach ($viewStats as $statProp)
                        <div class="p-3 rounded-xl bg-ub-surface border border-ub-sky-border flex justify-between items-center">
                            <span class="font-semibold text-ub-navy">{{ $statProp->titulo }} ({{ $statProp->ciudad }} &bull; {{ $statProp->estado }})</span>
                            <span class="font-bold text-ub-primary">{{ $statProp->vistas_count }} visualizaciones</span>
                        </div>
                    @endforeach
                </div>

                <!-- Trazabilidad / Auditoría -->
                <div class="bg-ub-white p-6 rounded-3xl border border-ub-sky-border shadow-sm flex flex-col gap-2 text-xs">
                    <h2 class="font-serif text-xl text-ub-navy mb-2">Bitácora de Trazabilidad del Sistema</h2>
                    @forelse ($auditLogs as $log)
                        <div class="p-3 rounded-xl bg-ub-surface border border-ub-sky-border flex flex-wrap justify-between gap-2">
                            <span><strong>{{ $log->accion }}</strong> ({{ $log->entidad }}) — {{ $log->detalle ?: 'Sin detalle' }}</span>
                            <span class="text-ub-navy-light">{{ $log->usuario?->nombreCompleto() ?? 'Sistema' }} &bull; {{ $log->created_at?->format('Y-m-d H:i') }}</span>
                        </div>
                    @empty
                        <p class="text-ub-navy-light">No hay eventos de auditoría registrados todavía.</p>
                    @endforelse
                </div>
            </div>

            <!-- MI PERFIL -->
            <div data-panel-section="perfil" class="hidden">
                @include('urbix.partials.profile-forms', ['user' => $user])
            </div>
        </div>
    </section>
@endsection

@section('modals')
    @include('urbix.partials.property-edit-modal', ['ciudadesCatalogo' => $ciudadesCatalogo])

    <!-- MODAL HISTORIAL COMERCIAL DE CLIENTE -->
    <div id="client-history-modal" class="fixed inset-0 z-[70] hidden items-center justify-center p-4 bg-ub-navy/85 backdrop-blur-sm">
        <div class="bg-ub-white rounded-3xl max-w-3xl w-full max-h-[90vh] overflow-y-auto p-6 shadow-2xl border border-ub-sky-border relative">
            <button type="button" onclick="closeModalById('client-history-modal')" class="absolute top-4 right-4 w-8 h-8 rounded-full bg-ub-sky-soft text-ub-navy">✕</button>
            <h3 id="client-history-title" class="font-serif text-2xl text-ub-navy">Historial Comercial del Cliente</h3>
            <p id="client-history-subtitle" class="text-xs text-ub-navy-light mt-1 mb-4"></p>
            <div id="client-history-body" class="flex flex-col gap-4 text-xs"></div>
        </div>
    </div>
@endsection
