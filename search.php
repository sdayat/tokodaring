<?php // Template Hasil Pencarian
get_header(); ?>
<header class="archive-header">
	<div class="container">
		<h1 class="archive-title">Hasil Pencarian: &ldquo;<?php echo esc_html( get_search_query() ); ?>&rdquo;</h1>
		<div class="archive-description">Ditemukan <?php echo intval( $wp_query->found_posts ); ?> artikel yang cocok.</div>
	</div>
</header>
<div class="container content-sidebar-wrap">
	<main id="primary" class="site-main">
		<?php if ( have_posts() ) : ?>
			<?php while ( have_posts() ) : the_post(); ?>
				<article id="post-<?php the_ID(); ?>" <?php post_class( 'post-item' ); ?>>
					<header class="entry-header">
						<?php the_title( '<h2 class="entry-title"><a href="' . esc_url( get_permalink() ) . '" rel="bookmark">', '</a></h2>' ); ?>
						<div class="entry-meta"><?php the_category( ', ' ); ?> &bull; <?php echo esc_html( get_the_author() ); ?> &bull; <?php echo esc_html( get_the_date() ); ?></div>
					</header>
					<div class="entry-summary"><?php the_excerpt(); ?></div>
				</article>
			<?php endwhile; ?>
			<?php the_posts_pagination( array( 'mid_size' => 1, 'prev_text' => '&larr; Sebelumnya', 'next_text' => 'Berikutnya &rarr;' ) ); ?>
		<?php else : ?>
			<p>Maaf, tidak ada artikel yang cocok dengan kata kunci tersebut. Silakan coba kata kunci lain:</p>
			<?php get_search_form(); ?>
		<?php endif; ?>
	</main>
	<?php get_sidebar(); ?>
</div>
<?php get_footer(); ?>