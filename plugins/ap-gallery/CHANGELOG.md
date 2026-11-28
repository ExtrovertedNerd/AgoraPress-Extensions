# Gallery

## 1.0.1

- Photographer-grade albums, shortcode embeds, a public `/gallery/` index, and a fullscreen film-strip player. Uses the AgoraPress media library. No custom tables.
- Requires AgoraPress 0.4.0-beta or newer.
- `uninstall.php` (guarded by `AP_UNINSTALL_PLUGIN`) deletes the `apg_settings` option and leaves album posts and attachments in place.
- Shortcodes read their attributes through the kit first, so quotes the editor stored as `&quot;` still work, and block markup is wrapped so it never sits inside a paragraph.
- Settings save shows "Settings saved." Admin POST handlers check capability again after the nonce.
- Responsive images: the grid `srcset` lists the real thumbnail, medium and large files.
- The `[gallery]` and `[image]` shortcodes stay as text while a post is open in the visual editor, so Update never saves finished markup over them.
- The album edit screen keeps the image picker and Save album inside one form; the library search is a separate GET form.
- Player: autoplay keeps running while the pointer is over it, the Play/Pause button always shows the real state, Tab stays inside the player, Space does not hijack focused buttons, and focus returns to the opener on close.
- The Play album button and captions meet 4.5:1 contrast on light and dark themes, including captions on the black stage of an inline slideshow (`--ap-gallery-stage-cap`, default `#e6e6e6`).
- The player is laid out in rows (bar, image, caption, film strip), so the caption never runs under the film strip on desktop screens. The image shrinks to fit.
- Grid and justified images carry a `sizes` hint that matches their cell, so browsers load thumbnails or medium files instead of the large one.
- With `prefers-reduced-motion` the Play/Pause button is hidden, because nothing auto-advances.
- Array values in query or form parameters no longer raise PHP warnings, and album slugs keep their letters when typed with capitals.
- Version 1.0.0 was the private build; this is the first public release.
