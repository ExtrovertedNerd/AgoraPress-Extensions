# Old Post Notice

## [Unreleased]

- Shows a configurable notice on posts older than a specified number of days.
- Settings available under Settings > Old Post Notice: threshold days, message template, and enable toggle.
- Hooks into the content filter to automatically prepend the notice box to post content.
- Tables work on MySQL/MariaDB and tables are created on activation.
- The settings page checks a nonce and the manage_options capability before saving.
- Uninstall removes options by option_name and drops the plugin's database table.
- The notice is added through the content filter using the post core passes (age from the published date, UTC); posts only, never on pages, and nothing happens when no post is given (REST).
- Message length check counts characters, not bytes.
