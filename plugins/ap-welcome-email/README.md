# Welcome Email

Customizable welcome email sent to new users upon registration. Official AgoraPress extension.

## What It Does
Automatically sends a personalized welcome email when a new user is created. The email content, subject, and enabled state are fully configurable from the admin panel.

## Settings
Access configuration at Settings > Welcome Email:
- **Enabled**: Toggle to activate or deactivate automatic welcome emails.
- **Subject**: The email subject line. Supports template placeholders.
- **Body**: The email message content. Supports template placeholders.
- **Test To**: A safe email address for test messages. The test mail is sent only when you press **Save and send test email**; a plain **Save** never sends mail.
- Limits count characters (subject 200, body 5000). Placeholders: `{username}`, `{site}`, `{site_url}`, `{login_url}`.

## Accounts that verify their e-mail
When registration needs e-mail verification the account is created as pending, and the welcome mail is sent after the person has verified. AgoraPress does not announce that moment, so the plugin remembers the waiting accounts (a list of user IDs in the option `welcome_email_pending`, nothing else) and, at most once a minute while someone is waiting, checks which of them are active and mails them. The mail can therefore arrive up to a minute after the verification. An account is waited for 30 days. Accounts that were already waiting when the plugin was installed are not mailed.

## Shortcodes
This plugin does not provide any shortcodes. All functionality is handled via the `ap_user_created` hook and admin settings.

## Compatibility
This plugin works on both SQLite and MySQL/MariaDB databases.

## Uninstall
When the plugin is uninstalled via Plugins > Delete, all associated data is permanently removed:
- The `welcome_email_settings` database table is dropped.
- Related AgoraPress options are deleted.
