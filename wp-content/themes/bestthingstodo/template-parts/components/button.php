<?php
/** Args: variant primary|secondary|text|play, label, url OR type, new_tab, pressed, select_id. */
defined( 'ABSPATH' ) || exit;
$variant = $args['variant'] ?? 'primary';
$classes = array( 'primary' => 'button', 'secondary' => 'button button-secondary', 'text' => 'button-text', 'play' => 'video-link' );
$variant = isset( $classes[ $variant ] ) ? $variant : 'primary';
$label   = (string) ( $args['label'] ?? '' );
$url     = esc_url( $args['url'] ?? '' );
$type    = in_array( $args['type'] ?? '', array( 'button', 'submit', 'reset' ), true ) ? $args['type'] : 'button';
if ( '' === $label ) { return; }
?>
<?php if ( $url ) : ?>
<a class="<?php echo esc_attr( $classes[ $variant ] ); ?>" href="<?php echo $url; // Already escaped. ?>"<?php if ( ! empty( $args['new_tab'] ) ) : ?> target="_blank" rel="noopener noreferrer"<?php endif; ?><?php if ( 'play' === $variant ) : ?> aria-label="<?php echo esc_attr( $label ); ?>"<?php endif; ?>>
<?php else : ?>
<button class="<?php echo esc_attr( $classes[ $variant ] ); ?>" type="<?php echo esc_attr( $type ); ?>"<?php if ( isset( $args['pressed'] ) ) : ?> aria-pressed="<?php echo $args['pressed'] ? 'true' : 'false'; ?>"<?php endif; ?><?php if ( isset( $args['select_id'] ) ) : ?> data-select="<?php echo esc_attr( $args['select_id'] ); ?>"<?php endif; ?><?php if ( 'play' === $variant ) : ?> aria-label="<?php echo esc_attr( $label ); ?>"<?php endif; ?>>
<?php endif; ?>
<?php if ( 'play' === $variant ) : ?>
<span class="play-button" aria-hidden="true"><svg viewBox="0 0 24 24" width="28" height="28" focusable="false"><path d="M9 5 19 12 9 19Z"/></svg></span>
<?php else : ?>
<?php echo esc_html( $label ); ?><?php if ( 'text' === $variant ) : ?> <span class="button-text__arrow" aria-hidden="true">→</span><?php endif; ?>
<?php endif; ?>
<?php if ( $url ) : ?></a><?php else : ?></button><?php endif; ?>
