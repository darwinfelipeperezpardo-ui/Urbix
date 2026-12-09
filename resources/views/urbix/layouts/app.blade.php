<!DOCTYPE html>
<html lang="es" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Urbix | Gestión Inmobiliaria & Arquitectura Residencial')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,600;0,700;1,400&family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://unpkg.com/lucide@latest"></script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-ub-white text-ub-navy font-sans antialiased min-h-screen flex flex-col">

    <div id="toast-container" class="fixed bottom-24 right-4 sm:right-6 z-[90] flex flex-col gap-3 pointer-events-none max-w-sm w-full"></div>

    <header class="fixed top-0 left-0 right-0 z-40 bg-ub-white/95 backdrop-blur-md border-b border-ub-sky-border/80 shadow-sm no-print">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-20 gap-3">
                <a href="{{ route('home') }}" class="flex items-center gap-3 shrink-0">
                    <span class="ub-logo-frame w-11 h-11 rounded-xl flex items-center justify-center">
                        <svg class="w-8 h-8" viewBox="0 0 48 48" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M24 10L34 7V33H24V10Z" fill="#38BDF8"/>
                            <path d="M7 26L19 16.5L31 26V35.5H7V26Z" fill="#0A192F" stroke="#FFFFFF" stroke-width="2.2"/>
                            <path d="M5 34.5C12 42 29 42.5 43 29" stroke="#06B6D4" stroke-width="2.6" stroke-linecap="round"/>
                        </svg>
                    </span>
                    <div class="flex flex-col text-left">
                        <span class="font-serif text-xl sm:text-2xl tracking-wider font-bold text-ub-navy leading-none">URBIX</span>
                        <span class="text-[10px] tracking-[0.22em] uppercase text-ub-primary font-semibold mt-1">Real Estate</span>
                    </div>
                </a>

                @yield('nav')

                <div class="flex items-center gap-2.5">
                    @guest
                        <button type="button" onclick="openAuthModal('Cliente', 'register')" class="hidden md:inline-flex items-center gap-1.5 border border-ub-sky-border hover:border-ub-primary bg-ub-white text-ub-navy text-xs font-semibold px-3.5 py-2.5 rounded-full">
                            <i data-lucide="user-plus" class="w-3.5 h-3.5 text-ub-primary"></i>
                            <span>Crear Cuenta</span>
                        </button>
                        <div class="relative">
                            <button type="button" onclick="toggleLoginDropdown(event)" class="inline-flex items-center gap-2 border border-ub-sky-border bg-ub-sky-soft/85 text-ub-navy text-xs sm:text-sm font-semibold px-4 py-2.5 rounded-full">
                                <i data-lucide="user-circle" class="w-4 h-4 text-ub-primary"></i>
                                <span>Ingresar</span>
                            </button>
                            <div id="login-dropdown-menu" onclick="event.stopPropagation()" class="hidden absolute right-0 mt-2.5 w-72 bg-ub-white rounded-2xl shadow-2xl border border-ub-sky-border p-2 z-50">
                                <button type="button" onclick="openAuthModal('Cliente', 'login')" class="w-full text-left flex items-start gap-3 p-2.5 rounded-xl hover:bg-ub-sky-soft/75">
                                    <div class="w-9 h-9 rounded-lg bg-ub-sky-soft text-ub-primary flex items-center justify-center shrink-0">
                                        <i data-lucide="home" class="w-4 h-4"></i>
                                    </div>
                                    <div>
                                        <span class="block text-xs font-semibold text-ub-navy">Portal Clientes</span>
                                        <span class="block text-[11px] text-ub-navy-light/75">Visitas, procesos y chat directo</span>
                                    </div>
                                </button>
                                <button type="button" onclick="openAuthModal('Administrador', 'login')" class="w-full text-left flex items-start gap-3 p-2.5 rounded-xl hover:bg-ub-sky-soft/75 mt-1">
                                    <div class="w-9 h-9 rounded-lg bg-ub-navy text-ub-turquoise flex items-center justify-center shrink-0">
                                        <i data-lucide="shield-check" class="w-4 h-4"></i>
                                    </div>
                                    <div>
                                        <span class="block text-xs font-semibold text-ub-navy">Acceso Administrador</span>
                                        <span class="block text-[11px] text-ub-navy-light/75">Gestión operativa integral</span>
                                    </div>
                                </button>
                            </div>
                        </div>
                    @else
                        @php($authUser = auth()->user())
                        @php($authUser->loadMissing('roles'))
                        <a href="{{ route('panel') }}" class="inline-flex items-center gap-2.5 bg-ub-sky-soft border border-ub-sky-border hover:border-ub-primary text-ub-navy text-xs font-semibold px-4 py-2 rounded-full transition-colors">
                            <span class="w-2.5 h-2.5 rounded-full bg-ub-turquoise"></span>
                            <span class="text-left">
                                <span class="block leading-tight">{{ $authUser->nombreCompleto() }}</span>
                                <span class="block text-[9px] uppercase tracking-wider text-ub-primary leading-none mt-0.5">{{ $authUser->primaryRoleName() }}</span>
                            </span>
                            <i data-lucide="layout-dashboard" class="w-3.5 h-3.5 text-ub-primary ml-1"></i>
                        </a>
                        <form action="{{ route('auth.logout') }}" method="POST" class="inline">
                            @csrf
                            <button type="submit" title="Cerrar sesión" class="p-2.5 rounded-full text-ub-navy-light hover:text-red-600 hover:bg-red-50">
                                <i data-lucide="log-out" class="w-4 h-4"></i>
                            </button>
                        </form>
                    @endguest
                </div>
            </div>
        </div>
    </header>

    <main class="flex-1">
        @yield('content')
    </main>

    <footer class="bg-ub-navy text-ub-sky-soft/85 py-10 border-t border-ub-sky-accent/25 text-center text-xs no-print">
        <p>&copy; {{ date('Y') }} Urbix Real Estate &bull; Plataforma Inmobiliaria Digital.</p>
    </footer>

    <button type="button" onclick="openWhatsAppQuick()" title="Asesoría WhatsApp Urbix" class="ub-whatsapp-float fixed bottom-6 right-6 z-40 w-14 h-14 rounded-full bg-ub-navy text-white flex items-center justify-center hover:scale-105 transition-transform no-print">
        <i data-lucide="message-circle" class="w-6 h-6 text-ub-turquoise"></i>
    </button>

    @yield('modals')

    <script>
        window.URBIX_WHATSAPP = @json((string) config('urbix.whatsapp_number'));
        window.URBIX_FLASH = {
            success: @json(session('success')),
            error: @json(session('error')),
            errors: @json($errors->all()),
        };
    </script>
</body>
</html>
