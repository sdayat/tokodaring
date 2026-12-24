<?php
/**
 * Template untuk Halaman Artikel Tunggal (single.php)
 */
get_header();
?>

<div class="container content-sidebar-wrap">
	<main id="primary" class="site-main">
		<?php
		while ( have_posts() ) :
			the_post();
			$current_id = get_the_ID();
			?>
			<article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
				<header class="entry-header">
					<h1 class="entry-title"><?php the_title(); ?></h1>
					<div class="entry-meta">
						<?php the_category( ', ' ); ?> &bull;
						<?php the_author(); ?> &bull;
						<time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>"><?php echo get_the_date(); ?></time>
					</div>
				</header>

				<div class="share-box">
					<p class="share-box-title">Like &amp; Share:</p>
					<p class="share-box-desc">Bagikan artikel ini jika bermanfaat bagi orang lain!</p>
					<div class="share-buttons">
						<?php tokodaring_share_links(); ?>
					</div>
				</div>

				<div class="entry-content">
					<?php the_content(); ?>
				</div>

				<?php the_tags( '<div class="post-tags"><span>Tag:</span> ', '', '</div>' ); ?>
			</article>

			<?php
			// 1. RELATED POST MODEL 1: 4 Artikel Terbaru + Meta + 25 Kata Pertama
			$latest_query = new WP_Query(
				array(
					'post_type'              => 'post',
					'post_status'            => 'publish',
					'posts_per_page'         => 4,
					'post__not_in'           => array( $current_id ),
					'ignore_sticky_posts'    => true,
					'no_found_rows'          => true,
					'update_post_meta_cache' => false,
				)
			);

			if ( $latest_query->have_posts() ) :
				?>
				<section class="related-latest-wrap">
					<h2 class="related-section-title">Artikel Terbaru</h2>
					<div class="related-latest-list">
						<?php
						while ( $latest_query->have_posts() ) :
							$latest_query->the_post();
							$excerpt_25 = wp_trim_words( wp_strip_all_tags( strip_shortcodes( get_the_content() ) ), 25, '...' );
							?>
							<article class="related-latest-item">
								<h3 class="related-latest-title">
									<a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
								</h3>
								<div class="entry-meta">
									<?php the_category( ', ' ); ?> &bull;
									<?php the_author(); ?> &bull;
									<time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>"><?php echo get_the_date(); ?></time>
								</div>
								<p class="related-latest-excerpt"><?php echo esc_html( $excerpt_25 ); ?></p>
							</article>
						<?php endwhile; ?>
					</div>
				</section>
				<?php
				wp_reset_postdata();
			endif;

			// 2. KOLOM KOMENTAR (Sesuai Pengaturan Discussion WordPress)
			if ( comments_open() || get_comments_number() ) :
				comments_template();
			endif;

		endwhile;
		?>
	</main>

	<?php get_sidebar(); ?>
</div>

<?php
// 3. RELATED POST MODEL 2: 8 Artikel Lainnya (Grid 4x2 Random, Lebar Sejajar Menu)
$random_query = new WP_Query(
	array(
		'post_type'              => 'post',
		'post_status'            => 'publish',
		'posts_per_page'         => 8,
		'orderby'                => 'rand',
		'post__not_in'           => array( get_the_ID() ),
		'ignore_sticky_posts'    => true,
		'no_found_rows'          => true,
		'update_post_meta_cache' => false,
	)
);

if ( $random_query->have_posts() ) :
	?>
	<section class="related-grid-section">
		<div class="related-grid-container">
			<h2 class="related-grid-heading">Artikel Lainnya</h2>
			<div class="related-grid-4col">
				<?php
				while ( $random_query->have_posts() ) :
					$random_query->the_post();
					?>
					<article class="related-grid-item">
						<h3 class="related-grid-title">
							<a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
						</h3>
						<div class="related-grid-meta">
							<?php the_category( ', ' ); ?> &bull;
							<time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>"><?php echo get_the_date(); ?></time> &bull;
							By <?php the_author(); ?>
						</div>
					</article>
				<?php endwhile; ?>
			</div>
		</div>
	</section>
	<?php
	wp_reset_postdata();
endif;

get_footer();
