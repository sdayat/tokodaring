<?php
/**
 * Tokodaring Ultra-Light Theme Functions
 *
 * @package Tokodaring
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * 1. Pengaturan Dasar Tema
 */
function tokodaring_setup() {
	add_theme_support( 'title-tag' );
	add_theme_support( 'html5', array( 'search-form', 'gallery', 'caption', 'style', 'script' ) );

	register_nav_menus(
		array(
			'menu-1' => 'Primary Menu (Header)',
		)
	);
}
add_action( 'after_setup_theme', 'tokodaring_setup' );

function tokodaring_content_width() {
	$GLOBALS['content_width'] = 760;
}
add_action( 'after_setup_theme', 'tokodaring_content_width', 0 );

/**
 * 2. Muat Style Utama & Hapus Seluruh CSS/JS Bawaan WP yang Tidak Perlu
 */
function tokodaring_assets() {
	wp_enqueue_style(
		'tokodaring-style',
		get_stylesheet_uri(),
		array(),
		filemtime( get_stylesheet_directory() . '/style.css' )
	);

	// Hapus seluruh CSS Gutenberg & tema klasik di frontend
	wp_dequeue_style( 'wp-block-library' );
	wp_dequeue_style( 'wp-block-library-theme' );
	wp_dequeue_style( 'wc-blocks-style' );
	wp_dequeue_style( 'global-styles' );
	wp_dequeue_style( 'classic-theme-styles' );
	
	// Balasan komentar bertingkat 
	if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
		wp_enqueue_script( 'comment-reply' );
	}
}
add_action( 'wp_enqueue_scripts', 'tokodaring_assets', 100 );

// Blokir Google Fonts dari pihak ketiga
add_filter( 'style_loader_src', function( $href ) {
	return ( strpos( $href, 'https://googleapis.com' ) !== false ) ? false : $href;
} );

// Matikan ukuran gambar ekstra saat upload
add_filter( 'intermediate_image_sizes_advanced', function( $sizes ) {
	unset( $sizes['medium_large'], $sizes['1536x1536'], $sizes['2048x2048'] );
	return $sizes;
} );

/**
 * 3. Pembersihan <head>, Emoji, oEmbed, & Keamanan
 */
add_action( 'init', function() {
	remove_action( 'wp_head', 'wp_generator' );
	remove_action( 'wp_head', 'rsd_link' );
	remove_action( 'wp_head', 'wlwmanifest_link' );
	remove_action( 'wp_head', 'wp_shortlink_wp_head', 10, 0 );
	remove_action( 'wp_head', 'adjacent_posts_rel_link_wp_head', 10, 0 );
	remove_action( 'wp_head', 'feed_links', 2 );
	remove_action( 'wp_head', 'feed_links_extra', 3 );

	add_filter( 'emoji_svg_url', '__return_false' );
	remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
	remove_action( 'admin_print_scripts', 'print_emoji_detection_script' );
	remove_action( 'wp_print_styles', 'print_emoji_styles' );
	remove_action( 'admin_print_styles', 'print_emoji_styles' );
	remove_action( 'wp_enqueue_scripts', 'wp_enqueue_emoji_styles' );
	remove_action( 'admin_enqueue_scripts', 'wp_enqueue_emoji_styles' );
	remove_filter( 'the_content_feed', 'wp_staticize_emoji' );
	remove_filter( 'comment_text_rss', 'wp_staticize_emoji' );
	remove_filter( 'wp_mail', 'wp_staticize_emoji_for_email' );

	remove_action( 'wp_head', 'wp_oembed_add_discovery_links' );
	remove_action( 'wp_head', 'wp_oembed_add_host_js' );
	remove_action( 'wp_head', 'rest_output_link_wp_head', 10 );
	remove_action( 'template_redirect', 'rest_output_link_header', 11 );
} );

add_filter( 'xmlrpc_enabled', '__return_false' );
add_filter( 'wp_headers', function( $headers ) {
	unset( $headers['X-Pingback'] );
	return $headers;
} );
add_filter( 'the_generator', '__return_empty_string' );
add_filter( 'rank_math/sitemap/enable_caching', '__return_false' );

add_action( 'wp_head', function() {
	echo '<meta name="theme-color" content="#0067ff" />' . "\n";
}, 1 );

/**
 * 4. Shortcode [post_acak] AJAX (Tanpa Featured Image & Tanpa Cache Meta)
 */
add_shortcode( 'post_acak', function() {
	return '<div id="wadah-post-acak"><p>Memuat artikel pilihan...</p></div>';
} );

