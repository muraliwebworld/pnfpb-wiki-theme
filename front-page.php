<?php
/**
 * PNFPB Wiki – front-page.php
 * Home page template (full width, no sidebar, hero + cards).
 *
 * @package pnfpb-wiki
 */

get_header(); ?>

<main class="wiki-main wiki-main--full" id="main" role="main">
  <?php
  while ( have_posts() ) :
    the_post();
    ?>
    <div class="wiki-front-content">
      <?php
      // The home page stores raw HTML (hero + card grid). Remove wpautop so
      // WordPress does not insert <br>/<p> wrappers inside the card anchors
      // which would visually break the icon / title / description layout.
      remove_filter( 'the_content', 'wpautop' );
      the_content();
      add_filter( 'the_content', 'wpautop' );
      ?>
    </div>
  <?php endwhile; ?>
</main>

<?php get_footer();
