<?php get_header(); ?>

<main class="w-full">

<?php
get_template_part(
    'template-parts/components/hero-section',
    null,
    [
        'title' => 'Consultoría SAP Business One para empresas.',
        'description' => 'Implementación, soporte y optimización de tu ERP, con atención especializada en Chile y Colombia.',
        'button_text' => 'Ya utilizo SAP B1',
        'button_url' => '/proyectos',
        'button_text_2' => 'Quiero implementar SAP B1',
        'button_url2' => '/servcios',
        'image_url' => get_template_directory_uri() . '/assets/images/webp/hero-image.webp',
        'sap_image' => get_template_directory_uri() . '/assets/images/svg/image-sap.svg'
    ]
);
?>
      





        <?php the_content(); ?>
</main>

<?php get_footer(); ?>
