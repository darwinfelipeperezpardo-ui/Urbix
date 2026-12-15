import './bootstrap';

document.addEventListener('DOMContentLoaded', () => {
    if (window.lucide) {
        window.lucide.createIcons();
    }

    const flash = window.URBIX_FLASH || {};
    if (flash.success) {
        showToast('Urbix', flash.success, 'success');
    }
    if (flash.error) {
        showToast('Atención', flash.error, 'error');
    }
    if (Array.isArray(flash.errors) && flash.errors.length > 0) {
        showToast('Atención', flash.errors[0], 'error');
    }

    document.addEventListener('click', () => {
        document.getElementById('login-dropdown-menu')?.classList.add('hidden');
    });

    initPanelTabs();
    syncCitiesFromApi();
    initClientChat();
    initAdminChat();
    initImageUploadPreviews();
    initAdminSearchFilters();
});

function showToast(title, message, type = 'success') {
    const container = document.getElementById('toast-container');
    if (!container) {
        return;
    }

    const color = type === 'error'
        ? 'bg-red-700 border-red-300'
        : 'bg-ub-navy border-ub-turquoise';

    const toast = document.createElement('div');
    toast.className = `pointer-events-auto rounded-2xl border px-4 py-3 text-white shadow-2xl ${color}`;

    const titleEl = document.createElement('p');
    titleEl.className = 'text-xs font-bold';
    titleEl.textContent = title;

    const msgEl = document.createElement('p');
    msgEl.className = 'text-[11px] opacity-90 mt-0.5';
    msgEl.textContent = message;

    toast.appendChild(titleEl);
    toast.appendChild(msgEl);
    container.appendChild(toast);

    setTimeout(() => toast.remove(), 4500);
}

function openModalById(id) {
    const modal = document.getElementById(id);
    if (!modal) {
        return;
    }

    modal.classList.remove('hidden');
    modal.classList.add('flex');

    if (window.lucide) {
        window.lucide.createIcons();
    }
}

function closeModalById(id) {
    const modal = document.getElementById(id);
    if (!modal) {
        return;
    }

    modal.classList.add('hidden');
    modal.classList.remove('flex');
}

function toggleLoginDropdown(e) {
    if (e) {
        e.stopPropagation();
    }

    document.getElementById('login-dropdown-menu')?.classList.toggle('hidden');
}

function toggleMobileMenu() {
    document.getElementById('mobile-menu')?.classList.toggle('hidden');
}

function openAuthModal(modeOrRole = 'login', maybeMode = null) {
    document.getElementById('login-dropdown-menu')?.classList.add('hidden');
    const resolvedMode = maybeMode ?? (modeOrRole === 'register' ? 'register' : 'login');
    setAuthMode(resolvedMode);
    openModalById('auth-modal');
}

function setAuthMode(mode = 'login') {
    const isRegister = mode === 'register';

    const authForm = document.getElementById('auth-form');
    if (authForm) {
        authForm.action = isRegister
            ? authForm.dataset.registerAction
            : authForm.dataset.loginAction;
    }

    const accountTypeInput = document.getElementById('auth-input-account-type');
    const modeInput = document.getElementById('auth-input-mode');

    if (accountTypeInput) {
        accountTypeInput.value = 'Cliente';
    }
    if (modeInput) {
        modeInput.value = isRegister ? 'register' : 'login';
    }

    const heading = document.getElementById('auth-modal-heading');
    if (heading) {
        heading.textContent = isRegister ? 'Crear Cuenta de Cliente' : 'Iniciar Sesión';
    }

    const subtitle = document.getElementById('auth-modal-subtitle');
    if (subtitle) {
        subtitle.textContent = isRegister
            ? 'Regístrate para agendar visitas, chatear con un asesor y seguir tus procesos.'
            : 'Ingresa con tu correo y contraseña; el sistema identifica tu perfil automáticamente.';
    }

    const subLogin = document.getElementById('subtab-mode-login');
    const subRegister = document.getElementById('subtab-mode-register');
    if (subLogin && subRegister) {
        subLogin.className = isRegister
            ? 'font-medium text-ub-navy-light pb-1 transition-all'
            : 'font-semibold text-ub-navy border-b-2 border-ub-turquoise pb-1 transition-all';
        subRegister.className = isRegister
            ? 'font-semibold text-ub-navy border-b-2 border-ub-turquoise pb-1 transition-all'
            : 'font-medium text-ub-navy-light pb-1 transition-all';
    }

    const registerFields = document.getElementById('auth-register-fields');
    registerFields?.classList.toggle('hidden', !isRegister);
    registerFields?.querySelectorAll('input, select').forEach((field) => {
        if (field.dataset.requiredRegister === 'true') {
            field.required = isRegister;
        }
    });

    const submitText = document.getElementById('auth-submit-text');
    if (submitText) {
        submitText.textContent = isRegister ? 'Crear Cuenta' : 'Ingresar a Urbix';
    }
}

