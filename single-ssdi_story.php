<?php
/**
 * Single template for the ssdi_story CPT.
 *
 * @package SSDI
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

while ( have_posts() ) :
	the_post();

	$post_id = get_the_ID();
	$name    = get_post_meta( $post_id, 'ssdi_story_graduate_name', true );
	$role    = get_post_meta( $post_id, 'ssdi_story_graduate_role', true );
	$key     = get_post_meta( $post_id, 'ssdi_story_program_key', true );
	$name    = $name ? $name : get_the_title();
	$colors  = ssdi_program_color_map( $key ? $key : 'digital' );
	$initials = ssdi_get_initials( $name );
	?>

	<section class="page-hero">
		<div class="container">
			<div class="breadcrumb">
				<a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Home', 'ssdi' ); ?></a> /
				<a href="<?php echo esc_url( home_url( '/success-stories/' ) ); ?>"><?php esc_html_e( 'Success Stories', 'ssdi' ); ?></a> /
				<span><?php the_title(); ?></span>
			</div>
			<span class="tag" style="color:#fff;border-color:rgba(255,255,255,0.4);margin-bottom:1rem;display:inline-block"><?php echo esc_html( $colors['label'] ); ?></span>
			<h1 style="color:#fff"><?php the_title(); ?></h1>
		</div>
	</section>

	<section>
		<div class="container" style="max-width:760px">
			<div class="testimonial-person" style="margin-bottom:2rem">
				<?php if ( has_post_thumbnail() ) : ?>
					<div class="avatar" style="width:56px;height:56px;background-size:cover;background-position:center;background-image:url('<?php the_post_thumbnail_url( 'ssdi-avatar' ); ?>')"></div>
				<?php else : ?>
					<div class="avatar" style="width:56px;height:56px"><?php echo esc_html( $initials ); ?></div>
				<?php endif; ?>
				<div>
					<div class="p-name" style="font-size:1.05rem"><?php echo esc_html( $name ); ?></div>
					<?php if ( $role ) : ?><div class="p-role"><?php echo esc_html( $role ); ?></div><?php endif; ?>
				</div>
			</div>

			<div style="font-size:1.05rem"><?php the_content(); ?></div>
		</div>
	</section>

	<section style="background:var(--paper-dim)">
		<div class="container">
			<div class="cta-band reveal">
				<h2><?php esc_html_e( 'Your story could be next.', 'ssdi' ); ?></h2>
				<p><?php esc_html_e( 'Join the next SSDI cohort and start building toward a real, certified outcome.', 'ssdi' ); ?></p>
				<div class="hero-actions">
					<a href="<?php echo esc_url( home_url( '/courses/' ) ); ?>" class="btn btn-primary"><?php esc_html_e( 'Browse Courses', 'ssdi' ); ?> <?php ssdi_icon( 'arrow-right' ); ?></a>
				</div>
			</div>
		</div>
	</section>

	<?php
endwhile;

get_footer();
