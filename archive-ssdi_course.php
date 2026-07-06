<?php
/**
 * Archive template for ssdi_course.
 * Note: the primary "Courses" page in the main nav uses
 * page-templates/template-courses.php (assigned to a real Page),
 * which includes the enrollment form and richer intro copy.
 * This archive template is the fallback WordPress uses if someone
 * lands on the raw CPT archive URL (e.g. via a direct link or search engine).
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
		<?php ssdi_breadcrumb( __( 'Courses', 'ssdi' ) ); ?>
		<h1><?php esc_html_e( 'All Courses', 'ssdi' ); ?></h1>
		<p class="lede"><?php esc_html_e( 'Browse every course across Digital, Business, and Health Skills.', 'ssdi' ); ?></p>
	</div>
</section>

<section>
	<div class="container">
		<div class="filter-bar">
			<button class="filter-chip active" data-filter="all"><?php esc_html_e( 'All Courses', 'ssdi' ); ?></button>
			<button class="filter-chip" data-filter="digital"><?php esc_html_e( 'Digital Skills', 'ssdi' ); ?></button>
			<button class="filter-chip" data-filter="business"><?php esc_html_e( 'Business Skills', 'ssdi' ); ?></button>
			<button class="filter-chip" data-filter="health"><?php esc_html_e( 'Health Skills', 'ssdi' ); ?></button>
		</div>

		<?php if ( have_posts() ) : ?>
			<div class="courses-grid">
				<?php
				while ( have_posts() ) :
					the_post();
					ssdi_render_course_card( get_post() );
				endwhile;
				?>
			</div>
			<?php ssdi_pagination(); ?>
		<?php else : ?>
			<p class="text-center" style="font-family:var(--font-mono);font-size:0.85rem"><?php esc_html_e( 'No courses published yet.', 'ssdi' ); ?></p>
		<?php endif; ?>
	</div>
</section>

<?php
get_footer();
