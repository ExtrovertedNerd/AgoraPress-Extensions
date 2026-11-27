# Buttons

## [Unreleased]

- Added `[button]` shortcode for rendering styled links with safe URL validation.
- Settings page under Settings > Buttons to configure default style, default size, and external link rel handling.
- Attribute normalization and validation to prevent unsafe protocols and XSS.
- Registered shortcode and admin page hooks via `AP_Buttons_Hooks`.
- Uninstall routine drops the `buttons_settings` table and cleans related options.
- Hardened for production: tables work on MySQL/MariaDB, tables are created on activation, the settings page checks a nonce and the manage_options capability, self-closing shortcodes render, uninstall removes options by option_name, and a small stylesheet is enqueued.
- Shortcodes typed in the visual editor (quotes stored as `&quot;`) now work.
- Protocol-relative and backslash URLs become `#`.
- Enclosed text keeps bare `<em>`, `<strong>`, `<b>`, and `<i>` tags.
