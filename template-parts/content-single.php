<?php
/**
 * template-parts/content-single.php
 * Content for single posts and pnfpb_docs documents.
 *
 * @package pnfpb-wiki
 */
?>
<article id="post-<?php the_ID(); ?>" <?php post_class( 'wiki-article wiki-doc' ); ?>>

  <header class="wiki-page-header">
    <h1 class="wiki-page-title"><?php echo esc_html( get_the_title() ); ?></h1>
    <?php if ( has_excerpt() ) : ?>
      <p class="wiki-page-intro"><?php the_excerpt(); ?></p>
    <?php endif; ?>
  </header>

  <!-- Auto-generated TOC anchor -->
  <div class="wiki-toc-placeholder" aria-label="<?php esc_attr_e( 'Table of contents', 'pnfpb-wiki' ); ?>"></div>

  <div class="wiki-article-body">
    <?php the_content(); ?>
  </div>

  <!-- Prev / Next doc navigation -->
  <?php if ( get_post_type() === 'pnfpb_docs' ) : ?>
    <div class="wiki-doc-navigation">
      <?php pnfpb_wiki_doc_navigation(); ?>
    </div>
  <?php endif; ?>

  <!-- Standard post pagination -->
  <?php
  wp_link_pages( [
    'before' => '<nav class="page-links">',
    'after'  => '</nav>',
  ] );
  ?>

  <footer class="wiki-article-footer">
    <?php edit_post_link( __( 'Edit this page', 'pnfpb-wiki' ), '<span class="edit-link">', '</span>' ); ?>
    <span class="wiki-last-updated">
      <?php
      printf(
        /* translators: %s: post modified date */
        esc_html__( 'Last updated: %s', 'pnfpb-wiki' ),
        esc_html( get_the_modified_date() )
      );
      ?>
    </span>
  </footer>

</article>
