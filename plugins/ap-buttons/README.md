# Buttons

Official AgoraPress extension that adds a `[button]` shortcode for rendering styled links with safe URL validation and configurable defaults. Works on SQLite and MySQL/MariaDB.

## Settings

Configure defaults in the admin at Settings > Buttons:
- **Default Style**: Sets the fallback button style (`primary`, `secondary`, or `outline`).
- **Default Size**: Sets the fallback button size (`sm`, `md`, or `lg`).
- **External Link Rel**: Controls whether `rel="noopener noreferrer"` is added to external links.

## Shortcode Usage

Use the `[button]` shortcode anywhere in your content:

```
[button url="https://example.com" text="Click Me" style="primary" size="md" new_tab="1"]
```

Attributes:
- `url`: Target URL (must be `http://`, `https://`, `mailto:`, or `tel:`). Protocol-relative URLs and URLs with backslashes become `#`.
- `text`: Button label.
- `style`: Visual style (`primary`, `secondary`, `outline`). Falls back to the default style setting.
- `size`: Button size (`sm`, `md`, `lg`). Falls back to the default size setting.
- `new_tab`: Open link in a new tab (`1` or `0`).

Shortcodes typed in the visual editor (where quotes are stored as `&quot;`) work correctly. Enclosed text keeps bare `<em>`, `<strong>`, `<b>`, and `<i>` tags.

## Uninstall

Uninstalling the plugin via Plugins > Delete automatically removes the `buttons_settings` database table and any related options, ensuring no leftover data remains.
