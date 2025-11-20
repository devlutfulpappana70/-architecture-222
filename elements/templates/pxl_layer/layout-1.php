<?php 
 
$data_parallax =  adsett_get_parallax_effect($settings);

?>
<div class="pxl-layer d-inline-flex absolute" data-parallax="<?php echo esc_attr($data_parallax);?>">
    <?php if(!empty($settings['layer_img']['url']) ) : ?>
        <img src="<?php echo esc_url($settings['layer_img']['url'])?>" class="layer-img" alt="Layer Effect">
    <?php endif; ?>
</div>

