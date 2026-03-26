# PNFPB Wiki Theme

Official documentation & knowledge-base WordPress theme for **[wiki.pnfpb.com](https://wiki.pnfpb.com)** — the documentation site for the *Push Notification for Post and BuddyPress* (PNFPB) WordPress plugin.

---

## Overview

PNFPB Wiki Theme is a MediaWiki-inspired WordPress theme purpose-built for plugin documentation. It provides a structured two-column wiki layout with a sticky sidebar table of contents, accordion navigation, syntax-highlighted code blocks, callout boxes, and a custom `pnfpb_docs` post type for organizing doc articles.

| Detail | Value |
|---|---|
| **Theme Name** | PNFPB Wiki |
| **Version** | 1.0.0 |
| **Author** | Muralidharan Ramasamy / Indiacitys.com Technologies |
| **Author URI** | https://www.muraliwebworld.com |
| **Theme URI** | https://wiki.pnfpb.com |
| **Requires WordPress** | 6.2+ |
| **Requires PHP** | 8.1+ |
| **Tested up to** | 6.5 |
| **License** | GNU General Public License v2 or later |
| **Text Domain** | `pnfpb-wiki` |

---

## Features

- **MediaWiki-inspired layout** — two-column wiki design (sidebar TOC + main content), familiar to documentation readers
- **`pnfpb_docs` Custom Post Type** — dedicated CPT for documentation articles with category taxonomy
- **Automatic Table of Contents** — JS-generated TOC from `<h2>`/`<h3>` headings in each article, highlighted on scroll
- **Accordion sidebar navigation** — collapsible doc-category navigation in the sidebar
- **Code blocks** — styled `<pre><code>` blocks with copy-to-clipboard button and syntax highlighting support
- **Callout / admonition boxes** — `note`, `tip`, `warning`, `danger` styled callout blocks
- **Documentation search** — live search across `pnfpb_docs` posts
- **Front page** — documentation home with category cards and quick-start sections
- **Responsive layout** — collapses to single-column on mobile with off-canvas sidebar
- **Custom Logo & Navigation** — full WordPress theme support
- **Translation ready** — `pnfpb-wiki` text domain
- **Security hardened** — `ABSPATH` checks, proper escaping throughout
- **Migration utility** — one-time flat-URL migration helper (`pnfpb_wiki_migrate_v2_flat_urls`) to convert legacy `/docs/slug/` URLs to flat `/%postname%/`

---

## Requirements

| Dependency | Minimum Version |
|---|---|
| WordPress | 6.2 |
| PHP | 8.1 |

No plugins are required — BuddyPress is **not** needed for this theme.

---

## Installation

1. Download or clone this repository.
2. Copy the `pnfpb-wiki-theme/` folder into your WordPress installation at `wp-content/themes/pnfpb-wiki-theme`.
3. In the WordPress admin go to **Appearance → Themes** and activate **PNFPB Wiki**.
4. Set the permalink structure to **Post name** (`/%postname%/`) under **Settings → Permalinks**.
5. Optionally run the demo content importer under **Appearance → Wiki Demo Content** to populate sample doc articles.

---

## Directory Structure

```
pnfpb-wiki-theme/
├── style.css                  # Theme declaration + all front-end styles (imported from assets/css/)
├── functions.php              # Entry point — loads all includes
├── index.php                  # Blog / fallback template
├── front-page.php             # Documentation home page
├── page.php                   # Default page template (wiki layout)
├── single.php                 # Single doc article template
├── archive.php                # Doc category archive
├── search.php                 # Search results template
├── 404.php                    # 404 error template
├── header.php                 # Site header (logo, search, nav)
├── footer.php                 # Site footer
├── sidebar.php                # Sidebar (TOC + doc navigation)
│
├── assets/
│   ├── css/
│   │   └── wiki-style.css     # All wiki-specific styles (TOC, code blocks, callouts, layout)
│   └── js/
│       └── (wiki scripts)     # TOC generation, accordion nav, copy-to-clipboard
│
├── inc/
│   ├── setup.php              # Theme support, image sizes, nav menus, widget areas,
│   │                          # + v2 flat-URL migration helper
│   ├── docs-cpt.php           # 'pnfpb_docs' custom post type & taxonomy registration
│   └── demo-content.php       # Demo content importer for sample doc articles
│
└── template-parts/
    ├── content-page.php       # Generic page content
    ├── content-single.php     # Single doc article content (with TOC injection)
    ├── content-search.php     # Search result item
    └── content-none.php       # No results found
```

---

## Custom Post Type: `pnfpb_docs`

Doc articles use the `pnfpb_docs` custom post type with the following properties:

| Property | Value |
|---|---|
| **Slug** | `pnfpb_docs` |
| **Archive URL** | `/docs/` |
| **Single URL** | `/%postname%/` (flat, after migration) |
| **Taxonomy** | `pnfpb_doc_category` |
| **Supports** | `title`, `editor`, `thumbnail`, `excerpt`, `revisions`, `page-attributes` |
| **Has Archive** | Yes |
| **Menu Icon** | `dashicons-book-alt` |

### URL Migration

If upgrading from an older site with `/docs/slug/` URLs, the theme automatically runs `pnfpb_wiki_migrate_v2_flat_urls()` on first activation. This:

1. Fixes any blogname typo (`"ush …"` → `"Push …"`)
2. Renames the legacy `docs` page slug to `documentation-index` (avoids CPT archive conflict)
3. Moves all child doc pages to root (`parent=0`) for flat URLs
4. Rewrites `/docs/slug/` hyperlinks in all post content
5. Updates nav-menu URLs
6. Flushes rewrite rules

The migration runs **once** and marks itself done via a WP option (`pnfpb_wiki_v2_flat_urls`).

---

## Customizer Options

| Setting | Description |
|---|---|
| **Site Logo** | Displayed in the header |
| **Primary navigation** | Top header nav menu |
| **Documentation Sidebar** | Sidebar accordion nav menu (`docs-sidebar` location) |

---

## Development

```bash
# Clone
git clone https://github.com/muraliwebworld/pnfpb-wiki-theme.git

# No build step required — vanilla PHP/CSS/JS only
# Main styles: assets/css/wiki-style.css
```

No npm/webpack build process — all CSS and JS are hand-authored vanilla files.

---

## Changelog

### 1.0.0
- Initial release
- `pnfpb_docs` custom post type and `pnfpb_doc_category` taxonomy
- MediaWiki-inspired two-column wiki layout
- Auto-generated Table of Contents from headings
- Accordion sidebar navigation
- Code block styles with copy-to-clipboard
- Callout / admonition boxes (note, tip, warning, danger)
- Documentation search
- Responsive / mobile layout
- v2 flat-URL migration utility
- Demo content importer
- Translation-ready (`pnfpb-wiki` text domain)

---

## License

Licensed under the [GNU General Public License v2 or later](https://www.gnu.org/licenses/gpl-2.0.html).

---

## Author

**Muralidharan Ramasamy**  
[muraliwebworld.com](https://www.muraliwebworld.com) · [indiacitys.com](https://www.indiacitys.com)  
Plugin: [Push Notification for Post and BuddyPress](https://wordpress.org/plugins/push-notification-for-post-and-buddypress/)  
Wiki: [wiki.pnfpb.com](https://wiki.pnfpb.com)
