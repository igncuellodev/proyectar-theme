<?php 
$metric = $args['metric'];
$description = $args['description'];
$span_content = $args['span-content'] ?? '';
?>


<div class="flex flex-col gap-6 border border-ether-600 rounded-2xl px-6 py-10">
    <?php if(empty($span_content)) : ?>
    <h3 class="text-[72px] font-semibold text-pulse-500 leading-15"> <?= esc_html($metric); ?> </h3>
    <?php endif; ?>


    <?php if(!empty($span_content)) : ?>
        <div class="flex gap-3 items-end">
            <h3 class="text-[72px] text-pulse-500 font-semibold leading-15"><?= esc_html($metric); ?> </h3> <span class="text-pulse-500 text-4xl"><?= esc_html($span_content) ?></span></h3></h3>
        </div>
    <?php endif; ?>
    <p class="text-lg  text-core-500"><?= esc_html($description); ?></p>
</div>