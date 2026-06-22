/**
 * APROS - Servicios Landing Page
 * servicios-apros.js
 *
 * Funcionalidades:
 *  - Renderizado de tarjetas de servicios
 *  - filtrarActivos(): muestra solo servicios activos
 *  - ordenarPorPrecio(): ordena de menor a mayor precio
 *  - mostrarTodos(): restaura la vista completa
 */

// ── Datos de servicios ──────────────────────────────────────────────────────
const servicios = [
    { id: 1, nombre: 'Landing Page Corporativa',  precio: 850,  activo: true  },
    { id: 2, nombre: 'Sitio Web Institucional',   precio: 1800, activo: true  },
    { id: 3, nombre: 'Mantenimiento Web Mensual', precio: 450,  activo: true  },
    { id: 4, nombre: 'Correos Corporativos',       precio: 320,  activo: true  },
    { id: 5, nombre: 'Integración con CMS',        precio: 950,  activo: false }
];

// Iconos y descripciones por tipo de servicio
const serviciosMeta = {
    1: { desc: 'Página optimizada para conversión con diseño moderno y carga ultra-rápida.' },
    2: { desc: 'Presencia web completa con múltiples secciones, SEO y panel de administración.' },
    3: { desc: 'Actualizaciones, backups, seguridad y soporte técnico mensual incluido.' },
    4: { desc: 'Correos profesionales con tu dominio, panel webmail y hasta 10 cuentas.' },
    5: { desc: 'Integración de WordPress, Shopify u otro CMS a tu plataforma existente.' }
};

// ── Estado de la UI ────────────────────────────────────────────────────────
let estadoActual = {
    filtro: 'todos',      // 'todos' | 'activos'
    ordenPrecio: false    // false = sin orden | true = menor a mayor
};

// ── Utilidades ─────────────────────────────────────────────────────────────

/**
 * Aplica los filtros y orden actuales a la lista de servicios.
 * @returns {Array} Lista de servicios procesada
 */
function procesarServicios() {
    let lista = [...servicios];

    // 1. Filtrar
    if (estadoActual.filtro === 'activos') {
        lista = lista.filter(s => s.activo);
    }

    // 2. Ordenar por precio
    if (estadoActual.ordenPrecio) {
        lista.sort((a, b) => a.precio - b.precio);
    }

    return lista;
}

/**
 * Formatea un número como precio con separador de miles.
 * @param {number} precio
 * @returns {string}
 */
function formatearPrecio(precio) {
    return precio.toLocaleString('es-AR');
}

/**
 * Genera el HTML de una tarjeta de servicio.
 * @param {Object} servicio
 * @param {number} index - Para stagger en animación
 * @returns {string} HTML de la card
 */
function crearCardHTML(servicio, index) {
    const meta = serviciosMeta[servicio.id] || { desc: 'Servicio profesional de calidad.' };
    const badgeClass = servicio.activo ? 'badge-activo' : 'badge-inactivo';
    const badgeText  = servicio.activo ? 'Activo' : 'Inactivo';
    const cardClass  = servicio.activo ? '' : 'inactivo';
    const delay      = (index * 0.07).toFixed(2);

    return `
        <article
            class="servicio-card ${cardClass}"
            style="animation-delay: ${delay}s"
            data-id="${servicio.id}"
            data-activo="${servicio.activo}"
            data-precio="${servicio.precio}"
            aria-label="Servicio: ${servicio.nombre}"
        >
            <div class="card-header">
                <span class="card-badge ${badgeClass}">${badgeText}</span>
            </div>

            <h3 class="card-nombre">${servicio.nombre}</h3>
            <p class="card-desc">${meta.desc}</p>

            <div class="card-footer">
                <div class="card-precio">
                    <span class="precio-label">Desde</span>
                    <span class="precio-valor">
                        <span class="precio-moneda">$</span>${formatearPrecio(servicio.precio)}
                    </span>
                </div>
                <a
                    href="#contacto"
                    class="card-cta"
                    id="cta-servicio-${servicio.id}"
                    ${!servicio.activo ? 'aria-disabled="true"' : ''}
                >
                    ${servicio.activo ? 'Contratar →' : 'No disponible'}
                </a>
            </div>
        </article>
    `;
}

/**
 * Renderiza el grid completo de servicios en el DOM.
 */
