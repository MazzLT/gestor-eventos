<?php
if ( ! defined( 'ABSPATH' ) ) { exit; }


add_action( 'acf/init', function () {
	if ( ! function_exists( 'acf_add_local_field_group' ) ) {
		return; // ACF não está ativo
	}

	acf_add_local_field_group( [
		'key'                   => 'group_ge_eventos',
		'title'                 => __( 'Detalhes do Evento', 'gestor-eventos' ),
		'fields'                => [
			[
				'key'            => 'field_ge_data_evento',
				'label'          => __( 'Data do evento', 'gestor-eventos' ),
				'name'           => 'data_evento',
				'type'           => 'date_picker',
				'display_format' => 'd/m/Y',
				'return_format'  => 'Ymd',
				'first_day'      => 1,
				'required'       => 1,
				'wrapper'        => [ 'width' => '33' ],
			],
			[
				'key'         => 'field_ge_local_evento',
				'label'       => __( 'Local', 'gestor-eventos' ),
				'name'        => 'local_evento',
				'type'        => 'text',
				'required'    => 1,
				'placeholder' => __( 'Ex.: Porto, Casa da Música', 'gestor-eventos' ),
				'maxlength'   => 180,
				'wrapper'     => [ 'width' => '33' ],
			],
			[
				'key'         => 'field_ge_organizador_evento',
				'label'       => __( 'Organizador', 'gestor-eventos' ),
				'name'        => 'organizador_evento',
				'type'        => 'text',
				'required'    => 1, // obrigatório
				'placeholder' => __( 'Ex.: Câmara Municipal do Porto', 'gestor-eventos' ),
				'maxlength'   => 180,
				'wrapper'     => [ 'width' => '33' ],
			],
		],
		'location' => [
			[
				[
					'param'    => 'post_type',
					'operator' => '==',
					'value'    => 'eventos',
				],
			],
		],
		'active'   => true,
	] );
} );


add_action( 'admin_notices', function () {

	// Só no admin e apenas para quem pode ativar plugins
	if ( ! is_admin() || ( defined( 'DOING_AJAX' ) && DOING_AJAX ) || ! current_user_can( 'activate_plugins' ) ) {
		return;
	}

	// Se ACF está ativo, não mostrar
	if ( function_exists( 'acf_add_local_field_group' ) || class_exists( 'ACF' ) ) {
		return;
	}

	// Descobrir se o ACF está instalado para mostrar "Ativar" em vez de "Instalar"
	require_once ABSPATH . 'wp-admin/includes/plugin.php';

	$plugin_file  = 'advanced-custom-fields/acf.php';
	$is_installed = file_exists( WP_PLUGIN_DIR . '/' . $plugin_file );
	$is_active    = function_exists( 'is_plugin_active' ) && is_plugin_active( $plugin_file );

	$install_url  = wp_nonce_url(
		self_admin_url( 'update.php?action=install-plugin&plugin=advanced-custom-fields' ),
		'install-plugin_advanced-custom-fields'
	);
	$activate_url = wp_nonce_url(
		self_admin_url( 'plugins.php?action=activate&plugin=' . $plugin_file ),
		'activate-plugin_' . $plugin_file
	);

	echo '<div class="notice notice-error"><p><strong>'
		. esc_html__( 'Gestor de Eventos:', 'gestor-eventos' )
		. '</strong> '
		. esc_html__( 'este plugin requer o Advanced Custom Fields para gerir os campos do evento.', 'gestor-eventos' )
		. '</p><p>';

	if ( $is_installed && ! $is_active ) {
		echo '<a class="button button-primary" href="' . esc_url( $activate_url ) . '">'
			. esc_html__( 'Ativar ACF', 'gestor-eventos' ) . '</a> ';
	} else {
		echo '<a class="button button-primary" href="' . esc_url( $install_url ) . '">'
			. esc_html__( 'Instalar ACF', 'gestor-eventos' ) . '</a> ';
	}

	echo '<a class="button" href="' . esc_url( admin_url( 'plugin-install.php?s=advanced%20custom%20fields&tab=search&type=term' ) ) . '">'
		. esc_html__( 'Procurar ACF', 'gestor-eventos' ) . '</a>';

	echo '</p></div>';
} );
