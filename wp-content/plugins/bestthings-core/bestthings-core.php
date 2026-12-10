<?php
/**
 * Plugin Name: Best Things — Viaggi
 * Description: Gestione dei contenuti Esperienze e Tour per Best Things to Do in Sicily.
 * Version: 0.1.0
 * Requires at least: 6.0
 * Requires PHP: 7.4
 * Text Domain: bestthings-core
 */

namespace BestThings\Core;

defined( 'ABSPATH' ) || exit;

/** Register editorial content without publishing unapproved URLs. */
function register_content_types() {
	$types = array(
		'bt_experience' => array(
			'name'          => 'Esperienze',
			'singular_name' => 'Esperienza',
			'add_new_item'  => 'Aggiungi esperienza',
			'edit_item'     => 'Modifica esperienza',
			'new_item'      => 'Nuova esperienza',
			'search_items'  => 'Cerca esperienze',
			'not_found'     => 'Nessuna esperienza trovata.',
			'not_found_in_trash' => 'Nessuna esperienza nel cestino.',
			'all_items'     => 'Esperienze',
		),
		'bt_tour' => array(
			'name'          => 'Tour',
			'singular_name' => 'Tour',
			'add_new_item'  => 'Aggiungi tour',
			'edit_item'     => 'Modifica tour',
			'new_item'      => 'Nuovo tour',
			'search_items'  => 'Cerca tour',
			'not_found'     => 'Nessun tour trovato.',
			'not_found_in_trash' => 'Nessun tour nel cestino.',
			'all_items'     => 'Tour',
		),
	);

	foreach ( $types as $post_type => $labels ) {
		register_post_type(
			$post_type,
			array(
				'labels'              => $labels,
				'public'              => false,
				'publicly_queryable'  => false,
				'exclude_from_search' => true,
				'show_ui'             => true,
				'show_in_menu'        => 'edit.php?post_type=bt_experience',
				'show_in_nav_menus'   => false,
				'show_in_rest'        => false,
				'has_archive'         => false,
				'rewrite'             => false,
				'query_var'           => false,
				'capability_type'     => 'post',
				'map_meta_cap'        => true,
				'supports'            => array( 'title', 'editor', 'excerpt', 'thumbnail', 'revisions' ),
			)
		);
	}
}
add_action( 'init', __NAMESPACE__ . '\\register_content_types' );

/** Group both content types under one native administration menu. */
function register_travel_menu() {
	add_menu_page(
		'Viaggi',
		'Viaggi',
		'edit_posts',
		'edit.php?post_type=bt_experience',
		'',
		'dashicons-location-alt',
		25
	);
}
add_action( 'admin_menu', __NAMESPACE__ . '\\register_travel_menu', 9 );