function filterPropertiesDOM(trackSearch = false) {
    const city = document.getElementById('search-location')?.value || 'all';
    const type = document.getElementById('search-type')?.value || 'all';
    const budget = document.getElementById('search-budget')?.value || 'all';
    const keyword = (document.getElementById('catalog-keyword-input')?.value || '').trim().toLowerCase();

    let visibleCount = 0;
    document.querySelectorAll('#properties-grid .property-card-item').forEach((card) => {
        const matchCity = city === 'all' || card.dataset.city === city;
        const matchType = type === 'all' || card.dataset.type === type;
        const matchBudget = budget === 'all' || Number(card.dataset.price) <= Number(budget);
        const matchKey = !keyword || (card.dataset.search || '').includes(keyword);

        const show = matchCity && matchType && matchBudget && matchKey;
        card.classList.toggle('hidden', !show);
        if (show) {
            visibleCount++;
        }
    });

    const countLabel = document.getElementById('catalog-count-label');
    if (countLabel) {
        countLabel.textContent = `Mostrando ${visibleCount} inmuebles publicados en Urbix`;
    }

    if (trackSearch) {
        const searchForm = document.getElementById('hero-search-form');
        const trackUrl = searchForm?.dataset.trackSearchUrl;
        const csrf = document.querySelector('meta[name="csrf-token"]')?.content || '';
        if (trackUrl && (city !== 'all' || type !== 'all' || budget !== 'all')) {
            fetch(trackUrl, {
                method: 'POST',
                headers: {
                    Accept: 'application/json',
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrf,
                },
                body: JSON.stringify({
                    ciudad: city,
                    tipo_inmueble: type,
                    presupuesto_max: budget !== 'all' ? Number(budget) : null,
                }),
            }).catch(() => {});
        }
    }
}

function applyQuickFilter(type) {
    const sel = document.getElementById('search-type');
    if (sel) {
        sel.value = type;
    }
    filterPropertiesDOM();
}

function resetFilters() {
    if (document.getElementById('search-location')) {
        document.getElementById('search-location').value = 'all';
    }
    if (document.getElementById('search-type')) {
        document.getElementById('search-type').value = 'all';
    }
    if (document.getElementById('search-budget')) {
        document.getElementById('search-budget').value = 'all';
    }
    if (document.getElementById('catalog-keyword-input')) {
        document.getElementById('catalog-keyword-input').value = '';
    }
    filterPropertiesDOM();
}

