<?php
/** Theme bootstrap; content types belong to bestthings-core. */
defined( 'ABSPATH' ) || exit;
require_once get_template_directory() . '/inc/theme.php';
require_once get_template_directory() . '/inc/fields.php';
require_once get_template_directory() . '/inc/content.php';
add_action( 'after_setup_theme', function () {
	add_theme_support( 'custom-logo' );
} );