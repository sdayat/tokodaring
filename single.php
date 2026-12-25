<?php // Template Artikel Tunggal (Single Post)
get_header(); ?>
<div class="container content-sidebar-wrap">
	<main id="primary" class="site-main">
		<?php while ( have_posts() ) : the_post(); ?>
			<article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
				<header class="entry-header">
					<?php the_title( '<h1 class="entry-title">', '</h1>' ); ?>
					<div class="entry-meta">
						<?php the_category( ', ' ); ?> &bull; <?php echo esc_html( get_the_author() ); ?> &bull; <?php echo esc_html( get_the_date() ); ?>
					</div>
				</header>
				<div class="share-box">
					<h3 class="share-box-title">Like &amp; Share!</h3>
					<p class="share-box-desc">Bantu sebarkan artikel ini apabila bermanfaat.</p>
					<div class="share-buttons"><?php tokodaring_share_links(); ?></div>
				</div>
				<div class="entry-content"><?php the_content(); ?></div>
				<?php the_tags( '<div class="post-tags"><span>Tag:</span> ', '', '</div>' ); ?>
				<?php
				the_post_navigation( array(
					'prev_text' => '<span class="nav-subtitle">&larr; Artikel Sebelumnya</span><span class="nav-title">%title</span>',
					'next_text' => '<span class="nav-subtitle">Artikel Selanjutnya &rarr;</span><span class="nav-title">%title</span>',
				) );
				?>
			</article>
			<?php
			// 1. Artikel Terbaru (4 Artikel, Meta + Kutipan 25 Kata)
			$current_id = get_the_ID();
			$latest_q   = new WP_Query( array(
				'post_type'              => 'post',
				'post_status'            => 'publish',
				'posts_per_page'         => 4,
				'post__not_in'           => array( $current_id ),
				'ignore_sticky_posts'    => true,
				'no_found_rows'          => true,
				'update_post_meta_cache' => false,
			) );
			if ( $latest_q->have_posts() ) : ?>
				<section class="related-latest-wrap" aria-label="Artikel Terbaru">
					<h3 class="related-section-title">Artikel Terbaru</h3>
					<div class="related-latest-list">
						<?php while ( $latest_q->have_posts() ) : $latest_q->the_post(); ?>
							<article class="related-latest-item">
								<h4 class="related-latest-title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h4>
								<div class="entry-meta"><?php the_category( ', ' ); ?> &bull; <?php echo esc_html( get_the_author() ); ?> &bull; <?php echo esc_html( get_the_date() ); ?></div>
								<p class="related-latest-excerpt"><?php echo esc_html( wp_trim_words( wp_strip_all_tags( get_the_excerpt() ), 25, '...' ) ); ?></p>
							</article>
						<?php endwhile; wp_reset_postdata(); ?>
					</div>
				</section>
			<?php endif; ?>
			<?php if ( comments_open() || get_comments_number() ) : comments_template(); endif; ?>
		<?php endwhile; ?>
	</main>
	<?php get_sidebar(); ?>
</div>
<?php
// 2. Artikel Lainnya (Grid 4 Kolom x 2 Baris = 8 Artikel Acak Lebar Penuh)
$grid_q = new WP_Query( array(
	'post_type'              => 'post',
	'post_status'            => 'publish',
	'posts_per_page'         => 8,
	'orderby'                => 'rand',
	'post__not_in'           => array( $current_id ),
	'ignore_sticky_posts'    => true,
	'no_found_rows'          => true,
	'update_post_meta_cache' => false,
) );
if ( $grid_q->have_posts() ) : ?>
	<section class="related-grid-section" aria-label="Artikel Lainnya">
		<div class="container related-grid-container">
			<h2 class="related-grid-heading">Artikel Lainnya</h2>
			<div class="related-grid-4col">
				<?php while ( $grid_q->have_posts() ) : $grid_q->the_post(); ?>
					<article class="related-grid-item">
						<h3 class="related-grid-title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
						<div class="related-grid-meta"><?php the_category( ', ' ); ?> &bull; <?php echo esc_html( get_the_author() ); ?> &bull; <?php echo esc_html( get_the_date() ); ?></div>
					</article>
				<?php endwhile; wp_reset_postdata(); ?>
			</div>
		</div>
	</section>
<?php endif; ?>
<?php get_footer(); ?>