<?php
/**
 * PNFPB Wiki – search.php
 *
 * @package pnfpb-wiki
 */

get_header(); ?>

<div class="wiki-layout">
  <?php get_sidebar(); ?>
  <main class="wiki-main" id="main" role="main">
    <div class="wiki-content-wrap">
      <header class="wiki-page-header">
        <h1 class="wiki-page-title">
          <?php
          printf(
            /* translators: %s: search query */
            esc_html__( 'Search results for: %s', 'pnfpb-wiki' ),
            '<span>' . esc_html( get_search_query() ) . '</span>'
          );
          ?>
        </h1>
      </header>

      <?php if ( have_posts() ) : ?>
        <div class="wiki-search-results">
          <?php while ( have_posts() ) : the_post(); ?>
            <?php get_template_part( 'template-parts/content', 'search' ); ?>
          <?php endwhile; ?>
        </div>
        <?php the_posts_navigation( [ 'prev_text' => '&larr; ' . __( 'Previous', 'pnfpb-wiki' ), 'next_text' => __( 'Next', 'pnfpb-wiki' ) . ' &rarr;' ] ); ?>
      <?php else : ?>
        <?php get_template_part( 'template-parts/content', 'none' ); ?>
      <?php endif; ?>

    </div><!-- .wiki-content-wrap -->
  </main>
</div>

<?php get_footer();
