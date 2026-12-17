<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo( 'charset' ); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <?php wp_head(); ?>
</head>
<body <?php body_class( 'w-full flex justify-center flex-col items-center' ); ?>>
<?php wp_body_open(); ?>


<header class="w-full flex justify-center items-center fixed top-12">
    <nav class="max-w-[800px] border border-core-50 flex justify-between items-center w-full rounded-full p-2 bg-white">
        <a href="/"><img src=<?php echo esc_url(get_theme_file_uri("assets/images/svg/proyectar-logo.svg")) ?> width="120" alt="Proyectar logo"></a>
        <ul class="m-0 flex list-none items-center gap-6 p-0 [&>li]:flex [&>li]:items-center [&>li>a]:inline-flex [&>li>a]:items-center">
            <li><a class="text-[14px]" href="/">Inicio</a></li>
            <li class="text-[14px]">Servicios</li>
            <li><a class="text-[14px]" href="/blog">Blog</a></li>
            <li><a class="text-[14px] bg-pulse-700 py-2 px-6 rounded-full text-ether-50" href="/contacto">Contacto</a></li>
        </ul>

    </nav>
    
</header>
