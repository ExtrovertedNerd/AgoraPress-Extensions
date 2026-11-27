# Callout Boxes

Adds configurable callout boxes to AgoraPress via the `[callout]` shortcode. Works on both SQLite and MySQL/MariaDB databases.

## Settings
Configure callout labels in **Settings > Callout Boxes**. Available settings:
- Info label
- Tip label
- Warning label
- Danger label

Label length is validated by characters, not bytes.

## Shortcode
Usage: `[callout type="info|tip|warning|danger" title="Optional Title"]Content[/callout]`

Example:
`[callout type="tip" title="Pro Tip"]This is a helpful tip.[/callout]`

- `type`: One of `info`, `tip`, `warning`, or `danger`.
- `title`: Optional heading for the callout box.

Shortcodes typed in the visual editor (with quotes stored as `&quot;`) are fully supported. Callout blocks are properly wrapped so they are not left inside a paragraph.

## Uninstall
Deleting the plugin (Plugins, Delete) removes its tables and options.

Official AgoraPress extension. Not bundled in core.
