# Email Obfuscator

## [Unreleased]

- Encodes email addresses in post content as HTML entities to prevent harvesting.
- Rewrites `mailto:` links to preserve functionality while hiding raw addresses.
- Admin settings page under Settings > Email Obfuscator to toggle obfuscation and configure options.
- Input validation on the settings form with inline error feedback.
- Content filter hooks to apply obfuscation automatically on the front end.
- Uninstall routine drops plugin tables and clears stored options.
- Tables work on MySQL and MariaDB.
- Tables are created on activation.
- The settings page checks a nonce and the manage_options capability.
- Uninstall removes options by option_name.
- Obfuscation is on by default, matching the settings page, without needing a first save.
- The og:description and twitter:description meta tags are masked through core's `ap_open_graph_meta` filter.
- Reverse mode is now real (the address is stored reversed and shown with RTL direction) and differs from Entities.
