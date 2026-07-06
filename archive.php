<?php
/**
 * The template for displaying generic archive pages
 * (categories, tags, date archives, author archives) for regular posts.
 * CPT archives have their own dedicated files (archive-ssdi_course.php etc.)
 * which take precedence automatically.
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
		<?php ssdi_breadcrumb( '' ); ?>
		<h1><?php the_archive_title(); ?></h1>
		<?php if ( get_the_archive_description() ) : ?>
			<p class="lede"><?php echo wp_kses_post( get_the_archive_description() ); ?></p>
		<?php endif; ?>
	</div>
</section>

<section>
	<div class="container">
		<?php if ( have_posts() ) : ?>
			<div class="blog-grid">
				<?php
				while ( have_posts() ) :
					the_post();
					get_template_part( 'template-parts/cards/blog-card' );
				endwhile;
				?>
			</div>
			<?php ssdi_pagination(); ?>
		<?php else : ?>
			<p class="text-center" style="font-family:var(--font-mono);font-size:0.85rem"><?php esc_html_e( 'Nothing here yet.', 'ssdi' ); ?></p>
		<?php endif; ?>
	</div>
</section>

<?php get_footer(); ?>
