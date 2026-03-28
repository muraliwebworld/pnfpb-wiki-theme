<?php
/**
 * PNFPB Wiki – Demo Content Installer
 *
 * Runs once on theme activation. Creates all documentation pages and sets up
 * the navigation menus for wiki.pnfpb.com
 *
 * @package pnfpb-wiki
 * @since   1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Internal helper: create a page if it does not already exist.
 *
 * @since 1.0.0
 *
 * @param string $title   Page title.
 * @param string $content Page HTML content.
 * @param string $slug    Post slug / URL path.
 * @param int    $parent  Optional parent page ID. Default 0.
 * @param int    $order   Optional menu order. Default 0.
 * @return int|WP_Error Inserted or existing page ID, or WP_Error on failure.
 */
function pnfpb_wiki_create_page( $title, $content, $slug, $parent = 0, $order = 0 ) {
	$existing = get_page_by_path( $slug );
	if ( $existing ) {
		return $existing->ID;
	}
	return wp_insert_post( [
		'post_title'     => $title,
		'post_content'   => $content,
		'post_status'    => 'publish',
		'post_type'      => 'page',
		'post_name'      => $slug,
		'post_parent'    => $parent,
		'menu_order'     => $order,
		'comment_status' => 'closed',
	] );
}

/**
 * Main demo content creation function. Fires after_switch_theme (once).
 */