function tokodaring_ajax_post_acak() {
	$random_posts = new WP_Query(
		array(
			'post_type'              => 'post',
			'post_status'            => 'publish',
			'posts_per_page'         => 10,
			'orderby'                => 'rand',
			'ignore_sticky_posts'    => true,
			'no_found_rows'          => true,
			'update_post_meta_cache' => false,
			'update_post_term_cache' => false,
		)
	);

	if ( $random_posts->have_posts() ) {
		echo '<ul class="post-acak-list">';
		while ( $random_posts->have_posts() ) {
			$random_posts->the_post();
			$content = apply_filters( 'the_content', get_the_content() );
			preg_match_all( '/<p[^>]*>(.*?)<\/p>/is', $content, $matches );

			$first_paragraph = '';
			if ( ! empty( $matches[1] ) ) {
				foreach ( $matches[1] as $p ) {
					$clean_text = trim( wp_strip_all_tags( $p ) );
					if ( ! empty( $clean_text ) ) {
						$first_paragraph = $clean_text;
						break;
					}
				}
			}
			if ( empty( $first_paragraph ) ) {
				$first_paragraph = wp_trim_words( wp_strip_all_tags( $content ), 30 );
			}

			echo '<li>';
			echo '<a class="post-acak-title" href="' . esc_url( get_permalink() ) . '">' . esc_html( get_the_title() ) . '</a>';
			if ( ! empty( $first_paragraph ) ) {
				echo '<div class="post-acak-excerpt">' . esc_html( $first_paragraph ) . '</div>';
			}
			echo '</li>';
		}
		echo '</ul>';
		wp_reset_postdata();
	} else {
		echo '<p>Belum ada artikel yang tersedia.</p>';
	}
	wp_die();
}
add_action( 'wp_ajax_muat_post_acak', 'tokodaring_ajax_post_acak' );
add_action( 'wp_ajax_nopriv_muat_post_acak', 'tokodaring_ajax_post_acak' );

/**
 * 5. Optimasi Kecepatan WP-Admin & Proteksi Akses Non-Admin
 */
add_filter( 'show_admin_bar', function( $show ) {
	return current_user_can( 'manage_options' ) ? $show : false;
} );

add_action( 'admin_init', function() {
	global $pagenow;
	if ( is_admin() && ! current_user_can( 'manage_options' ) && ! wp_doing_ajax() && 'admin-post.php' !== $pagenow ) {
		wp_safe_redirect( home_url() );
		exit;
	}
} );

add_filter( 'heartbeat_settings', function( $settings ) {
	$settings['interval'] = 60;
	return $settings;
} );

add_action( 'admin_enqueue_scripts', function() {
	global $pagenow;
	if ( 'index.php' === $pagenow ) {
		wp_deregister_script( 'heartbeat' );
	}
}, 1 );

add_action( 'wp_dashboard_setup', function() {
	remove_meta_box( 'dashboard_primary', 'dashboard', 'side' );
	remove_meta_box( 'dashboard_quick_press', 'dashboard', 'side' );
	remove_meta_box( 'dashboard_activity', 'dashboard', 'normal' );
	remove_meta_box( 'dashboard_site_health', 'dashboard', 'normal' );
	remove_action( 'welcome_panel', 'wp_welcome_panel' );
} );

remove_action( 'admin_init', '_maybe_update_core' );
remove_action( 'admin_init', '_maybe_update_plugins' );
remove_action( 'admin_init', '_maybe_update_themes' );
add_filter( 'disable_months_dropdown', '__return_true' );

/**
 * 6. Kustomisasi Halaman Login (wp-login.php)
 */
