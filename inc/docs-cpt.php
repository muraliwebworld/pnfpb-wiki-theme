<?php
/**
 * PNFPB Wiki – Custom Post Type & Taxonomy for Documentation
 *
 * @package pnfpb-wiki
 * @since   1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register 'pnfpb_docs' custom post type.
 *
 * @since 1.0.0
 * @return void
 */
function pnfpb_wiki_register_docs_cpt() {

	$labels = [
		'name'                  => _x( 'Documentation', 'post type general name', 'pnfpb-wiki' ),
		'singular_name'         => _x( 'Doc Article', 'post type singular name', 'pnfpb-wiki' ),
		'menu_name'             => _x( 'PNFPB Docs', 'admin menu', 'pnfpb-wiki' ),
		'name_admin_bar'        => _x( 'Doc Article', 'add new on admin bar', 'pnfpb-wiki' ),
		'add_new'               => esc_html__( 'Add New Article', 'pnfpb-wiki' ),
		'add_new_item'          => esc_html__( 'Add New Doc Article', 'pnfpb-wiki' ),
		'new_item'              => esc_html__( 'New Doc Article', 'pnfpb-wiki' ),
		'edit_item'             => esc_html__( 'Edit Doc Article', 'pnfpb-wiki' ),
		'view_item'             => esc_html__( 'View Doc Article', 'pnfpb-wiki' ),
		'all_items'             => esc_html__( 'All Doc Articles', 'pnfpb-wiki' ),
		'search_items'          => esc_html__( 'Search Docs', 'pnfpb-wiki' ),
		'not_found'             => esc_html__( 'No docs found.', 'pnfpb-wiki' ),
		'not_found_in_trash'    => esc_html__( 'No docs found in Trash.', 'pnfpb-wiki' ),
		'featured_image'        => esc_html__( 'Doc Cover Image', 'pnfpb-wiki' ),
		'set_featured_image'    => esc_html__( 'Set cover image', 'pnfpb-wiki' ),
		'remove_featured_image' => esc_html__( 'Remove cover image', 'pnfpb-wiki' ),
	];

	register_post_type( 'pnfpb_docs', [
		'labels'             => $labels,
		'public'             => true,
		'publicly_queryable' => true,
		'show_ui'            => true,
		'show_in_menu'       => true,
		'query_var'          => true,
		'rewrite'            => [ 'slug' => 'docs', 'with_front' => false ],
		'capability_type'    => 'post',
		'has_archive'        => 'docs',
		'hierarchical'       => false,
		'menu_position'      => 5,
		'menu_icon'          => 'dashicons-book-alt',
		'supports'           => [ 'title', 'editor', 'excerpt', 'thumbnail', 'revisions', 'page-attributes' ],
		'show_in_rest'       => true,
		'taxonomies'         => [ 'pnfpb_docs_cat' ],
	] );
}
add_action( 'init', 'pnfpb_wiki_register_docs_cpt', 0 );

/**
 * Register 'pnfpb_docs_cat' taxonomy.
 *
 * @since 1.0.0
 * @return void
 */
function pnfpb_wiki_register_docs_taxonomy() {

	$labels = [
		'name'              => _x( 'Doc Categories', 'taxonomy general name', 'pnfpb-wiki' ),
		'singular_name'     => _x( 'Doc Category', 'taxonomy singular name', 'pnfpb-wiki' ),
		'search_items'      => esc_html__( 'Search Categories', 'pnfpb-wiki' ),
		'all_items'         => esc_html__( 'All Categories', 'pnfpb-wiki' ),
		'parent_item'       => esc_html__( 'Parent Category', 'pnfpb-wiki' ),
		'parent_item_colon' => esc_html__( 'Parent Category:', 'pnfpb-wiki' ),
		'edit_item'         => esc_html__( 'Edit Category', 'pnfpb-wiki' ),
		'update_item'       => esc_html__( 'Update Category', 'pnfpb-wiki' ),
		'add_new_item'      => esc_html__( 'Add New Category', 'pnfpb-wiki' ),
		'new_item_name'     => esc_html__( 'New Category Name', 'pnfpb-wiki' ),
		'menu_name'         => esc_html__( 'Doc Categories', 'pnfpb-wiki' ),
	];

	register_taxonomy( 'pnfpb_docs_cat', [ 'pnfpb_docs' ], [
		'hierarchical'      => true,
		'labels'            => $labels,
		'show_ui'           => true,
		'show_admin_column' => true,
		'query_var'         => true,
		'rewrite'           => [ 'slug' => 'docs-category' ],
		'show_in_rest'      => true,
	] );
}
add_action( 'init', 'pnfpb_wiki_register_docs_taxonomy', 0 );

/**
 * Add a custom "Doc Order" meta box for ordering docs within a section.
 *
 * @since 1.0.0
 * @return void
 */
function pnfpb_wiki_add_order_metabox() {
	add_meta_box(
		'pnfpb_wiki_doc_order',
		esc_html__( 'Doc Order (within section)', 'pnfpb-wiki' ),
		'pnfpb_wiki_render_order_metabox',
		'pnfpb_docs',
		'side',
		'default'
	);
}
add_action( 'add_meta_boxes', 'pnfpb_wiki_add_order_metabox' );

/**
 * Render the Doc Order meta box.
 *
 * @since 1.0.0
 *
 * @param WP_Post $post Current post object.
 * @return void
 */
function pnfpb_wiki_render_order_metabox( $post ) {
	wp_nonce_field( 'pnfpb_wiki_doc_order_nonce', 'pnfpb_wiki_doc_order_nonce_field' );
	$order = get_post_meta( $post->ID, '_pnfpb_doc_order', true );
	echo '<label for="pnfpb_doc_order">' . esc_html__( 'Sort Order (lower = first):', 'pnfpb-wiki' ) . '</label>';
	echo '<input type="number" id="pnfpb_doc_order" name="pnfpb_doc_order" value="' . esc_attr( $order !== '' ? $order : 10 ) . '" min="0" style="width:100%;margin-top:5px;" />';
}

/**
 * Save the Doc Order meta box value.
 *
 * @since 1.0.0
 *
 * @param int $post_id The ID of the post being saved.
 * @return void
 */
function pnfpb_wiki_save_order_metabox( $post_id ) {
	if ( ! isset( $_POST['pnfpb_wiki_doc_order_nonce_field'] ) ) {
		return;
	}
	if ( ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['pnfpb_wiki_doc_order_nonce_field'] ) ), 'pnfpb_wiki_doc_order_nonce' ) ) {
		return;
	}
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}
	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}
	if ( isset( $_POST['pnfpb_doc_order'] ) ) {
		update_post_meta( $post_id, '_pnfpb_doc_order', intval( $_POST['pnfpb_doc_order'] ) );
	}
}
add_action( 'save_post_pnfpb_docs', 'pnfpb_wiki_save_order_metabox' );

/**
 * Flush rewrite rules on theme activation so docs URLs work immediately.
 *
 * @since 1.0.0
 * @return void
 */
function pnfpb_wiki_flush_rewrite_rules() {
	pnfpb_wiki_register_docs_cpt();
	pnfpb_wiki_register_docs_taxonomy();
	flush_rewrite_rules();
}
add_action( 'after_switch_theme', 'pnfpb_wiki_flush_rewrite_rules' );
