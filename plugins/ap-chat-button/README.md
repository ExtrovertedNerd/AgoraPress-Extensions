# Chat Button

Floating contact button linking to WhatsApp, Telegram, Signal, Messenger, SMS or email, with position and page rules. Official AgoraPress extension. Not bundled in core.

## Settings

Configure the plugin at Settings > Chat Button in the AgoraPress admin:

- **Channel**: Select the messaging service (WhatsApp, Telegram, Signal, Messenger, SMS, or Email).
- **Target**: The destination: a phone number for WhatsApp, SMS and Signal (an optional leading `+`, digits, and the separators space, dot, hyphen and parentheses; 7 to 15 digits), a username for Telegram and Messenger, an email address for Email. Anything else is refused.
- **Message** (up to 200 characters): added to the WhatsApp link as the prefilled text and to the email link as the subject.
- **Position**: Button alignment on the screen (`left` or `right`).
- **Hide Paths**: One path per line, each starting with `/`. The button is not shown on a page whose path equals the line, or is below it: `/checkout` hides `/checkout`, `/checkout/pay` and `/checkout?x=1`, but not `/checkouts`. A trailing slash on the line is ignored. The line `/` hides the home page only, not every page. Rules match the path, not the query string, so with plain permalinks (`/?p=1`) a rule cannot single out one post; use pretty permalinks for that.

The button is printed in the site footer on every page; there is no shortcode.

## Compatibility

This plugin works on SQLite and MySQL/MariaDB databases.

## Uninstall

Deleting the plugin from the Plugins screen automatically removes all stored settings and drops the `chat_button_settings` database table. No residual data is left behind.
