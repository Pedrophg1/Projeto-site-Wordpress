<?php

if ( ! is_admin() ) {
	require_once get_theme_root() . '/codise-local/functions.php';
}

add_action( 'wp_enqueue_scripts', function () {
	$astra_styles = array(
		'astra-parent-style',
		'astra-theme-css',
		'astra-addon-css',
		'astra-google-fonts',
	);

	foreach ( $astra_styles as $handle ) {
		wp_dequeue_style( $handle );
		wp_deregister_style( $handle );
	}

	$astra_scripts = array(
		'astra-theme-js',
		'astra-addon-js',
	);

	foreach ( $astra_scripts as $handle ) {
		wp_dequeue_script( $handle );
		wp_deregister_script( $handle );
	}
}, 100 );