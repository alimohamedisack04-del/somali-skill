<?php
/**
 * The template for displaying comments.
 * Loaded via comments_template() from single.php.
 *
 * @package SSDI
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( post_password_required() ) {
	return;
}
?>

<div id="comments" class="comments-area">

	<?php if ( have_comments() ) : ?>
		<h3 class="comments-title">
			<?php
			$comment_count = get_comments_number();
			if ( '1' === $comment_count ) {
				esc_html_e( '1 Comment', 'ssdi' );
			} else {
				printf(
					/* translators: %s: number of comments */
					esc_html( _n( '%s Comment', '%s Comments', $comment_count, 'ssdi' ) ),
					esc_html( number_format_i18n( $comment_count ) )
				);
			}
			?>
		</h3>

		<ol class="comment-list" style="margin-top:1.5rem">
			<?php
			wp_list_comments( array(
				'style'       => 'ol',
				'short_ping'  => true,
				'avatar_size' => 44,
			) );
			?>
		</ol>

		<?php
		the_comments_pagination( array(
			'prev_text' => __( '&larr; Older Comments', 'ssdi' ),
			'next_text' => __( 'Newer Comments &rarr;', 'ssdi' ),
		) );
		?>
	<?php endif; ?>

	<?php if ( ! comments_open() && get_comments_number() ) : ?>
		<p class="no-comments" style="font-family:var(--font-mono);font-size:0.85rem;color:var(--gray-600)">
			<?php esc_html_e( 'Comments are closed.', 'ssdi' ); ?>
		</p>
	<?php endif; ?>

	<?php
	comment_form( array(
		'class_submit'  => 'btn btn-primary',
		'title_reply'   => __( 'Leave a Reply', 'ssdi' ),
		'comment_field' => '<div class="field"><label for="comment">' . esc_html__( 'Comment', 'ssdi' ) . '</label><textarea id="comment" name="comment" rows="5" required></textarea></div>',
	) );
	?>

</div>
