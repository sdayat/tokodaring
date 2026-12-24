<?php
/**
 * Template untuk Halaman Hasil Pencarian (search.php)
 */
get_header();
?>

<div class="archive-header">
	<div class="container">
		<h1 class="archive-title">
			Hasil Pencarian: <span>"<?php echo esc_html( get_search_query() ); ?>"</span>
		</h1>
		<div class="archive-description">
			<?php
			global $wp_query;
			printf( 'Ditemukan %d artikel yang sesuai dengan kata kunci Anda.', intval( $wp_query->found_posts ) );
			?>
		</div>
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
							<?php if ( 'post' === get_post_type() ) : ?>
								<?php the_category( ', ' ); ?> &bull;
							<?php endif; ?>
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
			<div class="no-results">
				<h2>Tidak ada hasil yang cocok</h2>
				<p>Maaf, tidak ditemukan artikel untuk kata kunci tersebut. Silakan coba kata kunci lain.</p>
				<form role="search" method="get" class="header-search-form" style="max-width: 400px; margin-top: 1.5rem;" action="<?php echo esc_url( home_url( '/' ) ); ?>">
					<input type="search" class="header-search-input" style="flex: 1; width: 100%; padding: 0.65rem 0.85rem;" placeholder="Cari artikel lain..." value="<?php echo get_search_query(); ?>" name="s" aria-label="Cari" />
					<button type="submit" class="header-search-submit" aria-label="Mulai pencarian">
						<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
							<circle cx="11" cy="11" r="8"></circle>
							<line x1="21" y1="21" x2="16.65" y2="16.65"></line>
						</svg>
					</button>
				</form>
			</div>
		<?php endif; ?>
	</main>

	<?php get_sidebar(); ?>
</div>

<?php
get_footer();
