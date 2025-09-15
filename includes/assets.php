<?php
if ( ! defined( 'ABSPATH' ) ) { exit; }

add_action( 'wp_enqueue_scripts', function () {
	$needs = is_singular( 'eventos' );

	if ( ! $needs ) {
		$obj = get_queried_object();
		if ( $obj && ! empty( $obj->post_content ) && has_shortcode( (string) $obj->post_content, 'eventos_futuros' ) ) {
			$needs = true;
		}
	}

	if ( $needs ) {
		wp_enqueue_script( 'ge-tailwind', 'https://cdn.tailwindcss.com', [], null, false );
	}
}, 20 );
