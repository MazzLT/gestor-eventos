<?php
if ( ! defined( 'ABSPATH' ) ) { exit; }


function ge_shortcode_eventos_futuros( $atts = [] ) {
	$atts   = shortcode_atts( [ 'limite' => 9 ], $atts, 'eventos_futuros' );
	$limite = max( 1, absint( $atts['limite'] ) );
	$hoje   = current_time( 'Ymd' );

	$q = new WP_Query( [
		'post_type'           => 'eventos',
		'posts_per_page'      => $limite,
		'meta_key'            => 'data_evento',
		'orderby'             => 'meta_value_num',
		'order'               => 'ASC',
		'meta_query'          => [[
			'key'     => 'data_evento',
			'value'   => $hoje,
			'compare' => '>=',
			'type'    => 'NUMERIC',
		]],
		'ignore_sticky_posts' => true,
		'no_found_rows'       => true,
	] );

	ob_start();

	echo '<div class="max-w-6xl mx-auto px-4 py-10">';

	echo '<div class="mb-6 flex items-end justify-between gap-4">';
		echo '<h2 class="text-2xl font-bold">' . esc_html__( 'Eventos Futuros', 'gestor-eventos' ) . '</h2>';
		echo '<span class="inline-flex items-center rounded-full border border-slate-200 px-3 py-1 text-sm text-slate-700">';
			echo esc_html( sprintf(
				_n( '%s evento', '%s eventos', $q->post_count, 'gestor-eventos' ),
				number_format_i18n( $q->post_count )
			) );
		echo '</span>';
	echo '</div>';

	if ( $q->have_posts() ) {
		echo '<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">';
		while ( $q->have_posts() ) {
			$q->the_post();
			echo ge_render_event_card( get_the_ID() );
		}
		echo '</div>';
	} else {
		echo '<p class="text-slate-600">' . esc_html__( 'Não há eventos futuros neste momento.', 'gestor-eventos' ) . '</p>';
	}

	echo '</div>';

	wp_reset_postdata();
	return ob_get_clean();
}
add_shortcode( 'eventos_futuros', 'ge_shortcode_eventos_futuros' );
