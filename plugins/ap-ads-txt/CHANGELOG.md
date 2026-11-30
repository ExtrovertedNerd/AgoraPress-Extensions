# Ads.txt Manager

## [Unreleased]

- Serve custom `/ads.txt` and `/app-ads.txt` content from the database.
- Settings page under Settings > Ads.txt Manager to edit both files.
- Line-by-line validation with an inline error report.
- Hooks registered on `ap_loaded` to intercept requests and render admin UI.
- Uninstall routine drops the settings table and cleans up related data.
- Tables work on MySQL/MariaDB and are created on activation.
- The settings page checks a nonce and the manage_options capability before saving.
- Uninstall removes options by option_name.
- An empty or whitespace-only file is no longer served as an empty 200: the request falls through to core.
- Stricter validation: each record needs a valid domain, an account id and DIRECT or RESELLER (an inline `# note` is allowed); the file is sent as text/plain with `X-Content-Type-Options: nosniff`.
