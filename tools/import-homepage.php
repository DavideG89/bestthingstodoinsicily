<?php
/** One-time local migration. Run with wp eval-file; never on a public request. */
if ( ! defined( 'WP_CLI' ) || ! WP_CLI ) { exit; }
require_once ABSPATH . 'wp-admin/includes/media.php';
require_once ABSPATH . 'wp-admin/includes/file.php';
require_once ABSPATH . 'wp-admin/includes/image.php';

$theme = get_template_directory();
$rows = json_decode( file_get_contents( $theme . '/data/homepage-seed.json' ), true );
if ( ! is_array( $rows ) || count( $rows ) !== 8 ) { WP_CLI::error( 'Invalid seed data.' ); }

$page_id = (int) get_option( 'bt_home_import_page', 0 );
if ( $page_id && ! get_post( $page_id ) ) { WP_CLI::error( 'Previously imported page missing; review before rerunning.' ); }
if ( $page_id && metadata_exists( 'post', $page_id, 'bt_page_sections' ) ) {
	WP_CLI::error( 'Home already has SCF data. Import stopped to preserve editorial changes.' );
}
if ( ! $page_id ) {
	$backup = array( 'show_on_front' => get_option( 'show_on_front' ), 'page_on_front' => get_option( 'page_on_front' ), 'page_for_posts' => get_option( 'page_for_posts' ) );
	$page_id = wp_insert_post( array( 'post_type' => 'page', 'post_status' => 'draft', 'post_title' => 'Home', 'post_name' => 'home', 'post_content' => '' ), true );
	if ( is_wp_error( $page_id ) ) { WP_CLI::error( $page_id->get_error_message() ); }
	add_option( 'bt_home_import_previous_settings', $backup, '', false );
	update_option( 'bt_home_import_page', $page_id, false );
}

/** Import each source only once; interrupted runs can reuse completed attachments. */
function bt_import_home_image( $media, $theme, $page_id ) {
	$source = $media['source'];
	$existing = get_posts( array( 'post_type' => 'attachment', 'post_status' => 'inherit', 'posts_per_page' => 1, 'fields' => 'ids', 'meta_key' => '_bt_import_source', 'meta_value' => $source ) );
	if ( $existing ) { return (int) $existing[0]; }
	if ( 0 === strpos( $source, 'https://bestthingstodoinsicily.com/wp-content/uploads/' ) ) {
		$id = media_sideload_image( $source, $page_id, null, 'id' );
	} else {
		$path = realpath( $theme . '/' . $source );
		$allowed = realpath( $theme . '/assets/icons' ) . DIRECTORY_SEPARATOR;
		if ( ! $path || 0 !== strpos( $path, $allowed ) ) { WP_CLI::error( 'Invalid local image source.' ); }
		$temp = wp_tempnam( basename( $path ) );
		if ( ! $temp || ! copy( $path, $temp ) ) { WP_CLI::error( 'Cannot prepare local image.' ); }
		$id = media_handle_sideload( array( 'name' => basename( $path ), 'tmp_name' => $temp ), $page_id );
		if ( is_wp_error( $id ) && file_exists( $temp ) ) { wp_delete_file( $temp ); }
	}
	if ( is_wp_error( $id ) ) { WP_CLI::error( 'Media import: ' . $id->get_error_message() ); }
	update_post_meta( $id, '_bt_import_source', $source );
	update_post_meta( $id, '_wp_attachment_image_alt', $media['alt'] ?? '' );
	WP_CLI::log( 'Imported media ' . $id );
	return (int) $id;
}

foreach ( $rows as &$row ) {
	if ( isset( $row['image']['source'] ) ) { $row['image'] = bt_import_home_image( $row['image'], $theme, $page_id ); }
	if ( isset( $row['items'] ) ) {
		foreach ( $row['items'] as &$item ) {
			foreach ( array( 'image', 'icon' ) as $field ) {
				if ( isset( $item[$field]['source'] ) ) { $item[$field] = bt_import_home_image( $item[$field], $theme, $page_id ); }
			}
			if ( isset( $item['link']['url'] ) ) { $item['link']['url'] = bt_theme_content_url( $item['link']['url'] ); }
		}
		unset( $item );
	}
}
unset( $row );

update_field( 'field_bt_home_sections', $rows, $page_id );
$saved = get_field( 'bt_page_sections', $page_id );
if ( ! is_array( $saved ) || count( $saved ) !== 8 ) { WP_CLI::error( 'SCF data not saved correctly; homepage assignment unchanged.' ); }
$result = wp_update_post( array( 'ID' => $page_id, 'post_status' => 'publish' ), true );
if ( is_wp_error( $result ) ) { WP_CLI::error( $result->get_error_message() ); }
update_option( 'page_on_front', $page_id );
update_option( 'show_on_front', 'page' );
update_post_meta( $page_id, '_bt_home_import_complete', 1 );
WP_CLI::success( 'Home created and populated: page ' . $page_id . ', 8 SCF sections. Previous front-page settings retained.' );
