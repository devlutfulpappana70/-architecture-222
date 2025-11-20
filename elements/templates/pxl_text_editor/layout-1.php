<?php

extract($settings);
  
$editor_content = $widget->get_settings_for_display( 'text_editor' );
$editor_content = $widget->parse_text_editor( $editor_content );

 
$border_left = $border_left == 'true' ? 'border-left' : '';

$widget->add_render_attribute( 'text_editor_wrap', 'id', pxl_get_element_id($settings));
$widget->add_render_attribute( 'text_editor_wrap', 'class', ['pxl-text-editor-wrap d-flex', $border_left]);



$widget->add_render_attribute( 'text_editor', 'class', [ 'pxl-text-editor', 'elementor-clearfix' ] );
$widget->add_inline_editing_attributes( 'text_editor', 'advanced' );


if(isset($text_stroke) && $text_stroke == true)
	$widget->add_render_attribute( 'text_editor', 'class', 'pxl-text-stroke' );
 
if(!empty($pxl_parallax)){
    $parallax_settings = json_encode([
        $pxl_parallax => $parallax_value
    ]);
    $widget->add_render_attribute( 'text_editor_wrap', 'data-parallax', $parallax_settings );
}

?>
<div <?php pxl_print_html($widget->get_render_attribute_string( 'text_editor_wrap' )); ?> >
	<div <?php echo ''.$widget->get_render_attribute_string( 'text_editor' ); ?>>
		<?php pxl_print_html($editor_content); ?>		
	</div>
</div>