<?php get_header(); ?>

<main class="w-full flex flex-col items-center justify-center">

<?php
get_template_part(
    'template-parts/components/sections/hero-section',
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



<section class="max-w-360 w-full mt-32">
        <div class="flex flex-col justify-center items-center gap-6">
                <h2 class="text-5xl text-center font-semibold text-core-500">Más experiencia. <span class="text-pulse-500">Mejores decisiones.</span></h2>
                <p class="text-xl text-center w-175 text-core-300 leading-10">Conocemos los desafíos de la gestión empresarial y aportamos soluciones SAP Business One adaptadas a cada etapa de tu negocio.</p>
        </div>

        <div class="grid grid-cols-3 mt-20 gap-6">
                <?php 
                get_template_part(
                        'template-parts/components/cards/metric-card', null,

                        ['metric' => '360°','description' => 'Visión integral de tu operación con soluciones de implementación, soporte y evolución de SAP Business One.']
                )?>
                 <?php 
                get_template_part(
                        'template-parts/components/cards/metric-card', null,

                        ['metric' => '+13','description' => 'De trayectoria en consultoría SAP B1 y 6 años acompañando a empresas en sus desafíos tecnológicos.', 'span-content' => 'años']
                )?>

                <?php 
                get_template_part(
                        'template-parts/components/cards/metric-card', null,

                        ['metric' => '2','description' => 'Presencia en Chile y Colombia.', 'span-content' => 'países']
                )?>

        
        </div>

</section>


<section class="h-157.5 w-full bg-zinc-900 mt-32 flex justify-center items-center flex-col">
        <div class="max-w-183 w-full flex flex-col items-center gap-8">
           <h2 class="text-5xl text-center text-ether-500 font-semibold leading-16">Cuando cada parte encuentra su dirección, <span class="text-pulse-500">todo fluye</span></h2> 
           <p class="text-center text-lg text-ether-500">La eficiencia de una empresa depende de cómo se conectan sus procesos, personas e información. Integrarlos permite reducir fricciones, mejorar la visibilidad y lograr una gestión más ágil y ordenada.</p>
        </div>

</section>


<section class="w-full  mt-32 min-h-350 flex flex-col items-center">

<div class="max-w-230 w-full flex flex-col items-center gap-8">
           <h2 class="text-5xl text-center text-core-500 font-semibold leading-16">Soluciones que <span class="text-pulse-500">impulsan</span> tu negocio.</h2>
           <p class="text-center text-lg text-core-500">La eficiencia de una empresa depende de cómo se conectan sus procesos, personas e información. Integrarlos permite reducir fricciones, mejorar la visibilidad y lograr una gestión más ágil y ordenada.</p>
</div>

<div class="max-w-360 w-full grid grid-cols-2 mt-20 gap-6">
        <?php 
        get_template_part(
                'template-parts/components/cards/service-card', null,
                [
                   'icon-url' => get_template_directory_uri() . '/assets/images/svg/implementacion-icon.svg',
                   'card-title' => 'Implementación SAP Business One para pymes',
                   'card-description' => 'Integramos las áreas de tu empresa en un sistema de gestión que te permite organizar procesos y mejorar el control.',
                   'dark' => TRUE,
                ]
        )
        ?>


        <?php 
        get_template_part(
                'template-parts/components/cards/service-card', null,
                [
                   'icon-url' => get_template_directory_uri() . '/assets/images/svg/implementacion-icon.svg',
                   'card-title' => 'Consultoría y soporte SAP Business One',
                   'card-description' => 'Optimiza tu ERP y asegura la continuidad de tu operación',
                   'dark' => FALSE,
                ]
        )
        ?>

          <?php 
        get_template_part(
                'template-parts/components/cards/service-card', null,
                [
                   'icon-url' => get_template_directory_uri() . '/assets/images/svg/implementacion-icon.svg',
                   'card-title' => 'Juan',
                   'card-description' => 'Optimiza tu ERP y asegura la continuidad de tu operación',
                   'dark' => TRUE,
                ]
        )
        ?>


        <?php 
        get_template_part(
                'template-parts/components/cards/service-card', null,
                [  
                   'icon-url' => get_template_directory_uri() . '/assets/images/svg/implementacion-icon.svg',
                   'card-title' => 'Juan',
                   'dark' => FALSE,
                ]
        )
        ?>




      


</div>

</section>






      





        <?php the_content(); ?>
</main>

<?php get_footer(); ?>
