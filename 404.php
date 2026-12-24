<?php
/**
 * Template untuk Halaman 404 Tidak Ditemukan (404.php)
 */
get_header();
?>

<div class="archive-header">
	<div class="container">
		<h1 class="archive-title">404 — Halaman Tidak Ditemukan</h1>
		<div class="archive-description">
			Maaf, halaman yang Anda cari mungkin telah dipindahkan, dihapus, atau alamat URL yang diketik kurang tepat.
		</div>
	</div>
</div>

<div class="container content-sidebar-wrap">
	<main id="primary" class="site-main">
		<section class="error-404 not-found">
			<h2>Apa yang bisa Anda lakukan selanjutnya?</h2>
			<p>Gunakan kotak pencarian di bawah ini untuk menemukan panduan atau artikel yang Anda butuhkan, atau kembali ke halaman utama.</p>

			<form role="search" method="get" class="header-search-form" style="max-width: 420px; margin: 1.5rem 0 2rem;" action="<?php echo esc_url( home_url( '/' ) ); ?>">
				<input type="search" class="header-search-input" style="flex: 1; width: 100%; padding: 0.65rem 0.85rem;" placeholder="Cari panduan atau artikel..." value="" name="s" aria-label="Cari" />
				<button type="submit" class="header-search-submit" aria-label="Mulai pencarian">
					<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
						<circle cx="11" cy="11" r="8"></circle>
						<line x1="21" y1="21" x2="16.65" y2="16.65"></line>
					</svg>
				</button>
			</form>

			<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="btn-dark">Kembali ke Beranda</a>
		</section>
	</main>

	<?php get_sidebar(); ?>
</div>

<?php
get_footer();
