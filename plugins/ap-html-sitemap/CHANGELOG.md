# HTML Sitemap

## [Unreleased]

- Generates an HTML sitemap listing pages and recent posts, grouped by content type.
- Tables work on MySQL/MariaDB and are created on activation.
- The settings page checks a nonce and the manage_options capability before saving.
- Self-closing shortcodes render correctly.
- Uninstall removes options by option_name.
- `[html_sitemap]` lists published pages and posts using core's column names; drafts, private and password-protected posts are never listed.
- The `post_limit` setting caps each type; the Pages and Posts toggles hide their group; ticked boxes stay as typed after a failed save.

### Known issues

- A shortcode typed in the middle of a paragraph (`<p>text [html_sitemap] more</p>`) puts the sitemap block inside the paragraph; put the shortcode on its own line.
