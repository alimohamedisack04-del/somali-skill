<?php
/**
 * Archive template for ssdi_instructor.
 * Fallback for the raw CPT archive URL — the main "Instructors" nav link
 * points to page-templates/template-instructors.php for the richer page.
 *
 * @package SSDI
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>

<section class="page-hero">
	<div class="container">
		<?php ssdi_breadcrumb( __( 'Instructors', 'ssdi' ) ); ?>
		<h1><?php esc_html_e( 'Instructors', 'ssdi' ); ?></h1>
		<p class="lede"><?php esc_html_e( 'Learn from people doing the work today.', 'ssdi' ); ?></p>
	</div>
</section>

<section>
	<div class="container">
		<?php if ( have_posts() ) : ?>
			<div class="courses-grid">
				<?php
				while ( have_posts() ) :
					the_post();
					ssdi_render_instructor_card( get_post() );
				endwhile;
				?>
			</div>
			<?php ssdi_pagination(); ?>
		<?php else : ?>
			<p class="text-center" style="font-family:var(--font-mono);font-size:0.85rem"><?php esc_html_e( 'No instructors published yet.', 'ssdi' ); ?></p>
		<?php endif; ?>
	</div>
</section>

<?php
get_footer();
