<?php defined( 'ABSPATH' ) || exit; ?>
<section class="section reviews"><div class="section-heading"><h2><?php echo esc_html( $args['title'] ?? '' ); ?></h2><p><?php echo esc_html( $args['intro'] ?? '' ); ?></p></div><div class="reviews-grid">
<div class="review-photo"><div class="review-media">
<?php bt_theme_image( $args['image'] ?? 0, 'large', array( 'loading' => 'lazy' ) ); ?>
<?php if ( ! empty( $args['video_url'] ) ) { get_template_part( 'template-parts/components/button', null, array( 'variant' => 'play', 'label' => 'Watch our guests’ experiences', 'url' => $args['video_url'], 'new_tab' => true ) ); } ?>
</div><?php if ( empty( $args['video_url'] ) ) : ?><p class="asset-placeholder">YouTube video · placeholder</p><?php endif; ?></div>
<div class="tripadvisor-placeholder">
<?php if ( ! empty( $args['tripadvisor_url'] ) ) : ?><a href="<?php echo esc_url( $args['tripadvisor_url'] ); ?>" target="_blank" rel="noopener noreferrer">Tripadvisor ↗</a><?php endif; ?>
<p class="asset-placeholder">Official widget · placeholder</p></div></div></section>
