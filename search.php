<?php
/**
 * The template for displaying search results.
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
		<?php ssdi_breadcrumb( __( 'Search Results', 'ssdi' ) ); ?>
		<h1>
			<?php
			/* translators: %s: search query */
			printf( esc_html__( 'Search Results for: %s', 'ssdi' ), '<span style="color:var(--orange)">' . esc_html( get_search_query() ) . '</span>' );
			?>
		</h1>
	</div>
</section>

<section>
	<div class="container">
		<div style="max-width:480px;margin-bottom:2.5rem">
			<?php get_search_form(); ?>
		</div>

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
				<p style="margin-top:0.5rem"><?php esc_html_e( 'Try different keywords, or browse our courses and programs directly.', 'ssdi' ); ?></p>
				<div class="hero-actions" style="justify-content:center;margin-top:1.5rem">
					<a href="<?php echo esc_url( home_url( '/courses/' ) ); ?>" class="btn btn-primary"><?php esc_html_e( 'Browse Courses', 'ssdi' ); ?></a>
				</div>
			</div>
		<?php endif; ?>
	</div>
</section>

<?php get_footer(); ?>
