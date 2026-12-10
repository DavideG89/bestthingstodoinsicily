<?php
defined( 'ABSPATH' ) || exit;
$right = 'right' === ( $args['media_side'] ?? 'left' );
$video = 'video' === ( $args['media_type'] ?? '' ) && ! empty( $args['video_url'] );
?>
<section class="section media-text <?php echo $right ? 'roots media-text--right' : 'story'; ?>"<?php if ( ! empty( $args['anchor'] ) ) : ?> id="<?php echo esc_attr( $args['anchor'] ); ?>"<?php endif; ?>>
<?php if ( ! empty( $args['image'] ) ) : ?>
<div class="story-image">
<?php bt_theme_image( $args['image'], 'large', array( 'loading' => 'lazy' ) ); ?>
<?php if ( $video ) { get_template_part( 'template-parts/components/button', null, array( 'variant' => 'play', 'url' => $args['video_url'], 'label' => 'Play video: ' . ( $args['title'] ?? '' ), 'new_tab' => true ) ); } ?>
</div>
<?php elseif ( $video ) : ?>
<?php get_template_part( 'template-parts/components/button', null, array( 'variant' => 'text', 'url' => $args['video_url'], 'label' => 'Watch video', 'new_tab' => true ) ); ?>
<?php endif; ?>
<div class="story-copy"><h2><?php echo esc_html( $args['title'] ?? '' ); ?></h2>
<?php echo wp_kses_post( $args['body'] ?? '' ); ?>
<?php if ( ! empty( $args['signature'] ) ) : ?><span class="signature"><?php echo esc_html( $args['signature'] ); ?></span><?php endif; ?>
</div></section>
