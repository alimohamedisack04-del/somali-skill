<?php
/**
 * Single template for the ssdi_program CPT.
 * Renders Overview, Learning Outcomes, Course Modules, Duration,
 * Certification, and Enrollment CTA as required by the project brief.
 *
 * @package SSDI
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

while ( have_posts() ) :
	the_post();

	$post_id   = get_the_ID();
	$color_key = get_post_meta( $post_id, 'ssdi_program_color_key', true );
	$color_key = $color_key ? $color_key : 'digital';
	$colors    = ssdi_program_color_map( $color_key );
	$tagline   = get_post_meta( $post_id, 'ssdi_program_tagline', true );
	$duration  = get_post_meta( $post_id, 'ssdi_program_duration', true );
	$count     = get_post_meta( $post_id, 'ssdi_program_course_count', true );
	$icon_key  = get_post_meta( $post_id, 'ssdi_program_icon', true );
	$icon_key  = $icon_key ? $icon_key : $colors['icon'];
	$outcomes  = get_post_meta( $post_id, 'ssdi_program_outcomes', true );
	$outcome_lines = $outcomes ? array_filter( array_map( 'trim', explode( "\n", $outcomes ) ) ) : array();

	// Related courses in the same skill_category slug (e.g. "digital-skills").
	$related_courses = get_posts( array(
		'post_type'      => 'ssdi_course',
		'posts_per_page' => 6,
		'tax_query'      => array( // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_tax_query
			array(
				'taxonomy' => 'skill_category',
				'field'    => 'slug',
				'terms'    => $color_key . '-skills',
			),
		),
	) );
	?>

	<section class="page-hero" style="background:<?php echo esc_attr( $colors['var'] ); ?>">
		<div class="container">
			<div class="breadcrumb">
				<a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Home', 'ssdi' ); ?></a> /
				<a href="<?php echo esc_url( home_url( '/programs/' ) ); ?>"><?php esc_html_e( 'Programs', 'ssdi' ); ?></a> /
				<span><?php the_title(); ?></span>
			</div>
			<h1 style="color:#fff"><?php the_title(); ?></h1>
			<?php if ( $tagline ) : ?><p class="lede"><?php echo esc_html( $tagline ); ?></p><?php endif; ?>
			<div class="hero-actions">
				<a href="<?php echo esc_url( home_url( '/courses/' ) ); ?>" class="btn btn-primary"><?php esc_html_e( 'Enroll Now', 'ssdi' ); ?> <?php ssdi_icon( 'arrow-right' ); ?></a>
				<a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>" class="btn btn-ghost-light"><?php esc_html_e( 'Ask a Question', 'ssdi' ); ?></a>
			</div>
		</div>
	</section>

	<div class="stats-strip">
		<div class="container stats-grid" style="grid-template-columns:repeat(3,1fr)">
			<div class="stat-item"><div class="stat-figure"><?php echo esc_html( $duration ? $duration : '—' ); ?></div><div class="stat-label"><?php esc_html_e( 'Program Duration', 'ssdi' ); ?></div></div>
			<div class="stat-item"><div class="stat-figure"><?php echo esc_html( $count ? $count : '—' ); ?></div><div class="stat-label"><?php esc_html_e( 'Courses Included', 'ssdi' ); ?></div></div>
			<div class="stat-item"><div class="stat-figure"><?php esc_html_e( 'Certified', 'ssdi' ); ?></div><div class="stat-label"><?php esc_html_e( 'Upon Completion', 'ssdi' ); ?></div></div>
		</div>
	</div>

	<!-- Overview -->
	<section>
		<div class="container split">
			<div>
				<div class="eyebrow"><?php esc_html_e( 'Overview', 'ssdi' ); ?></div>
				<h2><?php esc_html_e( 'What this program covers', 'ssdi' ); ?></h2>
				<div style="margin-top:1.25rem;font-size:1.05rem"><?php the_content(); ?></div>
			</div>
			<div class="visual-block" style="background:<?php echo esc_attr( $colors['var'] ); ?>"><?php ssdi_icon( $icon_key ); ?></div>
		</div>
	</section>

	<!-- Learning Outcomes -->
	<?php if ( ! empty( $outcome_lines ) ) : ?>
		<section style="background:var(--paper-dim)">
			<div class="container">
				<div class="section-head">
					<div class="eyebrow"><?php esc_html_e( 'Learning Outcomes', 'ssdi' ); ?></div>
					<h2><?php esc_html_e( "What you'll be able to do", 'ssdi' ); ?></h2>
				</div>
				<ul style="max-width:760px">
					<?php foreach ( $outcome_lines as $line ) : ?>
						<li style="display:flex;gap:0.7em;padding-block:0.6em;border-bottom:1px solid var(--line)">
							<span style="color:<?php echo esc_attr( $colors['hex'] ); ?>;flex-shrink:0"><?php ssdi_icon( 'check-circle' ); ?></span>
							<span><?php echo esc_html( $line ); ?></span>
						</li>
					<?php endforeach; ?>
				</ul>
			</div>
		</section>
	<?php endif; ?>

	<!-- Course Modules (related courses act as modules) -->
	<?php if ( ! empty( $related_courses ) ) : ?>
		<section>
			<div class="container">
				<div class="section-head">
					<div class="eyebrow"><?php esc_html_e( 'Course Modules', 'ssdi' ); ?></div>
					<h2><?php esc_html_e( 'How the program is structured', 'ssdi' ); ?></h2>
				</div>
				<div class="courses-grid">
					<?php foreach ( $related_courses as $course ) : ssdi_render_course_card( $course ); endforeach; ?>
				</div>
			</div>
		</section>
	<?php endif; ?>

	<!-- Certification -->
	<section style="background:var(--paper-dim)">
		<div class="container">
			<div class="cert-banner reveal">
				<div class="container-inner">
					<h2><?php esc_html_e( 'Certification', 'ssdi' ); ?></h2>
					<p>
						<?php
						printf(
							/* translators: %s: program title */
							esc_html__( 'Finish all modules and the practical project to receive a verifiable SSDI %s Certificate, logged in our graduate registry and recognized by our partner organizations.', 'ssdi' ),
							esc_html( get_the_title() )
						);
						?>
					</p>
					<a href="<?php echo esc_url( home_url( '/courses/' ) ); ?>" class="btn btn-primary" style="margin-top:1.5rem">
						<?php
						printf(
							/* translators: %s: program title */
							esc_html__( 'Enroll in %s', 'ssdi' ),
							esc_html( get_the_title() )
						);
						?>
						<?php ssdi_icon( 'arrow-right' ); ?>
					</a>
				</div>
				<div class="cert-seal-large"><?php ssdi_icon( 'seal' ); ?></div>
			</div>
		</div>
	</section>

	<?php
endwhile;

get_footer();
