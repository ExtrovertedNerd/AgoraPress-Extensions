# Callout Boxes

## [Unreleased]

- Adds `[callout]` shortcode for info, tip, warning, and danger boxes.
- Configurable labels for each callout type via Settings > Callout Boxes.
- Input validation ensures labels are non-empty and safe.
- Hooks registered for admin menu and shortcode rendering.
- Uninstall routine removes all plugin data and database tables.
- Tables work on MySQL/MariaDB and are created on activation.
- The settings page checks a nonce and the manage_options capability.
- Self-closing shortcodes render.
- Uninstall removes options by option_name.
- Includes a small stylesheet.
- Shortcodes typed in the visual editor (quotes stored as &quot;) now work.
- Callouts are no longer left inside a paragraph.
- Label length counts characters, not bytes.
