<?php
/**
 * template-parts/content-none.php
 * No content / empty state.
 *
 * @package pnfpb-wiki
 */
?>
<section class="wiki-no-results">
  <header>
    <h2 class="wiki-page-title"><?php esc_html_e( 'Nothing found', 'pnfpb-wiki' ); ?></h2>
  </header>
  <div class="wiki-article-body">
    <?php if ( is_search() ) : ?>
      <p><?php esc_html_e( 'Sorry, but nothing matched your search terms. Please try again with different keywords.', 'pnfpb-wiki' ); ?></p>
      <?php get_search_form(); ?>
    <?php else : ?>
      <p><?php esc_html_e( 'It seems we can&rsquo;t find what you&rsquo;re looking for. Try searching instead.', 'pnfpb-wiki' ); ?></p>
      <?php get_search_form(); ?>
    <?php endif; ?>
  </div>
</section>
