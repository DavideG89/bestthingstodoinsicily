<?php
/** SCF → component data boundary. Components never query SCF directly. */
defined( 'ABSPATH' ) || exit;

function bt_theme_page_sections( $page_id ) {
	if ( ! $page_id || ! function_exists( 'get_field' ) ) { return array(); }
	$rows = get_field( 'bt_page_sections', $page_id );
	return is_array( $rows ) ? $rows : array();
}

function bt_theme_offer_data( $rows ) {
	foreach ( $rows as $row ) {
		if ( 'offers' !== ( $row['acf_fc_layout'] ?? '' ) ) { continue; }
		$items = array();
		foreach ( (array) ( $row['items'] ?? array() ) as $item ) {
			$link = is_array( $item['link'] ?? null ) ? $item['link'] : array();
			$items[] = array(
				'title' => (string) ( $item['title'] ?? '' ),
				'description' => (string) ( $item['description'] ?? '' ),
				'image' => absint( $item['image'] ?? 0 ),
				'url' => bt_theme_content_url( $link['url'] ?? '' ),
				'cta' => (string) ( $link['title'] ?? '' ),
				'new_tab' => '_blank' === ( $link['target'] ?? '' ),
			);
		}
		return $items;
	}
	return array();
}

/** Render the homepage from its saved sections; an intentionally empty page stays empty. */
function bt_theme_render_sections( $rows ) {
	$allowed = array( 'hero', 'statement', 'media_text', 'offers', 'benefits', 'reviews', 'closing' );
	$tours = bt_theme_offer_data( $rows );
	$anchors = array();
	$hero_rendered = false;
	foreach ( $rows as $row ) {
		$layout = $row['acf_fc_layout'] ?? '';
		if ( ! in_array( $layout, $allowed, true ) ) { continue; }
		if ( 'hero' === $layout && $hero_rendered ) { continue; }
		if ( 'hero' === $layout ) { $hero_rendered = true; }
		$args = $row;
		$args['tours'] = 'closing' !== $layout || ! empty( $row['use_offer_links'] ) ? $tours : array();
		$args['anchor'] = 'our-story' === ( $row['anchor'] ?? '' ) && ! isset( $anchors['our-story'] ) ? 'our-story' : '';
		if ( $args['anchor'] ) { $anchors[$args['anchor']] = true; }
		get_template_part( 'template-parts/sections/' . $layout, null, $args );
	}
}

/** Native responsive media. Do not output an empty/broken image for missing attachments. */
function bt_theme_image( $id, $size = 'large', $attributes = array() ) {
	if ( ! absint( $id ) ) { return; }
	echo wp_get_attachment_image( absint( $id ), $size, false, $attributes ); // WordPress escapes attributes.
}

/** Highlight plain text without accepting editor-provided markup. */
function bt_theme_highlight_title( $title, $highlight ) {
	$offset = '' !== $highlight ? strpos( $title, $highlight ) : false;
	if ( false === $offset ) { return esc_html( $title ); }
	return esc_html( substr( $title, 0, $offset ) ) . '<em>' . esc_html( $highlight ) . '</em>' . esc_html( substr( $title, $offset + strlen( $highlight ) ) );
}
