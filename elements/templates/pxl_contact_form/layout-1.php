<?php 
    $cf_style = $widget->get_settings( 'style' );
?>
<div class="pxl-cf7-wrap relative <?php echo esc_attr($cf_style); ?>">
    <?php echo do_shortcode('[contact-form-7 id="'.esc_attr( $settings['form_id']).'"]'); ?> 
</div>