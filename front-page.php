<?php
/**
 * Front Page Template.
 * Assigned automatically by WordPress when a static page is set as
 * the homepage (Settings → Reading), OR can be selected manually
 * as "Front Page" in the Page Attributes box.
 *
 * @package SSDI
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

$stats         = ssdi_get_homepage_stats();
$contact       = ssdi_get_contact_info();
$hero_eyebrow  = get_theme_mod( 'ssdi_hero_eyebrow', 'Mogadishu · Enrollment open for 2026 cohorts' );
$hero_subtext  = get_theme_mod( 'ssdi_hero_subtext', 'SSDI trains students, graduates, and professionals in Digital, Business, and Health skills — then certifies the outcome, not just the attendance.' );

$programs = get_posts( array(
	'post_type'      => 'ssdi_program',
	'posts_per_page' => 3,
	'orderby'        => 'menu_order',
	'order'          => 'ASC',
) );

$featured_courses = get_posts( array(
	'post_type'      => 'ssdi_course',
	'posts_per_page' => 3,
	'meta_key'       => 'ssdi_course_enrolled',
	'orderby'        => 'meta_value_num',
	'order'          => 'DESC',
) );

$stories = get_posts( array(
	'post_type'      => 'ssdi_story',
	'posts_per_page' => 3,
) );
?>

<!-- ============ HERO ============ -->
<section class="hero">
	<div class="container hero-grid">
		<div>
			<div class="hero-eyebrow"><?php echo esc_html( $hero_eyebrow ); ?></div>
			<h1><?php echo ssdi_hero_heading_html(); /* phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped inside helper */ ?></h1>
			<p class="hero-sub"><?php echo esc_html( $hero_subtext ); ?></p>
			<div class="hero-actions">
				<a href="<?php echo esc_url( home_url( '/courses/' ) ); ?>" class="btn btn-primary"><?php esc_html_e( 'Browse Courses', 'ssdi' ); ?> <?php ssdi_icon( 'arrow-right' ); ?></a>
				<a href="<?php echo esc_url( home_url( '/programs/' ) ); ?>" class="btn btn-ghost-light"><?php esc_html_e( 'View Programs', 'ssdi' ); ?></a>
			</div>
		</div>
		<div class="transcript-card reveal">
			<div class="transcript-card-head">
				<span class="label"><?php esc_html_e( 'Institutional Record — FY2026', 'ssdi' ); ?></span>
				<span class="transcript-seal"><?php ssdi_icon( 'seal' ); ?></span>
			</div>
			<?php foreach ( $stats as $stat ) : ?>
				<div class="transcript-row">
					<span class="t-name"><?php echo esc_html( $stat['label'] ); ?></span>
					<span class="t-val"><?php echo esc_html( number_format_i18n( $stat['count'] ) . $stat['suffix'] ); ?></span>
				</div>
			<?php endforeach; ?>
		</div>
	</div>
</section>

<!-- ============ STATS STRIP ============ -->
<div class="stats-strip">
	<div class="container stats-grid">
		<?php foreach ( $stats as $stat ) : ?>
			<div class="stat-item reveal">
				<div class="stat-figure" data-count="<?php echo esc_attr( $stat['count'] ); ?>" data-suffix="<?php echo esc_attr( $stat['suffix'] ); ?>">0</div>
				<div class="stat-label"><?php echo esc_html( $stat['label'] ); ?></div>
			</div>
		<?php endforeach; ?>
	</div>
</div>

<!-- ============ INSTITUTION INTRO ============ -->
<section>
	<div class="container split">
		<div>
			<div class="eyebrow"><?php esc_html_e( 'Who We Are', 'ssdi' ); ?></div>
			<h2><?php esc_html_e( 'A training institution built around one outcome: employability.', 'ssdi' ); ?></h2>
			<p style="margin-top:1.25rem;font-size:1.05rem"><?php esc_html_e( "Somali Skill Development Institution exists because Somalia's youth don't lack ambition — they lack structured access to practical, certifiable skills. We close that gap with short, intensive, outcome-driven programs across Digital, Business, and Health skills.", 'ssdi' ); ?></p>
			<p style="margin-top:1rem"><?php esc_html_e( 'Every course ends in a real certification and a real next step — a job lead, a freelance contract, or a business plan ready to launch.', 'ssdi' ); ?></p>
			<a href="<?php echo esc_url( home_url( '/about/' ) ); ?>" class="btn btn-outline" style="margin-top:1.75rem"><?php esc_html_e( 'Our Story', 'ssdi' ); ?> <?php ssdi_icon( 'arrow-right' ); ?></a>
		</div>
		<div class="visual-block" style="background:var(--blue)"><?php ssdi_icon( 'seal' ); ?></div>
	</div>
