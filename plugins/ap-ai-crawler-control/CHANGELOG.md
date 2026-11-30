# AI Crawler Control

## [Unreleased]

- Blocks or allows known AI training crawlers via dynamic `robots.txt` rules.
- Persists settings in a dedicated database table with option fallbacks.
- Validates custom crawler tokens against a strict alphanumeric pattern to prevent injection.
- Hooks into the `ap_robots_txt` filter to inject `Disallow:` directives.
- Uninstall routine drops the settings table and removes related options.
- Tables work on MySQL/MariaDB.
- Tables are created on activation.
- The settings page checks a nonce and the manage_options capability.
- Uninstall removes options by option_name.

### Known issues

- After a failed save, the blocked-crawler checkboxes show the stored state instead of what was ticked (typed extra tokens are kept).
- Added robots.txt groups come after the Sitemap line and have no blank line between them (valid per RFC 9309, cosmetic).
