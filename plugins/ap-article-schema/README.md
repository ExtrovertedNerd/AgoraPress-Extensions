# Article Schema

Injects Article / BlogPosting JSON-LD schema into the `<head>` of single post views. Official AgoraPress extension.

## Settings
Configure plugin behavior at **Settings > Article Schema**:
- **Schema Type**: The JSON-LD `@type` value (default: `BlogPosting`).
- **Publisher Name**: The name of the publishing organization or author.

## Shortcodes
None required. The schema is injected automatically on single post views.

## Compatibility
Works on SQLite and MySQL/MariaDB databases.

## Uninstall
Running the uninstall routine (Plugins, Delete) permanently removes the `article_schema_settings` table and any related options, ensuring no leftover data remains.
