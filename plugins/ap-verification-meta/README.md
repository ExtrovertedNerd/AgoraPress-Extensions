# Site Verification

Adds search engine and social site-verification `<meta>` tags to the `<head>` of your site. Official AgoraPress extension.

## Settings

Configuration is available in the admin under **Settings > Site Verification**. You can enter verification codes for the following providers:

- Google Site Verification
- Bing Webmaster Tools
- Yandex Verification
- Pinterest Domain Verification
- Facebook Domain Verification
- Baidu Site Verification

Codes are validated to ensure they contain only safe alphanumeric characters and are properly escaped before output.

## Shortcodes

This plugin does not provide shortcodes. Verification tags are automatically injected into the document head.

## Compatibility

This plugin works on both SQLite and MySQL/MariaDB databases.

## Uninstall

When the plugin is uninstalled via the Plugins screen (Delete), all stored verification settings, related options, and the associated database table are permanently removed.
