# Popular Posts

## [Unreleased]

- Tracks daily post views in a dedicated database table.
- Provides `[popular_posts]` shortcode to display top posts by recent views.
- Settings available under Settings > Popular Posts: default days, default limit, show view counts, and count logged-in visitors.
- Input validation caps days to 365 and limit to 50.
- Hooks integrate with AgoraPress shortcode system.
- Uninstall routine safely drops plugin tables and cleans up stored options.
- Hardened for release: tables work on MySQL/MariaDB, tables are created on activation, the settings page checks a nonce and the manage_options capability, self-closing shortcodes render, and uninstall removes options by option_name.
- Views are counted on single published posts (not drafts or password-protected posts, not bots); logged-in visitors are counted only when the setting is on.
- `[popular_posts]` uses the Default days, Default limit and Show views settings (shortcode attributes override them) and lists only published posts without a password.
- QA batch 4 (AP-098): shortcode attributes typed in the editor now work (the editor saves the quotes as `&quot;` or curly quotes; they are stripped before the values are read).
- QA batch 4 (AP-099): the list is marked as a block, so it no longer ends up inside a `<p>`.
- QA batch 4 (AP-100): Default days and Default limit accept whole numbers only (2.5 and 7abc are refused instead of being cut to 2 and 7).
- QA batch 4 (AP-101): after a failed save the form keeps what was posted, including unticked boxes.
- QA batch 4 (AP-102): the daily table is pruned once a day (rows older than 366 days), and a visitor who refreshes the same post is counted once per 30 minutes. For that the plugin keeps a one-way hash of IP address and browser string plus the post id for 30 minutes in its own table; the rows are deleted after the window and on uninstall.
- Known issue: the repeat-view check uses the client IP as core reports it; behind a proxy that core does not trust, all visitors share one IP, so each browser string counts once per 30 minutes.
