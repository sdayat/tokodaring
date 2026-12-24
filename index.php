<?php
/**
 * Template utama untuk Halaman Blog / Daftar Semua Artikel (index.php)
 */
get_header();
?>

<div class="archive-header">
	<div class="container">
		<h1 class="archive-title">
			<?php
			if ( is_home() && ! is_front_page() ) {
				single_post_title();
			} else {
				echo 'Blog &amp; Artikel Terbaru';
			}
			?>
		</h1>
		<?php
		if ( is_home() && ! is_front_page() ) {
			$blog_page_id = get_option( 'page_for_posts' );
			$blog_excerpt = get_post_field( 'post_excerpt', $blog_page_id );
			if ( $blog_excerpt ) {
				echo '<div class="archive-description">' . esc_html( $blog_excerpt ) . '</div>';
			}
		}
		?>
	</div>
</div>

<div class="container content-sidebar-wrap">
	<main id="primary" class="site-main">
		<?php if ( have_posts() ) : ?>
			<?php
			while ( have_posts() ) :
				the_post();
				?>
				<article id="post-<?php the_ID(); ?>" <?php post_class( 'post-item' ); ?>>
					<header class="entry-header">
						<h2 class="entry-title">
							<a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
						</h2>
						<div class="entry-meta">
							<?php the_category( ', ' ); ?> &bull;
							<?php the_author(); ?> &bull;
							<time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>"><?php echo get_the_date(); ?></time>
						</div>
					</header>

					<div class="entry-summary">
						<?php the_excerpt(); ?>
					</div>
				</article>
				<?php
			endwhile;

			the_posts_pagination(
				array(
					'prev_text' => '&laquo; Sebelumnya',
					'next_text' => 'Berikutnya &raquo;',
				)
			);
			?>
		<?php else : ?>
			<p>Belum ada artikel yang dipublikasikan.</p>
		<?php endif; ?>
	</main>

	<?php get_sidebar(); ?>
</div>

<?php
get_footer();
