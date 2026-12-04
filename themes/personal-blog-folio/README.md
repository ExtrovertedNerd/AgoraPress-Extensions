# Personal Blog: Folio

A single-column reading theme for AgoraPress, in the spirit of Ghost, Twenty Twenty-Four, and a quiet newsletter.

The theme name is **Personal Blog: Folio**. The files live in `ap-content/themes/Personal-blog-folio`.

AgoraPress only registers a theme when the directory name is already a lowercase slug. `ap-content/themes/personal-blog-folio` is a link to this folder, so Appearance → Themes can activate it. The registered slug is `personal-blog-folio`. A release zip does not keep that link: the packager stores `personal-blog-folio` as an empty directory and leaves the files under `Personal-blog-folio`, which is not listed. A git checkout keeps the link and can activate the theme.

## Reading

- A slim header with the site name, menu, search, and an appearance toggle
- The front page leads with the latest essay, then a clean list
- Archives use the same list, without a side column
- A subscribe box under the index, under an essay, and under an archive

A static front page keeps its own text, then lists recent essays. The posts page is the essay index.

## Appearance

Light and dark follow the device until a visitor chooses otherwise. The header control cycles Auto, Light, and Dark. The choice is stored in the browser under `personal-blog-folio-color-mode`.

The site-wide default is the option `personal_blog_folio_color_mode`: `system` (default), `light`, or `dark`. With JavaScript off, the CSS media query follows the device, and a site default of light or dark is pinned on the `<html>` element.

## Filters

- `personal_blog_folio_intro`
- `personal_blog_folio_subscribe`

The subscribe link looks for a published page with the slug `subscribe` or `newsletter`, then the RSS feed, then the admin email. The Subscribe widget area replaces the built-in box.

## Forums

Forum index, forum, topic, and forum search templates ship with the theme. Those views use a wider measure than an essay.
