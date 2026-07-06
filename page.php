<?php
/**
 * The template for displaying all pages that don't use a custom
 * page template assigned via the Page Attributes box.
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
		<?php ssdi_breadcrumb( get_the_title() ); ?>
		<h1><?php the_title(); ?></h1>
		<?php if ( has_excerpt() ) : ?>
			<p class="lede"><?php echo esc_html( get_the_excerpt() ); ?></p>
		<?php endif; ?>
	</div>
</section>

<section>
	<div class="container" style="max-width:820px">
		<?php
		while ( have_posts() ) :
			the_post();
			the_content();

			if ( get_edit_post_link() ) {
				edit_post_link(
					sprintf(
						/* translators: %s: post title */
						esc_html__( 'Edit %s', 'ssdi' ),
						get_the_title()
					),
					'<div class="edit-link">',
					'</div>'
				);
			}
		endwhile;
		?>
	</div>
</section>

<?php get_footer(); ?>
