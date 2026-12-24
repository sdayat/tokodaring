<?php
/**
 * Header template minimalis
 */
?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<div id="page" class="site">
	<header id="masthead" class="site-header">
		<div class="site-branding">
			<?php if ( is_front_page() && is_home() ) : ?>
				<h1 class="site-title"><a href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home"><?php bloginfo( 'name' ); ?></a></h1>
			<?php else : ?>
				<p class="site-title"><a href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home"><?php bloginfo( 'name' ); ?></a></p>
			<?php endif; ?>

			<?php
			$description = get_bloginfo( 'description', 'display' );
			if ( $description ) :
				?>
				<p class="site-description"><?php echo esc_html( $description ); ?></p>
			<?php endif; ?>
		</div>

		<div class="nav-wrapper">
			<div class="container nav-bar">
				<div class="menu-carousel-wrap">
					<button type="button" class="nav-scroll-btn nav-prev" aria-label="Geser menu ke kiri">&#8249;</button>

					<nav id="site-navigation" class="main-navigation" aria-label="Menu Utama">
						<?php
						if ( has_nav_menu( 'menu-1' ) ) {
							wp_nav_menu(
								array(
									'theme_location' => 'menu-1',
									'menu_id'        => 'primary-menu',
									'menu_class'     => 'main-menu',
									'container'      => false,
									'depth'          => 3,
								)
							);
						}
						?>
					</nav>

					<button type="button" class="nav-scroll-btn nav-next" aria-label="Geser menu ke kanan">&#8250;</button>
				</div>

				<div class="nav-actions">
					<form role="search" method="get" class="header-search-form" action="<?php echo esc_url( home_url( '/' ) ); ?>">
						<input type="search" class="header-search-input" placeholder="Cari" value="<?php echo get_search_query(); ?>" name="s" aria-label="Cari" />
						<button type="submit" class="header-search-submit" aria-label="Mulai pencarian">
							<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
								<circle cx="11" cy="11" r="8"></circle>
								<line x1="21" y1="21" x2="16.65" y2="16.65"></line>
							</svg>
						</button>
					</form>
				</div>
			</div>
		</div>
	</header>

	<?php if ( ! is_front_page() && function_exists( 'rank_math_the_breadcrumbs' ) ) : ?>
		<div class="container breadcrumbs-wrap">
			<?php rank_math_the_breadcrumbs(); ?>
		</div>
	<?php endif; ?>
