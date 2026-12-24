<?php
/**
 * Template Kolom Komentar Minimalis (comments.php)
 */
if ( post_password_required() ) {
	return;
}
?>

<section id="comments" class="comments-area">
	<?php if ( have_comments() ) : ?>
		<h2 class="comments-title">
			<?php
			$comment_count = get_comments_number();
			printf(
				'%d Komentar',
				intval( $comment_count )
			);
			?>
		</h2>

		<ol class="comment-list">
			<?php
			wp_list_comments(
				array(
					'style'       => 'ol',
					'short_ping'  => true,
					'avatar_size' => 36,
				)
			);
			?>
		</ol>

		<?php the_comments_navigation(); ?>

		<?php if ( ! comments_open() ) : ?>
			<p class="no-comments">Komentar telah ditutup untuk artikel ini.</p>
		<?php endif; ?>
	<?php endif; ?>
	
	<?php
	$commenter = wp_get_current_commenter();
	$consent   = empty( $commenter['comment_author_email'] ) ? '' : ' checked="checked"';

	comment_form(
		array(
			'title_reply'          => 'Berikan Komentar',
			'title_reply_before'   => '<h3 id="reply-title" class="comment-reply-title">',
			'title_reply_after'    => '</h3>',
			'label_submit'         => 'Kirim Komentar',
			'class_submit'         => 'btn-dark',
			'comment_notes_before' => '<p class="comment-notes">Tinggalkan komentar yang sopan & relevan. (*) Kolom wajib.</p>',
			'fields'               => array(
				'author'  => '<p class="comment-form-author"><label for="author">Nama <span class="required">*</span></label><input id="author" name="author" type="text" value="' . esc_attr( $commenter['comment_author'] ) . '" size="30" required /></p>',
				'email'   => '<p class="comment-form-email"><label for="email">Email <span class="required">*</span></label><input id="email" name="email" type="email" value="' . esc_attr( $commenter['comment_author_email'] ) . '" size="30" required /></p>',
				'url'     => '<p class="comment-form-url"><label for="url">Website</label><input id="url" name="url" type="url" value="' . esc_attr( $commenter['comment_author_url'] ) . '" size="30" /></p>',
				'cookies' => '<p class="comment-form-cookies-consent"><input id="wp-comment-cookies-consent" name="wp-comment-cookies-consent" type="checkbox" value="yes"' . $consent . ' /> <label for="wp-comment-cookies-consent">Simpan nama, email, dan website saya untuk komentar berikutnya.</label></p>',
			),
			'comment_field'        => '<p class="comment-form-comment"><label for="comment">Komentar <span class="required">*</span></label><textarea id="comment" name="comment" cols="45" rows="6" required></textarea></p>',
		)
	);
	?>

</section>
