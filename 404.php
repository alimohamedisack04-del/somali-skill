<?php
/**
 * The template for displaying 404 pages (not found).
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
		<?php ssdi_breadcrumb( __( 'Page Not Found', 'ssdi' ) ); ?>
		<h1><?php esc_html_e( '404 — Page Not Found', 'ssdi' ); ?></h1>
		<p class="lede"><?php esc_html_e( "The page you're looking for may have moved or no longer exists. Let's get you back on track.", 'ssdi' ); ?></p>
	</div>
</section>

<section>
	<div class="container" style="max-width:640px;text-align:center">
		<div class="card" style="padding:3rem">
			<?php ssdi_icon( 'compass' ); ?>
			<h2 style="margin-top:1.5rem"><?php esc_html_e( 'Try one of these instead', 'ssdi' ); ?></h2>
			<div style="margin-top:1.5rem">
				<?php get_search_form(); ?>
			</div>
			<div class="hero-actions" style="justify-content:center;margin-top:2rem">
				<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="btn btn-primary"><?php esc_html_e( 'Back to Homepage', 'ssdi' ); ?></a>
				<a href="<?php echo esc_url( home_url( '/courses/' ) ); ?>" class="btn btn-outline"><?php esc_html_e( 'Browse Courses', 'ssdi' ); ?></a>
			</div>
		</div>
	</div>
</section>

<?php get_footer(); ?>
