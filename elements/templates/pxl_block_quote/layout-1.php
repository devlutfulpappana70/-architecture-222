<?php
$bq_content = !empty($settings['bq_content']) ? $settings['bq_content'] : '';
$bq_client_name = !empty($settings['bq_client_name']) ? $settings['bq_client_name'] : '';
?>

<div class="pxl-block-quote-wrap d-flex">
    <blockquote class="wp-block-quote pxl-block-quote">
        <?php pxl_print_html($bq_content); ?>
        <?php if(!empty($bq_client_name)): ?>
        <div class="clearfix"></div>
        <cite><?php pxl_print_html($bq_client_name); ?></cite>
        <?php endif; ?>
    </blockquote>        
</div>
