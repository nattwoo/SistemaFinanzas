/*
 * Interactividad de las vistas Blade con Alpine.js.
 * Sustituye a React + framer-motion: cada animación es una clase CSS (resources/css/app.css)
 * que Alpine pone y quita, y la posición de las "gotas" se calcula midiendo los botones.
 */
import Alpine from 'alpinejs';

/* ------------------------------------------------------------------ */
/* Utilidades                                                          */
/* ------------------------------------------------------------------ */

const moneyFormat = new Intl.NumberFormat('es-MX', { style: 'currency', currency: 'MXN' });
const formatMoney = (n) => moneyFormat.format(Number(n) || 0);
window.formatMoney = formatMoney;

const storage = {
    get(store, key) {
        try {
            return window[store].getItem(key);
        } catch {
            return null;
        }
    },
    set(store, key, value) {
        try {
            window[store].setItem(key, value);
        } catch {
            /* sin almacenamiento disponible */
        }
    },
};

/** Vuelve a disparar una animación CSS quitando y poniendo la clase. */
function replay(el, className, duration) {
    if (!el) return;
    el.classList.remove(className);
    void el.offsetWidth; // fuerza el reflow para que la animación arranque de nuevo
    el.classList.add(className);
    clearTimeout(el._replayTimer);
    el._replayTimer = setTimeout(() => el.classList.remove(className), duration);
}

const reduceMotion = () => window.matchMedia('(prefers-reduced-motion: reduce)').matches;

/* ------------------------------------------------------------------ */
/* Tema claro / oscuro                                                 */
/* ------------------------------------------------------------------ */

const prefersDark = () => window.matchMedia('(prefers-color-scheme: dark)').matches;

function applyAppearance(appearance) {
    const dark = appearance === 'dark' || (appearance === 'system' && prefersDark());
    document.documentElement.classList.toggle('dark', dark);
    return dark;
}

window.matchMedia('(prefers-color-scheme: dark)').addEventListener('change', () => {
    applyAppearance(storage.get('localStorage', 'appearance') || 'system');
});

/**
 * Cambia el tema con una onda circular que nace en el punto (x, y) — View Transitions API.
 * Navegadores sin soporte, o con "reducir movimiento", cambian al instante.
 */
function switchAppearance(appearance, origin, afterApply) {
    const root = document.documentElement;
    const apply = () => {
        storage.set('localStorage', 'appearance', appearance);
        applyAppearance(appearance);
        return afterApply?.();
    };

    const willChange = (appearance === 'dark' || (appearance === 'system' && prefersDark())) !== root.classList.contains('dark');
    if (!document.startViewTransition || reduceMotion() || !willChange || !origin) {
        apply();
        return;
    }

    const { x, y } = origin;
    const endRadius = Math.hypot(Math.max(x, window.innerWidth - x), Math.max(y, window.innerHeight - y));

    root.classList.add('theme-switching');
    const transition = document.startViewTransition(apply);
    transition.ready.then(() => {
        root.animate(
            { clipPath: [`circle(0px at ${x}px ${y}px)`, `circle(${endRadius}px at ${x}px ${y}px)`] },
            { duration: 650, easing: 'cubic-bezier(0.22, 1, 0.36, 1)', pseudoElement: '::view-transition-new(root)' },
        );
    });
    transition.finished.finally(() => root.classList.remove('theme-switching'));
}

const centerOf = (el) => {
    const r = el.getBoundingClientRect();
    return { x: r.left + r.width / 2, y: r.top + r.height / 2 };
};

/** Botón sol/luna del menú. */
Alpine.data('themeToggle', () => ({
    dark: document.documentElement.classList.contains('dark'),
    toggle() {
        const next = !document.documentElement.classList.contains('dark');
        // $nextTick devuelve una promesa: la captura "nueva" ya trae el ícono actualizado
        switchAppearance(next ? 'dark' : 'light', centerOf(this.$el), () => {
            this.dark = next;
            return this.$nextTick();
        });
    },
}));

/** Pantalla Configuración › Apariencia (claro / oscuro / sistema). */
Alpine.data('appearanceSettings', () => ({
    appearance: storage.get('localStorage', 'appearance') || 'system',
    init() {
        this.$watch('appearance', (value) => {
            const pressed = this.$root.querySelector(`[data-value="${value}"]`);
            switchAppearance(value, pressed ? centerOf(pressed) : null);
        });
    },
}));

