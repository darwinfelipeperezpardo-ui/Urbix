<!-- MODAL AUTENTICACIÓN & REGISTRO -->
<div id="auth-modal" class="fixed inset-0 z-50 hidden items-center justify-center p-4 bg-ub-navy/80 backdrop-blur-sm">
    <div class="bg-ub-white rounded-3xl max-w-lg w-full max-h-[92vh] overflow-y-auto shadow-2xl border border-ub-sky-border relative">
        <button type="button" onclick="closeModalById('auth-modal')" class="absolute top-4 right-4 w-9 h-9 rounded-full bg-ub-sky-soft text-ub-navy flex items-center justify-center">✕</button>
        <div class="bg-ub-surface p-6 border-b border-ub-sky-border">
            <span class="text-[10px] font-semibold uppercase tracking-widest text-ub-primary">Urbix Acceso Seguro</span>
            <h3 id="auth-modal-heading" class="font-serif text-2xl text-ub-navy mt-0.5">Portal Clientes</h3>
            <div class="grid grid-cols-2 gap-1.5 bg-ub-sky-soft/75 p-1 rounded-xl border border-ub-sky-border mt-4">
                <button type="button" id="tab-role-client" onclick="setAuthMode('Cliente', document.getElementById('auth-input-mode').value)" class="py-2 px-2.5 rounded-lg text-xs font-semibold bg-ub-primary text-white transition-all">Cliente</button>
                <button type="button" id="tab-role-admin" onclick="setAuthMode('Administrador', document.getElementById('auth-input-mode').value)" class="py-2 px-2.5 rounded-lg text-xs font-semibold text-ub-navy transition-all">Administrador</button>
            </div>
            <div id="client-subtabs" class="flex items-center gap-5 mt-4 pt-3 border-t border-ub-sky-border text-xs">
                <button type="button" id="subtab-mode-login" onclick="setAuthMode(document.getElementById('auth-input-role').value, 'login')" class="font-semibold text-ub-navy border-b-2 border-ub-turquoise pb-1 transition-all">Iniciar Sesión</button>
                <button type="button" id="subtab-mode-register" onclick="setAuthMode(document.getElementById('auth-input-role').value, 'register')" class="font-medium text-ub-navy-light pb-1 transition-all">Crear Cuenta</button>
            </div>
        </div>

        <form id="auth-form" action="{{ route('auth.login') }}" data-login-action="{{ route('auth.login') }}" data-register-action="{{ route('auth.register') }}" method="POST" class="p-6 flex flex-col gap-4">
            @csrf
            <input type="hidden" name="role" id="auth-input-role" value="Cliente">
            <input type="hidden" name="account_type" id="auth-input-account-type" value="Cliente">
            <input type="hidden" name="mode" id="auth-input-mode" value="login">

            <div id="auth-register-fields" class="hidden flex flex-col gap-3">
                <div class="grid grid-cols-2 gap-3">
                    <input type="text" name="nombres" id="auth-reg-nombres" data-required-register="true" placeholder="Nombres *" class="w-full px-3.5 py-2.5 rounded-xl bg-ub-surface border border-ub-sky-border text-sm">
                    <input type="text" name="apellidos" id="auth-reg-apellidos" data-required-register="true" placeholder="Apellidos *" class="w-full px-3.5 py-2.5 rounded-xl bg-ub-surface border border-ub-sky-border text-sm">
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <select name="tipo_doc" id="auth-tipo-doc" class="w-full px-3.5 py-2.5 rounded-xl bg-ub-surface border border-ub-sky-border text-sm">
                        <option value="CC">CC</option>
                        <option value="CE">CE</option>
                        <option value="PAS">Pasaporte</option>
                        <option value="NIT">NIT</option>
                    </select>
                    <input type="text" name="n_doc" data-required-register="true" placeholder="N° Documento *" class="w-full px-3.5 py-2.5 rounded-xl bg-ub-surface border border-ub-sky-border text-sm">
                </div>
                <input type="tel" name="telefono" data-required-register="true" placeholder="Teléfono de contacto *" class="w-full px-3.5 py-2.5 rounded-xl bg-ub-surface border border-ub-sky-border text-sm">
            </div>

            <input type="email" name="email" id="auth-email" required placeholder="Correo electrónico *" class="w-full px-4 py-2.5 rounded-xl bg-ub-surface border border-ub-sky-border text-sm">
            <input type="password" name="password" id="auth-password" required minlength="6" placeholder="Contraseña *" class="w-full px-4 py-2.5 rounded-xl bg-ub-surface border border-ub-sky-border text-sm">

            <button type="submit" class="w-full bg-ub-primary hover:bg-ub-primary-dark text-white font-semibold text-sm py-3.5 rounded-xl shadow-md">
                <span id="auth-submit-text">Ingresar al Portal</span>
            </button>
        </form>
    </div>
</div>
