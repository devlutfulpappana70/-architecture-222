<?php
 
add_action( 'pxl_taxonomy_meta_register', 'adsett_tax_options_register' );
function adsett_tax_options_register( $metabox ) {
   
	$panels = [
		'portfolio-category' => [ //taxonomy
			'opt_name'            => 'tax_portfolio_option',
			'display_name'        => esc_html__( 'Adsett Settings', 'adsett' ),
			'show_options_object' => false,
			'sections'  => [
				'tax_portfolio_settings' => [
					'title'  => esc_html__( 'Adsett Settings', 'adsett' ),
					'icon'   => 'el el-refresh',
					'fields' => array(
						array(
				            'id'       => 'tax_portfolio_icon',
				            'type'     => 'pxl_iconpicker',
				            'title'    => esc_html__('Icon Font', 'adsett'),
				        ) 
					)
				]
			]
		],
		    
	];
 
	$metabox->add_meta_data( $panels );
}
 