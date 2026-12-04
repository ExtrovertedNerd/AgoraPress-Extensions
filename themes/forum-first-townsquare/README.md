# Forum-First: Townsquare

A community theme for clubs, hobby groups, and member communities. The home square leads with AgoraPress forums: topic cards, a member header, and readable threads.

**Theme Name:** Forum-First: Townsquare

The directory is `Forum-first-townsquare`. AgoraPress only registers a theme when the folder slug is already lowercase, so this package also includes the symlink `forum-first-townsquare` → `Forum-first-townsquare`. Release zips that copy directories without following links will not list the theme until that symlink is preserved.

## Appearance

The site default is the option `forum_first_townsquare_color_mode` (`system`, `light`, or `dark`). A visitor’s choice stays in `localStorage` under `forum-first-townsquare-color-mode` and wins over the site default. Auto follows `prefers-color-scheme`. The header button cycles Auto, Light, and Dark.

## Forums

`forum.php`, `forum-view.php`, `forum-search.php`, and `topic.php` are the AgoraPress forum templates, restyled as cards and a two-column thread. Filters:

- `forum_first_townsquare_intro`
- `forum_first_townsquare_cards`
- `forum_first_townsquare_stats`
- `forum_first_townsquare_forum_index_data`
- `forum_first_townsquare_forum_topics_data`
- `forum_first_townsquare_topic_posts_data`