function openDetailFromCard(btn) {
    const card = btn.closest('.property-card-item');
    if (!card) {
        return;
    }

    const mainImg = document.getElementById('detail-img');
    if (mainImg) {
        mainImg.src = card.dataset.foto;
    }

    const thumbsContainer = document.getElementById('detail-gallery-thumbs');
    if (thumbsContainer) {
        thumbsContainer.innerHTML = '';
        let fotos = [];
        try {
            fotos = JSON.parse(card.dataset.fotos || '[]');
        } catch {
            fotos = [];
        }

        if (fotos.length > 1) {
            thumbsContainer.classList.remove('hidden');
            fotos.forEach((url) => {
                const thumbBtn = document.createElement('button');
                thumbBtn.type = 'button';
                thumbBtn.className = 'w-16 h-12 rounded-lg overflow-hidden border-2 border-ub-sky-border hover:border-ub-primary shrink-0';
                thumbBtn.onclick = () => {
                    if (mainImg) {
                        mainImg.src = url;
                    }
                };
                const img = document.createElement('img');
                img.src = url;
                img.alt = card.dataset.titulo;
                img.className = 'w-full h-full object-cover';
                thumbBtn.appendChild(img);
                thumbsContainer.appendChild(thumbBtn);
            });
        } else {
            thumbsContainer.classList.add('hidden');
        }
    }

    document.getElementById('detail-estado').textContent = card.dataset.estado;
    document.getElementById('detail-tipo').textContent = card.dataset.type;
    document.getElementById('detail-ubicacion').textContent = `${card.dataset.city} • ${card.dataset.direccion}`;
    document.getElementById('detail-titulo').textContent = card.dataset.titulo;
    document.getElementById('detail-precio').textContent = card.dataset.precioFmt;
    document.getElementById('detail-desc').textContent = card.dataset.desc;

    const specsEl = document.getElementById('detail-specs');
    if (specsEl) {
        const specs = [];
        if (card.dataset.area) specs.push(`${card.dataset.area} m²`);
        if (card.dataset.hab) specs.push(`${card.dataset.hab} hab.`);
        if (card.dataset.banos) specs.push(`${card.dataset.banos} baños`);
        if (card.dataset.garajes) specs.push(`${card.dataset.garajes} garajes`);
        specsEl.textContent = specs.join(' • ');
        specsEl.classList.toggle('hidden', specs.length === 0);
    }

    const propId = card.dataset.id;
    const idProceso = document.getElementById('detail-id-proceso');
    const idVisita = document.getElementById('detail-id-visita');

    if (idProceso) idProceso.value = propId;
    if (idVisita) idVisita.value = propId;

    const trackViewUrl = card.dataset.trackViewUrl;
    const csrf = document.querySelector('meta[name="csrf-token"]')?.content || '';
    if (trackViewUrl) {
        fetch(trackViewUrl, {
            method: 'POST',
            headers: {
                Accept: 'application/json',
                'X-CSRF-TOKEN': csrf,
            },
        }).catch(() => {});
    }

    openModalById('property-detail-modal');
}

function openEditFromRow(btn) {
    const row = btn.closest('.admin-prop-row');
    if (!row) {
        return;
    }

    const editForm = document.getElementById('edit-property-form');
    if (editForm && row.dataset.updateUrl) {
        editForm.action = row.dataset.updateUrl;
    }

    document.getElementById('edit-prop-id').value = row.dataset.id;
    document.getElementById('edit-prop-titulo').value = row.dataset.titulo;
    document.getElementById('edit-prop-tipo').value = row.dataset.type;

    const citySelect = document.getElementById('edit-prop-ciudad');
    if (citySelect && row.dataset.city) {
        const hasOption = Array.from(citySelect.options).some((opt) => opt.value === row.dataset.city);
        if (!hasOption) {
            const option = document.createElement('option');
            option.value = row.dataset.city;
            option.textContent = row.dataset.city;
            citySelect.appendChild(option);
        }
        citySelect.value = row.dataset.city;
    }

    document.getElementById('edit-prop-direccion').value = row.dataset.direccion;
    document.getElementById('edit-prop-precio').value = row.dataset.price;
    document.getElementById('edit-prop-estado').value = row.dataset.estado;
    document.getElementById('edit-prop-descripcion').value = row.dataset.desc;

    const editDestacado = document.getElementById('edit-prop-destacado');
    if (editDestacado) {
        editDestacado.checked = row.dataset.destacado === '1';
    }

    const editPreview = document.getElementById('edit-prop-preview');
    if (editPreview) {
        editPreview.src = row.dataset.foto || '';
    }
    const editFotoFile = document.getElementById('edit-prop-foto-archivo');
    if (editFotoFile) {
        editFotoFile.value = '';
    }
    const editCoverName = document.getElementById('edit-cover-filename');
    if (editCoverName) {
        editCoverName.textContent = 'Haz clic para abrir el explorador de archivos';
    }
    const editGalleryFiles = document.getElementById('edit-prop-galeria-archivos');
    if (editGalleryFiles) {
        editGalleryFiles.value = '';
    }
    const editGalleryCount = document.getElementById('edit-gallery-count');
    if (editGalleryCount) {
        editGalleryCount.textContent = 'Haz clic para seleccionar una o varias imágenes';
    }

    if (document.getElementById('edit-prop-area')) {
        document.getElementById('edit-prop-area').value = row.dataset.area || '';
    }
    if (document.getElementById('edit-prop-hab')) {
        document.getElementById('edit-prop-hab').value = row.dataset.hab || '';
    }
    if (document.getElementById('edit-prop-banos')) {
        document.getElementById('edit-prop-banos').value = row.dataset.banos || '';
    }
    if (document.getElementById('edit-prop-garajes')) {
        document.getElementById('edit-prop-garajes').value = row.dataset.garajes || '';
    }

    openModalById('edit-property-modal');
}

