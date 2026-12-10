<?php
defined( 'ABSPATH' ) || exit;
get_header();
?>
<main id="main">
<?php bt_theme_render_sections( bt_theme_page_sections( get_queried_object_id() ) ); ?>
</main>
<?php get_footer(); ?>
