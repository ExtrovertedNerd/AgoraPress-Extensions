# LLMs.txt

## [Unreleased]

- Generates `/llms.txt` containing a site summary and curated links for AI assistants.
- Settings panel under Settings > LLMs.txt to enable/disable output, configure title and summary, and manage link sections.
- Validates link URLs, section names, and sort order on save.
- Hooks into `ap_loaded` to register the admin page and serve the `/llms.txt` route.
- Uninstall routine safely drops plugin tables and cleans up related options.
- Tables work on MySQL/MariaDB and are created on activation.
- The settings page checks a nonce and the manage_options capability before saving.
- Self-closing shortcodes render correctly.
- Uninstall removes options by option_name.
- Title, section, link title and note must be one line, and the summary is joined into one line.
- Length limits count characters.
- A partly filled new link (for example only a URL, or a link title missing) shows an inline error instead of being dropped.
- Typed values stay after a failed save.
