# LLMs.txt

Generates `/llms.txt` (site summary plus a curated list of key pages for AI assistants), with opt-out. Official AgoraPress extension. Not bundled in core.

The `/llms.txt` route is served by PHP, so it works when the web server passes unknown paths to index.php (the usual AgoraPress nginx and Apache setup).

## Settings

Configure the plugin under **Settings > LLMs.txt** in the AgoraPress admin dashboard. The settings page lists the current links with their ids.

- **Enabled**: Toggle to control whether `/llms.txt` is served to visitors and AI crawlers.
- **Title**: The main heading displayed at the top of the generated file.
- **Summary**: A brief description of your site's purpose, audience, and content.
- **Links**: Manage a list of key pages grouped by section. Each link includes a label, URL, section name, and sort order. URLs and required fields are validated before saving.

Validation ensures title, section, link title and note are kept to one line, while the summary is joined into one line. Length limits count characters. A partly filled new link (for example only a URL, or a link title missing) shows an inline error instead of being dropped. Typed values stay after a failed save.

## Shortcodes

This plugin does not provide any shortcodes.

## Compatibility

Works on SQLite and MySQL/MariaDB.

## Uninstall

Uninstalling LLMs.txt (Plugins, Delete) automatically removes all plugin data, including the `llms_txt_settings` and `llms_txt_links` database tables and any related options. No residual data is left behind.
