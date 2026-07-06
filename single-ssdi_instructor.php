<?php
/**
 * Single template for the ssdi_instructor CPT.
 *
 * @package SSDI
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

while ( have_posts() ) :
	the_post();

	$post_id    = get_the_ID();
	$role       = get_post_meta( $post_id, 'ssdi_instructor_role', true );
	$tags       = get_post_meta( $post_id, 'ssdi_instructor_tags', true );
	$linkedin   = get_post_meta( $post_id, 'ssdi_instructor_linkedin', true );
	$email      = get_post_meta( $post_id, 'ssdi_instructor_email', true );
	$tag_list   = $tags ? array_map( 'trim', explode( ',', $tags ) ) : array();
	$initials   = ssdi_get_initials( get_the_title() );

	$courses = get_posts( array(
		'post_type'      => 'ssdi_course',
		'posts_per_page' => 3,
		'meta_key'       => 'ssdi_course_instructor',
		'meta_value'     => $post_id, // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_value
	) );
	?>

	<section class="page-hero">
		<div class="container" style="display:flex;gap:2rem;align-items:center;flex-wrap:wrap">
			<?php if ( has_post_thumbnail() ) : ?>
				<div class="instructor-photo" style="width:120px;height:120px;background-size:cover;background-position:center;background-image:url('<?php the_post_thumbnail_url( 'ssdi-avatar' ); ?>')"></div>
			<?php else : ?>
				<div class="instructor-photo" style="width:120px;height:120px;font-size:2rem"><?php echo esc_html( $initials ); ?></div>
			<?php endif; ?>
			<div>
				<div class="breadcrumb">
					<a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Home', 'ssdi' ); ?></a> /
					<a href="<?php echo esc_url( home_url( '/instructors/' ) ); ?>"><?php esc_html_e( 'Instructors', 'ssdi' ); ?></a> /
					<span><?php the_title(); ?></span>
				</div>
				<h1 style="color:#fff"><?php the_title(); ?></h1>
				<?php if ( $role ) : ?><p class="lede"><?php echo esc_html( $role ); ?></p><?php endif; ?>
			</div>
		</div>
	</section>

	<section>
		<div class="container" style="max-width:760px">
			<div class="eyebrow"><?php esc_html_e( 'About', 'ssdi' ); ?></div>
			<div style="font-size:1.05rem"><?php the_content(); ?></div>

			<?php if ( ! empty( $tag_list ) ) : ?>
				<div class="instructor-tags" style="justify-content:flex-start;margin-top:1.5rem">
					<?php foreach ( $tag_list as $tag ) : ?>
						<span class="tag"><?php echo esc_html( $tag ); ?></span>
					<?php endforeach; ?>
				</div>
			<?php endif; ?>

			<?php if ( $linkedin || $email ) : ?>
				<div class="instructor-socials" style="justify-content:flex-start;margin-top:1.5rem">
					<?php if ( $linkedin ) : ?><a href="<?php echo esc_url( $linkedin ); ?>" target="_blank" rel="noopener" aria-label="LinkedIn"><?php ssdi_icon( 'linkedin' ); ?></a><?php endif; ?>
					<?php if ( $email ) : ?><a href="mailto:<?php echo esc_attr( $email ); ?>" aria-label="Email"><?php ssdi_icon( 'mail' ); ?></a><?php endif; ?>
				</div>
			<?php endif; ?>
		</div>
	</section>

	<?php if ( ! empty( $courses ) ) : ?>
		<section style="background:var(--paper-dim)">
			<div class="container">
				<div class="section-head">
					<div class="eyebrow"><?php esc_html_e( 'Courses Taught', 'ssdi' ); ?></div>
					<h2><?php printf( esc_html__( 'Courses by %s', 'ssdi' ), esc_html( get_the_title() ) ); ?></h2>
				</div>
				<div class="courses-grid">
					<?php foreach ( $courses as $course ) : ssdi_render_course_card( $course ); endforeach; ?>
				</div>
			</div>
		</section>
	<?php endif; ?>

	<?php
endwhile;

get_footer();