</section>

<!-- ============ POPULAR PROGRAMS ============ -->
<section class="tight" style="background:var(--paper-dim)">
	<div class="container">
		<div class="section-head center">
			<div class="eyebrow" style="justify-content:center"><?php esc_html_e( 'Learning Categories', 'ssdi' ); ?></div>
			<h2><?php esc_html_e( 'Three programs. One certification standard.', 'ssdi' ); ?></h2>
			<p><?php esc_html_e( 'Every program is built and reviewed by working professionals in that field, then mapped to real entry-level and freelance opportunities in the Somali market.', 'ssdi' ); ?></p>
		</div>
		<?php if ( ! empty( $programs ) ) : ?>
			<div class="programs-grid">
				<?php foreach ( $programs as $program ) : ssdi_render_program_card( $program ); endforeach; ?>
			</div>
		<?php else : ?>
			<p class="text-center" style="font-family:var(--font-mono);font-size:0.85rem">
				<?php esc_html_e( 'No programs published yet — add some under Programs in wp-admin.', 'ssdi' ); ?>
			</p>
		<?php endif; ?>
	</div>
</section>

<!-- ============ WHY CHOOSE SSDI ============ -->
<section>
	<div class="container">
		<div class="section-head">
			<div class="eyebrow"><?php esc_html_e( 'Why Choose SSDI', 'ssdi' ); ?></div>
			<h2><?php esc_html_e( 'What sets our training apart', 'ssdi' ); ?></h2>
		</div>
		<div class="why-grid">
			<div class="why-item reveal"><?php ssdi_icon( 'award' ); ?><h3><?php esc_html_e( 'Recognized Certification', 'ssdi' ); ?></h3><p><?php esc_html_e( 'Every graduate receives a verifiable certificate accepted by our partner employers and organizations.', 'ssdi' ); ?></p></div>
			<div class="why-item reveal"><?php ssdi_icon( 'users' ); ?><h3><?php esc_html_e( 'Working Instructors', 'ssdi' ); ?></h3><p><?php esc_html_e( 'You learn from practitioners currently working in digital marketing, business, and health — not just lecturers.', 'ssdi' ); ?></p></div>
			<div class="why-item reveal"><?php ssdi_icon( 'target' ); ?><h3><?php esc_html_e( 'Outcome-Focused Curriculum', 'ssdi' ); ?></h3><p><?php esc_html_e( "Every module maps to a real task you'll be asked to do on the job or in your own business.", 'ssdi' ); ?></p></div>
			<div class="why-item reveal"><?php ssdi_icon( 'globe' ); ?><h3><?php esc_html_e( 'Built for Somalia', 'ssdi' ); ?></h3><p><?php esc_html_e( 'Case studies, payment systems (EVC Plus, Hormuud), and language fit the local market — not a generic import.', 'ssdi' ); ?></p></div>
		</div>
	</div>
</section>

<!-- ============ FEATURED COURSES ============ -->
<section style="background:var(--paper-dim)">
	<div class="container">
		<div class="section-head" style="display:flex;justify-content:space-between;align-items:flex-end;flex-wrap:wrap;gap:1rem;max-width:none">
			<div>
				<div class="eyebrow"><?php esc_html_e( 'Featured Courses', 'ssdi' ); ?></div>
				<h2><?php esc_html_e( 'Start with one of our most enrolled courses', 'ssdi' ); ?></h2>
			</div>
			<a href="<?php echo esc_url( home_url( '/courses/' ) ); ?>" class="btn btn-outline"><?php esc_html_e( 'View All Courses', 'ssdi' ); ?> <?php ssdi_icon( 'arrow-right' ); ?></a>
		</div>
		<?php if ( ! empty( $featured_courses ) ) : ?>
			<div class="courses-grid">
				<?php foreach ( $featured_courses as $course ) : ssdi_render_course_card( $course ); endforeach; ?>
			</div>
		<?php else : ?>
			<p class="text-center" style="font-family:var(--font-mono);font-size:0.85rem">
				<?php esc_html_e( 'No courses published yet — add some under Courses in wp-admin.', 'ssdi' ); ?>
			</p>
		<?php endif; ?>
	</div>
