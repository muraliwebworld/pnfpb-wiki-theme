<?php
/**
 * PNFPB Wiki Theme Setup
 *
 * @package pnfpb-wiki
 * @since   1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/* =========================================================================
 * MIGRATION v2 – Flat URL structure & spelling fixes
 * Runs once on `init` (after post types are registered) to:
 *  1. Fix the "ush Notification" blogname typo (missing 'P').
 *  2. Change the slug of the legacy "docs" parent page to avoid conflict
 *     with the pnfpb_docs CPT archive which also sits at /docs/.
 *  3. Move all child doc-pages from the "docs" parent to root (parent=0)
 *     so their permalinks become /%postname%/ flat URLs.
 *  4. Fix /docs/slug/ hyperlinks in every page's post_content.
 *  5. Update the Documentation Sidebar nav-menu URLs to remove /docs/.
 *  6. Flush rewrite rules so the new flat slugs resolve immediately.
 * ========================================================================= */

/**
 * One-time migration: flatten pages & fix typos on the live site.
 *
 * @since 1.1.0
 * @return void
 */
function pnfpb_wiki_migrate_v2_flat_urls() {
	if ( get_option( 'pnfpb_wiki_v2_flat_urls' ) ) {
		return;
	}

	// ── 1. Fix blogname typo ("ush …" → "Push …") ────────────────────────
	$blogname = get_option( 'blogname', '' );
	if ( preg_match( '/^[Uu]sh\b/', $blogname ) ) {
		update_option( 'blogname', 'Push ' . ltrim( $blogname, 'Uush' ) );
	}
	// Ensure a clean, correct name if it still lacks "Push".
	if ( false === stripos( get_option( 'blogname', '' ), 'push' ) ) {
		update_option( 'blogname', 'Push Notification for Post and BuddyPress – Documentation' );
	}

	// ── 2. Rename the legacy "docs" page slug to avoid CPT conflict ───────
	$docs_page = get_page_by_path( 'docs' );
	if ( $docs_page && 'page' === $docs_page->post_type ) {
		// Move children to root BEFORE renaming so their slugs are resolved fresh.
		$children = get_pages(
			array(
				'parent'      => $docs_page->ID,
				'post_status' => 'publish',
				'number'      => 0,
			)
		);
		foreach ( $children as $child ) {
			wp_update_post(
				array(
					'ID'          => $child->ID,
					'post_parent' => 0,
				)
			);
		}

		// Change the conflicting slug.
		wp_update_post(
			array(
				'ID'        => $docs_page->ID,
				'post_name' => 'documentation-index',
			)
		);
	}

	// ── 3. Fix /docs/slug/ links inside every page's post_content ─────────
	global $wpdb;
	$pages_with_docs_links = $wpdb->get_results(
		$wpdb->prepare(
			"SELECT ID, post_content FROM {$wpdb->posts}
			 WHERE post_type = %s
			 AND post_status = %s
			 AND post_content LIKE %s",
			'page',
			'publish',
			'%href="/docs/%'
		)
	);
	foreach ( $pages_with_docs_links as $page_row ) {
		$new_content = preg_replace( '#href="/docs/([^"]+)#', 'href="/$1', $page_row->post_content );
		if ( $new_content !== $page_row->post_content ) {
			$wpdb->update(
				$wpdb->posts,
				array( 'post_content' => $new_content ),
				array( 'ID' => $page_row->ID ),
				array( '%s' ),
				array( '%d' )
			);
		}
	}

	// ── 4. Fix Documentation Sidebar nav-menu URLs ────────────────────────
	$menu = wp_get_nav_menu_object( 'Documentation Sidebar' );
	if ( $menu ) {
		$menu_items = wp_get_nav_menu_items( $menu->term_id, array( 'post_status' => 'any' ) );
		if ( $menu_items ) {
			foreach ( $menu_items as $item ) {
				$url     = $item->url;
				$new_url = preg_replace( '#/docs/([^/]+)/#', '/$1/', $url );
				if ( $new_url !== $url ) {
					update_post_meta( $item->ID, '_menu_item_url', esc_url_raw( $new_url ) );
				}
			}
		}
	}

	// ── 5. Flush rewrite rules so new flat slugs resolve immediately ──────
	flush_rewrite_rules();

	update_option( 'pnfpb_wiki_v2_flat_urls', true );
}
add_action( 'init', 'pnfpb_wiki_migrate_v2_flat_urls', 25 );

/**
 * Theme setup: support, menus, post thumbnails, title tag, etc.
 *
 * @since 1.0.0
 * @return void
 */
