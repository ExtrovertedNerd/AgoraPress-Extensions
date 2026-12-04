# News: Broadsheet

Editorial theme for AgoraPress, in the spirit of a newspaper or magazine front (Newspaper, GeneratePress Magazine).

The theme name is **News: Broadsheet**. The files live in `ap-content/themes/News-broadsheet`.

AgoraPress only registers a theme when the directory name is already a lowercase slug. `ap-content/themes/news-broadsheet` is a link to this folder, so Appearance → Themes can activate it. The registered slug is `news-broadsheet`. A release zip does not keep that link: the packager stores `news-broadsheet` as an empty directory and leaves the files under `News-broadsheet`, which is not listed. A git checkout keeps the link and can activate the theme.

## Front page

- Dateline, centered masthead, and a section menu
- Lead story, with the next stories in a rail
- Category grids for sections that still have posts after the lead and the rail
- A wire of anything left in the latest edition
- Sidebar newsletter slot, then any sidebar widgets

A static front page with body content is shown as “From the editor” between the lead and the sections. The posts page, category, tag, and author archives use the same story grid.

## Appearance

Light and dark follow the device until a visitor chooses otherwise. The header control cycles Auto, Light, and Dark. The choice is stored in the browser under `news-broadsheet-color-mode`.

The site-wide default is the option `news_broadsheet_color_mode`: `system` (default), `light`, or `dark`. With JavaScript off, the CSS media query follows the device, and a site default of light or dark is pinned on the `<html>` element.

## Filters

- `news_broadsheet_masthead`
- `news_broadsheet_edition_date`
- `news_broadsheet_front_edition`
- `news_broadsheet_section_grids`
- `news_broadsheet_newsletter`

Assign **Sections** and **Footer** menus, and use the Newsletter widget area to replace the built-in subscribe card. The subscribe link looks for a published page with the slug `newsletter` or `subscribe`, then the RSS feed, then the admin email.

## Forums

Forum index, forum, topic, and forum search templates ship with the theme so those views use the same masthead and type.
