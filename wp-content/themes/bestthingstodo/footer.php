<?php defined( 'ABSPATH' ) || exit; ?>
<footer><div class="footer-top"><div><h3>Help me with</h3><?php foreach ( bt_theme_home_data()['tours'] as $tour ) : ?>
<a href="<?php echo esc_url( bt_theme_content_url( $tour['url'] ) ); ?>"><?php echo esc_html( $tour['title'] ); ?></a>
<?php endforeach; ?></div><div><h3>About us</h3><a href="<?php echo esc_url( home_url( "/#our-story" ) ); ?>">Gianca &amp; Rosella</a></div><div><h3>About Sicily</h3><a href="https://bestthingstodoinsicily.com/">Sicily Travel Guide</a><a href="https://bestthingstodoinsicily.com/newsletter-best-travel-deals/">Newsletter</a></div><div><h3>Contact Us</h3><a href="mailto:info@bestthingstodoinsicily.com">info@bestthingstodoinsicily.com</a></div></div><div class="footer-bottom"><span>© Best Things to Do in Sicily</span></div></footer>
<?php wp_footer(); ?>
</body></html>
