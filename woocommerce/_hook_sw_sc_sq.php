<?php
 
if( get_option( 'woosc_button_text_change', 'yes' ) === 'yes'){
	update_option( 'woosc_button_text_change', 'no' );
}
add_filter( 'woosw_button_position_archive', function() {
    return 'woosmart';
} );
add_filter( 'woosc_button_position_archive', function() {
    return 'woosmart';
} );
add_filter( 'woosq_button_position', function() {
    return 'woosmart';
} );

 
add_filter( 'woosw_button_position_single', function() {
    return 'woosmart';
} );
add_filter( 'woosc_button_position_single', function() {
    return 'woosmart';
} );
 
 
add_filter( 'woosw_button_html', 'adsett_change_wishlist_button_html', 10, 3 );
function adsett_change_wishlist_button_html($output, $id, $attrs){

	$key = isset( $_COOKIE['woosw_key'] ) ? $_COOKIE['woosw_key'] : '#';
	$added_products = [];
	if ( get_option( 'woosw_list_' . $key ) ) {
		$added_products = get_option( 'woosw_list_' . $key );
	}
	$class = 'woosw-btn woosw-btn-' . esc_attr( $attrs['id'] );
	$text = esc_html__( 'Wishlist', 'adsett' );
	if ( array_key_exists( $id, $added_products ) ) {
		$class .= ' woosw-added';
		$text = esc_html__( 'Browse wishlist', 'adsett' );
	}
	if ( get_option( 'woosw_button_class', '' ) !== '' ) {
		$class .= ' ' . esc_attr( get_option( 'woosw_button_class' ) );
	}
 
	$output = '<button class="woosmart-btn ' . esc_attr( $class ) . ' pxl-ttip tt-left" data-id="' . esc_attr( $id ) . '"><span class="tt-txt">'.$text.'</span></button>';
	  
	return $output;
}

add_filter( 'woosw_button_text_added', 'adsett_change_wishlist_button_text_added');
function adsett_change_wishlist_button_text_added(){
	return '<span class="tt-txt">'.esc_html__( 'Browse wishlist', 'adsett' ).'</span>';
}

add_filter( 'woosq_button_html', 'adsett_change_quickview_button_html', 10, 2 );
function adsett_change_quickview_button_html($output, $id){
	$button_class = trim( 'woosq-btn woosq-btn-' . esc_attr( $id ) . ' ' . get_option( 'woosq_button_class' ). ' pxl-ttip tt-left' );
	$output = '<button class="woosmart-btn ' . esc_attr( $button_class ) . '" data-id="' . esc_attr( $id ) . '" data-effect="mfp-3d-unfold" data-context="default"><span class="tt-txt">'.esc_html__( 'Quick view', 'adsett' ).'</span></button>';
	return $output;
}

add_filter( 'woosc_button_html', 'adsett_change_compare_button_html', 10, 2 );
function adsett_change_compare_button_html($output, $id){
	$output = '<button class="woosmart-btn woosc-btn woosc-btn-' . esc_attr( $id ) . ' ' . get_option( 'woosc_button_class' ) . ' pxl-ttip tt-left" data-id="' . esc_attr( $id ) . '"><span class="tt-txt">'.esc_html__( 'Compare', 'adsett' ).'</span></button>';
	return $output;
}
 
 


