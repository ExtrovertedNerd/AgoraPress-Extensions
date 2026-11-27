# Security.txt

Serves `/.well-known/security.txt` (RFC 9116) from plugin settings. Official AgoraPress extension. Not bundled in core.

## Settings

Configure security.txt fields in **Settings > Security.txt**:
- **Contact**: Email address or URL for security disclosures. (Required)
- **Expires**: RFC 3339 date when the policy expires. Must be a valid future date; the file is never served once this date has passed. (Required)
- **Encryption**: URL to encryption keys. Must be a single `https://` URL, or use `openpgp4fpr:` or `dns:` schemes.
- **Acknowledgments**: URL to acknowledgments page. Must be a single `https://` URL.
- **Canonical**: Canonical URL for this security.txt file. Must be a single `https://` URL.
- **Policy**: URL to the security policy page. Must be a single `https://` URL.
- **Hiring**: URL to hiring information. Must be a single `https://` URL.
- **Preferred-Languages**: Comma-separated list of supported languages. Accepts RFC 5646 tags such as `en-US` and `zh-Hant`.

The security.txt file is not served until both Contact and a future Expires date are set. Typed values are preserved after a failed save.

## Compatibility

This plugin works on both SQLite and MySQL/MariaDB databases.

## Hosting Note

Some hosts serve /.well-known/ as static files and never reach PHP; on those, add a rewrite so /.well-known/security.txt goes to index.php.

## Uninstall

Removing the plugin via Plugins > Delete automatically drops its database tables and clears all stored options.
