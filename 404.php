<?php
/**
 * PNFPB Wiki – 404.php
 *
 * @package pnfpb-wiki
 */

get_header(); ?>

<div class="wiki-layout">
  <?php get_sidebar(); ?>
  <main class="wiki-main" id="main" role="main">
    <div class="wiki-content-wrap wiki-404">
      <header class="wiki-page-header">
        <h1 class="wiki-page-title"><?php esc_html_e( 'Page not found', 'pnfpb-wiki' ); ?></h1>
      </header>
      <div class="wiki-article-body">
        <p><?php esc_html_e( 'The page you were looking for could not be found. It may have been moved, renamed, or doesn\'t exist.', 'pnfpb-wiki' ); ?></p>
        <p>
          <a class="wiki-btn" href="<?php echo esc_url( home_url( '/' ) ); ?>">
            &larr; <?php esc_html_e( 'Return home', 'pnfpb-wiki' ); ?>
          </a>
          &nbsp;&nbsp;
          <a class="wiki-btn wiki-btn--outline" href="<?php echo esc_url( home_url( '/getting-started/' ) ); ?>">
            <?php esc_html_e( 'Browse documentation', 'pnfpb-wiki' ); ?>
          </a>
        </p>
        <hr />
        <h2><?php esc_html_e( 'Popular pages', 'pnfpb-wiki' ); ?></h2>
        <ul>
          <li><a href="<?php echo esc_url( home_url( '/getting-started/' ) ); ?>"><?php esc_html_e( 'Getting Started', 'pnfpb-wiki' ); ?></a></li>
          <li><a href="<?php echo esc_url( home_url( '/firebase-configuration/' ) ); ?>"><?php esc_html_e( 'Firebase HTTP v1 Configuration', 'pnfpb-wiki' ); ?></a></li>
          <li><a href="<?php echo esc_url( home_url( '/buddypress-notifications/' ) ); ?>"><?php esc_html_e( 'BuddyPress Notifications', 'pnfpb-wiki' ); ?></a></li>
          <li><a href="<?php echo esc_url( home_url( '/pwa-settings/' ) ); ?>"><?php esc_html_e( 'PWA Settings', 'pnfpb-wiki' ); ?></a></li>
          <li><a href="<?php echo esc_url( home_url( '/shortcodes/' ) ); ?>"><?php esc_html_e( 'Shortcodes', 'pnfpb-wiki' ); ?></a></li>
          <li><a href="<?php echo esc_url( home_url( '/developer-reference/' ) ); ?>"><?php esc_html_e( 'Developer Reference', 'pnfpb-wiki' ); ?></a></li>
          <li><a href="<?php echo esc_url( home_url( '/troubleshooting/' ) ); ?>"><?php esc_html_e( 'Troubleshooting', 'pnfpb-wiki' ); ?></a></li>
        </ul>
      </div>
    </div>
  </main>
</div>

<?php get_footer();
