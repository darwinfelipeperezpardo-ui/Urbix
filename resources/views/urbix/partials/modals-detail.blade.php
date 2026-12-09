<!-- MODAL DETALLES INMUEBLE -->
<div id="property-detail-modal" class="fixed inset-0 z-50 hidden items-center justify-center p-4 bg-ub-navy/80 backdrop-blur-sm">
    <div class="bg-ub-white rounded-3xl max-w-5xl w-full max-h-[92vh] overflow-y-auto shadow-2xl border border-ub-sky-border relative p-6 sm:p-8">
        <button type="button" onclick="closeModalById('property-detail-modal')" class="absolute top-4 right-4 w-9 h-9 rounded-full bg-ub-navy text-white flex items-center justify-center">✕</button>
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
            <div class="lg:col-span-7 flex flex-col gap-4">
                <img id="detail-img" src="" alt="Inmueble Urbix" class="w-full h-64 sm:h-72 object-cover rounded-2xl">
                <div id="detail-gallery-thumbs" class="hidden flex gap-2 overflow-x-auto pb-1"></div>
                <div class="flex flex-wrap gap-2 items-center">
                    <span id="detail-estado" class="px-3 py-1 rounded-full text-xs font-semibold bg-emerald-500 text-white"></span>
                    <span id="detail-tipo" class="px-3 py-1 rounded-full text-xs font-semibold bg-ub-navy text-white"></span>
                    <span id="detail-specs" class="hidden px-3 py-1 rounded-full text-xs font-medium bg-ub-surface border border-ub-sky-border text-ub-navy"></span>
                </div>
                <p id="detail-ubicacion" class="text-xs font-semibold text-ub-primary uppercase"></p>
                <h3 id="detail-titulo" class="font-serif text-2xl text-ub-navy"></h3>
                <p id="detail-precio" class="font-serif text-2xl font-bold text-ub-primary"></p>
                <p id="detail-desc" class="text-sm text-ub-navy-light"></p>
            </div>

            <div class="lg:col-span-5 bg-ub-surface p-5 rounded-2xl border border-ub-sky-border flex flex-col gap-5">
                @if ($user && $user->isClient())
                    <div>
                        <h4 class="font-serif text-lg text-ub-navy mb-2">Iniciar Proceso</h4>
                        <form action="{{ route('procesos.store') }}" method="POST" class="grid grid-cols-2 gap-2">
                            @csrf
                            <input type="hidden" name="id_inmueble" id="detail-id-proceso">
                            <button type="submit" name="modalidad" value="Compra" class="py-2.5 rounded-xl bg-ub-primary text-white text-xs font-semibold">Solicitar Compra</button>
                            <button type="submit" name="modalidad" value="Arriendo" class="py-2.5 rounded-xl bg-ub-sky-soft text-ub-navy text-xs font-semibold">Solicitar Arriendo</button>
                        </form>
                    </div>
                    <div>
                        <h4 class="font-serif text-lg text-ub-navy mb-2">Agendar Visita</h4>
                        <form action="{{ route('visitas.store') }}" method="POST" class="flex flex-col gap-3 text-xs">
                            @csrf
                            <input type="hidden" name="id_inmueble" id="detail-id-visita">
                            <input type="date" name="fecha" required min="{{ date('Y-m-d') }}" class="w-full px-3 py-2 rounded-xl bg-ub-white border border-ub-sky-border">
                            <select name="hora" class="w-full px-3 py-2 rounded-xl bg-ub-white border border-ub-sky-border">
                                <option value="09:00 AM">09:00 AM</option>
                                <option value="11:00 AM">11:00 AM</option>
                                <option value="02:00 PM">02:00 PM</option>
                                <option value="04:00 PM">04:00 PM</option>
                            </select>
                            <textarea name="notas" rows="2" placeholder="Observaciones..." class="w-full px-3 py-2 rounded-xl bg-ub-white border border-ub-sky-border"></textarea>
                            <button type="submit" class="w-full py-3 rounded-xl bg-ub-navy text-white font-semibold">Confirmar Visita</button>
                        </form>
                    </div>
                @elseif ($user)
                    <div class="p-4 rounded-xl bg-ub-white border border-ub-sky-border text-xs text-ub-navy-light flex flex-col gap-3">
                        <p class="font-semibold text-ub-navy">Estás conectado como {{ $user->primaryRoleName() }}.</p>
                        <p>Las solicitudes de compra, arriendo y agenda de visitas están habilitadas para cuentas de Cliente. Gestiona tus operaciones desde tu panel.</p>
                        <a href="{{ route('panel') }}" class="text-center py-2.5 rounded-xl bg-ub-primary text-white font-semibold">Ir a mi Panel</a>
                    </div>
                @else
                    <div class="p-5 rounded-xl bg-ub-white border border-ub-sky-border flex flex-col gap-3 text-center my-auto">
                        <h4 class="font-serif text-lg text-ub-navy">¿Te interesa este inmueble?</h4>
                        <p class="text-xs text-ub-navy-light">Inicia sesión o crea una cuenta de Cliente para agendar visitas privadas o iniciar tu proceso de compra/arriendo.</p>
                        <button type="button" onclick="closeModalById('property-detail-modal'); openAuthModal('Cliente', 'login');" class="py-2.5 rounded-xl bg-ub-primary text-white text-xs font-semibold">
                            Iniciar Sesión como Cliente
                        </button>
                        <button type="button" onclick="closeModalById('property-detail-modal'); openAuthModal('Cliente', 'register');" class="py-2.5 rounded-xl bg-ub-sky-soft text-ub-navy text-xs font-semibold">
                            Crear Cuenta Gratis
                        </button>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
