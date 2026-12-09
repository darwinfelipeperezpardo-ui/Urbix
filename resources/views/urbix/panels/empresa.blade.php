@extends('urbix.layouts.app')

@section('title', 'Panel Empresa | Urbix')

@section('nav')
    <nav class="hidden lg:flex items-center gap-6">
        <a href="{{ route('home') }}" class="text-sm font-medium text-ub-navy hover:text-ub-primary">Catálogo Público</a>
        <a href="{{ route('empresa.dashboard') }}" class="text-sm font-semibold text-ub-primary">Panel Empresa</a>
    </nav>
@endsection

@section('content')
    <section class="pt-28 pb-16 bg-ub-surface min-h-[85vh]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col gap-6">
            <div class="bg-ub-navy text-white rounded-3xl p-6 sm:p-8 flex flex-wrap items-center justify-between gap-4 shadow-lg">
                <div>
                    <span class="text-[11px] uppercase tracking-[0.2em] text-ub-turquoise font-semibold">Portal Corporativo &bull; Empresa Aliada</span>
                    <h1 class="font-serif text-3xl mt-1">{{ $user->nombreCompleto() }}</h1>
                    <p class="text-xs text-ub-sky-soft/80 mt-1">
                        Representante: {{ $user->nombre }} {{ $user->apellido }} &bull; {{ $user->tipo_documento }} {{ $user->n_documento }} &bull; {{ $user->correo }}
                    </p>
                </div>
                <a href="{{ route('home') }}#propiedades" class="px-5 py-2.5 rounded-xl bg-ub-turquoise text-ub-navy text-xs font-bold hover:bg-ub-sky-accent">
                    Ver Catálogo Público
                </a>
            </div>

            <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
                <div class="bg-ub-white p-4 rounded-2xl border border-ub-sky-border">
                    <p class="text-[11px] uppercase text-ub-navy-light font-semibold">Mis Inmuebles</p>
                    <p class="font-serif text-3xl text-ub-primary mt-1">{{ $properties->count() }}</p>
                </div>
                <div class="bg-ub-white p-4 rounded-2xl border border-ub-sky-border">
                    <p class="text-[11px] uppercase text-ub-navy-light font-semibold">Publicados</p>
                    <p class="font-serif text-3xl text-emerald-600 mt-1">{{ $properties->where('estado', '!=', 'Borrador')->count() }}</p>
                </div>
                <div class="bg-ub-white p-4 rounded-2xl border border-ub-sky-border">
                    <p class="text-[11px] uppercase text-ub-navy-light font-semibold">Visitas a Inmuebles</p>
                    <p class="font-serif text-3xl text-ub-navy mt-1">{{ $visits->count() }}</p>
                </div>
                <div class="bg-ub-white p-4 rounded-2xl border border-ub-sky-border">
                    <p class="text-[11px] uppercase text-ub-navy-light font-semibold">Procesos Activos</p>
                    <p class="font-serif text-3xl text-ub-turquoise-dark mt-1">{{ $processes->count() }}</p>
                </div>
            </div>

            <div class="flex flex-wrap gap-2">
                <button type="button" data-panel-tab="inmuebles">Mis Inmuebles</button>
                <button type="button" data-panel-tab="visitas">Visitas Recibidas</button>
                <button type="button" data-panel-tab="procesos">Procesos / Interesados</button>
                <button type="button" data-panel-tab="simulaciones">Simulaciones</button>
                <button type="button" data-panel-tab="perfil">Perfil Empresa</button>
            </div>

            <!-- MIS INMUEBLES -->
            <div data-panel-section="inmuebles" class="flex flex-col gap-6">
                <div class="bg-ub-white p-6 rounded-3xl border border-ub-sky-border shadow-sm">
                    <h2 class="font-serif text-xl text-ub-navy mb-4">+ Publicar Inmueble de la Empresa</h2>
                    <form action="{{ route('empresa.inmuebles.store') }}" method="POST" class="grid grid-cols-1 sm:grid-cols-3 gap-3 text-xs">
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
                        <input type="number" name="precio" required min="500000" placeholder="Precio COP *" class="px-3 py-2.5 rounded-xl bg-ub-surface border border-ub-sky-border">
                        <select name="estado" class="px-3 py-2.5 rounded-xl bg-ub-surface border border-ub-sky-border">
                            <option value="Disponible">Disponible (Publicado)</option>
                            <option value="Borrador">Borrador (Oculto)</option>
                            <option value="Reservado">Reservado</option>
                        </select>
                        <div class="sm:col-span-3 grid grid-cols-2 sm:grid-cols-4 gap-3">
                            <input type="number" name="area_m2" min="10" placeholder="Área m²" class="px-3 py-2.5 rounded-xl bg-ub-surface border border-ub-sky-border">
                            <input type="number" name="habitaciones" min="0" placeholder="Habitaciones" class="px-3 py-2.5 rounded-xl bg-ub-surface border border-ub-sky-border">
                            <input type="number" name="banos" min="0" placeholder="Baños" class="px-3 py-2.5 rounded-xl bg-ub-surface border border-ub-sky-border">
                            <input type="number" name="garajes" min="0" placeholder="Garajes" class="px-3 py-2.5 rounded-xl bg-ub-surface border border-ub-sky-border">
                        </div>
                        <input type="url" name="foto" placeholder="URL fotografía portada (opcional)" class="sm:col-span-3 px-3 py-2.5 rounded-xl bg-ub-surface border border-ub-sky-border">
                        <textarea name="galeria_urls" rows="2" placeholder="URLs adicionales de galería (una por línea, opcional)" class="sm:col-span-3 px-3 py-2.5 rounded-xl bg-ub-surface border border-ub-sky-border"></textarea>
                        <textarea name="descripcion" rows="2" required placeholder="Descripción detallada *" class="sm:col-span-3 px-3 py-2.5 rounded-xl bg-ub-surface border border-ub-sky-border"></textarea>
                        <button type="submit" class="sm:col-span-3 py-3 rounded-xl bg-ub-primary text-white font-semibold">Publicar Inmueble</button>
                    </form>
                </div>

                <div class="bg-ub-white p-6 rounded-3xl border border-ub-sky-border shadow-sm flex flex-col gap-3">
                    <h2 class="font-serif text-xl text-ub-navy">Portafolio Propio ({{ $properties->count() }})</h2>
                    @forelse ($properties as $prop)
                        @php($extraGallery = $prop->fotografias->skip(1)->pluck('url')->implode("\n"))
                        <div
                            class="admin-prop-row p-4 rounded-2xl bg-ub-surface border border-ub-sky-border flex flex-wrap items-center justify-between gap-3"
                            data-id="{{ $prop->id_inmueble }}"
                            data-update-url="{{ route('empresa.inmuebles.update', $prop) }}"
                            data-titulo="{{ $prop->titulo }}"
                            data-type="{{ $prop->tipo_inmueble }}"
                            data-city="{{ $prop->ciudad }}"
                            data-direccion="{{ $prop->direccion }}"
                            data-price="{{ (int) $prop->precio }}"
                            data-estado="{{ $prop->estado }}"
                            data-foto="{{ $prop->coverPhotoUrl() }}"
                            data-galeria="{{ $extraGallery }}"
                            data-area="{{ $prop->area_m2 }}"
                            data-hab="{{ $prop->habitaciones }}"
                            data-banos="{{ $prop->banos }}"
                            data-garajes="{{ $prop->garajes }}"
                            data-desc="{{ $prop->descripcion }}"
                        >
                            <div>
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-semibold bg-ub-sky-soft text-ub-primary">{{ $prop->estado }}</span>
                                <p class="font-semibold text-sm text-ub-navy mt-1">{{ $prop->titulo }}</p>
                                <p class="text-xs text-ub-navy-light">{{ $prop->tipo_inmueble }} &bull; {{ $prop->ciudad }} &bull; {{ $prop->formattedPrice() }}</p>
                            </div>
                            <div class="flex flex-wrap items-center gap-2">
                                <form action="{{ route('empresa.inmuebles.toggle-status', $prop) }}" method="POST">
                                    @csrf
                                    @method('PATCH')
                                    <input type="hidden" name="nuevo_estado" value="{{ $prop->estado === 'Borrador' ? 'Disponible' : 'Borrador' }}">
                                    <button type="submit" class="px-3 py-1.5 rounded-xl bg-ub-sky-soft text-ub-navy text-xs font-semibold">
                                        {{ $prop->estado === 'Borrador' ? 'Publicar' : 'Pasar a Borrador' }}
                                    </button>
                                </form>
                                <button type="button" onclick="openEditFromRow(this)" class="px-3 py-1.5 rounded-xl bg-ub-primary text-white text-xs font-semibold">Editar</button>
                                <form action="{{ route('empresa.inmuebles.destroy', $prop) }}" method="POST" onsubmit="return confirm('¿Eliminar este inmueble?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="px-3 py-1.5 rounded-xl bg-red-50 text-red-600 text-xs font-semibold">Eliminar</button>
                                </form>
                            </div>
                        </div>
                    @empty
                        <p class="text-xs text-ub-navy-light">Aún no has publicado inmuebles con tu empresa.</p>
                    @endforelse
                </div>
            </div>

            <!-- VISITAS RECIBIDAS -->
            <div data-panel-section="visitas" class="hidden bg-ub-white p-6 rounded-3xl border border-ub-sky-border shadow-sm flex flex-col gap-3">
                <h2 class="font-serif text-xl text-ub-navy">Visitas a tus Inmuebles</h2>
                @forelse ($visits as $visit)
                    <div class="p-4 rounded-2xl bg-ub-surface border border-ub-sky-border flex flex-wrap justify-between items-center gap-3 text-xs">
                        <div>
                            <p class="font-bold text-sm text-ub-navy">{{ $visit->inmueble?->titulo }}</p>
                            <p class="text-ub-navy-light">
                                Cliente: {{ $visit->usuario?->nombreCompleto() }} ({{ $visit->usuario?->correo }}) &bull;
                                {{ $visit->fecha_visita?->format('Y-m-d h:i A') }}
                            </p>
                            @if ($visit->observaciones)
                                <p class="text-ub-navy-light mt-1">Nota: {{ $visit->observaciones }}</p>
                            @endif
                        </div>
                        <form action="{{ route('empresa.visitas.update-status', $visit) }}" method="POST" class="flex items-center gap-2">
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
                    <p class="text-xs text-ub-navy-light">No hay visitas registradas para tus inmuebles.</p>
                @endforelse
            </div>

            <!-- PROCESOS / INTERESADOS -->
            <div data-panel-section="procesos" class="hidden bg-ub-white p-6 rounded-3xl border border-ub-sky-border shadow-sm flex flex-col gap-3">
                <h2 class="font-serif text-xl text-ub-navy">Expedientes e Interesados</h2>
                @forelse ($processes as $process)
                    <div class="p-4 rounded-2xl bg-ub-surface border border-ub-sky-border flex flex-wrap justify-between items-center gap-3 text-xs">
                        <div>
                            <p class="font-bold text-sm text-ub-navy">#{{ $process->id_proceso }} &bull; {{ $process->inmueble?->titulo }} ({{ $process->tipo_proceso }})</p>
                            <p class="text-ub-navy-light">
                                Cliente: {{ $process->usuarios->map(fn ($u) => $u->nombreCompleto().' — '.$u->correo)->implode(', ') }}
                            </p>
                        </div>
                        <form action="{{ route('empresa.expedientes.update-status', $process) }}" method="POST" class="flex items-center gap-2">
                            @csrf
                            @method('PATCH')
                            <select name="estado" class="px-2.5 py-1.5 rounded-lg bg-white border border-ub-sky-border font-semibold">
                                @foreach (['Activo', 'En Estudio', 'Aprobado', 'En Escrituración', 'Cerrado', 'Rechazado'] as $st)
                                    <option value="{{ $st }}" @selected($process->estado === $st)>{{ $st }}</option>
                                @endforeach
                            </select>
                            <button type="submit" class="px-3 py-1.5 rounded-lg bg-ub-primary text-white font-semibold">Actualizar</button>
                        </form>
                    </div>
                @empty
                    <p class="text-xs text-ub-navy-light">No hay procesos iniciados sobre tus inmuebles.</p>
                @endforelse
            </div>

            <!-- SIMULACIONES -->
            <div data-panel-section="simulaciones" class="hidden bg-ub-white p-6 rounded-3xl border border-ub-sky-border shadow-sm flex flex-col gap-3">
                <h2 class="font-serif text-xl text-ub-navy">Simulaciones de Crédito sobre tus Inmuebles</h2>
                @forelse ($simulations as $sim)
                    <div class="p-4 rounded-2xl bg-ub-surface border border-ub-sky-border flex flex-wrap justify-between items-center gap-2 text-xs">
                        <div>
                            <p class="font-bold text-ub-navy">{{ $sim->inmueble?->titulo }}</p>
                            <p class="text-ub-navy-light">Interesado: {{ $sim->usuario?->nombreCompleto() }} ({{ $sim->usuario?->correo }})</p>
                        </div>
                        <p class="font-semibold text-ub-primary">
                            Cuota est.: ${{ number_format((float) $sim->cuota_estimada, 0, ',', '.') }} COP/mes ({{ $sim->plazo_meses }}m)
                        </p>
                    </div>
                @empty
                    <p class="text-xs text-ub-navy-light">No hay simulaciones registradas para tus inmuebles.</p>
                @endforelse
            </div>

            <!-- PERFIL EMPRESA -->
            <div data-panel-section="perfil" class="hidden">
                @include('urbix.partials.profile-forms', ['user' => $user])
            </div>
        </div>
    </section>
@endsection

@section('modals')
    @include('urbix.partials.property-edit-modal', ['ciudadesCatalogo' => $ciudadesCatalogo])
@endsection