function initImageUploadPreviews() {
    const bindCoverPreview = (inputId, nameId, previewId) => {
        const input = document.getElementById(inputId);
        const nameEl = document.getElementById(nameId);
        const previewEl = document.getElementById(previewId);
        if (!input) {
            return;
        }

        input.addEventListener('change', () => {
            const file = input.files?.[0];
            if (!file) {
                return;
            }
            if (nameEl) {
                nameEl.textContent = `Archivo seleccionado: ${file.name}`;
            }
            if (previewEl) {
                const reader = new FileReader();
                reader.onload = (ev) => {
                    previewEl.src = String(ev.target?.result || '');
                    previewEl.classList.remove('hidden');
                };
                reader.readAsDataURL(file);
            }
        });
    };

    const bindGalleryCount = (inputId, countId) => {
        const input = document.getElementById(inputId);
        const countEl = document.getElementById(countId);
        if (!input || !countEl) {
            return;
        }

        input.addEventListener('change', () => {
            const files = Array.from(input.files || []);
            if (files.length === 0) {
                return;
            }
            countEl.textContent = `${files.length} imagen(es) seleccionada(s): ${files.map((f) => f.name).join(', ')}`;
        });
    };

    bindCoverPreview('create-foto-archivo', 'create-cover-filename', 'create-cover-preview');
    bindGalleryCount('create-galeria-archivos', 'create-gallery-count');
    bindCoverPreview('edit-prop-foto-archivo', 'edit-cover-filename', 'edit-prop-preview');
    bindGalleryCount('edit-prop-galeria-archivos', 'edit-gallery-count');
}

function openWhatsAppQuick(customText) {
    const phone = window.URBIX_WHATSAPP || '573175329929';
    const msg = customText || 'Hola Urbix, quisiera recibir asesoría sobre las propiedades disponibles.';
    window.open(`https://wa.me/${phone}?text=${encodeURIComponent(msg)}`, '_blank', 'noopener,noreferrer');
}

function initPanelTabs() {
    const buttons = document.querySelectorAll('[data-panel-tab]');
    if (buttons.length === 0) {
        return;
    }

    const activateTab = (tabName) => {
        buttons.forEach((btn) => {
            const active = btn.dataset.panelTab === tabName;
            btn.className = active
                ? 'px-4 py-2 rounded-xl text-xs font-semibold bg-ub-primary text-white shadow-sm transition-all'
                : 'px-4 py-2 rounded-xl text-xs font-semibold bg-ub-white text-ub-navy border border-ub-sky-border hover:border-ub-primary transition-all';
        });

        document.querySelectorAll('[data-panel-section]').forEach((section) => {
            section.classList.toggle('hidden', section.dataset.panelSection !== tabName);
        });
    };

    const urlTab = new URLSearchParams(window.location.search).get('tab');
    const initialTab = urlTab && document.querySelector(`[data-panel-tab="${urlTab}"]`)
        ? urlTab
        : buttons[0].dataset.panelTab;

    activateTab(initialTab);

    buttons.forEach((btn) => {
        btn.addEventListener('click', () => {
            activateTab(btn.dataset.panelTab);
            const url = new URL(window.location.href);
            url.searchParams.set('tab', btn.dataset.panelTab);
            window.history.replaceState({}, '', url);
        });
    });
}

async function syncCitiesFromApi() {
    const selects = document.querySelectorAll('[data-city-select]');
    if (selects.length === 0) {
        return;
    }

    try {
        const citiesUrl = document.body.dataset.citiesUrl || '/api/ciudades';
        const response = await fetch(citiesUrl, {
            headers: { Accept: 'application/json' },
        });
        if (!response.ok) {
            return;
        }
        const payload = await response.json();
        const cities = Array.isArray(payload.ciudades) ? payload.ciudades : [];
        if (cities.length === 0) {
            return;
        }

        selects.forEach((select) => {
            const currentValue = select.value;
            const mode = select.dataset.citySelect;
            select.innerHTML = '';

            const placeholder = document.createElement('option');
            if (mode === 'filter') {
                placeholder.value = 'all';
                placeholder.textContent = 'Todas las ciudades';
            } else {
                placeholder.value = '';
                placeholder.textContent = 'Selecciona una ciudad *';
            }
            select.appendChild(placeholder);

            cities.forEach((city) => {
                const option = document.createElement('option');
                option.value = city;
                option.textContent = city;
                select.appendChild(option);
            });

            if (currentValue) {
                select.value = currentValue;
            }
        });
    } catch {
        // Mantiene las opciones precargadas del servidor si no hay conectividad API.
    }
}

