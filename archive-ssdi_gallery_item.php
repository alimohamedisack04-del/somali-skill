<?php
/**
 * Archive template for ssdi_gallery_item.
 * Fallback for the raw CPT archive URL — the main "Gallery" nav link
 * points to page-templates/template-gallery.php for the richer page.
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
		<?php ssdi_breadcrumb( __( 'Gallery', 'ssdi' ) ); ?>
		<h1><?php esc_html_e( 'Gallery', 'ssdi' ); ?></h1>
	</div>
</section>

<section>
	<div class="container">
		<?php if ( have_posts() ) : ?>
			<div class="gallery-grid">
				<?php
				while ( have_posts() ) :
					the_post();
					$terms = get_the_terms( get_the_ID(), 'skill_category' );
					$term  = ( $terms && ! is_wp_error( $terms ) ) ? $terms[0] : null;
					$color = $term ? ssdi_get_category_color( $term->term_id ) : 'var(--blue-700)';
					?>
					<a href="<?php the_permalink(); ?>" class="gallery-item reveal" style="background:<?php echo has_post_thumbnail() ? '' : esc_attr( $color ); ?><?php if ( has_post_thumbnail() ) : ?>;background-image:url('<?php the_post_thumbnail_url( 'ssdi-gallery' ); ?>');background-size:cover;background-position:center<?php endif; ?>">
						<?php if ( ! has_post_thumbnail() ) : ?><?php ssdi_icon( 'image' ); ?><?php endif; ?>
						<span><?php the_title(); ?></span>
					</a>
				<?php endwhile; ?>
			</div>
			<?php ssdi_pagination(); ?>
		<?php else : ?>
			<p class="text-center" style="font-family:var(--font-mono);font-size:0.85rem"><?php esc_html_e( 'No gallery items published yet.', 'ssdi' ); ?></p>
		<?php endif; ?>
	</div>
</section>

<?php
get_footer();
