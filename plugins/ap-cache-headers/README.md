# Cache Headers

Sets `Cache-Control` and `Expires` headers for pages based on visitor type and path rules. This plugin does not cache pages; it only controls browser caching headers. Works on SQLite and MySQL/MariaDB databases. Official AgoraPress extension.

## Settings

Configure headers in Settings > Cache Headers:

- **Max Age (seconds):** Default TTL for cached responses.
- **Stale While Revalidate (seconds):** How long browsers can serve stale content while fetching fresh data.
- **No-Cache Paths:** Comma-separated list of URL paths that should always return `no-cache, no-store`.
- **Logged-In Max Age:** Separate TTL for authenticated visitors.

## Shortcodes

- `[cache_headers_summary]` Displays a live summary of the current header rules and applied settings.
  Example: `[cache_headers_summary]`

## Uninstall

Deleting the plugin via Plugins > Delete automatically removes its database tables and all stored options.
