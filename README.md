# TokoDaring Minimalist

An ultra-lightweight, **Zero-JavaScript (0 KB JS)** WordPress theme built on [_s (Underscores)](https://underscores.me), engineered specifically for text-focused technical blogs and documentation portals. Designed around a **Google Clean Tech (`web.dev`)** visual system, it achieves a consistent **100/100/100/100 Google PageSpeed Insights** score across desktop and mobile by eliminating client-side scripting, external fonts, and third-party asset bloat.

## Core Architecture & Performance Engineering

- **Zero-JavaScript Frontend (0 KB JS):** Entirely free of client-side JavaScript on visitor-facing pages—resulting in `0 ms` Total Blocking Time (TBT), zero main-thread script parsing, and instant interactivity.
- **Inline Critical CSS Delivery (`<head>`):** Reads and injects the minified, alphabetically sorted `style.css` directly into `<head>` via `wp_add_inline_style()`, completely eliminating external stylesheet network requests and render-blocking CSS.
- **Native System Font Stack:** Uses OS-native sans-serif and `ui-monospace` font stacks to prevent layout shifts (CLS = 0) and eliminate third-party font requests.
- **Aggressive WordPress & Plugin Bloat Removal:**
  - Natively dequeues `wp-block-library`, `wp-block-library-theme`, `wc-blocks-style`, `global-styles`, and `classic-theme-styles`.
  - Strips frontend stylesheets injected by Rank Math SEO blocks (`TOC` and `FAQ`) via `style_loader_src` while preserving full `wp-admin` styling.
  - Disables WordPress Emoji scripts/styles, oEmbed discovery links, REST API header links, RSD/WLW manifest tags, shortlinks, and XML-RPC.
- **100% Pure CSS UI Components:**
  - **Navigation System:** Pure CSS horizontal touch-scroll navigation bar (`overflow-x: auto`) with desktop sticky positioning (`position: sticky; top: 0`) and CSS `:hover` / `:focus-within` 3-level dropdown menus.
  - **Sticky Promo Sidebar:** Pure CSS sticky positioning (`position: sticky; top: 95px`) paired with `overflow-x: clip` on root containers to preserve sticky scroll contexts without horizontal overflow.
  - **WCAG AA Accessible Typography & Controls:** High-contrast social share buttons (`> 4.5:1`), accessible Table of Contents links, underlined inline metadata links, and `overflow-wrap: anywhere` handling for long unspaced strings (such as WooCommerce hook names).
  - **Native Scroll-to-Top:** Pure HTML/CSS anchor navigation (`<a href="#page">`) with `scroll-behavior: smooth`.
- **WP-Admin & Security Hardening:** Restricts non-admin dashboard access, enforces custom retro `wp-login.php` styling, throttles the Heartbeat API, removes unused dashboard widgets, and disables unnecessary image size generation (`medium_large`, `1536x1536`, `2048x2048`).

## Theme File Structure

```text
tokodaring/
├── 404.php          # Minimalist 404 error template with search form
├── archive.php      # Category, tag, and taxonomy archive template with pastel hero banner
├── comments.php     # Localized Indonesian comments template with nested reply indentation
├── footer.php     # 3-column responsive footer (60% : 20% : 20%), inline SVGs, & pure CSS Back-to-Top
├── functions.php    # Theme setup, inline CSS loader, bloat/script removal, & admin hardening
├── header.php       # Document head, site branding, decoupled sticky pure-CSS nav, & breadcrumbs
├── index.php        # Main blog index template
├── page.php         # Single-column full-width page template
├── search.php       # Search results template with match counter
├── sidebar.php      # Pure CSS sticky promo sidebar (300x600 WebP)
├── single.php       # Single post template + share box + prev/next nav + dual related post lists
└── style.css        # Minified, top-to-bottom & alphabetically sorted stylesheet (inlined in <head>)
```

## Server & Plugin Stack

Designed to run on LiteSpeed Web Server with minimal plugins:
- **WordPress** 6.0+ & **PHP** 8.0+
- **LiteSpeed Cache** (Page Cache, Redis Object Cache via UNIX socket, and 1-year Browser Cache TTL)
- **Rank Math SEO** (Breadcrumbs and structured schema)

## Author

Developed by **Sri Hidayat Sukanta** for [TokoDaring.Com](https://tokodaring.com).