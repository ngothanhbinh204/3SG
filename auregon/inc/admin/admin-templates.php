<?php

if( !defined( 'ABSPATH' ) )
	exit; 

class Auregon_Admin_Templates extends Auregon_Base{

	public function __construct() {
		$this->add_action( 'admin_menu', 'register_page', 20 );
	}
 
	public function register_page() {
		add_submenu_page(
			'pxlart',
		    esc_html__( 'Templates', 'auregon' ),
		    esc_html__( 'Templates', 'auregon' ),
		    'manage_options',
		    'edit.php?post_type=pxl-template',
		    false
		);
	}
}
new Auregon_Admin_Templates;
