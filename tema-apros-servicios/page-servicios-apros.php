<?php
/**
 * Template Name: Servicios APROS Landing
 * Template Post Type: page
 *
 * Page template para la landing de Servicios APROS.
 * Los assets (CSS/JS) se registran en functions.php mediante
 * wp_enqueue_scripts y se inyectan a través de wp_head() y wp_footer().
 *
 * Uso:
 *  1. Copiar la carpeta /tema-apros-servicios/ a wp-content/themes/
 *  2. Activar el tema en: Apariencia → Temas
 *  3. Crear página: Páginas → Añadir nueva → Título: "Servicios APROS"
 *  4. En "Atributos de página" → Template → "Servicios APROS Landing"
 *  5. Publicar la página
 *
 * @package apros-servicios
 * @version 1.0.0
 */

// Evitar acceso directo al archivo
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo( 'charset' ); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="<?php bloginfo( 'description' ); ?> Soluciones digitales profesionales: landing pages, sitios web, mantenimiento y más.">

    <?php
    /**
     * wp_head() es el hook de WordPress que inyecta automáticamente:
     * - Los CSS registrados en functions.php (wp_enqueue_style)
     * - Meta tags del tema
     * - Cualquier otro elemento agregado al head por plugins o el tema
     *
     * SIEMPRE debe estar presente antes de </head>
     */
    wp_head();
    ?>
</head>
<body <?php body_class( 'apros-page' ); ?>>

<?php
/**
 * wp_body_open() — hook de WordPress 5.2+
 * Permite a plugins inyectar contenido justo después de <body>
 * (ej: Google Tag Manager, chat widgets, etc.)
 */
wp_body_open();
?>

<!-- ========== HEADER ========== -->
<header class="apros-header" role="banner">
    <div class="header-inner">
        <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="logo" aria-label="<?php bloginfo( 'name' ); ?> - Inicio">
            <span class="logo-text">APROS prueba tecnica</span>
        </a>
        <nav class="header-nav" role="navigation" aria-label="Navegación principal">
            <a href="#servicios">Servicios</a>
            <a href="#contacto">Contacto</a>
            <a href="#contacto" class="btn-nav">Empezar ahora</a>
        </nav>
        <button class="hamburger" id="hamburger" aria-label="Abrir menú" aria-expanded="false" aria-controls="header-nav">
            <span></span><span></span><span></span>
        </button>
    </div>
</header>

<!-- ========== HERO ========== -->
<section class="hero" aria-labelledby="hero-titulo">
    <div class="container">
        <h1 class="hero-title" id="hero-titulo">
            Soluciones digitales<br>
            <span class="gradient-text">que impulsan tu negocio</span>
        </h1>
        <p class="hero-subtitle">
            Diseñamos y desarrollamos presencias digitales que convierten visitantes en clientes.<br>
            Cada proyecto, una historia de éxito.
        </p>
        <div class="hero-actions">
            <a href="#" class="btn-primary" onclick="event.preventDefault()">Comenzar ahora</a>
        </div>
    </div>
</section>

<!-- ========== BANNER DESCRIPCION ========== -->
<section class="about-banner" aria-labelledby="about-titulo">
    <div class="container">
        <h2 id="about-titulo" class="visually-hidden" style="display:none;">Sobre nosotros</h2>
        <p class="about-description">
            Potenciamos tu marca con estrategias digitales a medida. Nuestro equipo de expertos crea experiencias web únicas, seguras y altamente optimizadas para destacar en el mercado.
        </p>
    </div>
</section>

<!-- ========== SERVICIOS ========== -->
<section class="servicios-section" id="servicios" aria-labelledby="servicios-titulo">
    <div class="container">
        <div class="section-header">
            <span class="section-tag">Nuestros Servicios</span>
            <h2 class="section-title" id="servicios-titulo">
                Todo lo que necesitás<br>para crecer en digital
            </h2>
            <p class="section-desc">
                Elegí el servicio que mejor se adapta a tu negocio.
                Todos incluyen soporte personalizado y garantía de calidad.
            </p>
        </div>

        <!-- Controles de filtrado y ordenamiento -->
        <div class="controles" id="controles" role="group" aria-label="Filtros y ordenamiento de servicios">
            <div class="controles-group">
                <button
                    class="btn-control active"
                    id="btn-todos"
                    onclick="mostrarTodos()"
                    aria-pressed="true"
                >
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/></svg>
                    Todos los servicios
                </button>
                <button
                    class="btn-control"
                    id="btn-activos"
                    onclick="filtrarActivos()"
                    aria-pressed="false"
                >
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
                    Solo activos
                </button>
            </div>
            <button
                class="btn-control"
                id="btn-precio"
                onclick="ordenarPorPrecio()"
                aria-pressed="false"
            >
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><line x1="12" y1="1" x2="12" y2="23"/><path d="M17 5H9.5a3.5 3.5 0 1 0 0 7h5a3.5 3.5 0 1 1 0 7H6"/></svg>
                Ordenar por precio ↑
            </button>
        </div>

        <!-- Contador de resultados -->
        <div class="servicios-meta" aria-live="polite">
            <span id="servicios-count">Mostrando 5 servicios</span>
        </div>

        <!-- Grid de tarjetas (generado por JavaScript) -->
        <div class="servicios-grid" id="servicios-grid" role="list" aria-label="Lista de servicios">
        </div>

        <!-- Estado vacío -->
        <div class="empty-state" id="empty-state" style="display:none;" role="status">
            <p>No hay servicios que coincidan con los filtros aplicados.</p>
            <button onclick="mostrarTodos()" class="btn-ghost">Ver todos los servicios</button>
        </div>
    </div>
</section>

<!-- ========== CTA BANNER ========== -->
<section class="cta-banner" id="contacto" aria-labelledby="cta-titulo">
    <div class="container">
        <h2 class="cta-title" id="cta-titulo">¿Listo para dar el siguiente paso?</h2>
        <p class="cta-desc">Contactanos hoy y recibí una consultoría gratuita para tu proyecto digital.</p>
    </div>
</section>

<!-- ========== FOOTER ========== -->
<footer class="apros-footer" role="contentinfo">
    <div class="container">
        <div class="footer-inner">
            <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="logo" aria-label="APROS - Inicio">
                <span class="logo-text">APROS prueba tecnica</span>
            </a>
            <p class="footer-copy">
                © <?php echo esc_html( date( 'Y' ) ); ?>
                <?php bloginfo( 'name' ); ?>.
                Todos los derechos reservados.
            </p>
            <nav class="footer-links" aria-label="Links del footer">
                <a href="#">Términos</a>
                <a href="#">Privacidad</a>
                <a href="#contacto">Contacto</a>
            </nav>
        </div>
    </div>
</footer>

<?php
/**
 * wp_footer() es el hook de WordPress que inyecta automáticamente:
 * - Los scripts registrados en functions.php (wp_enqueue_script con in_footer: true)
 * - Scripts de plugins (analytics, chat widgets, etc.)
 *
 * SIEMPRE debe estar presente antes de </body>
 */
wp_footer();
?>
</body>
</html>
