# Article Schema

## [Unreleased]

- Injects Article / BlogPosting JSON-LD into single post `<head>` via `ap_head` hook.
- Settings page at Settings > Article Schema to configure schema type and publisher name.
- Validates post title and URL before emitting schema data.
- Tables work on MySQL/MariaDB and are created on activation.
- The settings page checks a nonce and the manage_options capability before saving.
- Uninstall removes options by option_name and drops the `article_schema_settings` table.
- Emits one Article / NewsArticle / BlogPosting JSON-LD block on single posts only, read from the main query's post (no output on the home page, pages or search).
- Publisher logo from the settings page now appears in the JSON-LD.
- Length checks count characters, not bytes (a 100-character UTF-8 publisher name is accepted).