/* ------------------------------------------------------------------ */
/* Modo privacidad (difumina los montos)                               */
/* ------------------------------------------------------------------ */

Alpine.store('privacy', {
    on: storage.get('localStorage', 'privacy') === 'on',
    init() {
        Alpine.effect(() => {
            const value = this.on ? 'on' : 'off';
            document.documentElement.dataset.privacy = value;
            storage.set('localStorage', 'privacy', value);
        });
        // Otras pestañas
        window.addEventListener('storage', (e) => {
            if (e.key === 'privacy') this.on = e.newValue === 'on';
        });
    },
});

/* ------------------------------------------------------------------ */
/* Selector segmentado "gota de cristal líquido"                       */
/* ------------------------------------------------------------------ */

/**
 * La gota activa se desliza (transición con rebote) y se estira al cambiar de opción.
 * Uso: x-data="segmented('valor')" + x-modelable="value" (+ x-model en el padre).
 */
Alpine.data('segmented', (initial = '') => ({
    value: String(initial ?? ''),
    pressed: null,
    glow: { x: 50, y: 50, on: false },
    pill: { x: 0, y: 0, w: 0, h: 0, ready: false },

    init() {
        this.$watch('value', () => this.measure());
        // Mide también cuando el riel aparece (p. ej. dentro de una ventana que estaba oculta)
        new ResizeObserver(() => this.measure(false)).observe(this.$root);
        this.measure(false);
    },

    measure(animate = true) {
        const btn = this.$root.querySelector(`[data-value="${CSS.escape(String(this.value))}"]`);
        if (!btn || !btn.offsetWidth) return;
        const first = !this.pill.ready;
        this.pill = { x: btn.offsetLeft, y: btn.offsetTop, w: btn.offsetWidth, h: btn.offsetHeight, ready: true };
        if (first || !animate) {
            // Sin animación la primera vez: la gota aparece ya en su lugar
            this.$refs.pill.style.transition = 'none';
            requestAnimationFrame(() => requestAnimationFrame(() => (this.$refs.pill.style.transition = '')));
        }
    },

    select(next) {
        next = String(next);
        if (next === this.value) return;
        this.value = next;
        replay(this.$refs.drop, 'is-stretching', 400);
    },

    onMove(e) {
        const r = this.$root.getBoundingClientRect();
        this.glow = { x: ((e.clientX - r.left) / r.width) * 100, y: ((e.clientY - r.top) / r.height) * 100, on: true };
    },

    get pillStyle() {
        const p = this.pill;
        return `transform: translate(${p.x}px, ${p.y}px); width: ${p.w}px; height: ${p.h}px; opacity: ${p.ready ? 1 : 0}`;
    },
    get glowStyle() {
        return `opacity: ${this.glow.on ? 1 : 0}; background: radial-gradient(120px circle at ${this.glow.x}% ${this.glow.y}%, rgba(255, 243, 214, 0.18), transparent 70%)`;
    },
}));

/* ------------------------------------------------------------------ */
/* Interruptor con pulgar de cristal líquido                           */
/* ------------------------------------------------------------------ */

Alpine.data('liquidToggle', (initial = false) => ({
    checked: Boolean(initial),
    pressed: false,
    init() {
        // Al cargar la página el pulgar aparece ya en su lugar, sin deslizarse
        const slot = this.$refs.slot;
        slot.style.transition = 'none';
        requestAnimationFrame(() => requestAnimationFrame(() => (slot.style.transition = '')));
    },
    toggle() {
        this.checked = !this.checked;
        replay(this.$refs.thumb, 'is-stretching', 380);
    },
}));

/* ------------------------------------------------------------------ */
/* Burbuja del menú                                                    */
/* ------------------------------------------------------------------ */

/**
 * Cada página es una carga completa, así que la burbuja recuerda dónde estaba
 * (sessionStorage) y al cargar la nueva página viaja desde ahí, estirándose como una gota.
 */
