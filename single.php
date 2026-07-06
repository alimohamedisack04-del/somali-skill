<?php
/**
 * The template for displaying single blog posts.
 *
 * @package SSDI
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

while ( have_posts() ) :
	the_post();
	$terms    = get_the_category();
	$cat      = ! empty( $terms ) ? $terms[0] : null;
	?>

	<section class="page-hero">
		<div class="container">
			<?php ssdi_breadcrumb( esc_html__( 'Blog', 'ssdi' ) ); ?>
			<?php if ( $cat ) : ?>
				<span class="tag" style="color:#fff;border-color:rgba(255,255,255,0.4);margin-bottom:1rem;display:inline-block"><?php echo esc_html( $cat->name ); ?></span>
			<?php endif; ?>
			<h1><?php the_title(); ?></h1>
			<p class="lede"><?php echo esc_html( get_the_date() ); ?> &middot; <?php the_author(); ?></p>
		</div>
	</section>

	<section>
		<div class="container" style="display:grid;grid-template-columns:1fr 280px;gap:3rem;align-items:start">
			<div style="max-width:720px">
				<?php if ( has_post_thumbnail() ) : ?>
					<div class="visual-block" style="margin-bottom:2rem;min-height:280px;background-image:url('<?php the_post_thumbnail_url( 'ssdi-hero' ); ?>');background-size:cover;background-position:center"></div>
				<?php endif; ?>

				<?php the_content(); ?>

				<div class="hr" style="margin:2rem 0"></div>

				<?php
				the_tags( '<div class="instructor-tags" style="justify-content:flex-start">', '', '</div>' );

				if ( comments_open() || get_comments_number() ) {
					comments_template();
				}
				?>
			</div>

			<?php if ( is_active_sidebar( 'blog-sidebar' ) ) : ?>
				<aside>
					<?php dynamic_sidebar( 'blog-sidebar' ); ?>
				</aside>
			<?php endif; ?>
		</div>
	</section>

	<?php
endwhile;

get_footer();
