<?php
/**
 * PNFPB Wiki Theme – index.php
 * Fallback template (required by WordPress).
 *
 * @package pnfpb-wiki
 */

get_header(); ?>

<div class="wiki-layout">
  <?php get_sidebar(); ?>
  <main class="wiki-main" id="main" role="main">
    <div class="wiki-content-wrap">
      <?php if ( have_posts() ) : ?>
        <?php while ( have_posts() ) : the_post(); ?>
          <?php get_template_part( 'template-parts/content', get_post_type() === 'pnfpb_docs' ? 'single' : 'page' ); ?>
        <?php endwhile; ?>
        <?php the_posts_navigation(); ?>
      <?php else : ?>
        <?php get_template_part( 'template-parts/content', 'none' ); ?>
      <?php endif; ?>
    </div>
  </main>
</div>

<?php get_footer();