window.showToast = showToast;
window.openModalById = openModalById;
window.closeModalById = closeModalById;
window.toggleLoginDropdown = toggleLoginDropdown;
window.toggleMobileMenu = toggleMobileMenu;
window.openAuthModal = openAuthModal;
window.setAuthMode = setAuthMode;
window.filterPropertiesDOM = filterPropertiesDOM;
window.applyQuickFilter = applyQuickFilter;
window.resetFilters = resetFilters;
window.openDetailFromCard = openDetailFromCard;
window.openEditFromRow = openEditFromRow;
window.openWhatsAppQuick = openWhatsAppQuick;
window.openClientHistoryModal = openClientHistoryModal;

function initAdminSearchFilters() {
    document.querySelectorAll('[data-filter-target]').forEach((input) => {
        const selector = input.dataset.filterTarget;
        if (!selector) {
            return;
        }
        input.addEventListener('input', () => {
            const term = input.value.trim().toLowerCase();
            document.querySelectorAll(selector).forEach((row) => {
                const match = !term || (row.dataset.search || '').includes(term);
                row.classList.toggle('hidden', !match);
            });
        });
    });
}

async function openClientHistoryModal(url) {
    const titleEl = document.getElementById('client-history-title');
    const subEl = document.getElementById('client-history-subtitle');
    const bodyEl = document.getElementById('client-history-body');
    if (!bodyEl) {
        return;
    }

    bodyEl.innerHTML = '';
    const loading = document.createElement('p');
    loading.className = 'text-ub-navy-light';
    loading.textContent = 'Cargando historial comercial...';
    bodyEl.appendChild(loading);
    openModalById('client-history-modal');

    try {
        const res = await fetch(url, { headers: { Accept: 'application/json' } });
        if (!res.ok) {
            throw new Error('Error al consultar historial');
        }
        const data = await res.json();
        if (titleEl) {
            titleEl.textContent = `Historial Comercial: ${data.cliente?.nombre || ''}`;
        }
        if (subEl) {
            subEl.textContent = `${data.cliente?.correo || ''} • ${data.cliente?.documento || ''} • Tel: ${data.cliente?.telefono || ''}`;
        }

        bodyEl.innerHTML = '';

        const buildSection = (heading, items, emptyText, renderRow) => {
            const box = document.createElement('div');
            box.className = 'p-4 rounded-2xl bg-ub-surface border border-ub-sky-border flex flex-col gap-2';
            const h = document.createElement('h4');
            h.className = 'font-bold text-sm text-ub-navy';
            h.textContent = heading;
            box.appendChild(h);

            if (!Array.isArray(items) || items.length === 0) {
                const p = document.createElement('p');
                p.className = 'text-ub-navy-light';
                p.textContent = emptyText;
                box.appendChild(p);
            } else {
                items.forEach((item) => {
                    const row = document.createElement('div');
                    row.className = 'p-2.5 rounded-xl bg-white border border-ub-sky-border text-ub-navy';
                    row.textContent = renderRow(item);
                    box.appendChild(row);
                });
            }
            bodyEl.appendChild(box);
        };

        buildSection(
            'Procesos / Negociaciones',
            data.expedientes,
            'Sin procesos iniciados.',
            (e) => `#${e.id_proceso} • ${e.inmueble} (${e.tipo_proceso}) — ${e.estado}${e.observacion_admin ? ' | Nota: ' + e.observacion_admin : ''}`
        );

        buildSection(
            'Visitas Agendadas',
            data.visitas,
            'Sin visitas registradas.',
            (v) => `${v.inmueble} • ${v.fecha || ''} — ${v.estado}`
        );

        buildSection(
            'Solicitudes de Contacto',
            data.solicitudes,
            'Sin solicitudes registradas.',
            (s) => `${s.tipo} (${s.estado}): ${s.mensaje}`
        );

        buildSection(
            'Interacciones y Preferencias Recientes',
            data.preferencias,
            'Sin interacciones registradas.',
            (p) => `${p.evento}: ${p.inmueble || p.tipo_inmueble || 'Búsqueda'} (${p.ciudad || 'Todas'})`
        );
    } catch {
        bodyEl.innerHTML = '';
        const err = document.createElement('p');
        err.className = 'text-red-600';
        err.textContent = 'No se pudo cargar el historial del cliente.';
        bodyEl.appendChild(err);
    }
}

