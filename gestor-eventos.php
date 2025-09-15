<?php
/**
 * Plugin Name: Gestor de Eventos
 * Description: Desafio LBC — CPT "eventos" com ACF (data/local/organizador) e shortcode [eventos_futuros].
 * Version: 1.0.0
 * Author: Leandro Gomes
 * Text Domain: gestor-eventos
 * Domain Path: /languages
 */

if ( ! defined( 'ABSPATH' ) ) { exit; }

define( 'GE_VERSION', '1.0.0' );
define( 'GE_PATH', plugin_dir_path( __FILE__ ) );
define( 'GE_URL',  plugin_dir_url( __FILE__ ) );
define( 'GE_FILE', __FILE__ );

/** i18n */
add_action( 'plugins_loaded', function () {
	load_plugin_textdomain( 'gestor-eventos', false, dirname( plugin_basename( GE_FILE ) ) . '/languages' );
} );

/** CPT antes do flush na ativação */
require_once GE_PATH . 'includes/cpt.php';

/** Ativação/desativação: flush simples (suficiente para o desafio) */
register_activation_hook( GE_FILE, function () {
	ge_register_cpt();
	flush_rewrite_rules();
} );
register_deactivation_hook( GE_FILE, function () {
	flush_rewrite_rules();
} );

/** Restantes includes */
add_action( 'plugins_loaded', function () {
	foreach ( [
		'includes/acf-fields.php',
		'includes/assets.php',
		'includes/shortcode.php',
		'includes/templates.php',
		'includes/render.php',
		'includes/admin-columns.php',
	] as $rel ) {
		$inc = GE_PATH . $rel;
		if ( is_readable( $inc ) ) {
			require_once $inc;
		}
	}
} );
