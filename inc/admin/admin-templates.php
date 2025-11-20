<?php

if( !defined( 'ABSPATH' ) )
	exit; 

class Adsett_Admin_Templates extends Adsett_Base{

	public function __construct() {
		$this->add_action( 'admin_menu', 'register_page', 20 );
	}
 
	public function register_page() {
		add_submenu_page(
			'pxlart',
		    esc_html__( 'Templates', 'adsett' ),
		    esc_html__( 'Templates', 'adsett' ),
		    'manage_options',
		    'edit.php?post_type=pxl-template',
		    false
		);
	}
}
new Adsett_Admin_Templates;
