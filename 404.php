<?php get_header(); ?>

<main class="w-full min-h-screen flex items-center justify-center px-6 py-12 sm:px-10 lg:px-16">
    <section class="w-full max-w-360 grid grid-cols-1 mt-20 items-center gap-10 md:grid-cols-2 md:gap-12">
        <div class="flex flex-col items-start gap-6 md:gap-8">
            <h1 class="text-5xl font-bold text-pulse-700 sm:text-6xl lg:text-8xl">¿Te perdiste?</h1>
            <p class="text-xl leading-relaxed text-core-500 sm:text-2xl lg:text-4xl lg:leading-14">Al parecer, no podemos encontrar la página que estás buscando</p>
            <a class="button-base mt-2 inline-flex" href="<?php echo esc_url( home_url( '/' ) ); ?>">Volver al inicio</a>
        </div>

        <div
            id="lottie-404"
            class="w-full max-w-xl justify-self-center"
            data-animation="<?php echo esc_url( get_template_directory_uri() . '/assets/lottie/404.json' ); ?>"
            aria-hidden="true"
        ></div>
    </section>
</main>

<?php get_footer(); ?>
