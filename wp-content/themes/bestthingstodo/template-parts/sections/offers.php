<?php defined( 'ABSPATH' ) || exit; ?>
<section class="section experiences" id="experiences"><div class="section-heading">
<?php if ( ! empty( $args['intro'] ) ) : ?><p><?php echo esc_html( $args['intro'] ); ?></p><?php endif; ?>
<h2><?php echo esc_html( $args['title'] ?? '' ); ?></h2></div><div class="tour-grid" id="tour-grid">
<?php foreach ( $args['tours'] ?? array() as $tour ) { get_template_part( 'template-parts/components/card', null, array_merge( $tour, array( 'variant' => 'tour' ) ) ); } ?>
</div></section>
