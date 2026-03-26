<?php
/**
 * template-parts/content-search.php
 * Individual search result item.
 *
 * @package pnfpb-wiki
 */
?>
<article id="post-<?php the_ID(); ?>" <?php post_class( 'wiki-search-result' ); ?>>
  <header>
    <span class="wiki-result-type"><?php echo esc_html( get_post_type_object( get_post_type() )->labels->singular_name ); ?></span>
    <h2 class="wiki-result-title">
      <a href="<?php echo esc_url( get_permalink() ); ?>"><?php echo esc_html( get_the_title() ); ?></a>
    </h2>
  </header>
  <div class="wiki-result-excerpt">
    <?php the_excerpt(); ?>
  </div>
  <p class="wiki-result-url"><?php echo esc_url( get_permalink() ); ?></p>
</article>
