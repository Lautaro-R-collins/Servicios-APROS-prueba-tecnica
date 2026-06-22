<?php
/**
 * index.php — Apros Servicios Theme
 *
 * Template fallback requerido por WordPress.
 * Se usa cuando ningún otro template específico aplica.
 * Redirige al home del sitio.
 *
 * @package apros-servicios
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

// Redirigir al home si se accede sin un template específico
wp_redirect( home_url() );
exit;