function renderChatMessagesList(container, messages, viewerRole) {
    if (!container) {
        return;
    }

    container.innerHTML = '';
    if (!Array.isArray(messages) || messages.length === 0) {
        const empty = document.createElement('p');
        empty.className = 'text-xs text-ub-navy-light text-center my-auto';
        empty.textContent = 'No hay mensajes todavía. Inicia la conversación abajo.';
        container.appendChild(empty);
        return;
    }

    messages.forEach((msg) => {
        const isOwn = msg.remitente_rol === viewerRole;
        const wrapper = document.createElement('div');
        wrapper.className = `flex flex-col ${isOwn ? 'items-end' : 'items-start'}`;

        const bubble = document.createElement('div');
        const ownColor = viewerRole === 'Administrador' ? 'bg-ub-navy text-white' : 'bg-ub-primary text-white';
        bubble.className = `max-w-lg rounded-2xl px-4 py-2.5 text-xs shadow-sm ${isOwn ? ownColor : 'bg-white border border-ub-sky-border text-ub-navy'}`;

        const meta = document.createElement('p');
        meta.className = 'text-[10px] font-bold opacity-80 mb-1';
        const senderLabel = isOwn
            ? (viewerRole === 'Administrador' ? 'Administrador Urbix' : 'Tú')
            : (msg.remitente_rol === 'Administrador' ? `Asesor Urbix (${msg.remitente_nombre})` : msg.remitente_nombre);
        meta.textContent = `${senderLabel} • ${msg.created_at || ''}`;

        const body = document.createElement('p');
        body.className = 'whitespace-pre-line';
        body.textContent = msg.mensaje || '';

        bubble.appendChild(meta);
        bubble.appendChild(body);

        if (msg.inmueble) {
            const card = document.createElement('div');
            card.className = 'mt-2 p-2.5 rounded-xl bg-ub-surface border border-ub-sky-border text-ub-navy flex items-center gap-3';

            const img = document.createElement('img');
            img.src = msg.inmueble.foto || '';
            img.alt = msg.inmueble.titulo || 'Inmueble';
            img.className = 'w-14 h-12 rounded-lg object-cover shrink-0';

            const info = document.createElement('div');
            const title = document.createElement('p');
            title.className = 'font-bold text-xs';
            title.textContent = msg.inmueble.titulo || '';

            const sub = document.createElement('p');
            sub.className = 'text-[11px] text-ub-navy-light';
            sub.textContent = `${msg.inmueble.ciudad || ''} • ${msg.inmueble.precio_fmt || ''}`;

            info.appendChild(title);
            info.appendChild(sub);
            card.appendChild(img);
            card.appendChild(info);
            bubble.appendChild(card);
        }

        wrapper.appendChild(bubble);
        container.appendChild(wrapper);
    });

    container.scrollTop = container.scrollHeight;
}

function initClientChat() {
    const form = document.getElementById('client-chat-form');
    const container = document.getElementById('client-chat-messages');
    const input = document.getElementById('client-chat-input');
    if (!form || !container) {
        return;
    }

    const csrf = document.querySelector('meta[name="csrf-token"]')?.content || '';
    const fetchUrl = container.dataset.fetchUrl;

    const refreshMessages = async () => {
        if (!fetchUrl) {
            return;
        }
        try {
            const res = await fetch(fetchUrl, { headers: { Accept: 'application/json' } });
            if (!res.ok) {
                return;
            }
            const data = await res.json();
            renderChatMessagesList(container, data.messages, 'Cliente');
            document.getElementById('client-chat-badge')?.remove();
            const kpi = document.getElementById('client-chat-kpi');
            if (kpi) {
                kpi.textContent = '0';
            }
        } catch {
            // Ignora fallos temporales de red
        }
    };

    form.addEventListener('submit', async (e) => {
        e.preventDefault();
        const text = (input?.value || '').trim();
        if (!text) {
            return;
        }

        try {
            const res = await fetch(form.action, {
                method: 'POST',
                headers: {
                    Accept: 'application/json',
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrf,
                },
                body: JSON.stringify({ mensaje: text }),
            });

            if (res.ok) {
                if (input) {
                    input.value = '';
                }
                await refreshMessages();
            } else {
                form.submit();
            }
        } catch {
            form.submit();
        }
    });

    document.querySelector('[data-panel-tab="chat"]')?.addEventListener('click', refreshMessages);
    setInterval(() => {
        const section = document.querySelector('[data-panel-section="chat"]');
        if (section && !section.classList.contains('hidden')) {
            refreshMessages();
        }
    }, 6000);
}