function pnfpb_wiki_setup() {
	// Load theme translations.
	load_theme_textdomain( 'pnfpb-wiki', get_template_directory() . '/languages' );

	// Allow WordPress to manage the <title> tag
	add_theme_support( 'title-tag' );

	// Enable featured images
	add_theme_support( 'post-thumbnails' );

	// Custom logo
	add_theme_support( 'custom-logo', [
		'height'      => 50,
		'width'       => 200,
		'flex-height' => true,
		'flex-width'  => true,
	] );

	// HTML5 output
	add_theme_support( 'html5', [
		'search-form',
		'comment-form',
		'comment-list',
		'gallery',
		'caption',
		'style',
		'script',
	] );

	// Navigation menus
	register_nav_menus( [
		'primary'    => esc_html__( 'Primary Top Navigation', 'pnfpb-wiki' ),
		'docs-left'  => esc_html__( 'Documentation Left Sidebar', 'pnfpb-wiki' ),
		'footer-nav' => esc_html__( 'Footer Navigation', 'pnfpb-wiki' ),
	] );

	// Wide/full alignment
	add_theme_support( 'align-wide' );

	// Block editor stylesheet
	add_theme_support( 'editor-styles' );
	add_editor_style( 'assets/css/editor-style.css' );

	// Responsive embeds
	add_theme_support( 'responsive-embeds' );

	// Automatic feed links
	add_theme_support( 'automatic-feed-links' );
}
add_action( 'after_setup_theme', 'pnfpb_wiki_setup' );

/**
 * Register sidebar widget areas.
 *
 * @since 1.0.0
 * @return void
 */
function pnfpb_wiki_widgets_init() {
	register_sidebar( [
		'name'          => esc_html__( 'Documentation Sidebar', 'pnfpb-wiki' ),
		'id'            => 'sidebar-docs',
		'description'   => esc_html__( 'Widgets displayed in the left sidebar on documentation pages.', 'pnfpb-wiki' ),
		'before_widget' => '<section id="%1$s" class="wiki-widget %2$s">',
		'after_widget'  => '</section>',
		'before_title'  => '<h3 class="wiki-widget-title">',
		'after_title'   => '</h3>',
	] );

	register_sidebar( [
		'name'          => esc_html__( 'Footer Column 1', 'pnfpb-wiki' ),
		'id'            => 'footer-1',
		'before_widget' => '<section id="%1$s" class="footer-widget %2$s">',
		'after_widget'  => '</section>',
		'before_title'  => '<h4 class="footer-widget-title">',
		'after_title'   => '</h4>',
	] );

	register_sidebar( [
		'name'          => esc_html__( 'Footer Column 2', 'pnfpb-wiki' ),
		'id'            => 'footer-2',
		'before_widget' => '<section id="%1$s" class="footer-widget %2$s">',
		'after_widget'  => '</section>',
		'before_title'  => '<h4 class="footer-widget-title">',
		'after_title'   => '</h4>',
	] );
}
add_action( 'widgets_init', 'pnfpb_wiki_widgets_init' );

/**
 * Enqueue theme scripts and styles.
 *
 * @since 1.0.0
 * @return void
 */
function pnfpb_wiki_scripts() {
	$version = wp_get_theme()->get( 'Version' );

	// Main wiki styles
	wp_enqueue_style(
		'pnfpb-wiki-style',
		get_template_directory_uri() . '/assets/css/wiki-style.css',
		[],
		$version
	);

	// Main script (TOC, accordion nav, mobile toggle, copy code)
	wp_enqueue_script(
		'pnfpb-wiki-js',
		get_template_directory_uri() . '/assets/js/wiki.js',
		[],
		$version,
		true
	);

	// Pass data to JS
	wp_localize_script( 'pnfpb-wiki-js', 'pnfpbWiki', [
		'ajaxUrl'  => admin_url( 'admin-ajax.php' ),
		'nonce'    => wp_create_nonce( 'pnfpb_wiki_search' ),
		'homeUrl'  => home_url( '/' ),
		'siteUrl'  => site_url( '/' ),
		'strings'  => [
			'copyCode'    => esc_html__( 'Copy', 'pnfpb-wiki' ),
			'codeCopied'  => esc_html__( 'Copied!', 'pnfpb-wiki' ),
			'toc'         => esc_html__( 'Contents', 'pnfpb-wiki' ),
			'expandAll'   => esc_html__( 'Expand all', 'pnfpb-wiki' ),
			'collapseAll' => esc_html__( 'Collapse all', 'pnfpb-wiki' ),
		],
	] );

	// Comments script (only where needed)
	if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
		wp_enqueue_script( 'comment-reply' );
	}
}
add_action( 'wp_enqueue_scripts', 'pnfpb_wiki_scripts' );

/**
 * AJAX handler: live search across pages and docs CPT.
 *
 * @since 1.0.0
 * @return void
 */
