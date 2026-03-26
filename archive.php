<?php
/**
 * PNFPB Wiki – archive.php
 * Archive template for pnfpb_docs CPT and taxonomy.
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
          if ( is_tax( 'pnfpb_docs_cat' ) ) {
            echo esc_html( single_cat_title( '', false ) );
          } elseif ( is_post_type_archive( 'pnfpb_docs' ) ) {
            esc_html_e( 'Documentation', 'pnfpb-wiki' );
          } else {
            the_archive_title();
          }
          ?>
        </h1>
        <?php the_archive_description( '<div class="wiki-archive-desc">', '</div>' ); ?>
      </header>

      <?php if ( have_posts() ) : ?>
        <ul class="wiki-archive-list">
          <?php while ( have_posts() ) : the_post(); ?>
            <li class="wiki-archive-item">
              <a class="wiki-archive-link" href="<?php echo esc_url( get_permalink() ); ?>"><?php echo esc_html( get_the_title() ); ?></a>
              <?php if ( has_excerpt() ) : ?>
                <p class="wiki-archive-excerpt"><?php the_excerpt(); ?></p>
              <?php endif; ?>
            </li>
          <?php endwhile; ?>
        </ul>
        <?php the_posts_navigation(); ?>
      <?php else : ?>
        <?php get_template_part( 'template-parts/content', 'none' ); ?>
      <?php endif; ?>

    </div>
  </main>
</div>

<?php get_footer();
