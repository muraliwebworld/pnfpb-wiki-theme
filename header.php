<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
  <meta charset="<?php echo esc_attr( get_bloginfo( 'charset' ) ); ?>" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <link rel="profile" href="https://gmpg.org/xfn/11" />
  <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<a class="skip-link screen-reader-text" href="#main"><?php esc_html_e( 'Skip to content', 'pnfpb-wiki' ); ?></a>

<!-- ===== SITE HEADER ===== -->
<header class="wiki-site-header" id="masthead" role="banner">
  <div class="wiki-header-inner">

    <!-- Logo / Site title -->
    <div class="wiki-logo-wrap">
      <?php if ( has_custom_logo() ) : ?>
        <?php the_custom_logo(); ?>
      <?php else : ?>
        <a class="wiki-site-name" href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home">
          <?php echo esc_html( get_bloginfo( 'name', 'display' ) ); ?>
          <span class="wiki-site-tagline screen-reader-text"><?php echo esc_html( get_bloginfo( 'description', 'display' ) ); ?></span>
        </a>
      <?php endif; ?>
    </div><!-- .wiki-logo-wrap -->

    <!-- Live search -->
    <div class="wiki-header-search" role="search">
      <form method="get" action="<?php echo esc_url( home_url( '/' ) ); ?>" id="wiki-header-search-form">
        <label class="screen-reader-text" for="wiki-header-s"><?php esc_html_e( 'Search documentation', 'pnfpb-wiki' ); ?></label>
        <input
          type="search"
          id="wiki-header-s"
          name="s"
          placeholder="<?php esc_attr_e( 'Search docs…', 'pnfpb-wiki' ); ?>"
          autocomplete="off"
          value="<?php echo esc_attr( get_search_query() ); ?>"
        />
        <button type="submit" aria-label="<?php esc_attr_e( 'Search', 'pnfpb-wiki' ); ?>">
          <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
        </button>
        <div id="wiki-header-search-results" class="wiki-live-results" aria-live="polite" aria-atomic="true"></div>
      </form>
    </div><!-- .wiki-header-search -->

    <!-- Primary nav (version / GitHub links etc) -->
    <nav class="wiki-primary-nav" aria-label="<?php esc_attr_e( 'Primary', 'pnfpb-wiki' ); ?>">
      <?php
      wp_nav_menu( [
        'theme_location' => 'primary',
        'container'      => false,
        'menu_class'     => 'wiki-nav-menu',
        'fallback_cb'    => false,
        'depth'          => 1,
      ] );
      ?>
      <a class="wiki-header-cta" href="https://wordpress.org/plugins/push-notification-for-post-and-buddypress/" target="_blank" rel="noopener">
        WordPress.org ↗
      </a>
    </nav>

    <!-- Mobile hamburger -->
    <button id="wiki-menu-toggle" class="wiki-hamburger" aria-expanded="false" aria-controls="wiki-sidebar" aria-label="<?php esc_attr_e( 'Toggle navigation', 'pnfpb-wiki' ); ?>">
      <span></span><span></span><span></span>
    </button>

  </div><!-- .wiki-header-inner -->
</header><!-- #masthead -->

<!-- Breadcrumbs -->
<?php if ( ! is_front_page() ) : ?>
<div class="wiki-breadcrumbs-bar">
  <div class="wiki-breadcrumbs-inner">
    <?php pnfpb_wiki_breadcrumbs(); ?>
  </div>
</div>
<?php endif; ?>