function pnfpb_wiki_create_demo_content() {

	if ( get_option( 'pnfpb_wiki_demo_content_v1' ) ) {
		return;
	}

	/* ------------------------------------------------------------------ */
	/* 1. SITE IDENTITY                                                     */
	/* ------------------------------------------------------------------ */

	// Set the correct site title and tagline on first activation.
	update_option( 'blogname', 'Push Notification for Post and BuddyPress – Documentation' );
	update_option( 'blogdescription', 'Official Firebase, WebPush, BuddyPress & PWA push notification plugin documentation' );

	/* ------------------------------------------------------------------ */
	/* 2. HOME PAGE                                                         */
	/* ------------------------------------------------------------------ */

	$home_content = <<<'HTML'
<div class="wiki-hero">
  <div class="wiki-hero-inner">
    <h1 class="wiki-hero-title">Push Notification for Post&nbsp;&amp;&nbsp;BuddyPress</h1>
    <p class="wiki-hero-subtitle">Official documentation for the PNFPB WordPress plugin — Firebase, WebPush, OneSignal, PWA, BuddyPress, mobile apps and more.</p>
    <div class="wiki-hero-search">
      <form role="search" method="get" action="/" id="wiki-hero-search-form">
        <input type="search" name="s" placeholder="Search documentation…" id="wiki-hero-search-input" autocomplete="off" />
        <button type="submit" aria-label="Search">&#128269;</button>
        <div id="wiki-search-results-dropdown" class="wiki-live-results" aria-live="polite"></div>
      </form>
    </div>
  </div>
</div>

<div class="wiki-cards-grid">

  <a class="wiki-card" href="/getting-started/">
    <span class="wiki-card-icon">🚀</span>
    <h3>Getting Started</h3>
    <p>Install the plugin, meet the requirements, and send your first push notification in minutes.</p>
  </a>

  <a class="wiki-card" href="/firebase-configuration/">
    <span class="wiki-card-icon">🔥</span>
    <h3>Firebase HTTP v1</h3>
    <p>Step-by-step Firebase project setup, service account upload, VAPID keys and OAuth token refresh.</p>
  </a>

  <a class="wiki-card" href="/onesignal-configuration/">
    <span class="wiki-card-icon">📣</span>
    <h3>OneSignal</h3>
    <p>Enable OneSignal as your push provider with App ID and REST API key configuration.</p>
  </a>

  <a class="wiki-card" href="/pwa-settings/">
    <span class="wiki-card-icon">📱</span>
    <h3>Progressive Web App (PWA)</h3>
    <p>Turn your WordPress site into an installable PWA with offline support and custom install prompts.</p>
  </a>

  <a class="wiki-card" href="/buddypress-notifications/">
    <span class="wiki-card-icon">👥</span>
    <h3>BuddyPress Notifications</h3>
    <p>Activities, group updates, private messages, friendships, profile changes and more.</p>
  </a>

  <a class="wiki-card" href="/post-notifications/">
    <span class="wiki-card-icon">📝</span>
    <h3>Post Notifications</h3>
    <p>Notify subscribers on new posts, custom post types with instant or scheduled delivery.</p>
  </a>

  <a class="wiki-card" href="/shortcodes/">
    <span class="wiki-card-icon">⌨️</span>
    <h3>Shortcodes</h3>
    <p>Embed subscribe/unsubscribe buttons and PWA install prompts anywhere on your site.</p>
  </a>

  <a class="wiki-card" href="/developer-reference/">
    <span class="wiki-card-icon">🔧</span>
    <h3>Developer Reference</h3>
    <p>Hooks, filters, REST API endpoints, and database table schema for extending the plugin.</p>
  </a>

  <a class="wiki-card" href="/on-demand-notifications/">
    <span class="wiki-card-icon">📨</span>
    <h3>On-Demand Push</h3>
    <p>Send one-time or recurring push notifications to all subscribers at any time.</p>
  </a>

  <a class="wiki-card" href="/troubleshooting/">
    <span class="wiki-card-icon">🛠️</span>
    <h3>Troubleshooting</h3>
    <p>NGINX service worker, Firebase token, BuddyPress hooks, and other common issues.</p>
  </a>

</div>

<div class="wiki-callout info">
  <strong>Plugin Version:</strong> 3.13 &nbsp;•&nbsp; <strong>Requires:</strong> WordPress 6.2+ &nbsp;•&nbsp; PHP 8.1+ &nbsp;•&nbsp; <a href="https://wordpress.org/plugins/push-notification-for-post-and-buddypress/" target="_blank" rel="noopener">WordPress.org listing ↗</a>
</div>
HTML;

	$home_id = pnfpb_wiki_create_page( 'Home', $home_content, 'home-docs', 0, 0 );
	update_option( 'show_on_front', 'page' );
	update_option( 'page_on_front', $home_id );

	/* ------------------------------------------------------------------ */
	/* 3. DOCS LANDING (non-conflicting slug – CPT owns /docs/)            */
	/* ------------------------------------------------------------------ */

	// Use slug 'documentation' to avoid conflict with pnfpb_docs CPT archive at /docs/.
	pnfpb_wiki_create_page( 'Documentation', '', 'documentation', 0, 1 );

	/* ------------------------------------------------------------------ */
	/* 4. GETTING STARTED                                                   */
	/* ------------------------------------------------------------------ */

	$gs_content = <<<'HTML'
<h2>Requirements</h2>
<table class="wiki-table">
  <thead><tr><th>Requirement</th><th>Minimum</th></tr></thead>
  <tbody>
    <tr><td>WordPress</td><td>6.2 or later</td></tr>
    <tr><td>PHP</td><td>8.1 or later</td></tr>
    <tr><td>MySQL</td><td>5.7 or later / MariaDB 10.3+</td></tr>
    <tr><td>SSL / HTTPS</td><td>Required by all modern push APIs</td></tr>
    <tr><td>BuddyPress</td><td>Optional – needed only for BuddyPress notifications</td></tr>
  </tbody>
</table>

<h2>Installation from WordPress.org</h2>
<ol>
  <li>Log in to your WordPress admin dashboard.</li>
  <li>Navigate to <strong>Plugins → Add New</strong>.</li>
  <li>Search for <strong>Push Notification for Post and BuddyPress</strong>.</li>
  <li>Click <strong>Install Now</strong>, then <strong>Activate</strong>.</li>
</ol>

<h2>Manual Installation (ZIP upload)</h2>
<ol>
  <li>Download the plugin ZIP from <a href="https://wordpress.org/plugins/push-notification-for-post-and-buddypress/" rel="noopener" target="_blank">WordPress.org</a>.</li>
  <li>In your admin dashboard go to <strong>Plugins → Add New → Upload Plugin</strong>.</li>
  <li>Choose the downloaded ZIP file and click <strong>Install Now</strong>.</li>
  <li>After installation click <strong>Activate Plugin</strong>.</li>
</ol>

<h2>What Happens on Activation</h2>
<p>On activation the plugin automatically creates four database tables (per site in multisite):</p>
<ul>
  <li><code>{prefix}pnfpb_ic_subscribed_deviceids_web</code> – stores all subscriber device/browser tokens.</li>
  <li><code>{prefix}pnfpb_ic_schedule_push_notifications</code> – stores scheduled on-demand notifications.</li>
  <li><code>{prefix}pnfpb_ic_delivery_statistics_notifications</code> – per-device delivery &amp; open tracking.</li>
  <li><code>{prefix}pnfpb_ic_total_statistics_notifications</code> – aggregate delivery &amp; open totals.</li>
</ul>
<p>WP Cron jobs are also scheduled if you have scheduling enabled in settings.</p>

<h2>Accessing Settings</h2>
<p>After activation a <strong>Settings</strong> link appears next to the plugin on the Plugins page. You can also reach settings from the admin side menu or by visiting <code>wp-admin/admin.php?page=pnfpb-icfcm-slug</code>.</p>

<h2>Multisite Network Activation</h2>
<p>When activated network-wide on a WordPress Multisite install, the plugin creates its database tables for every existing site. New sites added later (via <code>wpmu_new_blog</code>) also receive the tables automatically. See the <a href="/multisite-support/">Multisite Support</a> page for full details.</p>

<h2>Quick Start: Send Your First Push</h2>
<ol>
  <li><strong>Choose a push provider</strong> – Firebase HTTP v1 is recommended. See <a href="/firebase-configuration/">Firebase Configuration</a>.</li>
  <li><strong>Enter your provider credentials</strong> in the <em>Firebase configuration</em> tab.</li>
  <li><strong>Enable the notification types</strong> you want (posts, BuddyPress, comments…) in <em>Push settings</em>.</li>
  <li><strong>Visit your site</strong> in a browser and allow the push notification prompt.</li>
  <li><strong>Publish a test post</strong> or use <em>On-Demand Push</em> to send an immediate notification.</li>
  <li>The push notification should arrive in a few seconds.</li>
</ol>
HTML;

	$gs_id = pnfpb_wiki_create_page( 'Getting Started', $gs_content, 'getting-started', 0, 10 );

	/* ------------------------------------------------------------------ */
	/* 4. FIREBASE CONFIGURATION                                            */
	/* ------------------------------------------------------------------ */

	$firebase_content = <<<'HTML'
<p>Firebase HTTP v1 (Cloud Messaging) is the recommended push notification backend for PNFPB. It supports both web browsers and Android/iOS mobile apps via a secure OAuth 2.0 service account.</p>

<div class="wiki-callout tip">
  A YouTube tutorial for Firebase setup is linked from the plugin's <em>Firebase configuration</em> admin tab.
</div>

<h2>Step 1 – Create a Firebase Project</h2>
<ol>
  <li>Open <a href="https://console.firebase.google.com/" target="_blank" rel="noopener">Firebase Console</a> and click <strong>Add project</strong>.</li>
  <li>Name your project, enable Google Analytics if desired, and click <strong>Create project</strong>.</li>
</ol>

<h2>Step 2 – Register a Web App</h2>
<ol>
  <li>In the project overview click the <strong>&lt;/&gt; Web</strong> icon to add a web app.</li>
  <li>Give it a nickname and click <strong>Register app</strong>.</li>
  <li>Firebase shows the <code>firebaseConfig</code> object – copy these values for use in step 4.</li>
</ol>

<h2>Step 3 – Generate the Web Push (VAPID) Key Pair</h2>
<ol>
  <li>In Firebase Console go to <strong>Project settings → Cloud Messaging</strong>.</li>
  <li>Scroll to <strong>Web configuration → Web Push certificates</strong>.</li>
  <li>Click <strong>Generate key pair</strong>. Copy the resulting <strong>Public key</strong>.</li>
  <li>If you already generated one, retrieve it from the same location – do <em>not</em> generate a second pair, it will invalidate existing subscriber tokens.</li>
</ol>

<h2>Step 4 – Enter Credentials in Plugin Settings</h2>
<p>In <em>PNFPB Settings → Firebase configuration</em> fill in:</p>
<table class="wiki-table">
  <thead><tr><th>Setting Label</th><th>Firebase field</th><th>Where to find it</th></tr></thead>
  <tbody>
    <tr><td>API Key</td><td><code>apiKey</code></td><td>firebaseConfig object → General tab</td></tr>
    <tr><td>Auth Domain</td><td><code>authDomain</code></td><td>firebaseConfig → General</td></tr>
    <tr><td>Database URL</td><td><code>databaseURL</code></td><td>firebaseConfig → General (may be empty for new projects)</td></tr>
    <tr><td>Project ID</td><td><code>projectId</code></td><td>firebaseConfig → General</td></tr>
    <tr><td>Storage Bucket</td><td><code>storageBucket</code></td><td>firebaseConfig → General</td></tr>
    <tr><td>Messaging Sender ID</td><td><code>messagingSenderId</code></td><td>firebaseConfig → General</td></tr>
    <tr><td>App ID</td><td><code>appId</code></td><td>firebaseConfig → General</td></tr>
    <tr><td>Measurement ID</td><td><code>measurementId</code></td><td>firebaseConfig → General (optional)</td></tr>
    <tr><td>Public Key (VAPID)</td><td>VAPID public key</td><td>Cloud Messaging → Web Push certificates</td></tr>
  </tbody>
</table>

<h2>Step 5 – Upload the Service Account JSON (HTTP v1)</h2>
<ol>
  <li>In Firebase Console go to <strong>Project settings → Service accounts</strong>.</li>
  <li>Click <strong>Generate new private key</strong> and download the JSON file.</li>
  <li>In PNFPB settings go to <em>Firebase Service Account</em> and upload the JSON file using the admin file upload.</li>
  <li>Enable <strong>Firebase HTTP v1</strong> toggle.</li>
</ol>

<h2>OAuth Token Auto-Refresh</h2>
<p>After enabling HTTP v1 the plugin schedules an <strong>hourly WP Cron job</strong> (<code>PNFPB_cron_generate_Firebase_oauth_token_hook</code>) to refresh the OAuth 2.0 access token. The token is stored in the WordPress options table (<code>pnfpb_firebase_oauth_token</code> + <code>pnfpb_firebase_oauth_timestamp</code>). If the token is older than 1 hour it is automatically regenerated before the next notification is sent.</p>

<div class="wiki-callout warning">
  <strong>Important:</strong> WP Cron requires at least one visitor to your site to trigger scheduled events. On low-traffic sites consider setting up a real server cron that calls <code>wp-cron.php</code> every 5–10 minutes.
</div>
HTML;

	pnfpb_wiki_create_page( 'Firebase HTTP v1 Configuration', $firebase_content, 'firebase-configuration', 0, 20 );

	/* ------------------------------------------------------------------ */
	/* 5. ONESIGNAL CONFIGURATION                                           */
	/* ------------------------------------------------------------------ */

	$onesignal_content = <<<'HTML'
<p>OneSignal is a free push notification service that PNFPB can use as an alternative to Firebase. When OneSignal is enabled the plugin delegates subscription and delivery to the OneSignal platform.</p>

<h2>Set Up OneSignal</h2>
<ol>
  <li>Create a free account at <a href="https://onesignal.com/" rel="noopener" target="_blank">OneSignal.com</a>.</li>
  <li>Create a new app (choose <strong>Web Push</strong> platform).</li>
  <li>Follow their wizard to configure your site's domain.</li>
  <li>After setup copy your <strong>App ID</strong> and <strong>REST API Key</strong> from <em>Settings → Keys &amp; IDs</em>.</li>
</ol>

<h2>Enable OneSignal in PNFPB</h2>
<ol>
  <li>In <em>PNFPB → Push Notification Configuration</em> select <strong>OneSignal</strong> as the provider.</li>
  <li>Enter your OneSignal <strong>App ID</strong>.</li>
  <li>Enter your OneSignal <strong>REST API Key</strong>.</li>
  <li>Save settings.</li>
</ol>

<div class="wiki-callout info">
  When OneSignal is active, the plugin's own service worker and Firebase-specific scripts are not loaded. OneSignal manages its own service worker.
</div>

<h2>Coexistence with Web-to-App</h2>
<p>You can enable <strong>webtoapp.design</strong> push alongside OneSignal so that mobile app users (Android/iOS) receive notifications via webtoapp.design while web users receive them via OneSignal.</p>
HTML;

	pnfpb_wiki_create_page( 'OneSignal Configuration', $onesignal_content, 'onesignal-configuration', 0, 25 );

	/* ------------------------------------------------------------------ */
	/* 6. WEBPUSH CONFIGURATION                                             */
	/* ------------------------------------------------------------------ */

	$webpush_content = <<<'HTML'
<p>PNFPB supports the <strong>Web Push Protocol</strong> natively (without Firebase as a delivery intermediary). This mode uses VAPID keys you generate yourself.</p>

<h2>Generate VAPID Keys</h2>
<p>You can generate VAPID keys using the <code>web-push</code> Node.js library:</p>
<pre><code>npm install -g web-push
web-push generate-vapid-keys</code></pre>
<p>This outputs a <strong>Public Key</strong> and a <strong>Private Key</strong>. Keep the private key secret.</p>

<h2>Configure WebPush in PNFPB</h2>
<ol>
  <li>In <em>PNFPB → Push Notification Configuration</em> enable the <strong>WebPush</strong> option.</li>
  <li>Enter the VAPID <strong>Public Key</strong> and <strong>Private Key</strong>.</li>
  <li>Optionally enter a contact email for VAPID identification.</li>
  <li>Save settings.</li>
</ol>

<h2>WebPush + Firebase Option</h2>
<p>A hybrid mode (<code>pnfpb_webpush_push_firebase = 1</code>) lets the plugin use WebPush delivery while still using the Firebase service worker for subscription management. This is useful when you already have Firebase configured but want to delivery via self-hosted Web Push.</p>

<div class="wiki-callout warning">
  If your server cannot make outbound HTTPS requests (e.g. on some shared hosts), WebPush delivery will fail silently. Test with a VPS or managed hosting.
</div>
HTML;

	pnfpb_wiki_create_page( 'WebPush Configuration', $webpush_content, 'webpush-configuration', 0, 27 );

	/* ------------------------------------------------------------------ */
	/* 7. PROGRESSIER CONFIGURATION                                         */
	/* ------------------------------------------------------------------ */

	$progressier_content = <<<'HTML'
<p><a href="https://progressier.com/" rel="noopener" target="_blank">Progressier</a> is a third-party PWA &amp; push notification service. PNFPB can delegate both PWA generation and push delivery to Progressier.</p>

<h2>Enable Progressier</h2>
<ol>
  <li>Create an account at <a href="https://progressier.com/" rel="noopener" target="_blank">progressier.com</a> and add your site.</li>
  <li>Copy your <strong>App ID</strong> from the Progressier dashboard.</li>
  <li>In <em>PNFPB → Push Notification Configuration</em> enable <strong>Progressier</strong>.</li>
  <li>Enter your Progressier <strong>App ID</strong> in the settings field.</li>
  <li>Save. Progressier's script is automatically enqueued on the frontend.</li>
</ol>

<h2>Progressier PWA (Third-Party PWA Tab)</h2>
<p>In PNFPB's <em>PWA settings → Integrate with Progressier PWA</em> tab you can link your Progressier app to replace PNFPB's own PWA manifest/service worker. This is ideal when you already pay for Progressier and want advanced PWA features they provide.</p>

<div class="wiki-callout info">
  When Progressier is active as the push provider the native PNFPB service worker file (<code>pnfpb_icpush_pwa_sw.js</code>) is <em>not</em> loaded, Progressier manages its own service worker.
</div>
HTML;

	pnfpb_wiki_create_page( 'Progressier Configuration', $progressier_content, 'progressier-configuration', 0, 28 );

	/* ------------------------------------------------------------------ */
	/* 8. POST NOTIFICATIONS                                                */
	/* ------------------------------------------------------------------ */

	$post_notif_content = <<<'HTML'
<p>PNFPB can send a push notification any time a new WordPress post (or custom post type) transitions to <strong>publish</strong> status.</p>

<h2>Enable Post Notifications</h2>
<ol>
  <li>Go to <em>PNFPB → Push Settings → Post / Custom post types</em>.</li>
  <li>Enable the <strong>Frontend post</strong> toggle to fire on all published posts from the front-end editor.</li>
  <li>For <strong>admin / backend post editor</strong>: open the post, find the <em>PNFPB Push Notification</em> metabox in the right sidebar, and switch it <strong>ON</strong> before publishing.</li>
</ol>

<h2>Custom Post Types</h2>
<p>All public custom post types registered on your site appear as individual toggles. Enable each type independently. The plugin limits the toggle list to the first 10 custom post types to keep the admin screen manageable.</p>

<h2>Notification Title Customisation</h2>
<p>Each post type has its own <strong>Notification title</strong> field. Use the dynamic shortcode <code>[member name]</code> inside the title to insert the post author's display name:</p>
<pre><code>[member name] published a new post</code></pre>
<p>This renders as: <em>Jane Doe published a new post</em>.</p>

<h2>Scheduling</h2>
<table class="wiki-table">
  <thead><tr><th>Mode</th><th>Description</th></tr></thead>
  <tbody>
    <tr><td>Immediate (default)</td><td>Notification sent as soon as the post is published.</td></tr>
    <tr><td>Scheduled (hourly / twice-daily / daily / weekly)</td><td>Batches new posts and sends one digest notification per interval.</td></tr>
    <tr><td>Background (Action Scheduler)</td><td>Uses the bundled Action Scheduler library to run the delivery as an async background job, preventing timeouts on sites with 1000+ subscribers.</td></tr>
    <tr><td>Custom seconds interval</td><td>A custom numeric seconds value (minimum 60 s) for background scheduling.</td></tr>
  </tbody>
</table>

<div class="wiki-callout tip">
  If you have more than 1000 subscribers enable <strong>Background scheduling</strong>. Without it, the HTTP request that publishes the post will hold open until all notifications are sent, which may cause a PHP timeout.
</div>

<h2>Action Hook to Trigger Manually</h2>
<p>You can trigger a post notification from your own code:</p>
<pre><code>do_action(
    'PNFPB_trigger_post_notification_action',
    $post_id,
    $post_title,
    $post_content,
    $post_url,
    $post_type
);</code></pre>
HTML;

	pnfpb_wiki_create_page( 'Post Notifications', $post_notif_content, 'post-notifications', 0, 30 );

	/* ------------------------------------------------------------------ */
	/* 9. BUDDYPRESS NOTIFICATIONS                                          */
	/* ------------------------------------------------------------------ */

	$bp_content = <<<'HTML'
<p>BuddyPress notifications require the <a href="https://wordpress.org/plugins/buddypress/" rel="noopener" target="_blank">BuddyPress plugin</a> to be installed and active. All BuddyPress hooks are registered only when <code>bp_is_active()</code> returns true.</p>

<h2>Notification Types</h2>

<h3>Activity Notifications</h3>
<p>Fires when a member posts a BuddyPress activity update (<code>bp_activity_posted_update</code>). Sends to all subscribers or a configurable subset. Supports <strong>[member name]</strong> in the notification title.</p>
<p><strong>Trigger action (manual):</strong> <code>PNFPB_trigger_activity_push_notification_action</code></p>

<h3>Group Activity Notifications</h3>
<p>Fires when a member posts an update inside a BuddyPress group (<code>bp_groups_posted_update</code>). Members subscribed to that group receive the notification.</p>

<h3>Activity Comments</h3>
<p>Fires when someone comments on a BuddyPress activity (<code>bp_activity_comment_posted</code>). Sends to the activity author and optionally to all activity participants.</p>

<h3>Private Messages</h3>
<p>Fires when a private message is sent (<code>messages_message_sent</code>). Delivers the notification only to the <strong>recipient user ID</strong> — not broadcast to all subscribers.</p>
<p><strong>BP Better Messages integration:</strong> Also hooks <code>better_messages_message_sent</code> when <a href="https://wordpress.org/plugins/bp-better-messages/" rel="noopener" target="_blank">BP Better Messages</a> is active.</p>

<h3>Friendship Request</h3>
<p>Fires when a friendship request is sent (<code>friends_friendship_requested</code>). Notifies the <em>recipient</em> of the request.</p>

<h3>Friendship Accepted</h3>
<p>Fires when a friendship request is accepted (<code>friends_friendship_accepted</code>). Notifies the <em>requester</em>.</p>

<h3>New Member Joined</h3>
<p>Fires when a BuddyPress user account is activated (<code>bp_core_activated_user</code>). Notification can be sent to admin or all subscribers depending on settings.</p>

<h3>Avatar Change</h3>
<p>Fires when a member uploads a new profile avatar (<code>bp_members_avatar_uploaded</code> / <code>xprofile_avatar_uploaded</code>). Notifies followers or all subscribers per settings.</p>

<h3>Cover Image Change</h3>
<p>Fires on cover image upload (<code>members_cover_image_uploaded</code> / <code>xprofile_cover_image_uploaded</code>).</p>

<h3>Group Details Updated</h3>
<p>Fires after a group admin updates the group name/description/settings (<code>groups_group_details_edited</code>). Notifies group members.</p>

<h3>Group Invitation</h3>
<p>Fires when a member is invited to join a group (<code>groups_send_invites</code>). Notifies the invited user(s).</p>

<h3>Mark as Favourite</h3>
<p>Fires when a member marks an activity as a favourite (<code>bp_activity_add_user_favorite</code>). Notifies the activity author.</p>

<h3>BuddyPress Follow</h3>
<p>Fires via the <a href="https://wordpress.org/plugins/buddypress-followers/" rel="noopener" target="_blank">BuddyPress Follow</a> plugin hook (<code>bp_follow_after_save</code>). Notifies the user who was followed.</p>

<h2>Group Subscription Button</h2>
<p>PNFPB adds a <strong>Subscribe / Unsubscribe</strong> button to BuddyPress group headers and group directory listings. Members who click subscribe receive group-activity notifications for that group. The plugin also adds a <em>Push Notifications</em> tab to the BuddyPress user profile navigation (<code>bp_setup_nav</code>).</p>
<p>On <strong>BuddyBoss Platform</strong> (a popular BuddyPress fork), the button is attached via the <code>bp_get_group_join_button</code> filter instead.</p>

<h2>Scheduling BuddyPress Notifications</h2>
<p>Each BuddyPress notification type has its own schedule toggle (immediate, hourly, twice-daily, daily, weekly) and background scheduling option in settings. Background jobs use Action Scheduler.</p>
HTML;

	pnfpb_wiki_create_page( 'BuddyPress Notifications', $bp_content, 'buddypress-notifications', 0, 40 );

	/* ------------------------------------------------------------------ */
	/* 10. COMMENTS, REGISTRATION, CONTACT FORM                            */
	/* ------------------------------------------------------------------ */

	$comments_content = <<<'HTML'
<h2>Post Comments</h2>
<p>PNFPB fires when a comment is approved and saved (<code>comment_post</code> hook). The notification goes to the post author (and optionally all subscribers, depending on settings). Configure under <em>PNFPB Settings → Activities &amp; Comments</em>.</p>
<ul>
  <li>Notification title and content are customisable.</li>
  <li>Scheduling (immediate / hourly / daily) is supported.</li>
  <li>Background scheduling via Action Scheduler is available for high-volume sites.</li>
  <li>Cron hook: <code>PNFPB_post_comments_notification_cron_hook</code>.</li>
</ul>

<h2>BuddyPress Activity Comments</h2>
<p>See <a href="/buddypress-notifications/">BuddyPress Notifications → Activity Comments</a>.</p>

<h2>New User Registration</h2>
<p>Fires on WordPress's standard <code>user_register</code> hook. Sends a notification to the <strong>site administrator</strong> whenever a new user registers.</p>
<ul>
  <li>Enable under <em>PNFPB → Push Settings</em>.</li>
  <li>Cron hook: <code>PNFPB_new_user_registration_notification_cron_hook</code>.</li>
</ul>

<h2>Contact Form 7</h2>
<p>PNFPB integrates with <a href="https://wordpress.org/plugins/contact-form-7/" rel="noopener" target="_blank">Contact Form 7</a> (<code>wpcf7_before_send_mail</code> hook). When a visitor submits a CF7 form a push notification is sent to the admin.</p>
<ul>
  <li>Enable under <em>PNFPB → Push Settings</em>.</li>
  <li>Cron hook: <code>PNFPB_contact_form_notification_cron_hook</code>.</li>
</ul>
HTML;

	pnfpb_wiki_create_page( 'Comments, Registration & Contact Form', $comments_content, 'comments-registration', 0, 50 );

	/* ------------------------------------------------------------------ */
	/* 11. FRONTEND SUBSCRIPTION SETTINGS                                  */
	/* ------------------------------------------------------------------ */

	$frontend_content = <<<'HTML'
<p>PNFPB provides a flexible front-end subscription UI so visitors can choose exactly which notification types they want to receive.</p>

<h2>Subscribe / Unsubscribe Button</h2>
<p>When Firebase credentials are configured and the service worker is active, PNFPB automatically adds a floating <strong>Subscribe</strong> / <strong>Unsubscribe</strong> button to your site's frontend. The button is rendered by the React-based build script (<code>build/pnfpb_push_notification/index.js</code>).</p>
<p>Button behaviour:</p>
<ul>
  <li>First visit: shows a <strong>custom push prompt</strong> (if enabled) asking the user to allow notifications.</li>
  <li>After browser permission is granted: stores the device token in the database.</li>
  <li>Toggle: clicking "Unsubscribe" removes the device token and unregisters the service worker subscription.</li>
</ul>

<h2>Notification Preference Panel</h2>
<p>Logged-in users can select which notification types they want (e.g. only <em>post</em>, only <em>activity</em>, or all). The list shown is controlled by the <code>pnfpb_show_push_notify_types</code> setting. Available types:</p>
<ul>
  <li><code>all</code> – all subscriptions</li>
  <li><code>post</code> – new post</li>
  <li><code>activity</code> – BuddyPress activities</li>
  <li><code>all_comments</code> / <code>my_comments</code></li>
  <li><code>private_message</code></li>
  <li><code>new_member</code></li>
  <li><code>friendship_request</code> / <code>friendship_accepted</code></li>
  <li><code>avatar_change</code> / <code>cover_image</code></li>
  <li><code>group_details</code> / <code>group_invite</code></li>
</ul>

<h2>Restrict to Logged-In Users</h2>
<p>Enable the <em>"Notify logged-in users only"</em> setting (<code>pnfpb_ic_fcm_loggedin_notify</code>) to skip the subscription prompt for guests.</p>

<h2>Button Customisation</h2>
<p>Configure under <em>PNFPB → Customize buttons</em>:</p>
<table class="wiki-table">
  <thead><tr><th>Setting</th><th>Default</th></tr></thead>
  <tbody>
    <tr><td>Subscribe button text</td><td>Subscribe push notification</td></tr>
    <tr><td>Unsubscribe button text</td><td>Unsubscribe push notification</td></tr>
    <tr><td>Subscribe button background color</td><td>#000000</td></tr>
    <tr><td>Subscribe button text color</td><td>#ffffff</td></tr>
    <tr><td>Subscribe confirmation message</td><td>Subscription updated</td></tr>
    <tr><td>Unsubscribe confirmation message</td><td>Your device is unsubscribed from notification</td></tr>
    <tr><td>Close button text</td><td>Close</td></tr>
    <tr><td>Save button text</td><td>Save</td></tr>
    <tr><td>Cancel button text</td><td>Cancel</td></tr>
  </tbody>
</table>

<h2>Custom Push Prompt</h2>
<p>PNFPB replaces the browser's native push permission prompt with a custom branded dialog. Configure under <em>PNFPB → Custom push prompt</em>:</p>
<ul>
  <li>Prompt text</li>
  <li>Yes / No button text</li>
  <li>Button background &amp; text colors</li>
  <li>Dialog background color &amp; text color</li>
  <li>Prompt position (top-left, top-right, bottom-left, bottom-right)</li>
  <li>Show again after <em>N</em> days if dismissed (<code>pnfpb_ic_fcm_custom_prompt_show_again_days</code>, default 7)</li>
  <li>Desktop only / Mobile only / Pixel-based trigger options</li>
  <li>Confirmation message on/off after subscribing</li>
</ul>
HTML;

	pnfpb_wiki_create_page( 'Frontend Subscription Settings', $frontend_content, 'frontend-subscription', 0, 60 );

	/* ------------------------------------------------------------------ */
	/* 12. PWA SETTINGS                                                     */
	/* ------------------------------------------------------------------ */

	$pwa_content = <<<'HTML'
<p>PNFPB generates a <strong>Progressive Web App (PWA)</strong> manifest and service worker so visitors can install your WordPress site as a home-screen app on any device, with full offline support.</p>

<h2>Enable PWA</h2>
<p>In <em>PNFPB → PWA (Progressive Web App) settings</em> tick the <strong>Enable PWA</strong> checkbox.</p>

<h2>Required Manifest Fields</h2>
<table class="wiki-table">
  <thead><tr><th>Field</th><th>Description</th></tr></thead>
  <tbody>
    <tr><td>App Name</td><td>Full name shown in the install prompt and splash screen.</td></tr>
    <tr><td>Short Name</td><td>Short name for the home-screen icon label (max ~12 chars).</td></tr>
    <tr><td>Start URL</td><td>URL opened when the PWA is launched (usually <code>/</code>).</td></tr>
    <tr><td>Display mode</td><td><code>standalone</code> (default), <code>fullscreen</code>, or <code>browser</code>.</td></tr>
    <tr><td>Background Color</td><td>Splash screen background color (hex, e.g. <code>#ffffff</code>).</td></tr>
    <tr><td>Theme Color</td><td>Browser UI theme color (hex).</td></tr>
    <tr><td>App Icon</td><td>Required in multiple sizes: 192×192 and 512×512 (PNG).</td></tr>
    <tr><td>Screenshots</td><td>Optional but recommended for desktop PWA install prompt.</td></tr>
  </tbody>
</table>

<h2>Offline Cache URLs</h2>
<p>Enter a list of page URLs to cache for offline viewing. When a cached page is requested without internet access it serves from the cache. If it is not cached the PWA shows a built-in offline 404 page.</p>

<h2>Generated Files</h2>
<p>PNFPB generates two files dynamically:</p>
<ul>
  <li><strong><code>pnfpb_icpush_pwa_sw.js</code></strong> – the service worker (push notification + PWA offline logic).</li>
  <li><strong><code>pnfpbmanifest.json</code></strong> – the PWA web app manifest.</li>
</ul>
<p>These are served from the WordPress root URL (e.g. <code>https://yoursite.com/pnfpb_icpush_pwa_sw.js</code>). On Apache servers they are generated via <code>?</code> query string rewrites. On NGINX you must create <strong>static copies</strong> – see <a href="/nginx-setup/">NGINX Setup</a>.</p>

<h2>PWA Manifest Link Injection</h2>
<p>The plugin adds a <code>&lt;link rel="manifest"&gt;</code> tag to every page's <code>&lt;head&gt;</code> (and the login page) via the <code>wp_head</code> and <code>login_head</code> hooks.</p>

<h2>iOS Compatibility</h2>
<div class="wiki-callout info">
  <strong>iOS 17.0+</strong> is required for full PWA functionality on Apple devices. Older iOS versions do not support the standard Web App Manifest install flow. On iOS the correct install method is: <em>Safari → Share → Add to Home Screen</em>.
</div>

<h2>Custom PWA Install Prompt</h2>
<p>PNFPB provides a customisable install prompt that overlays the native browser install banner. The prompt footer action runs on every page load via <code>wp_footer</code>.</p>
<p>Configure under <em>PNFPB → PWA settings</em>:</p>
<ul>
  <li>Enable prompt (All / Desktop only / Mobile only / Pixel-threshold trigger)</li>
  <li>Header text and description</li>
  <li>Install button text, color, and text color</li>
  <li>Custom install type (banner / dialog / etc.)</li>
  <li>Show again after <em>N</em> days (<code>pnfpb_ic_fcm_pwa_show_again_days</code>, default 7)</li>
  <li>iOS-specific prompt text (explaining Add to Home Screen)</li>
  <li>iOS prompt re-appear interval (<code>pnfpb_ic_ios_pwa_prompt_reappear</code>)</li>
  <li>iOS prompt disable option (<code>pnfpb_ic_ios_pwa_prompt_disable</code>)</li>
</ul>

<h2>Integrate with Other PWA Plugins</h2>
<p>In the <em>Integrate with SuperPWA &amp; Other PWA plugins</em> tab you can link PNFPB's push notification service worker code into existing PWA service workers managed by other plugins. Use the filter hook:</p>
<pre><code>add_filter( 'pnfpb_service_worker_extension', function( $sw_code ) {
    // $sw_code already contains PNFPB's push handler JS
    return $sw_code;
} );</code></pre>

<h2>Disable Service Worker</h2>
<p>If you only want to use PNFPB for mobile-app REST API push (without browser push/PWA) enable the <em>"Disable service worker"</em> option (<code>pnfpb_ic_disable_serviceworker_pwa_pushnotification</code>). This switches off both the PWA service worker and browser push. All frontend push scripts are then omitted.</p>
HTML;

	pnfpb_wiki_create_page( 'Progressive Web App (PWA) Settings', $pwa_content, 'pwa-settings', 0, 70 );

	/* ------------------------------------------------------------------ */
	/* 13. ON-DEMAND NOTIFICATIONS                                          */
	/* ------------------------------------------------------------------ */

	$ondemand_content = <<<'HTML'
<p>The <strong>On-Demand Push</strong> feature lets you send a push notification to all subscribers at any time, independently of any post or BuddyPress event. Reach all subscribers with custom title, message, image and link.</p>

<h2>Send an Immediate Push</h2>
<ol>
  <li>Go to <em>PNFPB → On demand push notification</em>.</li>
  <li>Fill in:
    <ul>
      <li><strong>Title</strong> – notification title shown in the push banner.</li>
      <li><strong>Message / Content</strong> – body text of the notification.</li>
      <li><strong>Image URL</strong> – optional large image displayed in the notification (Android Chrome and Windows).</li>
      <li><strong>Click URL</strong> – the URL opened when the user taps/clicks the notification.</li>
    </ul>
  </li>
  <li>Click <strong>Send Now</strong>.</li>
</ol>

<h2>Schedule a One-Time Push</h2>
<ol>
  <li>Fill in the notification fields as above.</li>
  <li>Enable the <strong>Schedule</strong> toggle and select a <strong>date and time</strong>.</li>
  <li>Click <strong>Schedule</strong>. The push is stored in the <code>pnfpb_ic_schedule_push_notifications</code> table and an Action Scheduler job is created.</li>
</ol>

<h2>Recurring Scheduled Push</h2>
<p>For recurring on-demand notifications you can configure:</p>
<ul>
  <li><strong>Daily</strong> – runs every day at HH:MM.</li>
  <li><strong>Weekly</strong> – runs on a selected day of the week.</li>
  <li><strong>Monthly</strong> – runs on a selected day of the month.</li>
  <li>Specify a recurring day name, day number, or month number.</li>
</ul>

<h2>One-Time Push History</h2>
<p>Previously sent on-demand notifications are listed in <em>PNFPB → One-time push notifications</em>. You can view the notification ID, title, content, delivery counts, and status.</p>

<h2>Cron Hook</h2>
<p>Background delivery uses the action: <code>PNFPB_ondemand_schedule_push_notification_hook</code>.</p>
HTML;

	pnfpb_wiki_create_page( 'On-Demand Push Notifications', $ondemand_content, 'on-demand-notifications', 0, 80 );

	/* ------------------------------------------------------------------ */
	/* 14. NGINX SETUP                                                      */
	/* ------------------------------------------------------------------ */

	$nginx_content = <<<'HTML'
<p>On Apache-based servers PNFPB serves the service worker JS file and PWA manifest dynamically via WordPress rewrite rules. On <strong>NGINX</strong> these rewrites do not work by default, and the files may return 404.</p>

<h2>The Problem on NGINX</h2>
<p>The service worker URL must be at the <strong>root path</strong> of your domain (e.g. <code>https://yoursite.com/pnfpb_icpush_pwa_sw.js</code>) for the browser to grant it the required origin scope for push notifications. NGINX typically does not forward such requests to PHP/WordPress unless you add explicit rules.</p>

<h2>Enable NGINX Static File Creation</h2>
<ol>
  <li>Go to <em>PNFPB → Settings for NGINX server</em>.</li>
  <li>Enable the <strong>Create static service worker for NGINX</strong> option.</li>
  <li>Save settings.</li>
</ol>
<p>PNFPB will write two <strong>physical files</strong> to your web root:</p>
<ul>
  <li><code>{ABSPATH}/pnfpb_icpush_pwa_sw.js</code> – the complete push notification + PWA service worker.</li>
  <li><code>{ABSPATH}/pnfpbmanifest.json</code> – the PWA manifest.</li>
</ul>

<div class="wiki-callout warning">
  <strong>File write permission:</strong> WordPress (the web server user, typically <code>www-data</code>) needs write access to the web root directory for this option to work. On shared hosting this is usually the case; on hardened VPS setups you may need to <code>chmod</code> the directory temporarily.
</div>

<h2>When These Files Need Updating</h2>
<p>Any time you change PWA settings (icon, name, cache URLs) or Firebase credentials the static files need to be regenerated. Saving the settings with the NGINX option enabled automatically regenerates the files.</p>

<h2>Disabling the Service Worker</h2>
<p>If you want to turn off all browser push and PWA entirely (e.g. you only use the REST API for mobile apps), enable <em>"Disable push notification service worker file and PWA"</em>. This deletes the static files and prevents frontend push scripts from being enqueued.</p>
HTML;

	pnfpb_wiki_create_page( 'NGINX Server Setup', $nginx_content, 'nginx-setup', 0, 90 );

	/* ------------------------------------------------------------------ */
	/* 15. SHORTCODES                                                       */
	/* ------------------------------------------------------------------ */

	$shortcodes_content = <<<'HTML'
<h2>[subscribe_PNFPB_push_notification]</h2>
<p>Renders an inline subscribe/unsubscribe button wherever you place it. Useful in profile pages, sidebars, and widgets.</p>

<h3>Basic Usage</h3>
<pre><code>[subscribe_PNFPB_push_notification]</code></pre>

<h3>What It Does</h3>
<ul>
  <li>Shows a <strong>Subscribe push notifications</strong> button when the user is not yet subscribed.</li>
  <li>Shows an <strong>Unsubscribe push notifications</strong> button when the user is already subscribed.</li>
  <li>For logged-in users it also shows a <strong>notification-type preference panel</strong> for selecting which event types to subscribe to.</li>
  <li>Button text, colors, and dialog text are all configable from <em>PNFPB → Customize buttons</em>.</li>
</ul>

<h3>Button Text Settings</h3>
<table class="wiki-table">
  <thead><tr><th>Option key</th><th>Description</th></tr></thead>
  <tbody>
    <tr><td><code>pnfpb_ic_fcm_subscribe_button_shortcode_text</code></td><td>Subscribe button label</td></tr>
    <tr><td><code>pnfpb_ic_fcm_unsubscribe_button_shortcode_text</code></td><td>Unsubscribe button label</td></tr>
    <tr><td><code>pnfpb_ic_fcm_subscribe_dialog_text_confirm</code></td><td>Confirmation text after subscribing</td></tr>
    <tr><td><code>pnfpb_ic_fcm_unsubscribe_dialog_text_confirm</code></td><td>Confirmation text after unsubscribing</td></tr>
    <tr><td><code>pnfpb_ic_fcm_subscribe_save_button_text_shortcode</code></td><td>Save button label in preference panel</td></tr>
    <tr><td><code>pnfpb_ic_fcm_unsubscribe_cancel_button_text_shortcode</code></td><td>Cancel button label</td></tr>
    <tr><td><code>pnfpb_ic_fcm_shortcode_close_button_text</code></td><td>Close button label</td></tr>
  </tbody>
</table>

<hr />

<h2>[PNFPB_PWA_PROMPT]</h2>
<p>Renders the <strong>PWA install prompt</strong> UI element wherever placed. Use this when you have disabled the automatic footer prompt but want a specific page (e.g. an "Install App" landing page) to trigger the install flow.</p>

<pre><code>[PNFPB_PWA_PROMPT]</code></pre>

<h3>Notes</h3>
<ul>
  <li>The shortcode outputs the same install dialog that would otherwise appear in the footer.</li>
  <li>The PWA must be enabled in settings for this to have any effect.</li>
  <li>On iOS it shows the "Add to Home Screen via Safari" guidance instead of the Android/Chrome install button.</li>
</ul>
HTML;

	pnfpb_wiki_create_page( 'Shortcodes', $shortcodes_content, 'shortcodes', 0, 100 );

	/* ------------------------------------------------------------------ */
	/* 16. DEVELOPER REFERENCE                                             */
	/* ------------------------------------------------------------------ */

	$dev_content = <<<'HTML'
<h2>Action Hooks</h2>

<h3>Manually Trigger Notifications</h3>
<table class="wiki-table">
  <thead><tr><th>Hook</th><th>Arguments</th><th>Description</th></tr></thead>
  <tbody>
    <tr>
      <td><code>PNFPB_trigger_post_notification_action</code></td>
      <td><code>$post_id, $title, $content, $url, $post_type</code></td>
      <td>Trigger a post notification from your own code.</td>
    </tr>
    <tr>
      <td><code>PNFPB_trigger_activity_push_notification_action</code></td>
      <td><code>$content, $user_id, $activity_id</code></td>
      <td>Trigger a BuddyPress activity notification.</td>
    </tr>
  </tbody>
</table>

<h3>Background Cron Hooks</h3>
<table class="wiki-table">
  <thead><tr><th>Hook</th><th>Provider</th></tr></thead>
  <tbody>
    <tr><td><code>PNFPB_httpv1_schedule_push_notification_hook</code></td><td>Firebase HTTP v1</td></tr>
    <tr><td><code>PNFPB_webpush_schedule_push_notification_hook</code></td><td>WebPush</td></tr>
    <tr><td><code>PNFPB_onesignal_schedule_push_notification_hook</code></td><td>OneSignal</td></tr>
    <tr><td><code>PNFPB_progressier_schedule_push_notification_hook</code></td><td>Progressier</td></tr>
    <tr><td><code>PNFPB_webtoapp_schedule_push_notification_hook</code></td><td>Web-to-App</td></tr>
    <tr><td><code>PNFPB_ondemand_schedule_push_notification_hook</code></td><td>On-demand / one-time push</td></tr>
    <tr><td><code>PNFPB_cron_generate_Firebase_oauth_token_hook</code></td><td>Firebase OAuth token refresh (hourly)</td></tr>
    <tr><td><code>PNFPB_cron_post_hook</code></td><td>Scheduled post notifications</td></tr>
    <tr><td><code>PNFPB_cron_buddypressactivities_hook</code></td><td>Scheduled BP activity notifications</td></tr>
    <tr><td><code>PNFPB_cron_buddypressgroupactivities_hook</code></td><td>Scheduled BP group activity notifications</td></tr>
    <tr><td><code>PNFPB_cron_buddypresscomments_hook</code></td><td>Scheduled BP comments notifications</td></tr>
    <tr><td><code>PNFPB_cron_comments_post_hook</code></td><td>Scheduled post comments notifications</td></tr>
    <tr><td><code>PNFPB_post_comments_notification_cron_hook</code></td><td>Post comments (scheduled)</td></tr>
    <tr><td><code>PNFPB_activities_comments_notification_cron_hook</code></td><td>Activity comments (scheduled)</td></tr>
    <tr><td><code>PNFPB_group_activity_notification_cron_hook</code></td><td>Group activity (scheduled)</td></tr>
    <tr><td><code>PNFPB_private_message_notification_cron_hook</code></td><td>Private messages (scheduled)</td></tr>
    <tr><td><code>PNFPB_new_member_notification_cron_hook</code></td><td>New member (scheduled)</td></tr>
    <tr><td><code>PNFPB_friendship_request_notification_cron_hook</code></td><td>Friendship request (scheduled)</td></tr>
    <tr><td><code>PNFPB_friendship_accept_notification_cron_hook</code></td><td>Friendship accepted (scheduled)</td></tr>
    <tr><td><code>PNFPB_avatar_change_notification_cron_hook</code></td><td>Avatar change (scheduled)</td></tr>
    <tr><td><code>PNFPB_cover_image_change_notification_cron_hook</code></td><td>Cover image change (scheduled)</td></tr>
    <tr><td><code>PNFPB_group_details_update_notification_cron_hook</code></td><td>Group details update (scheduled)</td></tr>
    <tr><td><code>PNFPB_group_invite_notification_cron_hook</code></td><td>Group invitation (scheduled)</td></tr>
    <tr><td><code>PNFPB_mark_as_favourite_notification_cron_hook</code></td><td>Mark as favourite (scheduled)</td></tr>
    <tr><td><code>PNFPB_bp_follower_notification_cron_hook</code></td><td>BuddyPress follow (scheduled)</td></tr>
    <tr><td><code>PNFPB_contact_form_notification_cron_hook</code></td><td>Contact Form 7 (scheduled)</td></tr>
    <tr><td><code>PNFPB_new_user_registration_notification_cron_hook</code></td><td>New user registration (scheduled)</td></tr>
  </tbody>
</table>

<h2>Filters</h2>

<h3>pnfpb_service_worker_extension</h3>
<p>Allows other plugins to inject custom JavaScript into the PNFPB-generated service worker file. This is the standard integration point for combining PNFPB with other service worker-based plugins (e.g. cache plugins).</p>
<pre><code>add_filter( 'pnfpb_service_worker_extension', function( string $sw_code ): string {
    $sw_code .= "\n// My custom SW code\n";
    return $sw_code;
} );</code></pre>

<h2>REST API Endpoints</h2>
<p>The plugin registers WordPress REST API routes via <code>rest_api_init</code> for subscribing device tokens from mobile applications.</p>
<table class="wiki-table">
  <thead><tr><th>Method</th><th>Route</th><th>Description</th></tr></thead>
  <tbody>
    <tr><td>POST</td><td><code>/wp-json/pnfpb/v1/subscribe</code></td><td>Register a device token from a native mobile app.</td></tr>
    <tr><td>POST</td><td><code>/wp-json/pnfpb/v1/unsubscribe</code></td><td>Remove a device token.</td></tr>
  </tbody>
</table>
<p>See the plugin source file <code>public/ajax_routines/</code> for exact parameter names and auth requirements.</p>

<h2>Database Tables</h2>
<table class="wiki-table">
  <thead><tr><th>Table</th><th>Purpose</th></tr></thead>
  <tbody>
    <tr><td><code>{prefix}pnfpb_ic_subscribed_deviceids_web</code></td><td>All subscriber tokens (browser + device). Columns: <code>id, userid, device_id, subscription_option, ip_address, web_auth, web_256, subscription_auth_token, firebase_version</code>.</td></tr>
    <tr><td><code>{prefix}pnfpb_ic_schedule_push_notifications</code></td><td>On-demand / scheduled one-time notifications queue.</td></tr>
    <tr><td><code>{prefix}pnfpb_ic_delivery_statistics_notifications</code></td><td>Per-device delivery &amp; open confirmation tracking.</td></tr>
    <tr><td><code>{prefix}pnfpb_ic_total_statistics_notifications</code></td><td>Aggregate totals per notification send.</td></tr>
  </tbody>
</table>

<div class="wiki-callout warning">
  Do not delete rows from <code>{prefix}pnfpb_ic_subscribed_deviceids_web</code> unless you are certain the token is invalid. Deleting a valid token means that subscriber will never receive another notification until they re-subscribe.
</div>
HTML;

	pnfpb_wiki_create_page( 'Developer Reference – Hooks, Filters & REST API', $dev_content, 'developer-reference', 0, 110 );

	/* ------------------------------------------------------------------ */
	/* 17. MULTISITE SUPPORT                                                */
	/* ------------------------------------------------------------------ */

	$multisite_content = <<<'HTML'
<h2>Network Activation</h2>
<p>On a WordPress Multisite installation you can activate PNFPB network-wide from <em>Network Admin → Plugins</em>. On activation the plugin iterates through every site (blog) and creates its four tables for each one.</p>
<pre><code>// WordPress calls register_activation_hook with $network_wide = true
// PNFPB internally calls:
foreach ( $blog_ids as $blog_id ) {
    switch_to_blog( $blog_id );
    PNFPB_create_tables_for_pushnotification();
    restore_current_blog();
}</code></pre>

<h2>New Site Creation</h2>
<p>The <code>wpmu_new_blog</code> action triggers <code>PNFPB_on_create_blog()</code>, which automatically creates the plugin's tables for the new site if PNFPB is network-active.</p>

<h2>Site Deletion</h2>
<p>When a site is deleted WordPress calls the <code>wpmu_drop_tables</code> filter. PNFPB hooks this to add its custom tables to the list of tables to be dropped.</p>

<h2>Per-Site Configuration</h2>
<p>Each site in the network has its own push notification settings (Firebase credentials, provider selection, notification type toggles, etc.). There is no network-level settings screen; administrators of individual sites configure PNFPB independently.</p>

<h2>Network Admin Bar</h2>
<p>PNFPB adds an item to the WordPress admin bar (<code>admin_bar_menu</code>) for quick access to settings. On multisite this appears on each site's admin toolbar.</p>
HTML;

	pnfpb_wiki_create_page( 'Multisite Support', $multisite_content, 'multisite-support', 0, 120 );

	/* ------------------------------------------------------------------ */
	/* 18. MOBILE APP INTEGRATION                                           */
	/* ------------------------------------------------------------------ */

	$mobile_content = <<<'HTML'
<h2>Web-to-App (webtoapp.design)</h2>
<p><a href="https://webtoapp.design/" rel="noopener" target="_blank">webtoapp.design</a> converts a WordPress site into a native Android and iOS app using a WebView. PNFPB has a dedicated integration so users of the generated app receive push notifications.</p>
<ol>
  <li>Create your app on webtoapp.design and copy your credentials.</li>
  <li>In <em>PNFPB → Push Notification Configuration</em> enable <strong>webtoapp.design push</strong>.</li>
  <li>Enter the required webtoapp.design credentials.</li>
  <li>Push notifications now work alongside Firebase/OneSignal for desktop, and via webtoapp.design for mobile-app users.</li>
</ol>
<div class="wiki-callout info">
  Enable both Firebase and webtoapp.design to reach all audiences: desktop/browser (Firebase) and app users (webtoapp.design).
</div>

<h2>REST API for Mobile Apps</h2>
<p>For custom native apps (not webtoapp.design) you can register subscriber tokens via the PNFPB REST API. The plugin uses the <code>rest_api_init</code> hook to register its endpoints.</p>

<h3>Register Token</h3>
<pre><code>POST /wp-json/pnfpb/v1/subscribe
Content-Type: application/json

{
  "device_token": "FCM_or_APNs_token",
  "user_id": 42,
  "subscription_option": "all",
  "firebase_version": "L"
}</code></pre>

<h3>Disable Service Worker (App-only mode)</h3>
<p>If your site is only accessed through a native WebView and you do not need browser push, enable the <em>"Disable service worker"</em> option. This prevents the browser push service worker from loading in the WebView while keeping REST API token registration active.</p>

<p>In settings this is controlled by: <code>pnfpb_ic_disable_serviceworker_pwa_pushnotification = 1</code></p>

<h2>Web Push + Mobile App Push Simultaneously</h2>
<p>PNFPB supports sending to both web subscribers (Firebase HTTP v1 / WebPush) and mobile app subscribers (webtoapp.design) with every event. The plugin's notification classes for each provider all run in parallel via Action Scheduler cron jobs.</p>
HTML;

	pnfpb_wiki_create_page( 'Mobile App Integration', $mobile_content, 'mobile-app-integration', 0, 130 );

	/* ------------------------------------------------------------------ */
	/* 19. DELIVERY STATISTICS                                              */
	/* ------------------------------------------------------------------ */

	$stats_content = <<<'HTML'
<p>PNFPB tracks push delivery and open rates automatically using a built-in delivery confirmation mechanism.</p>

<h2>How It Works</h2>
<ol>
  <li>When a notification is sent, a record is written to <code>pnfpb_ic_delivery_statistics_notifications</code> for each subscriber.</li>
  <li>When the browser receives the notification and confirms delivery, <code>delivery_confirmation</code> is set to <code>1</code>.</li>
  <li>When the user clicks/opens the notification, <code>open_confirmation</code> is set to <code>1</code>.</li>
  <li>Aggregate totals are stored in <code>pnfpb_ic_total_statistics_notifications</code>.</li>
</ol>

<h2>Viewing Statistics</h2>
<p>In <em>PNFPB → Push notifications delivery list</em> you can see per-notification totals: how many were sent, how many were delivered, and how many were opened.</p>
<p>The <em>Browser delivery list</em> (<em>PNFPB → Push notifications delivery — browser list</em>) shows per-browser/device delivery data.</p>

<h2>Delivery Statistics Table Columns</h2>
<table class="wiki-table">
  <thead><tr><th>Column</th><th>Description</th></tr></thead>
  <tbody>
    <tr><td><code>notificationid</code></td><td>Links back to the notification send record.</td></tr>
    <tr><td><code>userid</code></td><td>WordPress user ID (0 for anonymous).</td></tr>
    <tr><td><code>browser_token</code></td><td>The subscriber's device/browser token.</td></tr>
    <tr><td><code>browser_type</code></td><td>Browser or device type string.</td></tr>
    <tr><td><code>delivery_confirmation</code></td><td>1 = confirmed delivered, 0 = not yet.</td></tr>
    <tr><td><code>open_confirmation</code></td><td>1 = user opened notification, 0 = not opened.</td></tr>
  </tbody>
</table>
HTML;

	pnfpb_wiki_create_page( 'Delivery Statistics', $stats_content, 'delivery-statistics', 0, 140 );

	/* ------------------------------------------------------------------ */
	/* 20. TROUBLESHOOTING                                                  */
	/* ------------------------------------------------------------------ */

	$trouble_content = <<<'HTML'
<h2>Push Notifications Not Received</h2>
<ol>
  <li><strong>Browser permission</strong> – Check that the browser has allowed notifications for your domain (<code>chrome://settings/content/notifications</code>).</li>
  <li><strong>Firebase credentials</strong> – Verify all fields in <em>Firebase configuration</em> are correct (Project ID, Public Key, etc.).</li>
  <li><strong>Service worker</strong> – Open DevTools → Application → Service Workers and ensure <code>pnfpb_icpush_pwa_sw.js</code> is registered and active.</li>
  <li><strong>HTTPS</strong> – Push only works over HTTPS. Confirm your site has a valid SSL certificate.</li>
  <li><strong>Token in database</strong> – Check <em>PNFPB → Device tokens</em> to see whether your browser/device has a stored token.</li>
</ol>

<h2>Service Worker Not Loading on NGINX</h2>
<p>Enable the static file creation option under <em>PNFPB → Settings for NGINX server</em>. This writes <code>pnfpb_icpush_pwa_sw.js</code> and <code>pnfpbmanifest.json</code> directly to your web root. See the <a href="/nginx-setup/">NGINX Setup guide</a>.</p>

<h2>Firebase OAuth Token Issues (HTTP v1)</h2>
<ul>
  <li>Check options <code>pnfpb_firebase_oauth_token</code> and <code>pnfpb_firebase_oauth_timestamp</code> in the database.</li>
  <li>If the timestamp is more than 1 hour old the plugin regenerates the token automatically on the next cron run.</li>
  <li>Verify the uploaded service account JSON is valid and has the <em>Firebase Messaging Admin</em> role.</li>
  <li>Ensure WP Cron is running: visit <code>wp-admin/site-health.php</code> → <em>Info → Scheduled events</em> to see if <code>PNFPB_cron_generate_Firebase_oauth_token_hook</code> is present.</li>
</ul>

<h2>Action Scheduler Not Found</h2>
<p>PNFPB bundles the Action Scheduler library in <code>libraries/action-scheduler/</code>. It is loaded automatically if neither the Action Scheduler plugin nor WooCommerce (which bundles its own copy) are active. If you see errors about missing Action Scheduler functions, ensure the plugin is fully extracted and the <code>libraries/action-scheduler/action-scheduler.php</code> file exists.</p>

<h2>BuddyPress Notifications Not Firing</h2>
<ol>
  <li>Confirm BuddyPress is active (<code>bp_is_active()</code> must return true).</li>
  <li>Confirm the specific notification type is enabled in <em>PNFPB → Push settings → BuddyPress</em>.</li>
  <li>Check that the relevant BuddyPress component is active (e.g. Activity, Messages, Friends, Groups).</li>
  <li>If using scheduling, check that cron jobs are running.</li>
</ol>

<h2>Large Subscriber Base (1000+ Subscribers) – Timeouts</h2>
<ul>
  <li>Enable <strong>Background scheduling</strong> for every notification type you use.</li>
  <li>This offloads delivery to Action Scheduler which runs as a background HTTP request.</li>
  <li>Optionally set a <em>custom seconds interval</em> for fine-grained control.</li>
</ul>

<h2>PWA Not Installable</h2>
<ul>
  <li>All required manifest fields must be filled in (name, short_name, start_url, display, icons).</li>
  <li>Icons must be at least 192×192 and 512×512 PNG.</li>
  <li>The manifest file must be served with <code>Content-Type: application/manifest+json</code>.</li>
  <li>HTTPS is required.</li>
  <li>Use Chrome DevTools → Application → Manifest to debug manifest issues.</li>
</ul>
HTML;

	pnfpb_wiki_create_page( 'Troubleshooting', $trouble_content, 'troubleshooting', 0, 150 );

	/* ------------------------------------------------------------------ */
	/* 21. FAQ                                                              */
	/* ------------------------------------------------------------------ */

	$faq_content = <<<'HTML'
<dl class="wiki-faq">

  <dt>Do I need BuddyPress to use this plugin?</dt>
  <dd>No. Post notifications, on-demand push, PWA, frontend subscription, and mobile app integration all work without BuddyPress. BuddyPress notifications are an optional addition.</dd>

  <dt>What is the difference between Firebase HTTP v1 and WebPush?</dt>
  <dd>Firebase HTTP v1 uses Google's FCM infrastructure and requires a service account. It supports both web and mobile (Android/iOS) push. WebPush is a self-hosted open standard; you manage delivery yourself via VAPID keys and need no Google account, but it is limited to web browsers only.</dd>

  <dt>Does the PWA work on iOS?</dt>
  <dd>PWA install requires iOS 17.0 or later. On iOS the install path is: <em>Safari → Share → Add to Home Screen</em>. The plugin shows iOS-specific guidance in the install prompt. Push notifications via the web are supported from iOS 16.4+ in Safari on iOS 16.4, and from iOS 17 more broadly.</dd>

  <dt>How many subscribers can the plugin handle?</dt>
  <dd>There is no hard subscriber limit. For sites with more than 1,000 subscribers enable <strong>Background scheduling</strong> for all notification types to avoid PHP execution-time limits. For very high volumes (100,000+) consider a hosted push service like OneSignal or Progressier.</dd>

  <dt>What happens when I deactivate the plugin?</dt>
  <dd>Deactivation unschedules all WP Cron and Action Scheduler jobs. The database tables and stored device tokens are <em>not</em> deleted on deactivation (only on full uninstall via uninstall.php). Reactivating the plugin immediately restores all functionality.</dd>

  <dt>Can I use multiple push providers simultaneously?</dt>
  <dd>Yes. You can use Firebase HTTP v1 for browser and Android/iOS subscribers while also enabling webtoapp.design for users of your generated mobile app. OneSignal and Progressier replace Firebase, they do not run alongside it.</dd>

  <dt>Why is my Measurement ID field empty?</dt>
  <dd>The Measurement ID (<code>measurementId</code>) is only present in Firebase projects where Google Analytics is enabled. It is optional and the plugin works without it.</dd>

  <dt>Can I customise the push notification icon?</dt>
  <dd>Yes. The notification icon is set via the plugin settings. The default is your site's favicon. You can override it per post type in the notification configuration.</dd>

  <dt>Where are the device tokens stored?</dt>
  <dd>In the <code>{prefix}pnfpb_ic_subscribed_deviceids_web</code> database table. Never bulk-delete rows unless you are certain the tokens are invalid; deleting valid tokens unsubscribes those users permanently.</dd>

  <dt>Is the plugin compatible with WooCommerce?</dt>
  <dd>Yes. WooCommerce orders and products are custom post types. You can enable push notifications for the <code>product</code> post type in PNFPB settings, and notifications fire when new products are published.</dd>

</dl>
HTML;

	pnfpb_wiki_create_page( 'FAQ – Frequently Asked Questions', $faq_content, 'faq', 0, 160 );

	/* ------------------------------------------------------------------ */
	/* Mark complete and set up navigation menu                            */
	/* ------------------------------------------------------------------ */

	update_option( 'pnfpb_wiki_demo_content_v1', true );

	// Create nav menu
	$menu_name = 'Documentation Sidebar';
	$menu_exists = wp_get_nav_menu_object( $menu_name );
	if ( ! $menu_exists ) {
		$menu_id = wp_create_nav_menu( $menu_name );

		$sections = [
			[ 'Getting Started',          '/getting-started/' ],
			[ 'Firebase HTTP v1',          '/firebase-configuration/' ],
			[ 'OneSignal',                 '/onesignal-configuration/' ],
			[ 'WebPush',                   '/webpush-configuration/' ],
			[ 'Progressier',               '/progressier-configuration/' ],
			[ 'Post Notifications',        '/post-notifications/' ],
			[ 'BuddyPress Notifications',  '/buddypress-notifications/' ],
			[ 'Comments & Registration',   '/comments-registration/' ],
			[ 'Frontend Subscription',     '/frontend-subscription/' ],
			[ 'PWA Settings',              '/pwa-settings/' ],
			[ 'On-Demand Push',            '/on-demand-notifications/' ],
			[ 'NGINX Setup',               '/nginx-setup/' ],
			[ 'Shortcodes',                '/shortcodes/' ],
			[ 'Developer Reference',       '/developer-reference/' ],
			[ 'Multisite Support',         '/multisite-support/' ],
			[ 'Mobile App Integration',    '/mobile-app-integration/' ],
			[ 'Delivery Statistics',       '/delivery-statistics/' ],
			[ 'Troubleshooting',           '/troubleshooting/' ],
			[ 'FAQ',                       '/faq/' ],
		];

		foreach ( $sections as $item ) {
			wp_update_nav_menu_item( $menu_id, 0, [
				'menu-item-title'  => $item[0],
				'menu-item-url'    => home_url( $item[1] ),
				'menu-item-status' => 'publish',
			] );
		}

		$locations = get_theme_mod( 'nav_menu_locations' );
		$locations['docs-left'] = $menu_id;
		set_theme_mod( 'nav_menu_locations', $locations );
	}
}
add_action( 'after_switch_theme', 'pnfpb_wiki_create_demo_content', 20 );
