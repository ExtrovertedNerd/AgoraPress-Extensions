# Agency: Pillar

Multipurpose business theme for AgoraPress, in the spirit of a clean agency or local-business layout (Astra, GeneratePress, Kadence).

The theme name is **Agency: Pillar**. The files live in `ap-content/themes/agency-pillar`.

AgoraPress only registers a theme when the directory name is already a lowercase slug. This folder is that slug, so Appearance → Themes can activate it. The registered slug is `agency-pillar`. `ap-content/themes/agency_pillar` is a link to this folder, so the older slug `agency_pillar` also activates it.

## Homepage

The front page is a business landing page:

- Clean sticky header with the site name, primary menu, account links, and an appearance toggle
- Hero with two calls to action
- Services grid
- Testimonials
- Recent posts, when the front page is the posts index and posts exist
- Contact band

A static front page with body content is shown between the hero and the services. Assign **Business landing** (`templates/landing.php`) to any other page to reuse the same sections.

## Appearance

Light and dark follow the visitor’s device (`prefers-color-scheme`) until they choose otherwise. The header control cycles **Auto**, **Light**, and **Dark**. The choice is stored in `localStorage` under `agency-pillar-color-mode` and is not written to the database.

The site-wide default is the option `agency_pillar_color_mode`: `system` (default), `light`, or `dark`. Auto still follows the device. With JavaScript off, the CSS media query follows the device, and a site default of light or dark is pinned on the `<html>` element.

## Replace the demo copy

These filters accept the same array shape the theme uses:

- `agency_pillar_front_hero`
- `agency_pillar_front_services` (replaces the list)
- `agency_pillar_front_testimonials` (replaces the list)
- `agency_pillar_front_contact`

The contact button opens a published page with the slug `contact` when one exists. Otherwise it uses `mailto:` and the `admin_email` option.

## Menus and widgets

- Primary
- Footer
- Primary Sidebar (blog and pages; hidden on the landing layout)
- Footer widgets

## Forums and comments

Forum index, forum, topic, and search templates are included, along with comments on single posts.
