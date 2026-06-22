<?php
/**
 * Template Name: Servicios APROS Landing
 * Template Post Type: page
 *
 * Instrucciones:
 * 1. Copiar este archivo a: wp-content/themes/[tu-tema]/
 * 2. Copiar servicios-apros.css y servicios-apros.js al mismo directorio
 * 3. En WordPress Admin → Páginas → "Servicios APROS" → Atributos de página → Template → "Servicios APROS Landing"
 */
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="APROS ofrece soluciones digitales profesionales: landing pages, sitios web, mantenimiento y más. Conocé nuestros servicios.">
    <title>Servicios APROS | Soluciones Digitales</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?php echo get_stylesheet_directory_uri(); ?>/servicios-apros.css">
</head>
<body class="apros-page">

<!-- ========== HEADER ========== -->
<header class="apros-header">
    <div class="header-inner">
        <a href="#" class="logo">
            <span class="logo-text">APROS prueba tecnica</span>
        </a>
        <nav class="header-nav">
            <a href="#servicios">Servicios</a>
            <a href="#contacto">Contacto</a>
            <a href="#contacto" class="btn-nav">Empezar ahora</a>
        </nav>
        <button class="hamburger" id="hamburger" aria-label="Abrir menú">
            <span></span><span></span><span></span>
        </button>
    </div>
</header>

<!-- ========== HERO ========== -->
<section class="hero">
    <div class="container">
        <h1 class="hero-title">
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
<section class="about-banner">
    <div class="container">
        <p class="about-description">
            Potenciamos tu marca con estrategias digitales a medida. Nuestro equipo de expertos crea experiencias web únicas, seguras y altamente optimizadas para destacar en el mercado.
        </p>
    </div>
</section>

<!-- ========== SERVICIOS ========== -->
<section class="servicios-section" id="servicios">
    <div class="container">
        <div class="section-header">
            <span class="section-tag">Nuestros Servicios</span>
            <h2 class="section-title">Todo lo que necesitás<br>para crecer en digital</h2>
            <p class="section-desc">Elegí el servicio que mejor se adapta a tu negocio. Todos incluyen soporte personalizado y garantía de calidad.</p>
        </div>

        <!-- Controles de filtrado -->
        <div class="controles" id="controles">
            <div class="controles-group">
                <button class="btn-control active" id="btn-todos" onclick="mostrarTodos()">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/></svg>
                    Todos los servicios
                </button>
                <button class="btn-control" id="btn-activos" onclick="filtrarActivos()">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
                    Solo activos
                </button>
            </div>
            <button class="btn-control" id="btn-precio" onclick="ordenarPorPrecio()">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="12" y1="1" x2="12" y2="23"/><path d="M17 5H9.5a3.5 3.5 0 1 0 0 7h5a3.5 3.5 0 1 1 0 7H6"/></svg>
                Ordenar por precio ↑
            </button>
        </div>

        <!-- Contador -->
        <div class="servicios-meta">
            <span id="servicios-count">Mostrando 5 servicios</span>
        </div>

        <!-- Grid de tarjetas -->
        <div class="servicios-grid" id="servicios-grid">
            <!-- Las cards se generan con JS -->
        </div>

        <!-- Mensaje sin resultados -->
        <div class="empty-state" id="empty-state" style="display:none;">
            <p>No hay servicios que coincidan con los filtros aplicados.</p>
            <button onclick="mostrarTodos()" class="btn-ghost">Ver todos los servicios</button>
        </div>
    </div>
</section>

<!-- ========== CTA BANNER ========== -->
<section class="cta-banner" id="contacto">
    <div class="container">
        <h2 class="cta-title">¿Listo para dar el siguiente paso?</h2>
        <p class="cta-desc">Contactanos hoy y recibí una consultoría gratuita para tu proyecto digital.</p>
    </div>
</section>

<!-- ========== FOOTER ========== -->
<footer class="apros-footer">
    <div class="container">
        <div class="footer-inner">
            <a href="#" class="logo">
                <span class="logo-text">APROS prueba tecnica</span>
            </a>
            <p class="footer-copy">© <?php echo date('Y'); ?> APROS. Todos los derechos reservados.</p>
            <div class="footer-links">
                <a href="#">Términos</a>
                <a href="#">Privacidad</a>
                <a href="#contacto">Contacto</a>
            </div>
        </div>
    </div>
</footer>

<script src="<?php echo get_stylesheet_directory_uri(); ?>/servicios-apros.js"></script>
</body>
</html>