function initAdminChat() {
    const form = document.getElementById('admin-chat-form');
    const container = document.getElementById('admin-chat-messages');
    if (!form || !container) {
        return;
    }

    const csrf = document.querySelector('meta[name="csrf-token"]')?.content || '';
    const input = document.getElementById('admin-chat-input');
    const propSelect = document.getElementById('admin-chat-property');
    const searchInput = document.getElementById('admin-chat-search');
    const threadButtons = document.querySelectorAll('.admin-chat-thread-btn');

    let activeFetchUrl = container.dataset.fetchUrl;

    const refreshThread = async (url = activeFetchUrl) => {
        if (!url) {
            return;
        }
        try {
            const res = await fetch(url, { headers: { Accept: 'application/json' } });
            if (!res.ok) {
                return;
            }
            const data = await res.json();
            renderChatMessagesList(container, data.messages, 'Administrador');
            const waEl = document.getElementById('admin-chat-whatsapp');
            if (waEl && data.cliente?.whatsapp_url) {
                waEl.href = data.cliente.whatsapp_url;
            }
        } catch {
            // Ignora fallos temporales de red
        }
    };

    searchInput?.addEventListener('input', () => {
        const term = searchInput.value.trim().toLowerCase();
        threadButtons.forEach((btn) => {
            const match = !term || (btn.dataset.search || '').includes(term);
            btn.classList.toggle('hidden', !match);
        });
    });

    threadButtons.forEach((btn) => {
        btn.addEventListener('click', () => {
            threadButtons.forEach((other) => {
                other.classList.remove('bg-ub-sky-soft', 'border-ub-primary');
                other.classList.add('bg-ub-surface', 'border-ub-sky-border');
            });
            btn.classList.remove('bg-ub-surface', 'border-ub-sky-border');
            btn.classList.add('bg-ub-sky-soft', 'border-ub-primary');

            activeFetchUrl = btn.dataset.fetchUrl;
            container.dataset.fetchUrl = activeFetchUrl;
            form.action = btn.dataset.postUrl;

            const nameEl = document.getElementById('admin-chat-client-name');
            const metaEl = document.getElementById('admin-chat-client-meta');
            const waEl = document.getElementById('admin-chat-whatsapp');
            if (nameEl) {
                nameEl.textContent = btn.dataset.clientName || '';
            }
            if (metaEl) {
                metaEl.textContent = btn.dataset.clientMeta || '';
            }
            if (waEl && btn.dataset.clientWhatsapp) {
                waEl.href = btn.dataset.clientWhatsapp;
            }
            btn.querySelector('.thread-unread')?.remove();

            refreshThread(activeFetchUrl);
        });
    });

    document.querySelectorAll('.admin-quick-reply').forEach((btn) => {
        btn.addEventListener('click', () => {
            if (input) {
                input.value = btn.dataset.text || '';
                input.focus();
            }
        });
    });

    form.addEventListener('submit', async (e) => {
        e.preventDefault();
        const text = (input?.value || '').trim();
        const propId = propSelect?.value ? Number(propSelect.value) : null;
        if (!text && !propId) {
            return;
        }

        try {
            const res = await fetch(form.action, {
                method: 'POST',
                headers: {
                    Accept: 'application/json',
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrf,
                },
                body: JSON.stringify({
                    mensaje: text || null,
                    id_inmueble: propId,
                }),
            });

            if (res.ok) {
                if (input) {
                    input.value = '';
                }
                if (propSelect) {
                    propSelect.value = '';
                }
                await refreshThread(activeFetchUrl);
            } else {
                form.submit();
            }
        } catch {
            form.submit();
        }
    });

    setInterval(() => {
        const section = document.querySelector('[data-panel-section="chat"]');
        if (section && !section.classList.contains('hidden')) {
            refreshThread(activeFetchUrl);
        }
    }, 6000);
}
