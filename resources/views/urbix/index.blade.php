@extends('urbix.layouts.app')

@section('title', 'Urbix | Gestión Inmobiliaria & Arquitectura Residencial')

@section('nav')
    <nav class="hidden lg:flex items-center gap-7">
        <a href="#propiedades" class="text-sm font-medium text-ub-navy hover:text-ub-primary">Portafolio</a>
        <a href="#nosotros" class="text-sm font-medium text-ub-navy hover:text-ub-primary">Nosotros</a>
        <a href="#estilos-de-vida" class="text-sm font-medium text-ub-navy hover:text-ub-primary">Colecciones</a>
        <a href="#contacto" class="text-sm font-medium text-ub-navy hover:text-ub-primary">Contacto</a>
        @auth
            <a href="{{ route('panel') }}" class="text-sm font-semibold text-ub-primary hover:text-ub-primary-dark">Mi Panel</a>
        @endauth
    </nav>
@endsection

@section('content')
    <section id="inicio" class="relative pt-24 pb-14 lg:pt-28 lg:pb-20 bg-ub-surface">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="relative rounded-3xl overflow-hidden shadow-2xl min-h-[540px] flex flex-col justify-between p-6 sm:p-12 lg:p-16 border border-ub-sky-border/70 bg-gradient-to-br from-ub-navy via-ub-navy-light to-ub-primary-dark">
                <img src="https://images.unsplash.com/photo-1600596542815-ffad4c1539a9?auto=format&fit=crop&w=1800&q=85" alt="Residencia Urbix" class="absolute inset-0 w-full h-full object-cover opacity-55">
                <div class="absolute inset-0 bg-gradient-to-t from-ub-navy via-ub-navy/65 to-ub-navy/40"></div>

                <div class="relative z-10 flex flex-wrap items-center justify-between gap-3">
                    <span class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-ub-navy/80 border border-ub-sky-accent/40 text-white text-xs font-medium uppercase">
                        <span class="w-2 h-2 rounded-full bg-ub-turquoise"></span>
                        Plataforma Inmobiliaria Urbix &bull; Gestión Patrimonial
                    </span>
                    <button type="button" onclick="openWhatsAppQuick()" class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-ub-white/95 text-ub-navy text-xs font-semibold shadow-sm">
                        <i data-lucide="message-circle" class="w-3.5 h-3.5 text-ub-turquoise-dark"></i>
                        <span>Asesoría Directa WhatsApp</span>
                    </button>
                </div>

                @if ($user && $clientSummary)
                    <div class="relative z-10 mt-4 px-4 py-3 rounded-2xl bg-ub-white/95 backdrop-blur-md border border-ub-sky-border shadow-md flex flex-wrap items-center justify-between gap-3 text-xs">
                        <div class="flex items-center gap-2.5">
                            <span class="w-2.5 h-2.5 rounded-full bg-emerald-500"></span>
                            <span class="font-semibold text-ub-navy">
                                Sesión activa: {{ $user->nombreCompleto() }} ({{ $clientSummary['role'] }})
                            </span>
                            @if ($user->isClient())
                                <span class="text-ub-navy-light">&bull; {{ $clientSummary['procesos_count'] }} procesos &bull; {{ $clientSummary['visitas_count'] }} visitas</span>
                            @endif
                        </div>
                        <a href="{{ $clientSummary['dashboard_url'] }}" class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl bg-ub-primary hover:bg-ub-primary-dark text-white font-semibold">
                            <span>Ir al Panel de {{ $clientSummary['role'] }}</span>
                            <i data-lucide="arrow-right" class="w-3.5 h-3.5"></i>
                        </a>
                    </div>
                @endif

                <div class="relative z-10 max-w-3xl my-auto py-8">
                    <h1 class="font-serif text-4xl sm:text-5xl lg:text-6xl text-white font-medium leading-[1.12]">
                        Arquitectura que eleva el <span class="italic text-ub-turquoise font-normal">arte de habitar</span>.
                    </h1>
                    <p class="mt-5 text-base sm:text-lg text-ub-sky-soft/90 font-light max-w-xl">
                        Explora propiedades verificadas, agenda visitas privadas, chatea con asesores y gestiona tus operaciones inmobiliarias en tiempo real.
                    </p>
                </div>

                <div class="relative z-10 bg-white/95 backdrop-blur-md p-4 rounded-2xl shadow-xl border border-ub-sky-border">
                    <form id="hero-search-form" data-track-search-url="{{ route('api.preferencias.search') }}" onsubmit="event.preventDefault(); filterPropertiesDOM(true); document.getElementById('propiedades').scrollIntoView({behavior:'smooth'});" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3 items-center">
                        <div class="px-3.5 py-2 rounded-xl bg-white border border-sky-100">
                            <label for="search-location" class="block text-[11px] uppercase font-bold text-ub-navy-light mb-1">Ciudad</label>
                            <select id="search-location" data-city-select="filter" onchange="filterPropertiesDOM(true)" class="ub-hero-select w-full text-sm font-semibold text-ub-navy focus:outline-none">
                                <option value="all">Todas las ciudades</option>
                                @foreach ($ciudades as $ciudad)
                                    <option value="{{ $ciudad }}">{{ $ciudad }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="px-3.5 py-2 rounded-xl bg-white border border-sky-100">
                            <label for="search-type" class="block text-[11px] uppercase font-bold text-ub-navy-light mb-1">Tipo de Inmueble</label>
                            <select id="search-type" onchange="filterPropertiesDOM(true)" class="ub-hero-select w-full text-sm font-semibold text-ub-navy focus:outline-none">
                                <option value="all">Todos los tipos</option>
                                <option value="Casa">Casa</option>
                                <option value="Apartamento">Apartamento</option>
                            </select>
                        </div>
                        <div class="px-3.5 py-2 rounded-xl bg-white border border-sky-100">
                            <label for="search-budget" class="block text-[11px] uppercase font-bold text-ub-navy-light mb-1">Presupuesto Máximo</label>
                            <select id="search-budget" onchange="filterPropertiesDOM(true)" class="ub-hero-select w-full text-sm font-semibold text-ub-navy focus:outline-none">
                                <option value="all">Cualquier valor (COP)</option>
                                <option value="600000000">Hasta $600.000.000 COP</option>
                                <option value="1500000000">Hasta $1.500.000.000 COP</option>
                                <option value="2500000000">Hasta $2.500.000.000 COP</option>
                            </select>
                        </div>
                        <div class="flex items-center gap-2">
                            <button type="submit" class="flex-1 bg-ub-primary hover:bg-ub-primary-dark text-white font-semibold text-sm py-3.5 px-5 rounded-xl shadow-md">
                                Ver Catálogo
                            </button>
                            <button type="button" onclick="resetFilters()" title="Limpiar filtros" class="p-3.5 rounded-xl bg-sky-100 hover:bg-sky-200 text-ub-navy border border-sky-300">
                                <i data-lucide="rotate-ccw" class="w-4 h-4 text-ub-primary"></i>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>

    @if ($featuredProperties->isNotEmpty())
        <section id="destacados" class="py-14 bg-ub-surface border-b border-ub-sky-border">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="mb-8">
                    <span class="text-xs font-semibold uppercase tracking-[0.2em] text-ub-primary">Selección Especial</span>
                    <h2 class="font-serif text-3xl sm:text-4xl text-ub-navy mt-1">Inmuebles Destacados</h2>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach ($featuredProperties as $feat)
                        @php
                            $featPhoto = $feat->coverPhotoUrl();
                            $featList = $feat->fotografias
                                ->map(fn ($foto): string => \App\Models\Inmueble::resolvePhotoUrl($foto->url))
                                ->values();
                            if ($featList->isEmpty()) {
                                $featList = collect([$featPhoto]);
                            }
                            $featPrice = $feat->formattedPrice();
                        @endphp
                        <article
                            class="property-card-item bg-ub-white rounded-3xl overflow-hidden border-2 border-ub-turquoise/60 shadow-md flex flex-col"
                            data-id="{{ $feat->id_inmueble }}"
                            data-track-view-url="{{ route('api.inmuebles.track-view', $feat) }}"
                            data-titulo="{{ $feat->titulo }}"
                            data-type="{{ $feat->tipo_inmueble }}"
                            data-city="{{ $feat->ciudad }}"
                            data-direccion="{{ $feat->direccion }}"
                            data-price="{{ (int) $feat->precio }}"
                            data-precio-fmt="{{ $featPrice }}"
                            data-estado="{{ $feat->estado }}"
                            data-foto="{{ $featPhoto }}"
                            data-fotos='@json($featList)'
                            data-area="{{ $feat->area_m2 }}"
                            data-hab="{{ $feat->habitaciones }}"
                            data-banos="{{ $feat->banos }}"
                            data-garajes="{{ $feat->garajes }}"
                            data-desc="{{ $feat->descripcion }}"
                            data-search="{{ mb_strtolower($feat->titulo.' '.$feat->ciudad.' '.$feat->direccion.' '.$feat->tipo_inmueble) }}"
                        >
                            <div class="relative h-52 overflow-hidden bg-ub-navy">
                                <img src="{{ $featPhoto }}" alt="{{ $feat->titulo }}" class="w-full h-full object-cover">
                                <div class="absolute top-3 left-3 flex items-center gap-2">
                                    <span class="px-3 py-1 rounded-full text-[11px] font-bold bg-ub-turquoise text-ub-navy">Destacado</span>
                                    <span class="px-3 py-1 rounded-full text-[11px] font-semibold bg-emerald-500/90 text-white">{{ $feat->estado }}</span>
                                </div>
                            </div>
                            <div class="p-5 flex flex-col flex-1 justify-between gap-3">
                                <div>
                                    <p class="text-[11px] font-semibold uppercase text-ub-primary">{{ $feat->ciudad }} &bull; {{ $feat->tipo_inmueble }}</p>
                                    <h3 class="font-serif text-lg text-ub-navy mt-1">{{ $feat->titulo }}</h3>
                                </div>
                                <div class="pt-3 border-t border-ub-sky-soft flex items-center justify-between gap-2">
                                    <p class="font-serif text-lg font-bold text-ub-primary">{{ $featPrice }}</p>
                                    <button type="button" onclick="openDetailFromCard(this)" class="px-3.5 py-2 rounded-xl bg-ub-primary text-white text-xs font-semibold">
                                        Ver Detalles
                                    </button>
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    <section id="propiedades" class="py-16 lg:py-24 bg-ub-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col lg:flex-row lg:items-end justify-between mb-8 gap-6">
                <div>
                    <span class="text-xs font-semibold uppercase tracking-[0.2em] text-ub-primary">Portafolio Urbix</span>
                    <h2 class="font-serif text-3xl sm:text-4xl lg:text-5xl text-ub-navy mt-2">Inmuebles Publicados</h2>
                </div>
                <div class="flex flex-wrap items-center gap-2">
                    <button type="button" onclick="applyQuickFilter('all')" class="px-4 py-2 rounded-full text-xs font-semibold bg-ub-primary text-white">Todos</button>
                    <button type="button" onclick="applyQuickFilter('Casa')" class="px-4 py-2 rounded-full text-xs font-semibold bg-ub-sky-soft text-ub-navy hover:bg-ub-primary hover:text-white">Casas</button>
                    <button type="button" onclick="applyQuickFilter('Apartamento')" class="px-4 py-2 rounded-full text-xs font-semibold bg-ub-sky-soft text-ub-navy hover:bg-ub-primary hover:text-white">Apartamentos</button>
                </div>
            </div>

            <div class="mb-6 p-3.5 rounded-2xl bg-ub-surface border border-ub-sky-border">
                <input type="text" id="catalog-keyword-input" oninput="filterPropertiesDOM()" placeholder="Buscar por nombre del inmueble, ciudad o dirección..." class="w-full px-4 py-2.5 rounded-xl bg-ub-white border border-ub-sky-border text-xs sm:text-sm text-ub-navy focus:outline-none focus:border-ub-primary">
            </div>

            <div class="flex items-center justify-between gap-4 mb-8 pb-4 border-b border-ub-sky-border text-xs text-ub-navy-light">
                <p id="catalog-count-label" class="font-medium">Mostrando {{ $publishedProperties->count() }} inmuebles publicados en Urbix</p>
                <span class="inline-flex items-center gap-2"><span class="w-2.5 h-2.5 rounded-full bg-ub-turquoise"></span> Catálogo actualizado en vivo</span>
            </div>

            <div id="properties-grid" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                @foreach ($publishedProperties as $prop)
                    @php
                        $photoUrl = $prop->coverPhotoUrl();
                        $photoList = $prop->fotografias
                            ->map(fn ($foto): string => \App\Models\Inmueble::resolvePhotoUrl($foto->url))
                            ->values();
                        if ($photoList->isEmpty()) {
                            $photoList = collect([$photoUrl]);
                        }
                        $formattedPrice = $prop->formattedPrice();
                        $searchBlob = mb_strtolower($prop->titulo.' '.$prop->ciudad.' '.$prop->direccion.' '.$prop->tipo_inmueble);
                    @endphp
                    <article
                        class="property-card-item group bg-ub-white rounded-3xl overflow-hidden border border-ub-sky-border/80 shadow-sm hover:shadow-xl transition-all flex flex-col"
                        data-id="{{ $prop->id_inmueble }}"
                        data-track-view-url="{{ route('api.inmuebles.track-view', $prop) }}"
                        data-titulo="{{ $prop->titulo }}"
                        data-type="{{ $prop->tipo_inmueble }}"
                        data-city="{{ $prop->ciudad }}"
                        data-direccion="{{ $prop->direccion }}"
                        data-price="{{ (int) $prop->precio }}"
                        data-precio-fmt="{{ $formattedPrice }}"
                        data-estado="{{ $prop->estado }}"
                        data-foto="{{ $photoUrl }}"
                        data-fotos='@json($photoList)'
                        data-area="{{ $prop->area_m2 }}"
                        data-hab="{{ $prop->habitaciones }}"
                        data-banos="{{ $prop->banos }}"
                        data-garajes="{{ $prop->garajes }}"
                        data-desc="{{ $prop->descripcion }}"
                        data-search="{{ $searchBlob }}"
                    >
                        <div class="relative h-60 overflow-hidden bg-ub-navy">
                            <img src="{{ $photoUrl }}" alt="{{ $prop->titulo }}" class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105">
                            <div class="absolute top-3 left-3 flex items-center gap-2">
                                <span class="px-3 py-1 rounded-full text-[11px] font-semibold bg-emerald-500/90 text-white">{{ $prop->estado }}</span>
                                <span class="px-3 py-1 rounded-full text-[11px] font-semibold bg-ub-navy/80 text-white">{{ $prop->tipo_inmueble }}</span>
                            </div>
                        </div>
                        <div class="p-6 flex flex-col flex-1 justify-between gap-4">
                            <div>
                                <p class="text-[11px] font-semibold uppercase tracking-wider text-ub-primary">
                                    {{ $prop->ciudad }} &bull; {{ $prop->direccion }}
                                </p>
                                <h3 class="font-serif text-xl text-ub-navy mt-1.5">{{ $prop->titulo }}</h3>
                                <p class="text-xs text-ub-navy-light/85 mt-2">{{ $prop->descripcion }}</p>
                                @if ($prop->area_m2 || $prop->habitaciones || $prop->banos)
                                    <div class="flex flex-wrap gap-2 mt-3 text-[11px] font-medium text-ub-navy-light">
                                        @if ($prop->area_m2)
                                            <span class="px-2.5 py-1 rounded-lg bg-ub-surface border border-ub-sky-border">{{ $prop->area_m2 }} m²</span>
                                        @endif
                                        @if ($prop->habitaciones !== null)
                                            <span class="px-2.5 py-1 rounded-lg bg-ub-surface border border-ub-sky-border">{{ $prop->habitaciones }} hab.</span>
                                        @endif
                                        @if ($prop->banos !== null)
                                            <span class="px-2.5 py-1 rounded-lg bg-ub-surface border border-ub-sky-border">{{ $prop->banos }} baños</span>
                                        @endif
                                        @if ($prop->garajes !== null)
                                            <span class="px-2.5 py-1 rounded-lg bg-ub-surface border border-ub-sky-border">{{ $prop->garajes }} gar.</span>
                                        @endif
                                    </div>
                                @endif
                            </div>
                            <div class="pt-4 border-t border-ub-sky-soft flex flex-col gap-3">
                                <p class="font-serif text-2xl font-semibold text-ub-primary">{{ $formattedPrice }}</p>
                                <div class="grid grid-cols-2 gap-2">
                                    <button type="button" onclick="openDetailFromCard(this)" class="py-2.5 px-3 rounded-xl bg-ub-primary hover:bg-ub-primary-dark text-white text-xs font-semibold">
                                        Ver Detalles
                                    </button>
                                    <button type="button" onclick="openWhatsAppQuick('Hola Urbix, me interesa {{ e($prop->titulo) }} en {{ e($prop->ciudad) }}')" class="py-2.5 px-3 rounded-xl bg-ub-sky-soft hover:bg-ub-sky-border text-ub-navy text-xs font-semibold">
                                        WhatsApp
                                    </button>
                                </div>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    <section id="nosotros" class="py-20 bg-ub-navy text-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
            <div class="lg:col-span-6 flex flex-col gap-6">
                <span class="text-xs font-semibold uppercase tracking-[0.22em] text-ub-turquoise">Nosotros &bull; Filosofía Urbix</span>
                <h2 class="font-serif text-3xl sm:text-4xl lg:text-5xl leading-tight">Curaduría arquitectónica y asesoría patrimonial con rigor.</h2>
                <p class="text-ub-sky-soft/85 font-light leading-relaxed text-base">
                    Conectamos clientes y gestores jurídicos en una plataforma integral con trazabilidad documental, chat directo y agenda en tiempo real.
                </p>
                @guest
                    <div class="flex flex-wrap gap-3">
                        <button type="button" onclick="openAuthModal('register')" class="px-5 py-3 rounded-xl bg-ub-turquoise text-ub-navy text-xs font-bold hover:bg-ub-sky-accent transition-colors">
                            Crear Cuenta de Cliente
                        </button>
                    </div>
                @endguest
            </div>
            <div class="lg:col-span-6 grid grid-cols-2 gap-5">
                <div class="bg-ub-navy-light border border-ub-sky-accent/25 rounded-2xl p-6">
                    <span class="font-serif text-4xl text-ub-sky-accent">100%</span>
                    <h3 class="text-xs font-semibold uppercase text-white mt-3">Trazabilidad Legal</h3>
                </div>
                <div class="bg-ub-navy-light border border-ub-sky-accent/25 rounded-2xl p-6">
                    <span class="font-serif text-4xl text-ub-turquoise">24/7</span>
                    <h3 class="text-xs font-semibold uppercase text-white mt-3">Agendamiento Web</h3>
                </div>
            </div>
        </div>
    </section>

    <section id="estilos-de-vida" class="py-20 bg-ub-surface border-b border-ub-sky-border/70">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <h2 class="font-serif text-3xl sm:text-4xl text-ub-navy mb-8">Tipologías Residenciales</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div onclick="applyQuickFilter('Casa'); document.getElementById('propiedades').scrollIntoView({behavior:'smooth'});" class="group relative h-80 rounded-3xl overflow-hidden cursor-pointer shadow-lg bg-ub-navy">
                    <img src="https://images.unsplash.com/photo-1600607687939-ce8a6c25118c?auto=format&fit=crop&w=1000&q=80" alt="Casas Urbix" class="w-full h-full object-cover group-hover:scale-105 transition-transform">
                    <div class="absolute inset-0 bg-gradient-to-t from-ub-navy/90 via-ub-navy/30 to-transparent"></div>
                    <div class="absolute bottom-0 p-6 text-white">
                        <h3 class="font-serif text-2xl">Casas</h3>
                    </div>
                </div>
                <div onclick="applyQuickFilter('Apartamento'); document.getElementById('propiedades').scrollIntoView({behavior:'smooth'});" class="group relative h-80 rounded-3xl overflow-hidden cursor-pointer shadow-lg bg-ub-navy">
                    <img src="https://images.unsplash.com/photo-1600585154340-be6161a56a0c?auto=format&fit=crop&w=1000&q=80" alt="Apartamentos Urbix" class="w-full h-full object-cover group-hover:scale-105 transition-transform">
                    <div class="absolute inset-0 bg-gradient-to-t from-ub-navy/90 via-ub-navy/30 to-transparent"></div>
                    <div class="absolute bottom-0 p-6 text-white">
                        <h3 class="font-serif text-2xl">Apartamentos</h3>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="contacto" class="py-20 bg-ub-white">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-ub-surface p-8 sm:p-10 rounded-3xl shadow-lg border border-ub-sky-border">
                <span class="text-xs font-semibold uppercase tracking-[0.2em] text-ub-primary">Contacto Directo</span>
                <h3 class="font-serif text-2xl sm:text-3xl text-ub-navy mt-2">Envía tu Solicitud</h3>

                @if (session('whatsapp_url'))
                    <div class="mt-4 p-4 rounded-2xl bg-ub-sky-soft border border-ub-sky-border flex flex-wrap items-center justify-between gap-3">
                        <p class="text-xs font-medium text-ub-navy">Tu solicitud quedó registrada en Urbix. ¿Deseas enviarla también por WhatsApp?</p>
                        <a href="{{ session('whatsapp_url') }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl bg-ub-navy text-white text-xs font-semibold">
                            <i data-lucide="message-circle" class="w-3.5 h-3.5 text-ub-turquoise"></i>
                            <span>Continuar en WhatsApp</span>
                        </a>
                    </div>
                @endif

                <form action="{{ route('solicitudes.store') }}" method="POST" class="mt-6 flex flex-col gap-4">
                    @csrf
                    <div>
                        <label for="solicitud-nombre" class="block text-xs font-semibold text-ub-navy mb-1">Nombre completo *</label>
                        <input id="solicitud-nombre" type="text" name="nombre" value="{{ old('nombre', $user?->nombreCompleto()) }}" required minlength="3" placeholder="Ej. Sofía Valdivia" class="w-full px-4 py-3 rounded-xl bg-ub-white border border-ub-sky-border text-sm">
                    </div>
                    <div>
                        <label for="solicitud-email" class="block text-xs font-semibold text-ub-navy mb-1">Correo electrónico *</label>
                        <input id="solicitud-email" type="email" name="email" value="{{ old('email', $user?->correo) }}" required placeholder="correo@ejemplo.com" class="w-full px-4 py-3 rounded-xl bg-ub-white border border-ub-sky-border text-sm">
                    </div>
                    <div>
                        <label for="solicitud-tipo" class="block text-xs font-semibold text-ub-navy mb-1">Tipo de solicitud *</label>
                        <select id="solicitud-tipo" name="tipo" class="w-full px-4 py-3 rounded-xl bg-ub-white border border-ub-sky-border text-sm">
                            <option value="Compra de Inmueble" @selected(old('tipo') === 'Compra de Inmueble')>Compra de Inmueble</option>
                            <option value="Consignar Propiedad" @selected(old('tipo') === 'Consignar Propiedad')>Consignar Propiedad en Venta</option>
                            <option value="Asesoría Jurídica" @selected(old('tipo') === 'Asesoría Jurídica')>Asesoría Jurídica</option>
                        </select>
                    </div>
                    <div>
                        <label for="solicitud-mensaje" class="block text-xs font-semibold text-ub-navy mb-1">Mensaje *</label>
                        <textarea id="solicitud-mensaje" name="mensaje" rows="3" required minlength="5" placeholder="Describe tu requerimiento..." class="w-full px-4 py-3 rounded-xl bg-ub-white border border-ub-sky-border text-sm">{{ old('mensaje') }}</textarea>
                    </div>
                    <button type="submit" class="w-full bg-ub-primary hover:bg-ub-primary-dark text-white font-semibold text-sm py-3.5 rounded-xl shadow-md">
                        Enviar Solicitud
                    </button>
                </form>
            </div>
        </div>
    </section>
@endsection

@section('modals')
    @include('urbix.partials.modals-detail', ['user' => $user])
    @include('urbix.partials.modals-auth')
@endsection
