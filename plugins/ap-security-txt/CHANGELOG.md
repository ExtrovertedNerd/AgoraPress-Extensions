# Security.txt

## [Unreleased]

- Serves `/.well-known/security.txt` (RFC 9116) from plugin settings.
- Settings page available under Settings > Security.txt.
- Validates Contact (email/URL) and Expires (RFC 3339 date) fields on save.
- Expires must be a valid future date and is never served once past.
- The file is not served until Contact and a future Expires are set.
- Encryption, Acknowledgments, Canonical, Policy and Hiring must each be a single https:// URL (Encryption also allows openpgp4fpr: and dns:).
- Preferred-Languages accepts RFC 5646 tags such as en-US and zh-Hant.
- Typed values stay after a failed save.
- Uninstall routine drops the plugin table and removes all stored data.
- Hardened foundation: tables work on MySQL/MariaDB, tables are created on activation, the settings page checks a nonce and the manage_options capability, and uninstall removes options by option_name.
