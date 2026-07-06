<?php
/**
 * The footer for our theme.
 * Closes <main>, includes footer template part, and closes the document.
 *
 * @package SSDI
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
	</main><!-- #main -->

	<?php get_template_part( 'template-parts/footer/site-footer' ); ?>

</div><!-- #page -->

<?php wp_footer(); ?>
</body>
</html>
