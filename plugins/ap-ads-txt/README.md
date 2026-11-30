# Ads.txt Manager

Edit and serve `/ads.txt` and `/app-ads.txt` with line validation. Official AgoraPress extension. Not bundled in core.

## What it does
Stores and serves custom ads.txt and app-ads.txt files directly from the database, bypassing filesystem requirements. Validates lines and reports errors inline. Works on both SQLite and MySQL/MariaDB databases.

## Settings
Access the settings page at Settings > Ads.txt Manager.
- **ads.txt content**: Textarea to paste or edit your `/ads.txt` lines.
- **app-ads.txt content**: Textarea to paste or edit your `/app-ads.txt` lines.

## Shortcodes
Use `[ads_txt]` and `[app_ads_txt]` to embed the respective file contents anywhere in your site.
Example: `[ads_txt]`

## Uninstall
Running the uninstall routine (Plugins, Delete) removes its tables and options from the database.
