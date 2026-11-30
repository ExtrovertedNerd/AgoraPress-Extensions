# Hreflang

## [Unreleased]

- Link translations of the same content across languages and output `<link rel="alternate" hreflang>` tags.
- Settings available under Settings > Hreflang to manage language groups and post assignments.
- Validates language codes (e.g., `en`, `fr-CA`, `x-default`) and ensures proper URL formatting.
- Exposes hooks for theme and plugin integration.
- Tables work on MySQL/MariaDB and are created on activation.
- The settings page checks a nonce and the manage_options capability before saving.
- Uninstall removes options by option_name and drops all plugin tables.
- Alternate tags are printed in the head of a post that belongs to a language group; only published, unprotected translations are listed.
- QA batch 4 (AP-103): the post ID and the group ID must exist (an unknown post or group is refused, a trashed post too); a save that fails after the new group was made removes that empty group; a language code with a trailing newline is refused.
- Known issue: the settings page does not list existing groups; a group is reached by its ID.
