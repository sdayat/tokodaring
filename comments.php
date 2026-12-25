<?php // Template Komentar Minimalis Bahasa Indonesia
if ( post_password_required() ) {
	return;
}
?>
<div id="comments" class="comments-area">
	<?php if ( have_comments() ) : ?>
		<h3 class="comments-title">
			<?php
			$comment_count = get_comments_number();
			echo esc_html( number_format_i18n( $comment_count ) . ' Komentar' );
			?>
		</h3>
		<ol class="comment-list">
			<?php wp_list_comments( array( 'style' => 'ol', 'short_ping' => true, 'avatar_size' => 36 ) ); ?>
		</ol>
		<?php the_comments_navigation( array( 'prev_text' => '&larr; Komentar Lama', 'next_text' => 'Komentar Baru &rarr;' ) ); ?>
	<?php endif; ?>
	<?php if ( ! comments_open() && get_comments_number() && post_type_supports( get_post_type(), 'comments' ) ) : ?>
		<p class="no-comments">Komentar telah ditutup.</p>
	<?php endif; ?>
	<?php
	comment_form( array(
		'title_reply'          => 'Tinggalkan Komentar',
		'title_reply_to'       => 'Balas Komentar %s',
		'cancel_reply_link'    => 'Batal Balas',
		'label_submit'         => 'Kirim Komentar',
		'class_submit'         => 'btn-dark',
		'comment_notes_before' => '<p class="comment-notes">Alamat email Anda tidak akan dipublikasikan. Ruas yang wajib diisi ditandai *</p>',
	) );
	?>
</div>