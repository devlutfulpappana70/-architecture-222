<?php
 
extract($settings);

$default_size = 'full';
if(!empty($img_size)) {
	$default_size = $img_size;
}
$before_img = pxl_get_image_by_size( array(
	'attach_id'  => $before_image['id'],
	'thumb_size' => $default_size,
));
$before_thumbnail = $before_img['thumbnail']; 

$after_img = pxl_get_image_by_size( array(
	'attach_id'  => $after_image['id'],
	'thumb_size' => $default_size,
));
$after_thumbnail = $after_img['thumbnail']; ?>

<?php if(!empty($before_image['id']) && !empty($after_image['id'])) : ?>
	<div class="pxl-image-before-after1">
		<div class="twentytwenty-container">
	    	<?php echo wp_kses_post($before_thumbnail); ?>
	    	<?php echo wp_kses_post($after_thumbnail); ?>
	    </div>
	    <div class="before-after-text">
	    	<div class="item-text before-text"><?php echo esc_attr($before_text); ?></div>
	    	<div class="item-text after-text"><?php echo esc_attr($after_text); ?></div>
	    </div>
	</div>
<?php endif; ?>