function pnfpb_wiki_ajax_search() {
	check_ajax_referer( 'pnfpb_wiki_search', 'nonce' );

	$query = isset( $_POST['query'] ) ? sanitize_text_field( wp_unslash( $_POST['query'] ) ) : '';

	if ( empty( $query ) || mb_strlen( $query ) < 3 ) {
		wp_send_json_success( [] );
	}

	$results = [];

	$search_query = new WP_Query( [
		's'              => $query,
		'post_type'      => [ 'page', 'pnfpb_docs' ],
		'post_status'    => 'publish',
		'posts_per_page' => 8,
		'no_found_rows'  => true,
	] );

	if ( $search_query->have_posts() ) {
		while ( $search_query->have_posts() ) {
			$search_query->the_post();
			$excerpt = wp_trim_words( get_the_excerpt(), 12, '…' );
			$results[] = [
				'title'   => get_the_title(),
				'url'     => get_permalink(),
				'excerpt' => $excerpt,
				'type'    => get_post_type() === 'pnfpb_docs' ? 'Docs' : 'Page',
			];
		}
		wp_reset_postdata();
	}

	wp_send_json_success( $results );
}
add_action( 'wp_ajax_pnfpb_wiki_search', 'pnfpb_wiki_ajax_search' );
add_action( 'wp_ajax_nopriv_pnfpb_wiki_search', 'pnfpb_wiki_ajax_search' );

/**
 * Render breadcrumb navigation.
 *
 * All dynamic values are escaped inline with esc_html() / esc_url().
 * The full HTML string is passed through wp_kses_post() before output.
 *
 * @since 1.0.0
 * @return void
 */
function pnfpb_wiki_breadcrumbs() {
	if ( is_front_page() ) {
		return;
	}

	$sep = '<span class="wiki-bc-sep" aria-hidden="true"> › </span>';
	$out = '<nav class="wiki-breadcrumbs" aria-label="' . esc_attr__( 'Breadcrumbs', 'pnfpb-wiki' ) . '">';
	$out .= '<a href="' . esc_url( home_url( '/' ) ) . '">' . esc_html__( 'Home', 'pnfpb-wiki' ) . '</a>';

	if ( is_page() ) {
		global $post;
		$ancestors = array_reverse( get_post_ancestors( $post ) );
		foreach ( $ancestors as $ancestor_id ) {
			$out .= $sep . '<a href="' . esc_url( get_permalink( $ancestor_id ) ) . '">' . esc_html( get_the_title( $ancestor_id ) ) . '</a>';
		}
		$out .= $sep . '<span class="wiki-bc-current">' . esc_html( get_the_title() ) . '</span>';
	} elseif ( is_singular( 'pnfpb_docs' ) ) {
		$cats = get_the_terms( get_the_ID(), 'pnfpb_docs_cat' );
		if ( $cats && ! is_wp_error( $cats ) ) {
			$cat = array_shift( $cats );
			if ( $cat->parent ) {
				$parent = get_term( $cat->parent, 'pnfpb_docs_cat' );
				$out .= $sep . '<a href="' . esc_url( get_term_link( $parent ) ) . '">' . esc_html( $parent->name ) . '</a>';
			}
			$out .= $sep . '<a href="' . esc_url( get_term_link( $cat ) ) . '">' . esc_html( $cat->name ) . '</a>';
		}
		$out .= $sep . '<span class="wiki-bc-current">' . esc_html( get_the_title() ) . '</span>';
	} elseif ( is_search() ) {
		$out .= $sep . '<span class="wiki-bc-current">' . esc_html__( 'Search results', 'pnfpb-wiki' ) . '</span>';
	} elseif ( is_404() ) {
		$out .= $sep . '<span class="wiki-bc-current">404</span>';
	}

	$out .= '</nav>';
	echo wp_kses_post( $out );
}

/**
 * Related docs: next/prev navigation within the same category.
 *
 * @since 1.0.0
 * @return void
 */
function pnfpb_wiki_doc_navigation() {
	$prev = get_previous_post( true, '', 'pnfpb_docs_cat' );
	$next = get_next_post( true, '', 'pnfpb_docs_cat' );

	if ( ! $prev && ! $next ) {
		return;
	}

	$out = '<nav class="wiki-doc-nav" aria-label="' . esc_attr__( 'Document navigation', 'pnfpb-wiki' ) . '">';
	if ( $prev ) {
		$out .= '<a class="wiki-doc-nav-prev" href="' . esc_url( get_permalink( $prev ) ) . '">&larr; ' . esc_html( get_the_title( $prev ) ) . '</a>';
	}
	if ( $next ) {
		$out .= '<a class="wiki-doc-nav-next" href="' . esc_url( get_permalink( $next ) ) . '">' . esc_html( get_the_title( $next ) ) . ' &rarr;</a>';
	}
	$out .= '</nav>';
	echo wp_kses_post( $out );
}

/**
 * Set the content width in pixels based on the theme layout.
 *
 * @since 1.0.0
 * @return void
 */
function pnfpb_wiki_content_width() {
	$GLOBALS['content_width'] = apply_filters( 'pnfpb_wiki_content_width', 780 );
}
add_action( 'after_setup_theme', 'pnfpb_wiki_content_width', 0 );
