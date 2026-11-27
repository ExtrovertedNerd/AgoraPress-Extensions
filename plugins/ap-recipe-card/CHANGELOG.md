# Recipe Card

## [Unreleased]

- Store and manage recipes with title, servings, prep/cook times, ingredients, and steps.
- Admin settings page for adding recipes.
- Input validation enforces title length, servings range, and required fields.
- Hooks register the `[recipe id=N]` shortcode to render recipe cards with JSON-LD.
- Uninstall routine drops the `recipe_card_recipes` table and cleans up all plugin data.
- Tables work on MySQL/MariaDB.
- Tables are created on activation.
- The settings page checks a nonce and the manage_options capability.
- Self-closing shortcodes render.
- Uninstall removes options by option_name.
- A small stylesheet is included.
- Each recipe in the list has an Edit link that loads it into the form and a Delete button; both are nonce-checked and need manage_options.
- Values typed into the form stay in place when a save fails.
- Shortcodes typed in the visual editor (quotes stored as &quot;) now work, for example `[recipe id="2"]`.
- The card is no longer left inside a paragraph.
- The title limit counts characters, not bytes.
- The JSON-LD adds description (the notes), datePublished, author (the site name) and an optional image from `image="https://..."`.
