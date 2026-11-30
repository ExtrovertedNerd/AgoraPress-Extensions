# HTML Sitemap

Generates an HTML sitemap listing pages and recent posts, grouped by content type. Official AgoraPress extension. Not bundled in core.

## Settings

Configure the sitemap under Settings > HTML Sitemap:

- Exclude IDs: Comma-separated list of post/page IDs to omit from the sitemap.
- Post Limit: Maximum number of recent posts to include.
- Show Pages: Toggle to include or exclude pages from the sitemap.
- Show Posts: Toggle to include or exclude posts from the sitemap.

## Shortcodes

- `[html_sitemap]` renders the sitemap on any page or post.
  Example: `[html_sitemap]`

## Compatibility

Works on SQLite and MySQL/MariaDB databases.

## Uninstall

Uninstalling the plugin via Plugins > Delete automatically removes its database tables and all stored options.
