<?php

function proyectar_enqueue_page_styles() {
    wp_enqueue_style(
        'proyectar-tailwind',
        get_template_directory_uri() . '/assets/css/tailwind.css',
        array(),
        file_exists( get_template_directory() . '/assets/css/tailwind.css' ) ? filemtime( get_template_directory() . '/assets/css/tailwind.css' ) : null
    );


    wp_enqueue_style(
        'proyectar-lexend',
        'https://fonts.googleapis.com/css2?family=Lexend:wght@100..900&display=swap',
        array(),
        null
    );

    wp_enqueue_style(
        'proyectar-global',
        get_template_directory_uri() . '/assets/css/global.css',
        array( 'proyectar-tailwind', 'proyectar-lexend' ),
        filemtime( get_template_directory() . '/assets/css/global.css' )
    );

    if ( is_front_page() ) {
        wp_enqueue_style(
            'proyectar-front-page',
            get_template_directory_uri() . '/assets/css/front-page.css',
            array( 'proyectar-global' )
        );
    }

    if ( is_404() ) {
        wp_enqueue_style(
            'proyectar-404',
            get_template_directory_uri() . '/assets/css/404.css',
            array( 'proyectar-global' )
        );
    }
}
add_action( 'wp_enqueue_scripts', 'proyectar_enqueue_page_styles' );
