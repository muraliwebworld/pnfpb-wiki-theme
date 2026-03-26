<!-- ===== SITE FOOTER ===== -->
<footer class="wiki-site-footer" id="colophon" role="contentinfo">
  <div class="wiki-footer-inner">

    <div class="wiki-footer-grid">

      <!-- Column 1: About -->
      <div class="wiki-footer-col">
        <h4 class="wiki-footer-heading"><?php echo esc_html( get_bloginfo( 'name', 'display' ) ); ?></h4>
        <p><?php esc_html_e( 'Official documentation for Push Notification for Post &amp; BuddyPress — a WordPress plugin for Firebase, WebPush, BuddyPress and PWA push notifications.', 'pnfpb-wiki' ); ?></p>
        <p>
          <a href="https://wordpress.org/plugins/push-notification-for-post-and-buddypress/" target="_blank" rel="noopener">WordPress.org ↗</a>
        </p>
      </div>

      <!-- Column 2 widget area -->
      <div class="wiki-footer-col">
        <?php if ( is_active_sidebar( 'footer-1' ) ) : ?>
          <?php dynamic_sidebar( 'footer-1' ); ?>
        <?php else : ?>
          <h4 class="wiki-footer-heading"><?php esc_html_e( 'Quick Links', 'pnfpb-wiki' ); ?></h4>
          <ul>
            <li><a href="<?php echo esc_url( home_url( '/getting-started/' ) ); ?>"><?php esc_html_e( 'Getting Started', 'pnfpb-wiki' ); ?></a></li>
            <li><a href="<?php echo esc_url( home_url( '/firebase-configuration/' ) ); ?>"><?php esc_html_e( 'Firebase Setup', 'pnfpb-wiki' ); ?></a></li>
            <li><a href="<?php echo esc_url( home_url( '/buddypress-notifications/' ) ); ?>"><?php esc_html_e( 'BuddyPress', 'pnfpb-wiki' ); ?></a></li>
            <li><a href="<?php echo esc_url( home_url( '/pwa-settings/' ) ); ?>"><?php esc_html_e( 'PWA Settings', 'pnfpb-wiki' ); ?></a></li>
            <li><a href="<?php echo esc_url( home_url( '/shortcodes/' ) ); ?>"><?php esc_html_e( 'Shortcodes', 'pnfpb-wiki' ); ?></a></li>
          </ul>
        <?php endif; ?>
      </div>

      <!-- Column 3 widget area -->
      <div class="wiki-footer-col">
        <?php if ( is_active_sidebar( 'footer-2' ) ) : ?>
          <?php dynamic_sidebar( 'footer-2' ); ?>
        <?php else : ?>
          <h4 class="wiki-footer-heading"><?php esc_html_e( 'Resources', 'pnfpb-wiki' ); ?></h4>
          <ul>
            <li><a href="<?php echo esc_url( home_url( '/developer-reference/' ) ); ?>"><?php esc_html_e( 'Developer Reference', 'pnfpb-wiki' ); ?></a></li>
            <li><a href="<?php echo esc_url( home_url( '/troubleshooting/' ) ); ?>"><?php esc_html_e( 'Troubleshooting', 'pnfpb-wiki' ); ?></a></li>
            <li><a href="<?php echo esc_url( home_url( '/faq/' ) ); ?>"><?php esc_html_e( 'FAQ', 'pnfpb-wiki' ); ?></a></li>
            <li><a href="https://wordpress.org/support/plugin/push-notification-for-post-and-buddypress/" target="_blank" rel="noopener"><?php esc_html_e( 'Support Forum ↗', 'pnfpb-wiki' ); ?></a></li>
          </ul>
        <?php endif; ?>
      </div>

    </div><!-- .wiki-footer-grid -->

    <!-- Footer bottom bar -->
    <div class="wiki-footer-bottom">
      <nav class="wiki-footer-nav" aria-label="<?php esc_attr_e( 'Footer', 'pnfpb-wiki' ); ?>">
        <?php
        wp_nav_menu( [
          'theme_location' => 'footer-nav',
          'container'      => false,
          'menu_class'     => 'wiki-footer-nav-list',
          'fallback_cb'    => false,
          'depth'          => 1,
        ] );
        ?>
      </nav>
      <p class="wiki-copyright">
        &copy; <?php echo esc_html( gmdate( 'Y' ) ); ?>
        <?php echo esc_html( get_bloginfo( 'name', 'display' ) ); ?> &mdash;
        <?php
        printf(
          wp_kses(
            /* translators: %s: WordPress link */
            __( 'Built with %s', 'pnfpb-wiki' ),
            array(
              'a' => array(
                'href'   => array(),
                'target' => array(),
                'rel'    => array(),
              ),
            )
          ),
          '<a href="' . esc_url( 'https://wordpress.org' ) . '" target="_blank" rel="noopener">WordPress</a>'
        );
        ?>
        &mdash;
        <?php esc_html_e( 'Plugin by', 'pnfpb-wiki' ); ?>
        <a href="https://indiacitys.com/" target="_blank" rel="noopener">Indiacitys.com Technologies</a>
      </p>
    </div>

  </div><!-- .wiki-footer-inner -->
</footer><!-- #colophon -->

<?php wp_footer(); ?>
</body>
</html>
