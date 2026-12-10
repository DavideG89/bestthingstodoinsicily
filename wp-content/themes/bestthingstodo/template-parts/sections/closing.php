<?php defined( 'ABSPATH' ) || exit; ?>
<section class="closing"><h2><?php echo esc_html( $args['title'] ?? '' ); ?></h2>
<?php if ( ! empty( $args['tours'] ) ) : ?><div class="closing-links">
<?php foreach ( $args['tours'] as $tour ) { get_template_part( 'template-parts/components/button', null, array( 'url' => $tour['url'], 'label' => $tour['title'], 'variant' => 'primary', 'new_tab' => $tour['new_tab'] ?? false ) ); } ?>
</div><?php endif; ?>
<p><?php echo esc_html( $args['text'] ?? '' ); ?></p></section>
