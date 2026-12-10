<?php
/** One Card component: tour (navigation) or planner (details and selection).
 * Args: title, description, image, variant; tour: url, cta; planner: id, selected.
 * Planner handlers will be connected when the planner itself moves to PHP.
 */
defined( 'ABSPATH' ) || exit;
$title   = (string) ( $args['title'] ?? '' );
$url = esc_url( bt_theme_content_url( $args['url'] ?? '' ) );
$variant = 'planner' === ( $args['variant'] ?? 'tour' ) ? 'planner' : 'tour';
if ( '' === $title ) { return; }
?>
<article class="<?php echo 'tour' === $variant ? 'tour' : 'experience-card' . ( ! empty( $args['selected'] ) ? ' selected' : '' ); ?>">
<?php if ( 'tour' === $variant ) : ?>
<<?php echo $url ? 'a' : 'div'; ?> class="tour-card-link"<?php if ( $url ) : ?> href="<?php echo $url; ?>"<?php if ( ! empty( $args['new_tab'] ) ) : ?> target="_blank" rel="noopener noreferrer"<?php endif; ?><?php endif; ?>>
<div class="tour-image"><?php bt_theme_image( $args['image'] ?? 0, 'large', array( 'alt' => '', 'loading' => 'lazy' ) ); ?></div>
<h3><?php echo esc_html( $title ); ?></h3>
<p><?php echo esc_html( $args['description'] ?? '' ); ?></p>
<span class="tour-cta button-text"><?php echo esc_html( $args['cta'] ?? '' ); ?> <span class="button-text__arrow" aria-hidden="true">→</span></span>
</<?php echo $url ? 'a' : 'div'; ?>>
<?php else : ?>
<button type="button" class="detail-button" data-details="<?php echo esc_attr( $args['id'] ?? '' ); ?>" aria-label="<?php echo esc_attr( 'Explore ' . $title ); ?>">
<?php bt_theme_image( $args['image'] ?? 0, 'large', array( 'alt' => '', 'loading' => 'lazy' ) ); ?><span><?php echo esc_html( $title ); ?></span>
</button>
<div class="experience-content"><p><?php echo esc_html( $args['description'] ?? '' ); ?></p>
<?php get_template_part( 'template-parts/components/button', null, array( 'label' => ! empty( $args['selected'] ) ? 'Added · remove' : 'Add to my trip request', 'pressed' => ! empty( $args['selected'] ), 'select_id' => $args['id'] ?? '' ) ); ?>
</div>
<?php endif; ?>
</article>
