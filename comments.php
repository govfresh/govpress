<?php
/**
 * The template for displaying Comments.
 *
 * The area of the page that contains both current comments
 * and the comment form. The actual display of comments is
 * handled by a callback to govpress_comment() which is
 * located in the inc/template-tags.php file.
 *
 * @package GovPress
 */

/*
 * If the current post is protected by a password and
 * the visitor has not yet entered the password we will
 * return early without loading the comments.
 */
if ( post_password_required() ) {
	return;
}
?>

<div id="comments" class="comments-area">

	<?php // You can start editing here -- including this comment! ?>

	<?php if ( have_comments() ) : ?>
		<h2 class="comments-title">
			<?php
				printf( _nx( 'One thought on &ldquo;%2$s&rdquo;', '%1$s thoughts on &ldquo;%2$s&rdquo;', get_comments_number(), 'comments title', 'govpress' ),
					number_format_i18n( get_comments_number() ), '<span>' . get_the_title() . '</span>' );
			?>
		</h2>

		<?php if ( get_comment_pages_count() > 1 && get_option( 'page_comments' ) ) : // are there comments to navigate through ?>
		<nav id="comment-nav-above" class="comment-navigation" aria-labelledby="comment-nav-above-heading">
			<h2 id="comment-nav-above-heading" class="screen-reader-text"><?php _e( 'Comment navigation', 'govpress' ); ?></h2>
			<div class="nav-previous"><?php previous_comments_link( __( '&larr; Older Comments', 'govpress' ) ); ?></div>
			<div class="nav-next"><?php next_comments_link( __( 'Newer Comments &rarr;', 'govpress' ) ); ?></div>
		</nav><!-- #comment-nav-above -->
		<?php endif; // check for comment navigation ?>

		<ol class="comment-list">
			<?php
				wp_list_comments( array(
					'style'       => 'ol',
					'short_ping'  => true,
					'avatar_size' => 55,
					'max_depth'	  => '3'
				) );
			?>
		</ol><!-- .comment-list -->

		<?php if ( get_comment_pages_count() > 1 && get_option( 'page_comments' ) ) : // are there comments to navigate through ?>
		<nav id="comment-nav-below" class="comment-navigation" aria-labelledby="comment-nav-below-heading">
			<h2 id="comment-nav-below-heading" class="screen-reader-text"><?php _e( 'Comment navigation', 'govpress' ); ?></h2>
			<div class="nav-previous"><?php previous_comments_link( __( '&larr; Older Comments', 'govpress' ) ); ?></div>
			<div class="nav-next"><?php next_comments_link( __( 'Newer Comments &rarr;', 'govpress' ) ); ?></div>
		</nav><!-- #comment-nav-below -->
		<?php endif; // check for comment navigation ?>

	<?php endif; // have_comments() ?>

	<?php
		// If comments are closed and there are comments, let's leave a little note, shall we?
		if ( ! comments_open() && '0' != get_comments_number() && post_type_supports( get_post_type(), 'comments' ) ) :
	?>
		<p class="no-comments"><?php _e( 'Comments are closed.', 'govpress' ); ?></p>
	<?php endif; ?>

	<?php
		// Say what happens after someone submits a comment (3.3.5).
		if ( get_option( 'comment_moderation' ) || get_option( 'comment_previously_approved' ) ) {
			$govpress_comment_help = __( 'Your comment may need to be approved before it shows on this page.', 'govpress' );
		} else {
			$govpress_comment_help = __( 'Your comment shows on this page as soon as you submit it.', 'govpress' );
		}
		comment_form( array(
			'comment_notes_after' => '<p class="comment-notes-after">' . esc_html( $govpress_comment_help ) . '</p>',
		) );
	?>

</div><!-- #comments -->
