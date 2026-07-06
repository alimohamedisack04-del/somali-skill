<?php
/**
 * Search Form template.
 * Loaded by get_search_form() — styled to match .field / input / .btn
 * conventions from the design system rather than WP's default markup.
 *
 * @package SSDI
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$unique_id = wp_unique_id( 'search-form-' );
?>
<form role="search" method="get" class="ssdi-search-form" action="<?php echo esc_url( home_url( '/' ) ); ?>" style="display:flex;gap:0.6rem">
	<label for="<?php echo esc_attr( $unique_id ); ?>" class="visually-hidden"><?php esc_html_e( 'Search for:', 'ssdi' ); ?></label>
	<input
		type="search"
		id="<?php echo esc_attr( $unique_id ); ?>"
		name="s"
		value="<?php echo get_search_query() ? esc_attr( get_search_query() ) : ''; ?>"
		placeholder="<?php echo esc_attr_x( 'Search courses, articles…', 'placeholder', 'ssdi' ); ?>"
		style="flex:1"
	/>
	<button type="submit" class="btn btn-primary"><?php echo esc_html_x( 'Search', 'submit button', 'ssdi' ); ?></button>
</form>
