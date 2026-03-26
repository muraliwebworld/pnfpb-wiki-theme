<?php
/**
 * PNFPB Wiki – page.php
 * Template for standard WordPress pages (with docs sidebar).
 *
 * @package pnfpb-wiki
 */

get_header(); ?>

<div class="wiki-layout">
  <?php get_sidebar(); ?>
  <main class="wiki-main" id="main" role="main">
    <div class="wiki-content-wrap">
      <?php
      while ( have_posts() ) :
        the_post();
        get_template_part( 'template-parts/content', 'page' );
      endwhile;
      ?>
    </div><!-- .wiki-content-wrap -->
  </main><!-- .wiki-main -->
</div><!-- .wiki-layout -->

<?php get_footer();
