<?php defined( 'ABSPATH' ) || exit; ?>
<section class="section reasons">
    <div class="section-heading"><h2><?php echo esc_html( $args['title'] ?? '' ); ?>
</h2>
</div>
<div class="reason-grid">
<?php foreach ( (array) ( $args['items'] ?? array() ) as $item ) { get_template_part( 'template-parts/components/benefit', null, $item ); } ?>
</div>
</section>
