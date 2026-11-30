# Hreflang

Link translations of the same content across languages and output `<link rel="alternate" hreflang>` tags. Official AgoraPress extension.

## What It Does

Automatically generates and injects `<link rel="alternate" hreflang="...">` tags into the document head for posts and pages assigned to the same translation group. Works on both SQLite and MySQL/MariaDB databases.

## Settings

Configuration is located under Settings > Hreflang:
- Auto-inject tags: Enable or disable automatic head injection.
- Default language: Set the fallback language code for unassigned content.
- Group management: Create, edit, and delete hreflang translation groups.
- Post assignment: Link individual posts or pages to a specific group with their language and URL.

## Shortcodes

Use `[hreflang_tags]` to manually output hreflang link tags anywhere in your content.

Example:
