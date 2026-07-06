<?php
/**
 * The main template file.
 * Universal fallback used when no more specific template
 * (front-page.php, page.php, single.php, archive.php, etc.) matches.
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
		<?php ssdi_breadcrumb( is_home() ? __( 'Blog', 'ssdi' ) : '' ); ?>
		<h1>
			<?php
			if ( is_home() && ! is_front_page() ) {
				single_post_title();
			} elseif ( is_search() ) {
				/* translators: %s: search query */
				printf( esc_html__( 'Search Results for: %s', 'ssdi' ), '<span>' . esc_html( get_search_query() ) . '</span>' );
			} elseif ( is_archive() ) {
				the_archive_title();
			} else {
				bloginfo( 'name' );
			}
			?>
		</h1>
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
			<div class="card" style="padding:3rem;text-align:center">
				<h2><?php esc_html_e( 'Nothing found', 'ssdi' ); ?></h2>
				<p style="margin-top:0.5rem"><?php esc_html_e( 'Try searching for something else, or head back to the homepage.', 'ssdi' ); ?></p>
				<?php get_search_form(); ?>
			</div>
		<?php endif; ?>
	</div>
</section>

<?php get_footer(); ?>
