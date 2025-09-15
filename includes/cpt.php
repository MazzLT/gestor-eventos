<?php
if ( ! defined( 'ABSPATH' ) ) { exit; }

function ge_register_cpt() {

	$labels = [
		'name'                  => __( 'Eventos', 'gestor-eventos' ),
		'singular_name'         => __( 'Evento', 'gestor-eventos' ),
		'add_new'               => __( 'Adicionar novo', 'gestor-eventos' ),
		'add_new_item'          => __( 'Adicionar novo evento', 'gestor-eventos' ),
		'edit_item'             => __( 'Editar evento', 'gestor-eventos' ),
		'new_item'              => __( 'Novo evento', 'gestor-eventos' ),
		'view_item'             => __( 'Ver evento', 'gestor-eventos' ),
		'view_items'            => __( 'Ver eventos', 'gestor-eventos' ),
		'search_items'          => __( 'Procurar eventos', 'gestor-eventos' ),
		'not_found'             => __( 'Nenhum evento encontrado', 'gestor-eventos' ),
		'not_found_in_trash'    => __( 'Nenhum evento no lixo', 'gestor-eventos' ),
		'all_items'             => __( 'Todos os eventos', 'gestor-eventos' ),
		'archives'              => __( 'Arquivo de eventos', 'gestor-eventos' ),
		'menu_name'             => __( 'Eventos', 'gestor-eventos' ),
		'name_admin_bar'        => __( 'Evento', 'gestor-eventos' ),
		'item_published'        => __( 'Evento publicado.', 'gestor-eventos' ),
		'item_updated'          => __( 'Evento atualizado.', 'gestor-eventos' ),
	];

	$args = [
		'labels'                => $labels,
		'description'           => __( 'Gest«ªo de eventos.', 'gestor-eventos' ),
		'public'                => true,
		'publicly_queryable'    => true,
		'show_ui'               => true,
		'show_in_menu'          => true,
		'show_in_admin_bar'     => true,
		'show_in_nav_menus'     => true,
		'show_in_rest'          => true,
		'rest_base'             => 'eventos',
		'supports'              => [ 'title', 'editor', 'thumbnail' ],
		'has_archive'           => false, 
		'exclude_from_search'   => false,
		'hierarchical'          => false,
		'menu_icon'             => 'dashicons-calendar-alt',
		'menu_position'         => 20,
		'capability_type'       => 'post',
		'map_meta_cap'          => true,
		'rewrite'               => [
			'slug'       => 'eventos',
			'with_front' => false,
		],
		// Evita redirecionar URLs antigas se o slug mudar no futuro
		'query_var'             => true,
	];

	register_post_type( 'eventos', $args );
}

add_action( 'init', 'ge_register_cpt', 0 );
