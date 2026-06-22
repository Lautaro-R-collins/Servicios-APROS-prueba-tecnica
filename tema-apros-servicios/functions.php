<?php
/**
 * functions.php — Apros Servicios Theme
 *
 * Registra y encola los assets (CSS y JS) del tema usando
 * las funciones nativas de WordPress. Esta es la forma correcta
 * de incluir estilos y scripts en un tema WordPress.
 *
 * @package apros-servicios
 * @version 1.0.0
 */

// Evitar acceso directo al archivo
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Soporte básico del tema.
 * Se ejecuta en el hook 'after_setup_theme'.
 */
function apros_theme_setup() {
    // Soporte para título dinámico en <head>
    add_theme_support( 'title-tag' );

    // Soporte para imágenes destacadas en páginas y entradas
    add_theme_support( 'post-thumbnails' );

    // Soporte para HTML5 en formularios de búsqueda, comentarios, etc.
    add_theme_support( 'html5', array(
        'search-form',
        'comment-form',
        'comment-list',
        'gallery',
        'caption',
        'style',
        'script',
    ) );
}
add_action( 'after_setup_theme', 'apros_theme_setup' );


/**
 * Registrar y encolar CSS y JS del tema.
 *
 * Se usa wp_enqueue_scripts (no wp_enqueue_style directamente)
 * para que WordPress gestione el orden y las dependencias.
 */
function apros_enqueue_assets() {

    // ── CSS ──────────────────────────────────────────────────────────────
    // Fuente Outfit desde Google Fonts
    wp_enqueue_style(
        'apros-google-fonts',
        'https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800;900&display=swap',
        array(),    // Sin dependencias
        null        // Sin versión (URL externa)
    );

    // Estilos principales de la landing
    wp_enqueue_style(
        'apros-servicios-styles',                           // Handle único
        get_template_directory_uri() . '/assets/css/servicios-apros.css',
        array( 'apros-google-fonts' ),                      // Depende de la fuente
        wp_get_theme()->get( 'Version' )                    // Versión del tema para cache-busting
    );

    // ── JavaScript ───────────────────────────────────────────────────────
    // Script principal de la landing (filtros, ordenamiento, render de cards)
    wp_enqueue_script(
        'apros-servicios-script',                           // Handle único
        get_template_directory_uri() . '/assets/js/servicios-apros.js',
        array(),            // Sin dependencias (vanilla JS, no necesita jQuery)
        wp_get_theme()->get( 'Version' ),                   // Versión para cache-busting
        array(
            'strategy'  => 'defer',     // Carga diferida para mejor performance
            'in_footer' => true,        // Carga al final del body
        )
    );
}
add_action( 'wp_enqueue_scripts', 'apros_enqueue_assets' );