function renderizarServicios() {
    const grid       = document.getElementById('servicios-grid');
    const emptyState = document.getElementById('empty-state');
    const counter    = document.getElementById('servicios-count');

    const lista = procesarServicios();

    if (lista.length === 0) {
        grid.innerHTML = '';
        emptyState.style.display = 'block';
        counter.textContent = 'No se encontraron servicios';
        return;
    }

    emptyState.style.display = 'none';
    grid.innerHTML = lista.map((s, i) => crearCardHTML(s, i)).join('');

    // Actualizar contador
    const totalActivos = servicios.filter(s => s.activo).length;
    const label = estadoActual.filtro === 'activos'
        ? `Mostrando ${lista.length} servicio${lista.length !== 1 ? 's' : ''} activo${lista.length !== 1 ? 's' : ''}`
        : `Mostrando ${lista.length} de ${servicios.length} servicios`;
    counter.textContent = label;
}

/**
 * Actualiza el estado visual de los botones de control.
 */
function actualizarBotones() {
    const btnTodos   = document.getElementById('btn-todos');
    const btnActivos = document.getElementById('btn-activos');
    const btnPrecio  = document.getElementById('btn-precio');

    // Filtro
    btnTodos.classList.toggle('active',   estadoActual.filtro === 'todos');
    btnActivos.classList.toggle('active', estadoActual.filtro === 'activos');

    // Orden precio
    if (estadoActual.ordenPrecio) {
        btnPrecio.classList.add('active');
        btnPrecio.innerHTML = `
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <line x1="12" y1="1" x2="12" y2="23"/>
                <path d="M17 5H9.5a3.5 3.5 0 1 0 0 7h5a3.5 3.5 0 1 1 0 7H6"/>
            </svg>
            Precio: menor a mayor ✓
        `;
    } else {
        btnPrecio.classList.remove('active');
        btnPrecio.innerHTML = `
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <line x1="12" y1="1" x2="12" y2="23"/>
                <path d="M17 5H9.5a3.5 3.5 0 1 0 0 7h5a3.5 3.5 0 1 1 0 7H6"/>
            </svg>
            Ordenar por precio ↑
        `;
    }
}

// ── Funciones públicas (llamadas desde el HTML) ────────────────────────────

/**
 * Muestra solo los servicios con activo === true
 */
function filtrarActivos() {
    estadoActual.filtro = 'activos';
    actualizarBotones();
    renderizarServicios();
}

/**
 * Ordena los servicios de menor a mayor precio (toggle)
 */
function ordenarPorPrecio() {
    estadoActual.ordenPrecio = !estadoActual.ordenPrecio;
    actualizarBotones();
    renderizarServicios();
}

/**
 * Restaura la vista completa sin filtros
 */
function mostrarTodos() {
    estadoActual.filtro     = 'todos';
    estadoActual.ordenPrecio = false;
    actualizarBotones();
    renderizarServicios();
}

// ── Menú hamburguesa (responsive) ─────────────────────────────────────────
function initHamburger() {
    const hamburger = document.getElementById('hamburger');
    const nav       = document.querySelector('.header-nav');

    if (!hamburger || !nav) return;

    hamburger.addEventListener('click', () => {
        const isOpen = nav.style.display === 'flex';

        if (isOpen) {
            nav.style.display = 'none';
        } else {
            nav.style.cssText = `
                display: flex;
                flex-direction: column;
                position: fixed;
                top: 70px; left: 0; right: 0;
                background: rgba(8,12,24,0.97);
                backdrop-filter: blur(20px);
                padding: 2rem;
                gap: 1.5rem;
                border-bottom: 1px solid rgba(255,255,255,0.08);
                z-index: 99;
            `;
        }
    });
}

// ── Scroll suave para anclas ───────────────────────────────────────────────
function initSmoothScroll() {
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            const target = document.querySelector(this.getAttribute('href'));
            if (!target) return;
            e.preventDefault();
            target.scrollIntoView({ behavior: 'smooth', block: 'start' });
        });
    });
}

// ── Animación de entrada con IntersectionObserver ─────────────────────────
function initScrollAnimations() {
    if (!('IntersectionObserver' in window)) return;

    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.style.opacity = '1';
                entry.target.style.transform = 'translateY(0)';
                observer.unobserve(entry.target);
            }
        });
    }, { threshold: 0.1 });

    document.querySelectorAll('.section-header, .controles').forEach(el => {
        el.style.cssText = 'opacity:0; transform:translateY(20px); transition: opacity 0.6s ease, transform 0.6s ease;';
        observer.observe(el);
    });
}

// ── Inicialización ─────────────────────────────────────────────────────────
document.addEventListener('DOMContentLoaded', () => {
    renderizarServicios();
    actualizarBotones();
    initHamburger();
    initSmoothScroll();
    initScrollAnimations();
});
