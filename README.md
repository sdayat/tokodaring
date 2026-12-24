# TokoDaring Minimalist

An ultra-lightweight WordPress theme built on [_s (Underscores)](https://underscores.me), specifically engineered for text-focused blogs with maximum loading speed, zero CSS/JS bloat, and a clean visual palette inspired by **Google Clean Tech (`web.dev`)**.

## Key Features & Performance Optimizations

- **Ultra-Lightweight Architecture:** Composed of just 11 core PHP files with no unused `inc/`, `template-parts/`, or third-party asset folders.
- **Zero External Fonts & Frameworks:** Uses the native OS *System Font Stack* to prevent render-blocking and eliminate external font requests.
- **Gutenberg & WordPress Bloat Removal:** Natively dequeues `wp-block-library`, `global-styles`, `classic-theme-styles`, Emoji scripts, oEmbed discovery links, and disables XML-RPC.
- **Pure CSS & Vanilla Micro-JS:**
  - Responsive horizontal scroll carousel navigation with 3-level dropdown support.
  - Pure CSS sticky sidebar promo (`position: sticky`) with zero scroll event listeners.
  - Static social share buttons with no third-party tracking scripts.
  - Lightweight floating *Back to Top* button.
- **Built-in Content Components:**
  - Cache-busting AJAX `[post_acak]` shortcode with automatic first-paragraph extraction.
  - Dual automated *Related Posts* sections on single posts (4 Latest Posts with 25-word excerpts + 8 Random Posts in a 4-column grid).
  - Responsive 3-column footer (`60% : 20% : 20%`) with inline monochrome SVG social icons.
- **WP-Admin & Security Hardening:** Non-admin dashboard access restriction, custom retro `wp-login.php` styling, throttled Heartbeat API intervals, and default dashboard widget cleanup.

## Theme File Structure

```text
tokodaring/
├── 404.php          # Custom 404 error page with search bar
├── archive.php      # Category & tag archive template
├── comments.php     # Minimalist comments template
├── footer.php       # 3-column footer + vanilla micro-JS for navigation & AJAX
├── functions.php    # Theme setup, performance optimizations, & shortcodes
├── header.php       # Header, carousel menu, search bar, & Rank Math breadcrumbs
├── index.php        # Main blog post listing
├── page.php         # Full-width single-column page template
├── search.php       # Search results template
├── sidebar.php      # Sticky promo sidebar
├── single.php       # Single post template + share box + dual related posts
└── style.css        # Minified main stylesheet
```

## Requirements & Recommended Plugins

This theme is optimized to run alongside:
- **WordPress** 6.0+ & **PHP** 8.0+
- **Rank Math SEO** (for breadcrumbs and SEO schema)
- **LiteSpeed Cache** (for page caching and image optimization)

## Author

Developed by **Sri Hidayat Sukanta** for [TokoDaring.Com](https://tokodaring.com).
