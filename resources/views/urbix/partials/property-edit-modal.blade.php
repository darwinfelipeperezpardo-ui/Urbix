<!-- MODAL EDITAR INMUEBLE -->
<div id="edit-property-modal" class="fixed inset-0 z-[60] hidden items-center justify-center p-4 bg-ub-navy/85 backdrop-blur-sm">
    <div class="bg-ub-white rounded-3xl max-w-2xl w-full max-h-[92vh] overflow-y-auto p-6 shadow-2xl border border-ub-sky-border relative">
        <button type="button" onclick="closeModalById('edit-property-modal')" class="absolute top-4 right-4 w-8 h-8 rounded-full bg-ub-sky-soft text-ub-navy">✕</button>
        <h3 class="font-serif text-2xl text-ub-navy mb-4">Editar Inmueble</h3>
        <form id="edit-property-form" action="" method="POST" enctype="multipart/form-data" class="grid grid-cols-1 sm:grid-cols-2 gap-3 text-xs">
            @csrf
            @method('PUT')
            <input type="hidden" name="id_inmueble" id="edit-prop-id">
            <input type="text" name="titulo" id="edit-prop-titulo" required placeholder="Título *" class="sm:col-span-2 px-3 py-2.5 rounded-xl bg-ub-surface border border-ub-sky-border">
            <select name="tipo" id="edit-prop-tipo" class="px-3 py-2.5 rounded-xl bg-ub-surface border border-ub-sky-border">
                <option value="Casa">Casa</option>
                <option value="Apartamento">Apartamento</option>
            </select>
            <select name="ciudad" id="edit-prop-ciudad" data-city-select="required" required class="px-3 py-2.5 rounded-xl bg-ub-surface border border-ub-sky-border">
                <option value="">Selecciona una ciudad *</option>
                @foreach ($ciudadesCatalogo ?? config('urbix.ciudades', []) as $ciudadOption)
                    <option value="{{ $ciudadOption }}">{{ $ciudadOption }}</option>
                @endforeach
            </select>
            <input type="text" name="direccion" id="edit-prop-direccion" required placeholder="Dirección *" class="px-3 py-2.5 rounded-xl bg-ub-surface border border-ub-sky-border">
            <input type="number" name="precio" id="edit-prop-precio" required min="500000" step="100000" placeholder="Precio COP *" class="px-3 py-2.5 rounded-xl bg-ub-surface border border-ub-sky-border">

            <div class="sm:col-span-2 grid grid-cols-2 sm:grid-cols-4 gap-2">
                <input type="number" name="area_m2" id="edit-prop-area" min="10" placeholder="Área m²" class="px-3 py-2.5 rounded-xl bg-ub-surface border border-ub-sky-border">
                <input type="number" name="habitaciones" id="edit-prop-hab" min="0" placeholder="Habitaciones" class="px-3 py-2.5 rounded-xl bg-ub-surface border border-ub-sky-border">
                <input type="number" name="banos" id="edit-prop-banos" min="0" placeholder="Baños" class="px-3 py-2.5 rounded-xl bg-ub-surface border border-ub-sky-border">
                <input type="number" name="garajes" id="edit-prop-garajes" min="0" placeholder="Garajes" class="px-3 py-2.5 rounded-xl bg-ub-surface border border-ub-sky-border">
            </div>

            <select name="estado" id="edit-prop-estado" class="px-3 py-2.5 rounded-xl bg-ub-surface border border-ub-sky-border">
                <option value="Disponible">Disponible</option>
                <option value="Borrador">Borrador</option>
                <option value="Reservado">Reservado</option>
                <option value="Vendido">Vendido</option>
                <option value="Arrendado">Arrendado</option>
            </select>

            <label class="flex items-center gap-2 px-3 py-2.5 rounded-xl bg-ub-surface border border-ub-sky-border cursor-pointer">
                <input type="checkbox" name="destacado" id="edit-prop-destacado" value="1" class="rounded border-ub-sky-border text-ub-primary">
                <span class="font-semibold text-ub-navy">Marcar como inmueble destacado</span>
            </label>

            <label for="edit-prop-foto-archivo" class="sm:col-span-2 cursor-pointer rounded-2xl border-2 border-dashed border-ub-sky-border hover:border-ub-primary bg-ub-surface p-3.5 flex flex-wrap items-center justify-between gap-3 transition-colors">
                <div class="flex items-center gap-3">
                    <span class="w-9 h-9 rounded-xl bg-ub-sky-soft text-ub-primary flex items-center justify-center shrink-0">
                        <i data-lucide="image-plus" class="w-4 h-4"></i>
                    </span>
                    <div>
                        <p class="font-semibold text-ub-navy">Cambiar imagen de portada (opcional)</p>
                        <p id="edit-cover-filename" class="text-[11px] text-ub-navy-light">Haz clic para abrir el explorador de archivos</p>
                    </div>
                </div>
                <img id="edit-prop-preview" src="" alt="Portada actual" class="w-16 h-12 rounded-lg object-cover border border-ub-sky-border">
                <input id="edit-prop-foto-archivo" type="file" name="foto_archivo" accept="image/*" class="sr-only">
            </label>

            <label for="edit-prop-galeria-archivos" class="sm:col-span-2 cursor-pointer rounded-2xl border-2 border-dashed border-ub-sky-border hover:border-ub-primary bg-ub-surface p-3.5 flex items-center gap-3 transition-colors">
                <span class="w-9 h-9 rounded-xl bg-ub-sky-soft text-ub-primary flex items-center justify-center shrink-0">
                    <i data-lucide="images" class="w-4 h-4"></i>
                </span>
                <div>
                    <p class="font-semibold text-ub-navy">Subir nuevas imágenes de galería (opcional)</p>
                    <p id="edit-gallery-count" class="text-[11px] text-ub-navy-light">Haz clic para seleccionar una o varias imágenes</p>
                </div>
                <input id="edit-prop-galeria-archivos" type="file" name="galeria_archivos[]" accept="image/*" multiple class="sr-only">
            </label>

            <textarea name="descripcion" id="edit-prop-descripcion" rows="3" required placeholder="Descripción *" class="sm:col-span-2 px-3 py-2.5 rounded-xl bg-ub-surface border border-ub-sky-border"></textarea>
            <button type="submit" class="sm:col-span-2 py-3 rounded-xl bg-ub-primary text-white font-semibold">Guardar Cambios</button>
        </form>
    </div>
</div>
