<?php
if ( ! defined( 'ABSPATH' ) ) { exit; }

// Inserir coluna depois do Título
add_filter( 'manage_eventos_posts_columns', function ( $cols ) {
	$new = [];
	foreach ( $cols as $key => $label ) {
		$new[ $key ] = $label;
		if ( 'title' === $key ) {
			$new['data_evento'] = __( 'Data', 'gestor-eventos' );
		}
	}
	return $new;
} );


add_action( 'manage_eventos_posts_custom_column', function ( $col, $post_id ) {
	static $has_acf = null;
	if ( $has_acf === null ) {
		$has_acf = function_exists( 'get_field' );
	}

	if ( 'data_evento' === $col ) {
		$raw = $has_acf ? get_field( 'data_evento', $post_id ) : get_post_meta( $post_id, 'data_evento', true );

		if ( $raw && strlen( $raw ) === 8 ) {
			$ts = strtotime( substr( $raw, 0, 4 ) . '-' . substr( $raw, 4, 2 ) . '-' . substr( $raw, 6, 2 ) );
			$fmt = get_option( 'date_format', 'd/m/Y' );
			echo esc_html( $ts ? wp_date( $fmt, $ts ) : $raw );
		} else {
			echo esc_html( '—' );
		}
	}

	if ( 'local_evento' === $col ) {
		$local = $has_acf ? get_field( 'local_evento', $post_id ) : get_post_meta( $post_id, 'local_evento', true );
		echo $local ? esc_html( $local ) : esc_html( '—' );
	}
}, 10, 2 );

// Tornar a coluna "Data" ordenável
add_filter( 'manage_edit-eventos_sortable_columns', function ( $cols ) {
	$cols['data_evento'] = 'data_evento';
	return $cols;
} );

// Ajustar a query quando ordena por "Data"
add_action( 'pre_get_posts', function ( $q ) {
	if ( ! is_admin() || ! $q->is_main_query() ) return;
	if ( 'eventos' !== $q->get( 'post_type' ) ) return;

	if ( 'data_evento' === $q->get( 'orderby' ) ) {
		$q->set( 'meta_key', 'data_evento' );
		$q->set( 'meta_type', 'NUMERIC' );
		$q->set( 'orderby', 'meta_value_num' );
	}
} );


