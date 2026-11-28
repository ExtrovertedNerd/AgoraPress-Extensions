# Gallery

Photographer-grade albums for AgoraPress. Nested albums, shortcode embeds, a public `/gallery/` index, and a fullscreen film-strip player. Files live in the media library (`ap-content/uploads/`). This plugin does not invent a second upload tree.

## Activate

Plugins screen, or:

```bash
php ap-cli plugin activate ap-gallery/ap-gallery.php
```

ACP: **Plugins → Galleries** (`admin.php?page=ap-gallery`). Capability `upload_files` (falls back to `manage_options` if that cap is missing).

## Create an album

1. Upload images under **Media** (batch there).
2. Galleries → **New album**.
3. Title, optional parent, description, interval, grid/justified/slideshow.
4. Tick library images to add. Drag to reorder. Caption override is optional (falls back to the attachment caption/title).
5. **Remove** drops the image from the album. It does **not** delete the file.

## Shortcodes

Work in posts, pages, and forum bodies.

```
[image id="45"]
[image id="45" size="large" link="lightbox" cap="1"]
[gallery ids="10,11,12" display="grid"]
[gallery id="summer-trip" display="slideshow" interval="6"]
[gallery id="portfolio"]
```

Invalid IDs render nothing. Draft albums are hidden from guests.

Theme PHP (do not patch themes from this plugin):

```php
apg_get_gallery( $id_or_slug );
apg_get_items( $id_or_slug );
apg_render( $id_or_slug, [ 'display' => 'grid' ] );
```

Themes consume this plugin via `apg_render()` or shortcode. This plugin does not patch themes.

## Public URLs

Pretty permalinks (when enabled):

- `/gallery/` : top-level albums
- `/gallery/{album-slug}/` : one album
- `/gallery/{parent}/{child}/` : nested when slugs allow

Plain: `?ap_gallery=` (index) and `?ap_gallery={slug}`.

Missing slugs 404. Theme override files, if present:

- `ap-content/themes/{active}/gallery.php`
- `ap-content/themes/{active}/gallery-album.php`

Otherwise the plugin templates load and call the active theme header/footer.

Albums with more than 60 visibles paginate (`?apg_page=`). First paint uses thumbs + srcset + lazy-load, not 200 originals.

## Player

Click a grid image or **Play album**. Overlay: contain-fit image, caption, auto-advance, film-strip along the bottom. The show keeps running while the pointer is over it. The Play/Pause button (or Space, when no button has focus) pauses it, arrows change frame, Esc closes, swipe on touch. Tab stays inside the player and focus returns to the image or button that opened it. Prefetch next. With `prefers-reduced-motion` there is no autoplay and no strip animation, and the Play/Pause button is hidden because there is nothing to pause (Prev, Next, arrows and swipe still work).

## Theme tokens

```css
--ap-gallery-fg             /* page text, default: inherit from the theme */
--ap-gallery-muted          /* captions and notes, default: inherit */
--ap-gallery-accent         /* links, default: inherit */
--ap-gallery-border         /* default: --ap-card-border, else a neutral grey */
--ap-gallery-btn-bg         /* Play album button and current page, default #1b1b1b */
--ap-gallery-btn-fg         /* text on that button, default #ffffff */
--ap-gallery-overlay        /* player backdrop */
--ap-gallery-player-fg      /* player text */
--ap-gallery-player-muted   /* player caption */
--ap-gallery-player-accent  /* player buttons and focus ring */
--ap-gallery-stage-cap      /* captions on the black inline slideshow stage, default #e6e6e6 */
```

On the page the gallery inherits the theme's colours, so it reads on light and dark themes. The Play album button carries its own light-on-dark pair, and the full-screen player is always dark. Do not hardcode a site palette into the plugin.

## Photographer notes

- Batch from Media, then add to an album.
- Removing from an album ≠ deleting the file.
- Nested albums appear on the parent page as cover cards; the parent’s own images sit below.
- Settings: default interval, film-strip size (sm/md), public base path (default `gallery`).

## Deactivate

Flushes rewrite rules. Does not delete albums or attachments.

## Uninstall

Removes the `apg_settings` option only. Album posts and media library files are left in place, on purpose.
