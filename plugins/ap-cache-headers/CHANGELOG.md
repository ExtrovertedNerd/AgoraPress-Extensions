# Cache Headers

## [Unreleased]

- Sets Cache-Control and Expires headers based on visitor type and configurable path rules.
- Settings page under Settings > Cache Headers for max-age, stale-while-revalidate, and no-cache paths.
- Input validation ensures numeric TTL values and properly formatted path patterns.
- Hooks into AgoraPress header output to inject rules without page caching.
- Database tables work on MySQL and MariaDB, and are created automatically on plugin activation.
- The settings page checks a nonce and the manage_options capability before saving.
- Uninstall routine removes options by option_name and drops all plugin tables.
- Never sends a public Cache-Control for the admin area, /install/, login and lost-password pages, search, non-GET requests, non-200 responses, responses that set a cookie, or logged-in visitors.
- No-cache path rules match on the path (the query string is ignored); numeric settings accept digits only.

### Known issues

- 404 responses are still sent with the guest `public, max-age` value: core sends its response headers before it knows the page is a 404, so the plugin cannot see it. A post published within the max age can show as a cached 404 for that long. Needs a core change.
