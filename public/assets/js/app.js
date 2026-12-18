/*
 * JavaScript común. La política de seguridad (CSP) no permite scripts en línea,
 * por eso todo comportamiento vive en archivos como este.
 */
(() => {
    'use strict';

    const meta = (name) => document.querySelector(`meta[name="${name}"]`)?.content || '';
    const base = meta('base-url').replace(/\/$/, '');

    const App = {
        csrf: meta('csrf-token'),

        /** Llamada a la API interna con el token CSRF en la cabecera. */
        async api(path, { method = 'GET', body } = {}) {
            const headers = { Accept: 'application/json', 'X-CSRF-Token': App.csrf };
            if (body !== undefined) headers['Content-Type'] = 'application/json';
            const res = await fetch(base + path, {
                method, headers, credentials: 'same-origin',
                body: body !== undefined ? JSON.stringify(body) : undefined,
            });
            const data = await res.json().catch(() => ({}));
            if (!res.ok) {
                const err = new Error(data.error || res.statusText);
                err.status = res.status;
                err.data = data;
                throw err;
            }
            return data;
        },

        /** Aviso flotante. El texto se inserta como texto, nunca como HTML. */
        toast(message, type = 'warning') {
            const box = document.getElementById('toasts');
            if (!box || !window.bootstrap) return;
            const el = document.createElement('div');
            el.className = `toast align-items-center text-bg-${type} border-0`;
            el.setAttribute('role', 'status');
            const wrap = document.createElement('div');
            wrap.className = 'd-flex';
            const body = document.createElement('div');
            body.className = 'toast-body';
            body.textContent = message;
            const close = document.createElement('button');
            close.type = 'button';
            close.className = 'btn-close btn-close-white me-2 m-auto';
            close.setAttribute('data-bs-dismiss', 'toast');
            wrap.append(body, close);
            el.append(wrap);
            box.append(el);
            el.addEventListener('hidden.bs.toast', () => el.remove());
            new bootstrap.Toast(el, { delay: 8000 }).show();
        },
    };
    window.App = App;

    // Formularios con data-confirm piden confirmación antes de enviarse.
    document.addEventListener('submit', (e) => {
        const form = e.target;
        if (form instanceof HTMLFormElement && form.dataset.confirm && !window.confirm(form.dataset.confirm)) {
            e.preventDefault();
        }
    });

    // Botones para copiar al portapapeles.
    document.querySelectorAll('[data-copy]').forEach((btn) => {
        btn.addEventListener('click', () => {
            navigator.clipboard?.writeText(btn.dataset.copy).then(() => App.toast(btn.dataset.copied || 'OK', 'success'));
        });
    });

    // Códigos QR (activación de la verificación en dos pasos). Librería local: assets/vendor/qrcode.
    document.querySelectorAll('[data-qr]').forEach((box) => {
        if (typeof window.qrcode !== 'function' || !box.dataset.qr) return;
        const qr = window.qrcode(0, 'M');
        qr.addData(box.dataset.qr);
        qr.make();
        const img = document.createElement('img');
        img.src = qr.createDataURL(5, 2);
        img.alt = box.getAttribute('aria-label') || '';
        box.append(img);
    });

    // Reloj que avanza segundo a segundo a partir de la hora del servidor (HH:MM:SS).
    document.querySelectorAll('[data-clock]').forEach((el) => {
        const [h, m, s] = el.dataset.clock.split(':').map(Number);
        const start = Date.now();
        const base = (h * 3600 + m * 60 + s) * 1000;
        const pad = (n) => String(n).padStart(2, '0');
        setInterval(() => {
            const t = Math.floor((base + Date.now() - start) / 1000) % 86400;
            el.textContent = `${pad(Math.floor(t / 3600))}:${pad(Math.floor(t / 60) % 60)}:${pad(t % 60)}`;
        }, 1000);
    });

    // Selectores que envían su formulario al cambiar (filtros).
    document.querySelectorAll('select[data-autosubmit]').forEach((sel) => {
        sel.addEventListener('change', () => sel.form?.submit());
    });

    // Vista previa de la numeración en la creación múltiple de ambientes.
    document.querySelectorAll('form[data-lot-preview]').forEach((form) => {
        const out = form.querySelector('[data-lot-output]');
        const val = (k) => parseInt(form.querySelector(`[data-lot="${k}"]`)?.value, 10);
        const pad = (n) => String(n).padStart(2, '0');
        const render = () => {
            const [from, to, per, start] = [val('desde'), val('hasta'), val('por'), val('inicio')];
            if ([from, to, per, start].some(Number.isNaN) || to < from || per < 1) { out.textContent = '—'; return; }
            const lines = [];
            for (let f = from; f <= to && lines.length < 6; f++) {
                lines.push(`${f}: ${f}${pad(start)} … ${f}${pad(start + per - 1)}`);
            }
            const total = (to - from + 1) * per;
            out.textContent = lines.join('   ·   ') + (to - from + 1 > 6 ? '   …' : '') + `   =  ${total}`;
        };
        form.addEventListener('input', render);
        render();
    });

    // Botón de imprimir en la ficha (sin JavaScript en línea).
    document.querySelectorAll('[data-print]').forEach((b) => b.addEventListener('click', () => window.print()));

    // Captura de fotos de identificación con la cámara del equipo o del teléfono.
    // getUserMedia solo funciona en https o en localhost; si no está disponible,
    // el selector de archivo con capture abre la cámara en teléfonos.
    document.querySelectorAll('form[data-camera]').forEach((form) => {
        const $ = (sel) => form.querySelector(sel);
        const area = $('[data-camera-area]'), video = $('[data-camera-video]'), canvas = $('[data-camera-canvas]');
        const preview = $('[data-camera-preview]'), input = $('[data-camera-input]'), origin = $('[data-camera-origin]');
        const startBtn = $('[data-camera-start]'), shotBtn = $('[data-camera-shot]'), submit = $('[data-camera-submit]');
        const typeSel = $('[data-camera-type]'), errorBox = $('[data-camera-error]');
        let stream = null;

        const stop = () => { stream?.getTracks().forEach((t) => t.stop()); stream = null; area.classList.add('d-none'); shotBtn.classList.add('d-none'); };
        const showError = (msg) => { errorBox.textContent = msg; errorBox.classList.remove('d-none'); };
        const showPreview = (file) => {
            preview.src = URL.createObjectURL(file);
            preview.classList.remove('d-none');
            submit.disabled = false;
        };

        if (!navigator.mediaDevices?.getUserMedia || !window.isSecureContext) {
            startBtn.classList.add('d-none');
        }

        startBtn.addEventListener('click', async () => {
            errorBox.classList.add('d-none');
            if (!navigator.mediaDevices?.getUserMedia) { showError(form.dataset.msgUnavailable); return; }
            try {
                const facing = typeSel.value === 'foto_rostro' ? 'user' : 'environment';
                stream = await navigator.mediaDevices.getUserMedia({ video: { facingMode: facing, width: { ideal: 1600 } }, audio: false });
                video.srcObject = stream;
                await video.play();
                area.classList.remove('d-none');
                preview.classList.add('d-none');
                shotBtn.classList.remove('d-none');
            } catch (err) {
                showError(form.dataset.msgDenied);
            }
        });

        shotBtn.addEventListener('click', () => {
            if (!stream) return;
            canvas.width = video.videoWidth;
            canvas.height = video.videoHeight;
            canvas.getContext('2d').drawImage(video, 0, 0);
            canvas.toBlob((blob) => {
                if (!blob) return;
                const file = new File([blob], `${typeSel.value}-${Date.now()}.jpg`, { type: 'image/jpeg' });
                const dt = new DataTransfer();
                dt.items.add(file);
                input.files = dt.files;
                origin.value = 'camara';
                stop();
                showPreview(file);
            }, 'image/jpeg', 0.9);
        });

        input.addEventListener('change', () => {
            if (input.files?.[0]) {
                origin.value = 'archivo';
                stop();
                showPreview(input.files[0]);
            }
        });

        form.addEventListener('submit', () => stop());
        window.addEventListener('pagehide', stop);
    });

    // Mostrar u ocultar un bloque según una casilla (data-toggle-target="#id").
    document.querySelectorAll('input[type=checkbox][data-toggle-target]').forEach((cb) => {
        const target = document.querySelector(cb.dataset.toggleTarget);
        const sync = () => target?.classList.toggle('d-none', !cb.checked);
        cb.addEventListener('change', sync);
        sync();
    });

    // Formularios que piden un motivo antes de enviarse (anular un cobro).
    document.addEventListener('submit', (e) => {
        const form = e.target;
        if (!(form instanceof HTMLFormElement) || !form.dataset.promptReason) return;
        const reason = window.prompt(form.dataset.promptReason);
        if (!reason || !reason.trim()) { e.preventDefault(); return; }
        form.querySelector('input[name="motivo"]').value = reason.trim();
    });

    const el = (tag, cls, text) => { const n = document.createElement(tag); if (cls) n.className = cls; if (text !== undefined) n.textContent = text; return n; };
    const debounce = (fn, ms) => { let t; return (...a) => { clearTimeout(t); t = setTimeout(() => fn(...a), ms); }; };
    const fmt = (n) => Number(n).toLocaleString(document.documentElement.lang || 'es', { minimumFractionDigits: 2, maximumFractionDigits: 2 });

    // Buscador de huéspedes reutilizable (titular de la reserva, acompañantes).
    const guestPicker = (root, apiUrl, emptyMsg) => {
        const search = root.querySelector('[data-guest-search]');
        const results = root.querySelector('[data-guest-results]');
        const hidden = root.querySelector('[data-guest-id]');
        const selected = root.querySelector('[data-guest-selected]');
        const name = root.querySelector('[data-guest-name]');
        if (!search) return;
        const run = debounce(async () => {
            results.replaceChildren();
            const q = search.value.trim();
            if (q.length < 2) return;
            try {
                const res = await fetch(`${apiUrl}?q=${encodeURIComponent(q)}`, { headers: { Accept: 'application/json' }, credentials: 'same-origin' });
                const data = await res.json();
                if (!data.huespedes?.length) { results.append(el('div', 'list-group-item small text-body-secondary', emptyMsg)); return; }
                data.huespedes.forEach((g) => {
                    const b = el('button', 'list-group-item list-group-item-action');
                    b.type = 'button';
                    const title = el('div', 'fw-semibold', g.nombre);
                    if (g.riesgo && g.riesgo !== 'ninguno') {
                        title.append(el('span', 'badge ms-2 ' + (['alto', 'riesgo'].includes(g.riesgo) ? 'text-bg-danger' : 'text-bg-warning'), root.dataset.msgRisk || '!'));
                    }
                    b.append(title, el('div', 'small text-body-secondary', g.documento));
                    b.addEventListener('click', () => {
                        hidden.value = g.id;
                        name.textContent = g.nombre;
                        selected.classList.remove('d-none');
                        results.replaceChildren();
                        search.value = '';
                        if (root.dataset.hideOnPick) document.querySelector(root.dataset.hideOnPick)?.classList.add('d-none');
                    });
                    results.append(b);
                });
            } catch (err) { /* sin conexión: el campo queda vacío */ }
        }, 300);
        search.addEventListener('input', run);
        search.addEventListener('keydown', (e) => { if (e.key === 'Enter') e.preventDefault(); });
    };
    document.querySelectorAll('[data-guest-picker]').forEach((root) => guestPicker(root, root.dataset.apiGuests, root.dataset.msgNoGuests));

    // Verificar un documento antes de registrar: ¿ya existe? ¿tiene avisos o incidentes validados?
    document.querySelectorAll('[data-doc-check]').forEach((btn) => {
        const form = btn.closest('form');
        const box = document.querySelector(btn.dataset.docCheck);
        btn.addEventListener('click', async () => {
            const val = (n) => form.querySelector(`[name="${n}"]`)?.value || '';
            const params = new URLSearchParams({ numero: val('numero_documento'), tipo: val('tipo_documento_id'), pais: val('pais_emisor') });
            box.replaceChildren(el('div', 'small text-body-secondary', btn.dataset.msgWait || '…'));
            try {
                const res = await fetch(`${btn.dataset.api}?${params}`, { headers: { Accept: 'application/json' }, credentials: 'same-origin' });
                const d = await res.json();
                if (!d.ok || !d.existe) { box.replaceChildren(el('div', 'alert ' + (d.ok ? 'alert-success' : 'alert-warning') + ' py-2 mb-0', d.mensaje)); return; }
                const color = d.nivel === 'ninguno' ? 'success' : (['alto', 'riesgo'].includes(d.nivel) ? 'danger' : 'warning');
                const card = el('div', `alert alert-${color} mb-0`);
                card.append(el('div', 'fw-semibold', d.nombre), el('div', 'fw-semibold', d.titulo));
                if (d.detalles.length) { const ul = el('ul', 'mb-1 mt-1'); d.detalles.forEach((t) => ul.append(el('li', '', t))); card.append(ul); }
                card.append(el('div', 'small', d.nota));
                const actions = el('div', 'd-flex flex-wrap gap-2 mt-2');
                const picker = btn.dataset.usePicker ? document.querySelector(btn.dataset.usePicker) : null;
                if (picker) {
                    const use = el('button', 'btn btn-sm btn-primary', d.usar);
                    use.type = 'button';
                    use.addEventListener('click', () => {
                        picker.querySelector('[data-guest-id]').value = d.id;
                        picker.querySelector('[data-guest-name]').textContent = d.nombre;
                        picker.querySelector('[data-guest-selected]').classList.remove('d-none');
                        if (picker.dataset.hideOnPick) document.querySelector(picker.dataset.hideOnPick)?.classList.add('d-none');
                        box.replaceChildren();
                    });
                    actions.append(use);
                }
                const link = el('a', 'btn btn-sm btn-outline-secondary', btn.dataset.msgFile || '→');
                link.href = d.ficha; link.target = '_blank'; link.rel = 'noopener';
                actions.append(link);
                card.append(actions);
                box.replaceChildren(card);
            } catch (err) { box.replaceChildren(); }
        });
    });

    // Formulario de reserva: busca ambientes libres con su precio y permite elegir uno.
    document.querySelectorAll('form[data-booking-form]').forEach((form) => {
        guestPicker(form, form.dataset.apiGuests, form.dataset.msgNoGuests);
        const $ = (s) => form.querySelector(s);
        const results = $('[data-booking-results]'), summary = $('[data-booking-summary]'), roomInput = $('[data-booking-room]');
        const search = async () => {
            const from = $('[data-booking-from]').value, to = $('[data-booking-to]').value;
            if (!from || !to || to <= from) { results.replaceChildren(); summary.textContent = ''; return; }
            const params = new URLSearchParams({
                propiedad: $('[data-booking-property]').value, desde: $('[data-booking-from]').value,
                hasta: $('[data-booking-to]').value, huespedes: $('[data-booking-guests]').value || 1,
            });
            if (form.dataset.bookingId) params.set('reserva', form.dataset.bookingId);
            results.replaceChildren(el('div', 'small text-body-secondary', form.dataset.msgSearching));
            summary.textContent = '';
            try {
                const res = await fetch(`${form.dataset.apiAvailability}?${params}`, { headers: { Accept: 'application/json' }, credentials: 'same-origin' });
                const data = await res.json();
                results.replaceChildren();
                if (!res.ok) { results.append(el('div', 'text-danger small', data.error || 'Error')); return; }
                summary.textContent = form.dataset.msgNights.replace(':n', data.noches);
                if (!data.ambientes.length) { results.append(el('div', 'alert alert-warning small mb-0', form.dataset.msgNone)); roomInput.value = ''; return; }
                let keep = false;
                data.ambientes.forEach((r) => {
                    const id = `room-opt-${r.id}`;
                    const wrap = el('label', 'room-option');
                    wrap.htmlFor = id;
                    const radio = el('input', 'form-check-input');
                    radio.type = 'radio'; radio.name = 'room_choice'; radio.id = id; radio.value = r.id;
                    if (String(r.id) === roomInput.value) { radio.checked = true; keep = true; }
                    radio.addEventListener('change', () => { roomInput.value = r.id; });
                    const info = el('div', 'flex-grow-1');
                    info.append(el('div', 'fw-semibold', `${r.numero} · ${r.tipo_texto}`),
                        el('div', 'small text-body-secondary', form.dataset.msgCapacity.replace(':n', r.capacidad).replace(':b', r.camas) + (r.estado !== 'disponible' ? ` · ${r.estado_texto}` : '')));
                    const price = el('div', 'text-end');
                    if (r.cotizacion) {
                        price.append(el('div', 'fw-semibold', `${fmt(r.cotizacion.total)} ${r.cotizacion.moneda}`),
                            el('div', 'small text-body-secondary', form.dataset.msgPerNight.replace(':p', fmt(r.cotizacion.promedio))));
                        if (r.cotizacion.minimo_noches > data.noches) price.append(el('div', 'small text-danger', form.dataset.msgMin.replace(':n', r.cotizacion.minimo_noches)));
                    } else {
                        price.append(el('div', 'small text-danger', r.error));
                    }
                    wrap.append(radio, info, price);
                    results.append(wrap);
                });
                if (!keep) roomInput.value = '';
            } catch (err) {
                results.replaceChildren(el('div', 'text-danger small', 'Error'));
            }
        };
        $('[data-booking-search]').addEventListener('click', search);
        ['[data-booking-from]', '[data-booking-to]', '[data-booking-guests]', '[data-booking-property]'].forEach((s) => $(s)?.addEventListener('change', search));
        if ($('[data-booking-property]').value) search();
    });

    // Check-out: resalta los bienes con menos cantidad o peor estado que al recibirlos.
    const rank = { bueno: 0, regular: 1, danado: 2 };
    document.querySelectorAll('[data-inventory-row]').forEach((row) => {
        const qty = row.querySelector('[data-inventory-qty]');
        const st = row.querySelector('[data-inventory-state]');
        const sync = () => {
            const worse = Number(qty.value) < Number(row.dataset.qty) || (rank[st.value] ?? 0) > (rank[row.dataset.state] ?? 0);
            row.classList.toggle('table-warning', worse);
        };
        qty.addEventListener('input', sync);
        st.addEventListener('change', sync);
        sync();
    });

    // Al cambiar un selector dentro de [data-reload-param], recarga la página con ese parámetro (sin enviar el formulario).
    document.querySelectorAll('[data-reload-param] select').forEach((sel) => {
        sel.addEventListener('change', () => {
            const u = new URL(window.location.href);
            u.searchParams.set(sel.closest('[data-reload-param]').dataset.reloadParam, sel.value);
            window.location.assign(u.toString());
        });
    });

    // Gráficos (Chart.js se carga solo en las páginas que lo piden). Datos en <canvas data-chart='{json}'>.
    if (window.Chart) {
        const palette = ['#2f6fdb', '#1f9d74', '#e0a21b', '#c2477e', '#7a5af5', '#5b6b7f', '#d9622b', '#2aa1b3'];
        const lang = document.documentElement.lang || 'es';
        const css = getComputedStyle(document.documentElement);
        Chart.defaults.font.family = css.getPropertyValue('--bs-body-font-family') || 'system-ui';
        Chart.defaults.color = css.getPropertyValue('--bs-secondary-color') || '#6c757d';
        document.querySelectorAll('canvas[data-chart]').forEach((cv) => {
            let cfg;
            try { cfg = JSON.parse(cv.dataset.chart); } catch (e) { return; }
            const fmt = cfg.money
                ? (v) => new Intl.NumberFormat(lang, { minimumFractionDigits: 2, maximumFractionDigits: 2 }).format(v) + ' ' + cfg.money
                : (cfg.percent ? (v) => new Intl.NumberFormat(lang, { maximumFractionDigits: 1 }).format(v) + ' %' : (v) => v);
            const round = cfg.type === 'doughnut';
            const datasets = cfg.datasets.map((d, i) => Object.assign({}, d, round
                ? { backgroundColor: palette, borderWidth: 1 }
                : { backgroundColor: palette[i] + (cfg.type === 'line' ? '22' : 'cc'), borderColor: palette[i], borderWidth: 2, fill: cfg.type === 'line', tension: 0.25, pointRadius: cfg.labels.length > 45 ? 0 : 2, maxBarThickness: 28 }));
            new Chart(cv, {
                type: cfg.type,
                data: { labels: cfg.labels, datasets },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { display: round, position: 'bottom' },
                        tooltip: { callbacks: { label: (c) => (round ? c.label : c.dataset.label) + ': ' + fmt(round ? c.parsed : c.parsed.y) } },
                    },
                    scales: round ? {} : {
                        x: { grid: { display: false }, ticks: { maxRotation: 0, autoSkip: true, maxTicksLimit: 10 } },
                        y: { beginAtZero: true, suggestedMax: cfg.percent ? 100 : undefined, ticks: { callback: (v) => new Intl.NumberFormat(lang, { maximumFractionDigits: 0 }).format(v) + (cfg.percent ? ' %' : '') } },
                    },
                },
            });
        });
    }

    // Aviso antes de que la sesión expire por inactividad.
    if (document.body.dataset.session === 'on') {
        let warned = false;
        setInterval(async () => {
            try {
                const s = await App.api('/api/sesion');
                if (s.restante <= 120 && !warned) {
                    warned = true;
                    App.toast(document.body.dataset.msgExpiring);
                } else if (s.restante > 120) {
                    warned = false;
                }
            } catch (err) {
                if (err.status === 401) window.location.href = base + '/login';
            }
        }, 60000);
    }
})();