</section>

<!-- ============ STUDENT SUCCESS STORIES ============ -->
<section>
	<div class="container">
		<div class="section-head center">
			<div class="eyebrow" style="justify-content:center"><?php esc_html_e( 'Student Success Stories', 'ssdi' ); ?></div>
			<h2><?php esc_html_e( 'Real graduates, real outcomes', 'ssdi' ); ?></h2>
		</div>
		<?php if ( ! empty( $stories ) ) : ?>
			<div class="courses-grid">
				<?php foreach ( $stories as $story ) : ssdi_render_story_card( $story ); endforeach; ?>
			</div>
		<?php else : ?>
			<p class="text-center" style="font-family:var(--font-mono);font-size:0.85rem">
				<?php esc_html_e( 'No success stories published yet — add some under Success Stories in wp-admin.', 'ssdi' ); ?>
			</p>
		<?php endif; ?>
	</div>
</section>

<!-- ============ CERTIFICATION BENEFITS ============ -->
<section class="tight">
	<div class="container">
		<div class="cert-banner reveal">
			<div class="container-inner">
				<h2><?php esc_html_e( 'A certificate employers actually recognize', 'ssdi' ); ?></h2>
				<p><?php esc_html_e( "Each SSDI certificate is logged in our verifiable graduate registry and shared directly with our partner organizations during hiring season.", 'ssdi' ); ?></p>
				<a href="<?php echo esc_url( home_url( '/courses/' ) ); ?>" class="btn btn-primary" style="margin-top:1.5rem"><?php esc_html_e( 'Get Certified', 'ssdi' ); ?> <?php ssdi_icon( 'arrow-right' ); ?></a>
			</div>
			<div class="cert-seal-large"><?php ssdi_icon( 'seal' ); ?></div>
		</div>
	</div>
</section>

<!-- ============ PARTNER ORGANIZATIONS ============ -->
<section class="tight">
	<div class="container">
		<div class="section-head center">
			<div class="eyebrow" style="justify-content:center"><?php esc_html_e( 'Partner Organizations', 'ssdi' ); ?></div>
			<h2><?php esc_html_e( 'Trusted by employers across Somalia', 'ssdi' ); ?></h2>
		</div>
		<div class="partners-strip">
			<span class="partner-logo">HORMUUD TELECOM</span>
			<span class="partner-logo">EVC PLUS</span>
			<span class="partner-logo">SOMALI CHAMBER OF COMMERCE</span>
			<span class="partner-logo">MOGADISHU YOUTH NETWORK</span>
			<span class="partner-logo">BANAADIR HEALTH ALLIANCE</span>
		</div>
	</div>
</section>

<!-- ============ FINAL CTA ============ -->
<section>
	<div class="container">
		<div class="cta-band reveal">
			<h2><?php esc_html_e( 'Your next certificate starts with one enrollment.', 'ssdi' ); ?></h2>
			<p><?php esc_html_e( 'Choose a program, pick your course, and join the next SSDI cohort in Mogadishu or online.', 'ssdi' ); ?></p>
			<div class="hero-actions">
				<a href="<?php echo esc_url( home_url( '/courses/' ) ); ?>" class="btn btn-primary"><?php esc_html_e( 'Browse Courses', 'ssdi' ); ?> <?php ssdi_icon( 'arrow-right' ); ?></a>
				<a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>" class="btn btn-ghost-light"><?php esc_html_e( 'Talk to Admissions', 'ssdi' ); ?></a>
			</div>
		</div>
	</div>
</section>

<?php get_footer(); ?>
