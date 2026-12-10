<?php defined( 'ABSPATH' ) || exit; ?>
<!doctype html>
<html lang="en"><head><meta charset="<?php bloginfo( 'charset' ); ?>"><meta name="viewport" content="width=device-width,initial-scale=1"><?php wp_head(); ?></head>
<body <?php body_class( 'homepage' ); ?>>
<?php wp_body_open(); ?>
<a class="skip" href="#main">Skip to content</a>
<header><div class="brand">
	<?php if ( has_custom_logo() ) : ?>
		<?php the_custom_logo(); ?>
	<?php else : ?>
		<a href="<?php echo esc_url( home_url( '/' ) ); ?>">
			Sicily Lover
			<small>by Best Things to Do in Sicily</small>
		</a>
	<?php endif; ?>
</div><button class="menu-toggle" aria-expanded="false" aria-controls="navigation">Menu</button><nav id="navigation" aria-label="Main navigation"><?php if ( has_nav_menu( "primary" ) ) { wp_nav_menu( array( "theme_location" => "primary", "container" => false, "items_wrap" => '<ul class="menu">%3$s</ul>', "depth" => 1 ) ); } else { ?><a href="<?php echo esc_url( home_url( "/#experiences" ) ); ?>"><span class="nav-label">Help me with</span><span class="nav-width" aria-hidden="true">Help me with</span></a><a href="https://bestthingstodoinsicily.com/"><span class="nav-label">About Sicily</span><span class="nav-width" aria-hidden="true">About Sicily</span></a><a href="<?php echo esc_url( home_url( "/#our-story" ) ); ?>"><span class="nav-label">About us</span><span class="nav-width" aria-hidden="true">About us</span></a><?php } ?></nav></header>
<div class="heritage">Private &amp; small-group Sicily tours crafted by native specialists since 2012.</div>
