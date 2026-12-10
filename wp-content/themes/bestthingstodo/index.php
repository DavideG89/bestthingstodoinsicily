<?php
/** Native fallback for WordPress content; homepage uses front-page.php. */
defined( 'ABSPATH' ) || exit;
get_header();
?>
<main id="main" class="section">
<?php if ( have_posts() ) : ?>
	<?php while ( have_posts() ) : the_post(); ?>
		<article <?php post_class(); ?>>
			<?php if ( is_singular() ) : ?>
				<h1><?php the_title(); ?></h1>
				<?php the_content(); wp_link_pages(); ?>
			<?php else : ?>
				<h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
				<?php the_excerpt(); ?>
			<?php endif; ?>
		</article>
	<?php endwhile; ?>
	<?php the_posts_pagination(); ?>
<?php else : ?>
	<h1><?php esc_html_e( 'Page not found', 'bestthingstodo' ); ?></h1>
<?php endif; ?>
</main>
<?php get_footer(); ?>
