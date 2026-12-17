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

function proyectar_enqueue_404_scripts() {
    if ( ! is_404() ) {
        return;
    }

    wp_enqueue_script(
        'lottie-web',
        'https://cdnjs.cloudflare.com/ajax/libs/bodymovin/5.12.2/lottie.min.js',
        array(),
        '5.12.2',
        true
    );

    wp_enqueue_script(
        'proyectar-404-animation',
        get_template_directory_uri() . '/assets/js/404.js',
        array( 'lottie-web' ),
        filemtime( get_template_directory() . '/assets/js/404.js' ),
        true
    );
}
add_action( 'wp_enqueue_scripts', 'proyectar_enqueue_404_scripts' );

function proyectar_register_navigation() {
    register_nav_menus( array( 'principal' => 'Menú principal' ) );
}
add_action( 'after_setup_theme', 'proyectar_register_navigation' );

function proyectar_fallback_menu( $args ) {
    $links = array(
        'Inicio'    => home_url( '/' ),
        'Servicios' => home_url( '/#servicios' ),
        'Blog'      => home_url( '/blog/' ),
        'Contacto'  => home_url( '/contacto/' ),
    );
    echo '<ul class="' . esc_attr( $args['menu_class'] ) . '">';
    foreach ( $links as $label => $url ) {
        $class = 'Contacto' === $label ? ' class="menu-item menu-item-contacto"' : ' class="menu-item"';
        echo '<li' . $class . '><a href="' . esc_url( $url ) . '">' . esc_html( $label ) . '</a></li>';
    }
    echo '</ul>';
}

function proyectar_enqueue_navigation_script() {
    wp_enqueue_script(
        'proyectar-navigation',
        get_template_directory_uri() . '/assets/js/navigation.js',
        array(),
        filemtime( get_template_directory() . '/assets/js/navigation.js' ),
        true
    );
}
add_action( 'wp_enqueue_scripts', 'proyectar_enqueue_navigation_script' );
