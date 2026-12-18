<?php 
$card_title = $args['card-title'];
$card_description = $args['card-description'] ?? '';
$card_button = $args['card-button'] ?? '';
$image_url_dark = get_template_directory_uri() . '/assets/images/svg/bg-wave-dark.svg';
$image_url_clear = get_template_directory_uri() . '/assets/images/svg/wavelines.svg';
$dark = $args['dark'] ?? FALSE;
$icon_url = $args['icon-url'] ?? '';
?>

<div class="w-full p-6 bg-cover bg-center min-h-100 rounded-4xl" style=
"<?php if($dark == TRUE) : ?>background-image: url('<?= esc_url($image_url_dark) ?>) ; <?php else : ?> background-image: url('<?= esc_url($image_url_clear) ?>)  <?php endif ?>">
        <span><img src="<?= esc_url($icon_url) ?>" alt=""></span>

        <div class="w-full max-w-160">
             <h3 class="text-[32px] w-full text-core-500 font-semibold max-w-125 <?php if($dark == TRUE) : ?>text-ether-50<?php endif ?>"><?= esc_html($card_title)?></h3>
             <p class="text-lg <?php if($dark == TRUE) : ?>text-ether-50<?php endif ?>"><?= esc_html($card_description)?></p>
        </div>


</div>