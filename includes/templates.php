<?php
if ( ! defined( 'ABSPATH' ) ) { exit; }

add_filter( 'single_template', function( $template ) {
	if ( is_singular( 'eventos' ) ) {
		$t = GE_PATH . 'templates/single-eventos.php';
		if ( is_readable( $t ) ) return $t;
	}
	return $template;
} );