<?php
/**
 * Single template for the ssdi_course CPT.
 * WordPress auto-detects this filename pattern (single-{post_type}.php).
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
	$price      = get_post_meta( $post_id, 'ssdi_course_price', true );
	$duration   = get_post_meta( $post_id, 'ssdi_course_duration', true );
	$enrolled   = get_post_meta( $post_id, 'ssdi_course_enrolled', true );
	$instr_id   = get_post_meta( $post_id, 'ssdi_course_instructor', true );
	$terms      = get_the_terms( $post_id, 'skill_category' );
	$term       = ( $terms && ! is_wp_error( $terms ) ) ? $terms[0] : null;
	$color      = $term ? ssdi_get_category_color( $term->term_id ) : '#0B2545';
	$cat_slug   = $term ? str_replace( '-skills', '', $term->slug ) : 'digital';
	$icon_key   = ssdi_program_color_map( $cat_slug )['icon'];
	$is_free    = $price && 0 === strcasecmp( trim( $price ), 'free' );
	?>

	<section class="page-hero" style="background:<?php echo esc_attr( $color ); ?>">
		<div class="container">
			<div class="breadcrumb">
				<a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Home', 'ssdi' ); ?></a> /
				<a href="<?php echo esc_url( home_url( '/courses/' ) ); ?>"><?php esc_html_e( 'Courses', 'ssdi' ); ?></a> /
				<span><?php the_title(); ?></span>
			</div>
			<?php if ( $term ) : ?><span class="tag" style="color:#fff;border-color:rgba(255,255,255,0.5);margin-bottom:1rem;display:inline-block"><?php echo esc_html( $term->name ); ?></span><?php endif; ?>
			<h1 style="color:#fff"><?php the_title(); ?></h1>
			<p class="lede"><?php echo esc_html( get_the_excerpt() ); ?></p>
		</div>
	</section>

	<div class="stats-strip">
		<div class="container stats-grid" style="grid-template-columns:repeat(3,1fr)">
			<div class="stat-item"><div class="stat-figure"><?php echo esc_html( $duration ? $duration : '—' ); ?></div><div class="stat-label"><?php esc_html_e( 'Duration', 'ssdi' ); ?></div></div>
			<div class="stat-item"><div class="stat-figure"><?php echo esc_html( $enrolled ? number_format_i18n( $enrolled ) : '—' ); ?></div><div class="stat-label"><?php esc_html_e( 'Students Enrolled', 'ssdi' ); ?></div></div>
			<div class="stat-item"><div class="stat-figure"><?php echo esc_html( $price ? $price : __( 'Contact Us', 'ssdi' ) ); ?></div><div class="stat-label"><?php esc_html_e( 'Course Fee', 'ssdi' ); ?></div></div>
		</div>
	</div>

	<section>
		<div class="container split">
			<div>
				<div class="eyebrow"><?php esc_html_e( 'Course Overview', 'ssdi' ); ?></div>
				<h2><?php esc_html_e( 'What this course covers', 'ssdi' ); ?></h2>
				<div style="margin-top:1.25rem;font-size:1.05rem"><?php the_content(); ?></div>

				<?php if ( $instr_id ) : ?>
					<div class="testimonial-person" style="margin-top:2rem;border-top:1px solid var(--line);padding-top:1.5rem">
						<?php
						$initials = ssdi_get_initials( get_the_title( $instr_id ) );
						if ( has_post_thumbnail( $instr_id ) ) :
							?>
							<div class="avatar" style="background-size:cover;background-position:center;background-image:url('<?php echo esc_url( get_the_post_thumbnail_url( $instr_id, 'ssdi-avatar' ) ); ?>')"></div>
						<?php else : ?>
							<div class="avatar"><?php echo esc_html( $initials ); ?></div>
						<?php endif; ?>
						<div>
							<div class="p-name"><?php echo esc_html( get_the_title( $instr_id ) ); ?></div>
							<div class="p-role"><?php esc_html_e( 'Course Instructor', 'ssdi' ); ?></div>
						</div>
					</div>
				<?php endif; ?>
			</div>
			<div class="visual-block" style="background:<?php echo esc_attr( $color ); ?>"><?php ssdi_icon( $icon_key ); ?></div>
		</div>
	</section>

	<section style="background:var(--paper-dim)" id="enroll">
		<div class="container">
			<div class="section-head center">
				<div class="eyebrow" style="justify-content:center"><?php esc_html_e( 'Enrollment Form', 'ssdi' ); ?></div>
				<h2><?php esc_html_e( 'Reserve your seat in the next cohort', 'ssdi' ); ?></h2>
			</div>
			<?php get_template_part( 'template-parts/forms/enrollment-form', null, array( 'course_title' => get_the_title() ) ); ?>
		</div>
	</section>

	<?php
endwhile;

get_footer();
