<?php
/**
 * Archive template for ssdi_program.
 * Fallback for the raw CPT archive URL — the main "Programs" nav link
 * points to page-templates/template-programs.php for the richer hub page.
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
		<?php ssdi_breadcrumb( __( 'Programs', 'ssdi' ) ); ?>
		<h1><?php esc_html_e( 'Our Programs', 'ssdi' ); ?></h1>
		<p class="lede"><?php esc_html_e( 'Three programs. One employability standard.', 'ssdi' ); ?></p>
	</div>
</section>

<section>
	<div class="container">
		<?php if ( have_posts() ) : ?>
			<div class="programs-grid">
				<?php
				while ( have_posts() ) :
					the_post();
					ssdi_render_program_card( get_post() );
				endwhile;
				?>
			</div>
		<?php else : ?>
			<p class="text-center" style="font-family:var(--font-mono);font-size:0.85rem"><?php esc_html_e( 'No programs published yet.', 'ssdi' ); ?></p>
		<?php endif; ?>
	</div>
</section>

<?php
get_footer();
