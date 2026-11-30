# Key Takeaways

## [Unreleased]

- Per-post key takeaways / TL;DR box stored in a dedicated database table.
- Settings page under Settings > Key Takeaways to configure default heading and point limits.
- Input validation for heading and bullet points (length, sanitization).
- Hooks to inject the summary box into post content and clean up data on post deletion.
- Uninstall routine drops the plugin table and removes all stored summaries.
- Database tables work on MySQL/MariaDB.
- Tables are created on activation.
- The settings page checks a nonce and the manage_options capability.
- Uninstall removes options by option_name.
- The Key Takeaways box is added above the post body through the content filter, for the post core is rendering.
- QA batch 4 (AP-104): the post ID must be a whole number of an existing post (an unknown ID, 2.5 or 7abc is refused).
- QA batch 4 (AP-105): the heading (80) and point (300) limits count characters, not bytes, so accented and CJK text gets the full length.
- QA batch 4 (AP-106): every point is checked, and a list of more than 10 points is refused with a message instead of being saved and shown in full.