Alpine.data('liquidNav', (orientation) => ({
    init() {
        const key = `liquid-nav-bubble-${orientation}`;
        const bubble = this.$refs.bubble;
        let done = false;

        const place = () => {
            const active = this.$root.querySelector('[data-active]');
            if (!active || !active.offsetWidth) return; // menú oculto en este tamaño de pantalla

            const to = { x: active.offsetLeft, y: active.offsetTop, w: active.offsetWidth, h: active.offsetHeight };
            const style = (r) => `transform: translate(${r.x}px, ${r.y}px); width: ${r.w}px; height: ${r.h}px;`;

            if (done) {
                // Cambio de tamaño de ventana: solo se recoloca
                bubble.style.cssText = style(to) + 'transition: none';
                return;
            }
            done = true;

            let from = to;
            try {
                from = JSON.parse(storage.get('sessionStorage', key)) || to;
            } catch {
                /* posición guardada inválida */
            }
            storage.set('sessionStorage', key, JSON.stringify(to));

            bubble.style.cssText = style(from) + 'transition: none';
            bubble.hidden = false;
            void bubble.offsetWidth;
            bubble.style.cssText = style(to);

            if (from.x !== to.x || from.y !== to.y) {
                replay(bubble.firstElementChild, orientation === 'vertical' ? 'is-traveling-y' : 'is-traveling-x', 550);
            }
        };

        // El observador también se dispara al empezar a observar: esa es la primera colocación
        new ResizeObserver(place).observe(this.$root);
    },
}));

/* ------------------------------------------------------------------ */
/* Filtros en vivo del listado de transacciones                        */
/* ------------------------------------------------------------------ */

/**
 * Al cambiar un filtro se pide la misma página con los nuevos parámetros y solo se
 * reemplazan las zonas marcadas con data-live (resumen, lista, paginación).
 * El formulario no se recarga, así que el cursor se queda en el buscador.
 */
Alpine.data('liveFilters', ({ values, categories }) => ({
    values,
    categories,
    timer: null,
    controller: null,
    loading: false,

    init() {
        this.$watch('values.type', (type) => {
            // Si la categoría elegida ya no corresponde al tipo, se limpia
            const current = this.categories.find((c) => String(c.id) === this.values.category_id);
            if (type && current && current.type !== type) this.values.category_id = '';
        });
        this.$watch('values', () => this.refresh(), { deep: true });
    },

    get visibleCategories() {
        return this.categories.filter((c) => !this.values.type || c.type === this.values.type);
    },
    get hasFilters() {
        return Object.values(this.values).some((v) => v !== '');
    },

    clear() {
        this.values = { search: '', type: '', category_id: '', from: '', to: '' };
    },

    refresh() {
        clearTimeout(this.timer);
        // Al escribir en el buscador se espera un poco antes de pedir resultados
        const delay = document.activeElement?.type === 'search' ? 350 : 0;
        this.timer = setTimeout(() => this.load(), delay);
    },

    async load() {
        const params = new URLSearchParams(Object.entries(this.values).filter(([, v]) => v !== ''));
        const url = `${window.location.pathname}${params.size ? `?${params}` : ''}`;

        this.controller?.abort();
        this.controller = new AbortController();
        this.loading = true;

        try {
            const response = await fetch(url, { headers: { Accept: 'text/html' }, signal: this.controller.signal });
            const html = new DOMParser().parseFromString(await response.text(), 'text/html');
            document.querySelectorAll('[data-live]').forEach((el) => {
                const fresh = html.querySelector(`[data-live="${el.dataset.live}"]`);
                if (fresh) el.replaceWith(fresh);
            });
            window.history.replaceState({}, '', url);
        } catch (e) {
            if (e.name !== 'AbortError') window.location.href = url;
        } finally {
            this.loading = false;
        }
    },
}));

/* ------------------------------------------------------------------ */
/* Formulario de movimiento (con indicador de presupuesto en vivo)     */
/* ------------------------------------------------------------------ */

const nowForInput = () => {
    const d = new Date();
    d.setMinutes(d.getMinutes() - d.getTimezoneOffset());
    return d.toISOString().slice(0, 16);
};

