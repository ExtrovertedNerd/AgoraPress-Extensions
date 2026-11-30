# Old Post Notice

Shows a configurable notice on posts older than a specified number of days. Official AgoraPress extension.

## Settings

Configure the plugin at Settings > Old Post Notice in the AgoraPress admin panel:

- **Enable Notice**: Toggle to show or hide the old post notice on your site.
- **Threshold Days**: Number of days after publication before a post is considered old. Must be a positive integer.
- **Message Template**: Custom message displayed in the notice. Supports placeholders like `{years}` to dynamically show the post's age.

## Shortcodes

Use `[old_post_notice]` to manually render the notice box anywhere in post or page content.

Example:
`[old_post_notice]`

## Compatibility

This plugin works on SQLite and MySQL/MariaDB databases.

## Uninstall

Removing the plugin via Plugins > Delete triggers an automatic cleanup routine that drops the plugin's database tables and deletes all stored options. No residual data is left behind.