add_action( 'login_head', function() {
	?>
	<style>
		body.login{background:#000;color:#fcaf3b}
		body.login a{color:#fcaf3b}
		#login h1 a,.login h1 a{background:url('/wp-content/uploads/2024/07/tokodaring-login.webp') center/contain no-repeat;height:80px;width:320px;max-width:100%}
		#loginform{background:#000;border:2px solid #fff;box-shadow:4.5px 4.5px 0 -2px #000,4px 4px #fff}
		#loginform label{color:#fcaf3b}
		.login .message,.login .notice,.login .success{background:#000;border-left:4px solid #ab641d!important;color:#fff}
		body.login #loginform p.submit #wp-submit{background:#fcaf3b;border-color:#fcaf3b;border-radius:4px;box-shadow:3px 3px #ab641d;color:#000;font-weight:700}
		p#nav,p#backtoblog{display:none}
		.login .privacy-policy-page-link{margin-top:2em}
		.footernotes h4,.footernotes p{margin:1em auto;text-align:center}
	</style>
	<?php
} );

add_filter( 'login_headerurl', function() { return home_url(); } );
add_filter( 'login_headertext', function() { return get_bloginfo( 'name' ); } );
add_filter( 'login_errors', function() { return 'User/Password Salah'; } );

add_action( 'login_footer', function() {
	?>
	<div class="footernotes">
		<h4>TokoDaring.Com | Bikin Website Toko Online!</h4>
		<p>\ (• ◡• ) /</p>
		<h4>Please Don't Hack Us, We are Noob.</h4>
	</div>
	<script>
		document.addEventListener('DOMContentLoaded',function(){
			var cb=document.getElementById('rememberme');
			if(cb)cb.checked=true;
		});
	</script>
	<?php
} );

function tokodaring_share_links() {
	$url   = rawurlencode( get_permalink() );
	$title = rawurlencode( html_entity_decode( get_the_title(), ENT_COMPAT, 'UTF-8' ) );
	$hosts = array(
		'fb' => array( 'Facebook', 'facebook.com', '/sharer/sharer.php?u=' . $url ),
		'tw' => array( 'Twitter', 'twitter.com', '/intent/tweet?text=' . $title . '&url=' . $url ),
		'in' => array( 'LinkedIn', 'https://linkedin.com', '/sharing/share-offsite/?url=' . $url ),
		'pi' => array( 'Pin-It', 'pinterest.com', '/pin/create/button/?url=' . $url . '&description=' . $title ),
		'wa' => array( 'WhatsApp', 'https://whatsapp.com', '/send?text=' . $title . '%20-%20' . $url ),
	);
	foreach ( $hosts as $cls => $data ) {
		echo '<a class="share-btn share-' . esc_attr( $cls ) . '" href="' . esc_url( 'https://' . $data[1] . $data[2] ) . '" target="_blank" rel="noopener noreferrer">' . esc_html( $data[0] ) . '</a>';
	}
}

/**
 * 7. Muat Skrip Google AdSense (Hanya untuk Pengunjung) --> 2 Unit Iklan Adsense
 */
add_action( 'wp_head', function() {
	if ( is_user_logged_in() && current_user_can( 'edit_posts' ) ) {
		return;
	}
	?>
	<link rel="preconnect" href="https://googlesyndication.com" crossorigin>
	<!-- Google AdSense -->
    <script async src="https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js?client=ca-pub-6030498522100828"
     crossorigin="anonymous"></script>
	<?php
}, 20 );

// Adsense 1 ada pada sidebar (sidebar.php)
// Adsense 2 setiap setelah 3 paragraf 
function tkdr_can_show_ads() {
	if ( is_admin() || ! is_singular( 'post' ) ) {
		return false;
	}
	if ( is_user_logged_in() && current_user_can( 'edit_posts' ) ) {
		return false;
	}
	return true;
}

add_filter( 'the_content', 'tkdr_insert_post_ads' );
function tkdr_insert_post_ads( $content ) {
	if ( ! tkdr_can_show_ads() || ! in_the_loop() || ! is_main_query() ) {
		return $content;
	}

	$ad_code = '
	<div class="tkdr-in-article-ad">
		<ins class="adsbygoogle"
			 style="display:block; text-align:center;"
			 data-ad-layout="in-article"
			 data-ad-format="fluid"
			 data-ad-client="ca-pub-6030498522100828"
			 data-ad-slot="2704098548"></ins>
		<script>
			(adsbygoogle = window.adsbygoogle || []).push({});
		</script>
	</div>';

	return tkdr_insert_after_paragraph( $ad_code, 3, $content, 3 );
}

function tkdr_insert_after_paragraph( $insertion, $interval, $content, $max_ads = 3 ) {
	$closing_p  = '</p>';
	$paragraphs = explode( $closing_p, $content );
	$total_p    = count( $paragraphs );
	$ads_shown  = 0;

	foreach ( $paragraphs as $index => $paragraph ) {
		if ( trim( $paragraph ) ) {
			$paragraphs[ $index ] .= $closing_p;
		}

		$paragraph_number = $index + 1;

		if (
			$paragraph_number % $interval === 0 &&
			$paragraph_number < ( $total_p - 1 ) &&
			$ads_shown < $max_ads
		) {
			$paragraphs[ $index ] .= $insertion;
			$ads_shown++;
		}
	}

	return implode( '', $paragraphs );
}
