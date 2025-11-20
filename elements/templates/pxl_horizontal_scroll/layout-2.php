<?php 
extract($settings);
$revesal_cls = $revesal == 'true' ? 'revesal' : '';

if(empty($img_size)) {
    $img_size = 'full';
}
 
$df_color_cls = !empty($title_color) ? 'df-color' : '';
?>

<div class="pxl-horizontal-scroll <?php echo esc_attr($revesal_cls) ?> <?php echo esc_attr($df_color_cls) ?> layout-<?php echo esc_attr($layout)?>">
	<?php if(!empty($title)): ?>
		<div class="scroll-trigger scroll-text"><?php pxl_print_html($title); ?></div>
	<?php endif; ?>
</div>