<?php
defined( 'ABSPATH' ) || exit;
$position = in_array( $args['image_position'] ?? '', array( 'left', 'center', 'right' ), true ) ? $args['image_position'] : 'center';
?>
<section class="hero hero--<?php echo esc_attr( $position ); ?>"><div class="hero-copy"><h1><?php echo bt_theme_highlight_title( (string) ( $args['title'] ?? '' ), (string) ( $args['highlight'] ?? '' ) ); ?></h1></div><div class="hero-photo"><?php bt_theme_image( $args['image'] ?? 0, 'full', array( 'fetchpriority' => 'high', 'loading' => 'eager' ) ); ?></div></section>
