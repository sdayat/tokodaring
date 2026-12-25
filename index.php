<?php // Template Induk Daftar Artikel Blog
get_header(); ?>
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
			<p>Belum ada artikel yang diterbitkan.</p>
		<?php endif; ?>
	</main>
	<?php get_sidebar(); ?>
</div>
<?php get_footer(); ?>