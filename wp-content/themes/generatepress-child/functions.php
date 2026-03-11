<?php
// Exit if accessed directly
if ( !defined( 'ABSPATH' ) ) exit;

// BEGIN ENQUEUE PARENT ACTION
// AUTO GENERATED - Do not modify or remove comment markers above or below:

if ( !function_exists( 'chld_thm_cfg_locale_css' ) ):
    function chld_thm_cfg_locale_css( $uri ){
        if ( empty( $uri ) && is_rtl() && file_exists( get_template_directory() . '/rtl.css' ) )
            $uri = get_template_directory_uri() . '/rtl.css';
        return $uri;
    }
endif;
add_filter( 'locale_stylesheet_uri', 'chld_thm_cfg_locale_css' );

// END ENQUEUE PARENT ACTION


#############################################################################################
// Encolar función para css (para el estilo del hijo de una parte concreta. Para la portada)
############################################################################################

function mi_tienda_styles() {
    wp_enqueue_style(
        'productoportada-css',
        get_stylesheet_directory_uri() . '/assets/css/productoportada.css',
        array('generate-style'),
        '1.0',
        'all'
    );
}
add_action('wp_enqueue_scripts', 'mi_tienda_styles');