Alpine.data('transactionForm', ({ type, categoryId, amount, occurredAt, categories, budgets }) => ({
    type,
    categoryId: categoryId ? String(categoryId) : '',
    amount: amount ?? '',
    occurredAt: occurredAt || nowForInput(),
    categories,
    budgets,
    submitting: false,

    init() {
        // Al cambiar de tipo se limpia la categoría (una de gasto no sirve para un ingreso)
        this.$watch('type', () => (this.categoryId = ''));
    },

    get available() {
        return this.categories.filter((c) => c.type === this.type);
    },
    get amountNumber() {
        const n = parseFloat(this.amount);
        return Number.isNaN(n) ? 0 : Math.max(n, 0);
    },
    get budget() {
        // El indicador solo aplica a gastos del mes actual con presupuesto asignado
        if (this.type !== 'expense' || !this.categoryId) return null;
        if (this.occurredAt.slice(0, 7) !== nowForInput().slice(0, 7)) return null;
        return this.budgets[this.categoryId] ?? null;
    },
    get preview() {
        const b = this.budget;
        if (!b) return null;
        const after = b.spent + this.amountNumber;
        const percent = Math.round((after / b.limit) * 1000) / 10;
        return {
            percent,
            status: budgetStatus(percent),
            before: Math.min((b.spent / b.limit) * 100, 100),
            after: Math.min((after / b.limit) * 100, 100),
            text: `${formatMoney(after)} de ${formatMoney(b.limit)}`,
            over: after > b.limit ? formatMoney(after - b.limit) : null,
        };
    },
}));

/** Igual que budget_status() en app/helpers.php. */
function budgetStatus(percent) {
    if (percent >= 100) return { label: 'Excedido', bar: 'from-rose-500 to-rose-400', text: 'text-rose-300' };
    if (percent >= 80) return { label: 'Casi agotado', bar: 'from-orange-500 to-amber-400', text: 'text-orange-300' };
    if (percent >= 50) return { label: 'A la mitad', bar: 'from-amber-400 to-yellow-300', text: 'text-amber-200' };
    return { label: 'En control', bar: 'from-emerald-500 to-teal-400', text: 'text-emerald-300' };
}

/* ------------------------------------------------------------------ */
/* Formulario de meta con foto                                         */
/* ------------------------------------------------------------------ */

Alpine.data('goalForm', ({ name, target, preview }) => ({
    name,
    target,
    preview,
    removeImage: false,
    dragging: false,
    submitting: false,

    pick(file) {
        if (!file || !file.type.startsWith('image/')) return;
        // Se copia al <input type="file"> para que viaje con el formulario normal
        const dt = new DataTransfer();
        dt.items.add(file);
        this.$refs.file.files = dt.files;
        if (this.preview?.startsWith('blob:')) URL.revokeObjectURL(this.preview);
        this.preview = URL.createObjectURL(file);
        this.removeImage = false;
    },
    clear() {
        if (this.preview?.startsWith('blob:')) URL.revokeObjectURL(this.preview);
        this.preview = null;
        this.removeImage = true;
        this.$refs.file.value = '';
    },
    drop(e) {
        this.dragging = false;
        this.pick(e.dataTransfer.files[0]);
    },
    get targetLabel() {
        const n = parseFloat(this.target);
        return !Number.isNaN(n) && n > 0 ? formatMoney(n) : '';
    },
}));

/* ------------------------------------------------------------------ */
/* Abonar / retirar de una meta                                        */
/* ------------------------------------------------------------------ */

Alpine.data('goalContributions', ({ saved, target, open }) => ({
    kind: open || 'deposit',
    open: Boolean(open),
    amount: '',
    saved,
    target,

    show(kind) {
        this.kind = kind;
        this.open = true;
        this.$nextTick(() => this.$refs.amount?.focus());
    },
    get amountNumber() {
        return parseFloat(this.amount) || 0;
    },
    get after() {
        return this.kind === 'deposit' ? this.saved + this.amountNumber : this.saved - this.amountNumber;
    },
    get afterPercent() {
        return this.target > 0 ? Math.min(Math.max((this.after / this.target) * 100, 0), 100) : 0;
    },
    get afterLabel() {
        return `${formatMoney(Math.max(this.after, 0))} · ${this.afterPercent.toFixed(1)}%`;
    },
}));

/* ------------------------------------------------------------------ */
/* Gráfica de línea: tooltip al pasar el mouse                         */
/* ------------------------------------------------------------------ */

Alpine.data('lineChart', (points) => ({
    points,
    hovered: null,
    get active() {
        return this.hovered === null ? null : this.points[this.hovered];
    },
}));

window.Alpine = Alpine;
Alpine.start();
