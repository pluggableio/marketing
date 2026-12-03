<?php
/**
 * Loaded by Composer along with the host plugin's autoloader, so hosts need no code of their own.
 *
 * No exit() here: Composer also includes this file for command line tools that run without WordPress.
 */
if ( defined( 'ABSPATH' ) && function_exists( 'add_action' ) ) {
	add_action( 'plugins_loaded', function () {
		if ( is_admin() ) {
			new \Pluggable\Marketing\Placement();
		}
	} );
}
