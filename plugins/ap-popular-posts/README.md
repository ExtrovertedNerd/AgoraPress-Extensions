# Popular Posts

Displays a list of the most popular posts based on recent daily view counts. Official AgoraPress extension. Not bundled in core.

## Settings

Configure the plugin under Settings > Popular Posts:
- **Default Days**: Number of days to look back for popularity (max 365).
- **Default Limit**: Maximum number of posts to display (max 50).
- **Show View Counts**: Toggle to display the number of views next to each post.
- **Count Logged-In Visitors**: Toggle to include or exclude logged-in users from view counts.

## Shortcodes

Use `[popular_posts]` in any post or page to render the list.
- `days`: Override the default lookback period.
- `limit`: Override the default number of posts.
- `show_views`: Override the view count display toggle.

Example: `[popular_posts days="7" limit="5" show_views="1"]`

## How views are counted

A view is a visit to a single published post without a password, not by a known bot, and not by a logged-in user unless that setting is on. The same visitor refreshing the same post within 30 minutes counts once: the plugin keeps a one-way hash of the visitor's IP address and browser string with the post id for 30 minutes (the rows are deleted after that and on uninstall). Daily counts older than 366 days are deleted automatically, once a day.

## Compatibility

Works on SQLite and MySQL/MariaDB.

## Uninstall

Deleting the plugin via Plugins > Delete removes its tables and options, ensuring no leftover data remains.
