# Chat Button

## [Unreleased]

- Floating contact button rendered in the site footer via the `ap_footer` hook.
- Settings for channel, target identifier, button position, and hidden page prefixes.
- Input validation ensures safe targets and correct formats.
- Admin interface registered under Settings > Chat Button.
- Database tables work on MySQL/MariaDB and SQLite.
- Tables are created on plugin activation.
- The settings page checks a nonce and the manage_options capability before saving.
- Uninstall removes options by option_name and drops plugin tables.
- Message is added to the WhatsApp link and as the e-mail subject; Hide Paths hides the button on the listed paths and below them; the SMS link keeps digits only.
- QA batch 4 (AP-105): the Message limit (200) counts characters, not bytes.
- QA batch 4 (AP-107): the Hide Paths rule `/` hides the home page only, not every page. A rule matches the path exactly or as a prefix that ends on a `/` boundary; this is documented in the README.
- QA batch 4 (AP-108): WhatsApp, SMS and Signal targets must be a phone number (optional +, digits, spaces, dots, hyphens, parentheses; 7 to 15 digits); junk such as `javascript:5551234567` is refused, and a junk value saved earlier shows no button.
- README corrected: Hide Paths is one path per line, and there is no `[chat_button]` shortcode.
- Known issue: Hide Paths rules look at the path only, so with plain permalinks (`/?p=1`) no rule can single out one post; use pretty permalinks. `/` still means the home page only.
