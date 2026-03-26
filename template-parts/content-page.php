<?php
/**
 * template-parts/content-page.php
 * Content for standard pages.
 *
 * @package pnfpb-wiki
 */
?>
<article id="post-<?php the_ID(); ?>" <?php post_class( 'wiki-article' ); ?>>
  <header class="wiki-page-header">
    <?php if ( ! is_front_page() ) : ?>
      <h1 class="wiki-page-title"><?php echo esc_html( get_the_title() ); ?></h1>
    <?php endif; ?>
  </header>

  <div class="wiki-article-body">
    <?php the_content(); ?>
    <?php
    wp_link_pages( [
      'before' => '<nav class="page-links"><span class="page-links-title">' . esc_html__( 'Pages:', 'pnfpb-wiki' ) . '</span>',
      'after'  => '</nav>',
    ] );
    ?>
  </div>

  <?php if ( get_edit_post_link() ) : ?>
    <footer class="wiki-article-footer">
      <?php edit_post_link( __( 'Edit this page', 'pnfpb-wiki' ), '<span class="edit-link">', '</span>' ); ?>
    </footer>
  <?php endif; ?>
</article>
