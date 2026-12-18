
<?php

$title = $args['title'] ?? '';
$description = $args['description'] ?? '';
$button_text = $args['button_text'] ?? '';
$button_text2 = $args['button_text_2'] ?? '';
$button_url = $args['button_url'] ?? '';
$button_url2 = $args['button_url2'] ?? '';
$image_url = $args['image_url'] ?? '';
$sap_image = $args['sap_image'] ?? '';

?>


<section class=" w-full h-212.5 p-5">
    <div class="bg-cover bg-center h-full rounded-4xl flex items-center justify-center"  style="background-image: url('<?= esc_url($image_url) ?>');">
        

    <div class="flex flex-col max-w-360 w-full">
        <div class="max-w-200 w-full">
        <?php if (!empty($title)) : ?>
            <h1 class="text-6xl font-bold text-white leading-20">
                <?= esc_html($title); ?>
            </h1>,
        <?php endif; ?>

         <?php if (!empty($description)) : ?>
            <p class="text-2xl text-ether-600 w-full max-w-182.5">
                <?= esc_html($description); ?>
            </p>
        <?php endif; ?>

        <div>


        <div class="flex gap-6 mt-8">
            <?php if (!empty($button_text) && !empty($button_url)) : ?>
            <a 
                href="<?= esc_url($button_url); ?>"
                class="inline-block w-fit mt-6 px-6 py-3 bg-ether-500 text-pulse-700 rounded-full"
            >
                <?= esc_html($button_text); ?>
            </a>
        <?php endif; ?>

        <?php if (!empty($button_text2) && !empty($button_url2)) : ?>
            <a 
                href="<?= esc_url($button_url2); ?>"
                class="inline-block w-fit mt-6 px-6 py-3 bg-pulse-700 text-ether-500 rounded-full"
            >
                <?= esc_html($button_text2); ?>
            </a>
        <?php endif; ?>

        </div><!--Buttons div-->

        <?php if(!empty($sap_image)) : ?>
            <div class="flex mt-20 text-ether-50 gap-6 items-center">
                <img src=<?= esc_url($sap_image); ?> alt="">
                <span class="bg-pulse-500 w-px h-full"></span> 
                <p class="w-[195px]">Consultoría técnica para empresas en crecimiento</p>
        </div>

        <?php endif ?>    


            
        </div><!--text and button div-->

      

        </div> <!--Text-div-->
        




    </div><!--Content div-->
    

    </div> <!--Main div container-->
    
</section>