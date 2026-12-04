# Visual Showcase: Aperture

A full-bleed portfolio theme for AgoraPress, in the spirit of Oshine, Uncode, and a masonry gallery.

The theme name is **Visual Showcase: Aperture**. The files live in `ap-content/themes/Visual-showcase-aperture`.

AgoraPress only registers a theme when the directory name is already a lowercase slug. `ap-content/themes/visual-showcase-aperture` is a link to this folder, so Appearance → Themes can activate it. The registered slug is `visual-showcase-aperture`. A release zip does not keep that link: the packager stores `visual-showcase-aperture` as an empty directory and leaves the files under `Visual-showcase-aperture`, which is not listed. A git checkout keeps the link and can activate the theme.

## Gallery

- A slim header with the studio name, menu, search, and an appearance toggle
- The front page opens on a full-bleed frame, then a masonry grid
- Series, tags, and search use the same grid
- Filter buttons match the categories on the page
- A project page keeps the frame edge to edge. "View frame" opens the image in a lightbox. Pictures inside the project text do the same.

A static front page keeps its own text, then lists recent projects.

## Appearance

Light and dark follow the device until a visitor chooses otherwise. The header control cycles Auto, Light, and Dark. The choice is stored in the browser under `visual-showcase-aperture-color-mode`.

The site-wide default is the option `visual_showcase_aperture_color_mode`: `system` (default), `light`, or `dark`. With JavaScript off, the CSS media query follows the device, and a site default of light or dark is pinned on the `<html>` element.

## Filters

- `visual_showcase_aperture_intro`

The default line names photographers, artists, designers, and indie devs showing screenshots. A site tagline replaces it.

## Forums

Forum index, forum, topic, and forum search templates ship with the theme. Those views use a reading measure. The gallery stays full-bleed.
