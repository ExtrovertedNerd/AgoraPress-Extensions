# Site Verification

## [Unreleased]

- Injects verification `<meta>` tags for Google, Bing, Yandex, Pinterest, Facebook, and Baidu into the site `<head>`.
- Provides settings under Settings > Site Verification to manage each provider's verification code.
- Validates codes against a strict alphanumeric pattern (max 200 characters) and safely strips surrounding HTML.
- Hooks into `ap_head` for tag output and registers the admin configuration page.
- Database tables work on MySQL/MariaDB.
- Tables are created on activation.
- The settings page checks a nonce and the manage_options capability.
- Uninstall removes options by option_name and drops the associated table.
