<?php
/**
 * Archive template for ssdi_story.
 * Fallback for the raw CPT archive URL — the main "Success Stories" nav
 * link points to page-templates/template-success-stories.php for the
 * richer page with stats and case studies.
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
		<?php ssdi_breadcrumb( __( 'Success Stories', 'ssdi' ) ); ?>
		<h1><?php esc_html_e( 'Success Stories', 'ssdi' ); ?></h1>
		<p class="lede"><?php esc_html_e( 'Graduates who turned certification into income.', 'ssdi' ); ?></p>
	</div>
</section>

<section>
	<div class="container">
		<?php if ( have_posts() ) : ?>
			<div class="courses-grid">
				<?php
				while ( have_posts() ) :
					the_post();
					ssdi_render_story_card( get_post() );
				endwhile;
				?>
			</div>
			<?php ssdi_pagination(); ?>
		<?php else : ?>
			<p class="text-center" style="font-family:var(--font-mono);font-size:0.85rem"><?php esc_html_e( 'No success stories published yet.', 'ssdi' ); ?></p>
		<?php endif; ?>
	</div>
</section>

<?php
get_footer();
