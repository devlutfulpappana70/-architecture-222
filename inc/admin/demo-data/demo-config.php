<?php

$uri = get_template_directory_uri() . '/inc/admin/demo-data/demo-imgs/';
$pxl_server_info = apply_filters( 'pxl_server_info', ['demo_url' => 'https://demo.casethemes.net/adsett/'] ) ; 
// Demos
$demos = array(
	// Elementor Demos
	'adsett' => array(
		'title'       => 'Adsett',	
		'description' => '',
		'screenshot'  => $uri . 'adsett.jpg',
		'preview'     => $pxl_server_info['demo_url'],
	),	 
);