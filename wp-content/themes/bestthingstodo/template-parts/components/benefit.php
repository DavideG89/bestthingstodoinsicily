<?php defined( 'ABSPATH' ) || exit; ?>
<article class="reason">
<?php bt_theme_image( $args['icon'] ?? 0, 'thumbnail', array( 'class' => 'reason-icon', 'alt' => '', 'loading' => 'lazy' ) ); ?>
<h3><?php echo esc_html( $args['title'] ?? '' ); ?></h3><p><?php echo esc_html( $args['description'] ?? '' ); ?></p>
</article>
