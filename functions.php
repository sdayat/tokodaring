<?php
// Tokodaring Ultra-Light Theme Functions
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// 1. Pengaturan Dasar Tema & Ukuran Gambar
function tokodaring_setup() {
	add_theme_support( 'title-tag' );
	add_theme_support( 'html5', array( 'search-form', 'gallery', 'caption', 'style', 'script' ) );
	register_nav_menus( array( 'menu-1' => 'Primary Menu (Header)' ) );
}
add_action( 'after_setup_theme', 'tokodaring_setup' );
function tokodaring_content_width() {
	$GLOBALS['content_width'] = 760;
}
add_action( 'after_setup_theme', 'tokodaring_content_width', 0 );
add_filter( 'intermediate_image_sizes_advanced', function( $sizes ) {
	unset( $sizes['medium_large'], $sizes['1536x1536'], $sizes['2048x2048'] );
	return $sizes;
} );

// 2. Muat Style Inline & Blokir CSS/Font Eksternal yang Tidak Perlu
function tokodaring_assets() {
	$css_file = get_stylesheet_directory() . '/style.css';
	if ( file_exists( $css_file ) ) {
		wp_register_style( 'tokodaring-inline', false );
		wp_enqueue_style( 'tokodaring-inline' );
		wp_add_inline_style( 'tokodaring-inline', file_get_contents( $css_file ) );
	}
	wp_dequeue_style( 'wp-block-library' );
	wp_dequeue_style( 'wp-block-library-theme' );
	wp_dequeue_style( 'wc-blocks-style' );
	wp_dequeue_style( 'global-styles' );
	wp_dequeue_style( 'classic-theme-styles' );
	global $wp_styles;
	if ( isset( $wp_styles->registered ) ) {
		foreach ( $wp_styles->registered as $handle => $data ) {
			if ( strpos( $handle, 'rank-math' ) !== false ) {
				wp_dequeue_style( $handle );
			}
		}
	}
	if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
		wp_enqueue_script( 'comment-reply' );
	}
}
add_action( 'wp_enqueue_scripts', 'tokodaring_assets', 100 );
add_filter( 'style_loader_src', function( $src, $handle ) {
	if ( is_admin() ) {
		return $src;
	}
	if ( strpos( $handle, 'rank-math' ) !== false || strpos( $src, 'seo-by-rank-math' ) !== false || strpos( $src, 'https://googleapis.com' ) !== false ) {
		return false;
	}
	return $src;
}, 10, 2 );

// 3. Preload LCP, Pembersihan <head>, Emoji, oEmbed, & Keamanan
add_action( 'wp_head', function() {
	echo '<meta name="theme-color" content="#1a73e8" />' . "\n";
	echo '<link rel="preload" as="image" href="/wp-content/uploads/2026/12/referal-hostinger-main.webp" fetchpriority="high">' . "\n";
}, 1 );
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

// 4. Komponen Frontend: Shortcode [post_acak] Pure PHP & Tombol Share Statis
add_filter( 'the_content', 'do_shortcode', 11 );
add_shortcode( 'post_acak', function() {
	$random_posts = new WP_Query( array(
		'post_type'              => 'post',
		'post_status'            => 'publish',
		'posts_per_page'         => 10,
		'orderby'                => 'rand',
		'ignore_sticky_posts'    => true,
		'no_found_rows'          => true,
		'update_post_meta_cache' => false,
		'update_post_term_cache' => false,
	) );
	if ( ! $random_posts->have_posts() ) {
		return '<p>Belum ada artikel yang tersedia.</p>';
	}
	ob_start();
	echo '<ul class="post-acak-list">';
	while ( $random_posts->have_posts() ) {
		$random_posts->the_post();
		$raw_content = get_post_field( 'post_content', get_the_ID() );
		preg_match_all( '/<p[^>]*>(.*?)<\/p>/is', $raw_content, $matches );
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
			$first_paragraph = wp_trim_words( wp_strip_all_tags( strip_shortcodes( $raw_content ) ), 30 );
		}
		echo '<li><a class="post-acak-title" href="' . esc_url( get_permalink() ) . '">' . esc_html( get_the_title() ) . '</a>';
		if ( ! empty( $first_paragraph ) ) {
			echo '<div class="post-acak-excerpt">' . esc_html( $first_paragraph ) . '</div>';
		}
		echo '</li>';
	}
	echo '</ul>';
	wp_reset_postdata();
	return ob_get_clean();
} );
add_filter( 'the_content', function( $content ) {
	if ( is_front_page() && strpos( $content, 'id="wadah-post-acak"' ) !== false ) {
		$content = preg_replace( '/<div[^>]*id="wadah-post-acak"[^>]*>.*?<\/div>/is', do_shortcode( '[post_acak]' ), $content );
	}
	return $content;
}, 12 );
function tokodaring_share_links() {
	$url   = rawurlencode( get_permalink() );
	$title = rawurlencode( html_entity_decode( get_the_title(), ENT_COMPAT, 'UTF-8' ) );
	$hosts = array(
		'fb' => array( 'Facebook', 'facebook.com', '/sharer/sharer.php?u=' . $url ),
		'tw' => array( 'Twitter', 'twitter.com', '/intent/tweet?text=' . $title . '&url=' . $url ),
		'in' => array( 'LinkedIn', 'linkedin.com', '/sharing/share-offsite/?url=' . $url ),
		'pi' => array( 'Pin-It', 'pinterest.com', '/pin/create/button/?url=' . $url . '&description=' . $title ),
		'wa' => array( 'WhatsApp', 'whatsapp.com', '/send?text=' . $title . '%20-%20' . $url ),
	);
	foreach ( $hosts as $cls => $data ) {
		echo '<a class="share-btn share-' . esc_attr( $cls ) . '" href="' . esc_url( 'https://' . $data[1] . $data[2] ) . '" target="_blank" rel="noopener noreferrer">' . esc_html( $data[0] ) . '</a>';
	}
}

// 5. Optimasi Kecepatan WP-Admin & Proteksi Akses Non-Admin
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

// 6. Kustomisasi Halaman Login (wp-login.php)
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
	<?php
} );
add_filter( 'login_form_defaults', function( $defaults ) {
	$defaults['value_remember'] = true;
	return $defaults;
} );