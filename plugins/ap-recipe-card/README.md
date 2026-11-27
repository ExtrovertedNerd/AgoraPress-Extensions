# Recipe Card

Recipe Card stores and displays recipes with ingredients, steps, preparation/cooking times, and servings. It renders recipe cards using the `[recipe id=N]` shortcode, complete with JSON-LD structured data for SEO. The plugin works on both SQLite and MySQL/MariaDB databases.

## Settings

Manage recipes via the admin interface at Settings > Recipe Card. Add a recipe with the form. In the recipe list, Edit loads a recipe into the form (save to update it) and Delete removes it. If a save fails, the error shows above the form and what you typed stays in the fields. Each recipe includes:
- **Title**: Recipe name (required, max 200 characters; accented letters count as one character).
- **Servings**: Number of servings (1 to 100).
- **Prep Time**: Preparation time in minutes.
- **Cook Time**: Cooking time in minutes.
- **Ingredients**: List of ingredients (required).
- **Steps**: Cooking instructions (required).
- **Notes**: Optional; shown under the card and used as the JSON-LD description.

## Shortcodes

Use `[recipe id=1]` in any post or page to display a specific recipe card by its database ID. Typing the shortcode in the visual editor works too, with or without quotes (`[recipe id="1"]`).

Optional: `[recipe id=1 image="https://example.com/photo.jpg"]` adds that photo to the JSON-LD (Google recipe results need an image). Only https:// URLs are used.

The card includes JSON-LD structured data (schema.org Recipe): name, servings, ingredients, steps, prep, cook and total time, description (notes), datePublished, and author (the site name).

## Uninstall

When the plugin is uninstalled via Plugins > Delete, all recipe data, associated database tables, and plugin options are permanently removed.

Official AgoraPress extension. Not bundled in core.
