<?php
/**
 * Single template for the ssdi_gallery_item CPT.
 * Simple focused view since gallery items are primarily browsed
 * from the Gallery grid — this is mainly reached via direct link
 * or "View larger" action.
 *
 * @package SSDI
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

while ( have_posts() ) :
	the_post();

	$terms = get_the_terms( get_the_ID(), 'skill_category' );
	$term  = ( $terms && ! is_wp_error( $terms ) ) ? $terms[0] : null;
	?>

	<section class="page-hero tight">
		<div class="container">
			<div class="breadcrumb">
				<a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Home', 'ssdi' ); ?></a> /
				<a href="<?php echo esc_url( home_url( '/gallery/' ) ); ?>"><?php esc_html_e( 'Gallery', 'ssdi' ); ?></a> /
				<span><?php the_title(); ?></span>
			</div>
			<h1 style="color:#fff"><?php the_title(); ?></h1>
		</div>
	</section>

	<section>
		<div class="container" style="max-width:900px">
			<?php if ( has_post_thumbnail() ) : ?>
				<div class="visual-block" style="min-height:420px;background-image:url('<?php the_post_thumbnail_url( 'ssdi-hero' ); ?>');background-size:cover;background-position:center"></div>
			<?php else : ?>
				<div class="visual-block" style="min-height:420px;background:<?php echo esc_attr( $term ? ssdi_get_category_color( $term->term_id ) : 'var(--blue)' ); ?>">
					<?php ssdi_icon( 'image' ); ?>
				</div>
			<?php endif; ?>

			<?php if ( get_the_content() ) : ?>
				<div style="margin-top:2rem;font-size:1.05rem"><?php the_content(); ?></div>
			<?php endif; ?>

			<a href="<?php echo esc_url( home_url( '/gallery/' ) ); ?>" class="btn btn-outline" style="margin-top:2rem">
				<?php ssdi_icon( 'arrow-right' ); ?> <?php esc_html_e( 'Back to Gallery', 'ssdi' ); ?>
			</a>
		</div>
	</section>

	<?php
endwhile;

get_footer();
