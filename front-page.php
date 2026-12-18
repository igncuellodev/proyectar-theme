<?php get_header(); ?>

<main class="w-full">

<?php
get_template_part(
    'template-parts/components/hero-section',
    null,
    [
        'title' => 'Consultoría SAP Business One para empresas.',
        'description' => 'Creamos experiencias digitales modernas.',
        'button_text' => 'Ver proyectos',
        'button_url' => '/proyectos',
        'image_url' => get_template_directory_uri() . '/assets/images/webp/hero-image.webp'
    ]
);
?>
      





        <?php the_content(); ?>
</main>

<?php get_footer(); ?>
