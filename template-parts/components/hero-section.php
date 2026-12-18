
<?php

$title = $args['title'] ?? '';
$description = $args['description'] ?? '';
$button_text = $args['button_text'] ?? '';
$button_url = $args['button_url'] ?? '';
$image_url = $args['image_url'] ?? '';

?>


<section class=" w-full h-212.5 p-5">
    <div class="bg-cover bg-center h-full rounded-4xl flex items-center justify-center"  style="background-image: url('<?= esc_url($image_url) ?>');">
        

    <div class="flex flex-col max-w-360 w-full">
        
      <?php if (!empty($title)) : ?>
            <h1 class="text-5xl font-bold text-white">
                <?= esc_html($title); ?>
            </h1>,
        <?php endif; ?>

        <?php if (!empty($description)) : ?>
            <p class="mt-4 text-xl text-white">
                <?= esc_html($description); ?>
            </p>
        <?php endif; ?>

        <?php if (!empty($button_text) && !empty($button_url)) : ?>
            <a 
                href="<?= esc_url($button_url); ?>"
                class="inline-block w-fit mt-6 px-6 py-3 bg-white text-blue-500 rounded-lg"
            >
                <?= esc_html($button_text); ?>
            </a>
        <?php endif; ?>



    </div><!--Content div-->
    

    </div> <!--Main div container-->
    
</section>