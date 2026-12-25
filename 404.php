<?php // Template Halaman Error 404
get_header(); ?>
<main id="primary" class="container page-full-width" style="text-align:center;max-width:680px;">
	<h1 class="archive-title" style="margin-bottom:.75rem;">404 &mdash; Halaman Tidak Ditemukan</h1>
	<p style="color:#5f6368;margin-bottom:1.75rem;">Maaf, halaman yang Anda cari mungkin sudah dipindahkan, dihapus, atau alamat URL yang dimasukkan kurang tepat.</p>
	<div style="max-width:420px;margin:0 auto 2rem;"><?php get_search_form(); ?></div>
	<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="btn-dark">Kembali ke Beranda</a>
</main>
<?php get_footer(); ?>