<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
    <div class="bg-ub-white p-6 rounded-3xl border border-ub-sky-border shadow-sm">
        <h3 class="font-serif text-xl text-ub-navy mb-4">Datos de la Cuenta</h3>
        <form action="{{ route('perfil.update') }}" method="POST" class="flex flex-col gap-3 text-xs">
            @csrf
            @method('PATCH')
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block font-semibold text-ub-navy mb-1">Nombres *</label>
                    <input type="text" name="nombre" value="{{ old('nombre', $user->nombre) }}" required class="w-full px-3.5 py-2.5 rounded-xl bg-ub-surface border border-ub-sky-border">
                </div>
                <div>
                    <label class="block font-semibold text-ub-navy mb-1">Apellidos *</label>
                    <input type="text" name="apellido" value="{{ old('apellido', $user->apellido) }}" required class="w-full px-3.5 py-2.5 rounded-xl bg-ub-surface border border-ub-sky-border">
                </div>
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block font-semibold text-ub-navy mb-1">Tipo Documento *</label>
                    <select name="tipo_documento" class="w-full px-3.5 py-2.5 rounded-xl bg-ub-surface border border-ub-sky-border">
                        @foreach (['CC', 'CE', 'PAS', 'NIT'] as $docType)
                            <option value="{{ $docType }}" @selected(old('tipo_documento', $user->tipo_documento) === $docType)>{{ $docType }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block font-semibold text-ub-navy mb-1">N° Documento / NIT *</label>
                    <input type="text" name="n_documento" value="{{ old('n_documento', $user->n_documento) }}" required class="w-full px-3.5 py-2.5 rounded-xl bg-ub-surface border border-ub-sky-border">
                </div>
            </div>
            <div>
                <label class="block font-semibold text-ub-navy mb-1">Teléfono *</label>
                <input type="tel" name="telefono" value="{{ old('telefono', $user->telefono) }}" required class="w-full px-3.5 py-2.5 rounded-xl bg-ub-surface border border-ub-sky-border">
            </div>
            <div>
                <label class="block font-semibold text-ub-navy mb-1">Correo electrónico</label>
                <input type="email" value="{{ $user->correo }}" disabled class="w-full px-3.5 py-2.5 rounded-xl bg-ub-surface/60 border border-ub-sky-border text-ub-navy-light">
            </div>
            <button type="submit" class="mt-2 py-3 rounded-xl bg-ub-primary text-white font-semibold">Guardar Perfil</button>
        </form>
    </div>

    <div class="bg-ub-white p-6 rounded-3xl border border-ub-sky-border shadow-sm">
        <h3 class="font-serif text-xl text-ub-navy mb-4">Cambiar Contraseña</h3>
        <form action="{{ route('perfil.password') }}" method="POST" class="flex flex-col gap-3 text-xs">
            @csrf
            @method('PATCH')
            <div>
                <label class="block font-semibold text-ub-navy mb-1">Contraseña actual *</label>
                <input type="password" name="current_password" required class="w-full px-3.5 py-2.5 rounded-xl bg-ub-surface border border-ub-sky-border">
            </div>
            <div>
                <label class="block font-semibold text-ub-navy mb-1">Nueva contraseña *</label>
                <input type="password" name="password" required minlength="6" class="w-full px-3.5 py-2.5 rounded-xl bg-ub-surface border border-ub-sky-border">
            </div>
            <div>
                <label class="block font-semibold text-ub-navy mb-1">Confirmar nueva contraseña *</label>
                <input type="password" name="password_confirmation" required minlength="6" class="w-full px-3.5 py-2.5 rounded-xl bg-ub-surface border border-ub-sky-border">
            </div>
            <button type="submit" class="mt-2 py-3 rounded-xl bg-ub-navy text-white font-semibold">Actualizar Contraseña</button>
        </form>
    </div>
</div>
