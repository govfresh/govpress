<?php
/**
 * @package GovPress
 */
?>

<article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
	<header class="entry-header">
		<h2 class="entry-title"><a href="<?php the_permalink(); ?>" rel="bookmark"><?php the_title(); ?></a></h2>

		<?php if ( 'post' == get_post_type() ) : ?>
		<div class="entry-meta">
			<?php govpress_posted_on(); ?>
		</div><!-- .entry-meta -->
		<?php endif; ?>
	</header><!-- .entry-header -->

	<?php if ( has_post_thumbnail() && ! is_search() ) : ?>
	<div class="entry-thumbnail">
		<a href="<?php the_permalink(); ?>" rel="bookmark"><?php the_post_thumbnail( 'large' ); ?></a>
	</div><!-- .entry-thumbnail -->
	<?php endif; ?>

	<?php if ( is_search() ) : // Only display Excerpts for Search ?>
	<div class="entry-summary">
		<?php the_excerpt(); ?>
	</div><!-- .entry-summary -->
	<?php else : ?>
	<div class="entry-content">
		<?php
			the_content( sprintf(
				/* translators: %s: post title, read only by screen readers. */
				__( 'Continue reading<span class="screen-reader-text"> %s</span> <span class="meta-nav" aria-hidden="true">&rarr;</span>', 'govpress' ),
				esc_html( get_the_title() )
			) );
		?>
		<?php
			wp_link_pages( array(
				'before' => '<div class="page-links">' . __( 'Pages:', 'govpress' ),
				'after'  => '</div>',
			) );
		?>
	</div><!-- .entry-content -->
	<?php endif; ?>

	<footer class="entry-meta">
		<ul class="entry-meta-taxonomy">
		<?php if ( 'post' == get_post_type() ) : // Hide category and tag text for pages on Search ?>
			<?php echo get_the_category_list('<li>','</li><li>','</li>'); ?>
			<?php echo get_the_tag_list('<li>','</li><li>','</li>'); ?>
		<?php endif; // End if 'post' == get_post_type() ?>

			<?php if ( ! post_password_required() && ( comments_open() || '0' != get_comments_number() ) ) : ?>
			<li class="comments-link"><?php
				$govpress_sr_title = '<span class="screen-reader-text"> ' . esc_html__( 'on', 'govpress' ) . ' ' . str_replace( '%', '&#37;', esc_html( get_the_title() ) ) . '</span>'; // A % in the title would be swapped for the count.
				comments_popup_link(
					__( 'Leave a comment', 'govpress' ) . $govpress_sr_title,
					__( '1 Comment', 'govpress' ) . $govpress_sr_title,
					__( '% Comments', 'govpress' ) . $govpress_sr_title
				);
			?></li>
			<?php endif; ?>

			<?php edit_post_link( govpress_edit_link_text(), '<li class="edit-link">', '</li>' ); ?>
		</ul>
	</footer><!-- .entry-meta -->

</article><!-- #post-## -->
