@extends('urbix.layouts.app')

@section('title', $documento->titulo.' | Documento Urbix')

@section('nav')
    <nav class="hidden lg:flex items-center gap-6">
        <a href="{{ route('panel') }}" class="text-sm font-semibold text-ub-primary">Volver a mi Panel</a>
    </nav>
@endsection

@section('content')
    <section class="pt-28 pb-16 bg-ub-surface min-h-[85vh]">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col gap-4">
            <div class="flex flex-wrap justify-between items-center gap-3 no-print">
                <a href="{{ route('panel') }}" class="px-4 py-2 rounded-xl bg-ub-white border border-ub-sky-border text-xs font-semibold text-ub-navy">
                    ← Volver al Panel
                </a>
                <div class="flex flex-wrap items-center gap-2">
                    <a href="{{ route('documentos.pdf', $documento) }}" class="px-5 py-2.5 rounded-xl bg-ub-navy text-white text-xs font-semibold shadow-sm hover:bg-ub-navy-light">
                        Descargar PDF
                    </a>
                    <button type="button" onclick="window.print()" class="px-5 py-2.5 rounded-xl bg-ub-primary text-white text-xs font-semibold shadow-sm">
                        Imprimir / Guardar PDF
                    </button>
                </div>
            </div>

            <article id="printable-area" class="bg-ub-white p-8 sm:p-12 rounded-3xl border border-ub-sky-border shadow-sm">
                <div class="border-b border-ub-sky-border pb-6 mb-6 flex flex-wrap justify-between items-start gap-4">
                    <div>
                        <span class="text-[11px] uppercase tracking-[0.2em] text-ub-primary font-semibold">Urbix Real Estate &bull; Documento Oficial</span>
                        <h1 class="font-serif text-3xl text-ub-navy mt-1">{{ $documento->titulo }}</h1>
                        <p class="text-xs text-ub-navy-light mt-1">
                            Tipo: {{ $documento->tipo_documento }} &bull; Plantilla: {{ $documento->plantilla?->nombre }} &bull; Expediente #{{ $documento->id_proceso }}
                        </p>
                    </div>
                    <span class="px-3 py-1 rounded-full bg-ub-sky-soft text-ub-primary text-xs font-semibold">{{ $documento->estado }}</span>
                </div>

                <div class="whitespace-pre-line text-sm leading-relaxed text-ub-navy font-sans">{{ $documento->contenido }}</div>
            </article>
        </div>
    </section>
@endsection
