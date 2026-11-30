# Email Obfuscator

Protects email addresses in post content from harvesters by encoding them as HTML entities and rewriting `mailto:` links. Works on both SQLite and MySQL/MariaDB databases.

## Settings

Configuration is available under Settings > Email Obfuscator. Available options include:
- **Enable Obfuscation**: Toggle to activate or deactivate email protection globally.
- **Encoding Behavior**: Configure how addresses and links are transformed for maximum compatibility.

## Shortcodes

Use the `[email_obfuscate]` shortcode to manually obfuscate an email address in posts, pages, or widgets.

Example:
`[email_obfuscate]user@example.com[/email_obfuscate]`

## Uninstall

When the plugin is removed via Plugins > Delete, all associated database tables and stored options are automatically removed to keep your installation clean.
