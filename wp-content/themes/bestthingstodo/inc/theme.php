<?php
defined( 'ABSPATH' ) || exit;

function bt_theme_setup() {
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'html5', array( 'search-form', 'gallery', 'caption', 'style', 'script' ) );
	register_nav_menus( array( 'primary' => 'Navigazione principale' ) );
}
add_action( 'after_setup_theme', 'bt_theme_setup' );

/** Root-relative URLs preserve Local Live Link's host. Paths are theme-owned. */
function bt_theme_asset_url( $path ) {
	return trailingslashit( wp_make_link_relative( get_template_directory_uri() ) ) . ltrim( $path, '/' );
}

/** Temporary demo destinations until the corresponding WordPress pages exist. */
function bt_theme_content_url( $url ) {
	if ( in_array( $url, array( 'pending.html', 'planner.html?type=private' ), true ) ) {
		return bt_theme_asset_url( 'preview/' . $url );
	}
	return $url;
}

/** Shared offer links for footer and closing, sourced from the saved homepage. */
function bt_theme_home_data() {
	return array( 'tours' => bt_theme_offer_data( bt_theme_page_sections( (int) get_option( 'page_on_front' ) ) ) );
}

function bt_theme_enqueue_assets() {
	$dir = get_template_directory();
	wp_enqueue_style( 'bt-fonts', 'https://fonts.googleapis.com/css2?family=Lora:wght@400;500;600&family=Source+Sans+3:wght@400;500;600;700&display=swap', array(), null );
	wp_enqueue_style( 'bt-tokens', bt_theme_asset_url( 'assets/css/tokens.css' ), array(), (string) filemtime( $dir . '/assets/css/tokens.css' ) );
	wp_enqueue_style( 'bt-main', bt_theme_asset_url( 'assets/css/main.css' ), array( 'bt-fonts', 'bt-tokens' ), (string) filemtime( $dir . '/assets/css/main.css' ) );
	wp_enqueue_style( 'bt-tailwind', bt_theme_asset_url( 'assets/css/tailwind.css' ), array( 'bt-main' ), (string) filemtime( $dir . '/assets/css/tailwind.css' ) );
	wp_enqueue_script( 'bt-main', bt_theme_asset_url( 'assets/js/main.js' ), array(), (string) filemtime( $dir . '/assets/js/main.js' ), true );
}
add_action( 'wp_enqueue_scripts', 'bt_theme_enqueue_assets' );

/** Development safeguard: remove deliberately during the production SEO checklist. */
function bt_theme_preview_robots( $robots ) {
	$robots['noindex'] = true;
	$robots['nofollow'] = true;
	unset( $robots['index'], $robots['follow'] );
	return $robots;
}
add_filter( 'wp_robots', 'bt_theme_preview_robots' );
