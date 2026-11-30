# Welcome Email

## [Unreleased]

- Sends customizable welcome emails to new users via the `ap_user_created` hook.
- Admin configuration page under Settings > Welcome Email.
- Settings: enabled toggle, email subject, email body, and test recipient address.
- Template placeholders `{username}`, `{site}`, `{site_url}` and `{login_url}` are filled in before sending (site name and address come from the core `blogname` and `siteurl` options; the login link is the ACP login page).
- The welcome mail is sent when an account is created and active; accounts waiting for e-mail verification are skipped.
- Input validation for email addresses and required fields.
- Uninstall routine safely drops the `welcome_email_settings` table and removes related options.
- Database tables work on MySQL and MariaDB.
- Tables are created on plugin activation.
- The settings page checks a nonce and the manage_options capability before saving.
- Uninstall removes options by option_name.
- The welcome mail is sent from the `ap_user_created` action (account created and active); accounts waiting for e-mail verification are skipped.
- Site name and address come from core's `blogname` and `siteurl` options; the login link is the ACP login page. The settings page's test mail uses the same values.
- QA batch 4 (AP-105): the Subject (200) and Body (5000) limits count characters, not bytes; a long subject is cut on a character, never in the middle of one.
- QA batch 4 (AP-109): the test mail is sent only from the new "Save and send test email" button, not on every save.
- QA batch 4 (AP-110): users who register with e-mail verification are now mailed after they verify. Core fires no action at that moment, so the plugin remembers waiting accounts (option `welcome_email_pending`) and checks them at most once a minute. Uninstall removes the list.
- Known issue: the welcome mail for an account that verifies its e-mail is sent on the first page load after the minute is up, so it can arrive up to a minute late.
- Known issue: accounts that were already waiting for verification before this plugin was installed are not mailed. Both limits go away once core fires an action when an account is verified.
