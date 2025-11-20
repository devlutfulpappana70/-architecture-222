<?php
/**
* The Adsett_Admin_Dashboard base class
*/

if( !defined( 'ABSPATH' ) )
	exit; 

class Adsett_Admin_Dashboard extends Adsett_Admin_Page {

	public function __construct() {
		$this->id = 'pxlart';
		$this->page_title = adsett()->get_name();
		$this->menu_title = adsett()->get_name();
		$this->position = '50';

		parent::__construct();
	}

	public function display() {
		include_once( get_template_directory() . '/inc/admin/views/admin-dashboard.php' );
	}
 
	public function save() {

	}
}
new Adsett_Admin_Dashboard;
