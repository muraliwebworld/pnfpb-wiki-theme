<?php
/**
 * PNFPB Wiki – sidebar.php
 * Left documentation navigation sidebar (MediaWiki-style accordion).
 *
 * @package pnfpb-wiki
 */
?>
<aside class="wiki-sidebar" id="wiki-sidebar" role="complementary" aria-label="<?php esc_attr_e( 'Documentation navigation', 'pnfpb-wiki' ); ?>">
  <div class="wiki-sidebar-inner">

    <!-- Sidebar search (mobile) -->
    <div class="wiki-sidebar-search">
      <form method="get" action="<?php echo esc_url( home_url( '/' ) ); ?>" role="search">
        <label class="screen-reader-text" for="wiki-sidebar-s"><?php esc_html_e( 'Search', 'pnfpb-wiki' ); ?></label>
        <input type="search" id="wiki-sidebar-s" name="s" placeholder="<?php esc_attr_e( 'Search docs…', 'pnfpb-wiki' ); ?>" value="<?php echo esc_attr( get_search_query() ); ?>" />
      </form>
    </div>

    <!-- Navigation menu -->
    <nav class="wiki-doc-nav" id="wiki-doc-nav" aria-label="<?php esc_attr_e( 'Documentation sections', 'pnfpb-wiki' ); ?>">

      <!-- Static accordion structure (mirrors demo-content pages) -->
      <?php
      $nav_sections = [
        [
          'label' => __( 'Getting Started', 'pnfpb-wiki' ),
          'items' => [
            [ __( 'Installation', 'pnfpb-wiki' ),  home_url( '/getting-started/' ) ],
          ],
        ],
        [
          'label' => __( 'Push Providers', 'pnfpb-wiki' ),
          'items' => [
            [ __( 'Firebase HTTP v1', 'pnfpb-wiki' ),  home_url( '/firebase-configuration/' ) ],
            [ __( 'WebPush (VAPID)',   'pnfpb-wiki' ),  home_url( '/webpush-configuration/' ) ],
            [ __( 'OneSignal',         'pnfpb-wiki' ),  home_url( '/onesignal-configuration/' ) ],
            [ __( 'Progressier',       'pnfpb-wiki' ),  home_url( '/progressier-configuration/' ) ],
          ],
        ],
        [
          'label' => __( 'Notification Types', 'pnfpb-wiki' ),
          'items' => [
            [ __( 'Post Notifications',         'pnfpb-wiki' ), home_url( '/post-notifications/' ) ],
            [ __( 'BuddyPress Notifications',   'pnfpb-wiki' ), home_url( '/buddypress-notifications/' ) ],
            [ __( 'Comments & Registration',    'pnfpb-wiki' ), home_url( '/comments-registration/' ) ],
            [ __( 'On-Demand Push',             'pnfpb-wiki' ), home_url( '/on-demand-notifications/' ) ],
          ],
        ],
        [
          'label' => __( 'Frontend & Subscription', 'pnfpb-wiki' ),
          'items' => [
            [ __( 'Frontend Subscription',      'pnfpb-wiki' ), home_url( '/frontend-subscription/' ) ],
            [ __( 'Shortcodes',                 'pnfpb-wiki' ), home_url( '/shortcodes/' ) ],
          ],
        ],
        [
          'label' => __( 'PWA & App', 'pnfpb-wiki' ),
          'items' => [
            [ __( 'PWA Settings',          'pnfpb-wiki' ), home_url( '/pwa-settings/' ) ],
            [ __( 'NGINX Setup',           'pnfpb-wiki' ), home_url( '/nginx-setup/' ) ],
            [ __( 'Mobile App Integration','pnfpb-wiki' ), home_url( '/mobile-app-integration/' ) ],
          ],
        ],
        [
          'label' => __( 'Configuration & Admin', 'pnfpb-wiki' ),
          'items' => [
            [ __( 'Multisite Support',     'pnfpb-wiki' ), home_url( '/multisite-support/' ) ],
            [ __( 'Delivery Statistics',   'pnfpb-wiki' ), home_url( '/delivery-statistics/' ) ],
          ],
        ],
        [
          'label' => __( 'Reference', 'pnfpb-wiki' ),
          'items' => [
            [ __( 'Developer Reference',   'pnfpb-wiki' ), home_url( '/developer-reference/' ) ],
            [ __( 'Troubleshooting',       'pnfpb-wiki' ), home_url( '/troubleshooting/' ) ],
            [ __( 'FAQ',                   'pnfpb-wiki' ), home_url( '/faq/' ) ],
          ],
        ],
      ];

      // Use home_url() + $wp->request to build the current URL safely,
      // avoiding direct $_SERVER access which is vulnerable to Host Header Injection.
      global $wp;
      $current_url = trailingslashit( home_url( $wp->request ) );

      foreach ( $nav_sections as $section ) :
        // Check if any child is active so we can expand the section
        $section_active = false;
        foreach ( $section['items'] as $item ) {
          if ( trailingslashit( $item[1] ) === $current_url ) {
            $section_active = true;
            break;
          }
        }
        ?>
        <div class="wiki-nav-section <?php echo $section_active ? 'is-open' : ''; ?>">
          <button class="wiki-nav-section-toggle" aria-expanded="<?php echo $section_active ? 'true' : 'false'; ?>">
            <?php echo esc_html( $section['label'] ); ?>
            <svg class="wiki-chevron" xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="6 9 12 15 18 9"/></svg>
          </button>
          <ul class="wiki-nav-list" <?php echo $section_active ? '' : 'hidden'; ?>>
            <?php foreach ( $section['items'] as $item ) :
              $is_active = trailingslashit( $item[1] ) === $current_url;
              ?>
              <li>
                <a href="<?php echo esc_url( $item[1] ); ?>"
                   class="wiki-nav-link<?php echo $is_active ? ' is-active' : ''; ?>"
                   <?php echo $is_active ? 'aria-current="page"' : ''; ?>>
                  <?php echo esc_html( $item[0] ); ?>
                </a>
              </li>
            <?php endforeach; ?>
          </ul>
        </div>
      <?php endforeach; ?>

      <!-- Optional: widget area for extra sidebar content -->
      <?php if ( is_active_sidebar( 'sidebar-docs' ) ) : ?>
        <div class="wiki-sidebar-widgets">
          <?php dynamic_sidebar( 'sidebar-docs' ); ?>
        </div>
      <?php endif; ?>

    </nav><!-- .wiki-doc-nav -->
  </div><!-- .wiki-sidebar-inner -->
</aside><!-- .wiki-sidebar -->
