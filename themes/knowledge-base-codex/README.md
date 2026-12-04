# Knowledge Base: Codex

A documentation theme for AgoraPress, in the spirit of DocsPress and GitBook.

The theme name is **Knowledge Base: Codex**. The files live in `ap-content/themes/Knowledge-base-codex`.

AgoraPress only registers a theme when the directory name is already a lowercase slug. `ap-content/themes/knowledge-base-codex` is a link to this folder, so Appearance → Themes can activate it. The registered slug is `knowledge-base-codex`. A release zip does not keep that link: the packager stores `knowledge-base-codex` as an empty directory and leaves the files under `Knowledge-base-codex`, which is not listed. A git checkout keeps the link and can activate the theme.

## Docs

- A slim header with the product name and an appearance toggle
- A search field at the top of the reading column
- A contents tree in the left column: pages in menu order, nested by parent, then articles
- An article keeps the prose in a readable measure. Fenced code and `[code]` blocks use a quiet code panel
- Previous and next follow the contents order
- A static front page is itself an article. The posts index lists articles, or the top of the tree when there are no posts

## Appearance

Light and dark follow the device until a visitor chooses otherwise. The header control cycles Auto, Light, and Dark. The choice is stored in the browser under `knowledge-base-codex-color-mode`.

The site-wide default is the option `knowledge_base_codex_color_mode`: `system` (default), `light`, or `dark`. With JavaScript off, the CSS media query follows the device, and a site default of light or dark is pinned on the `<html>` element.

## Filters

- `knowledge_base_codex_intro` — kicker, title, and dek for an empty home
- `knowledge_base_codex_tree` — a `nodes` list for the contents tree
- `knowledge_base_codex_neighbors` — `prev` and `next` articles

The default line names open-source projects, software products, and support hubs. A site tagline replaces the empty-home dek.

## Forums

Forum index, forum, topic, and forum search templates ship with the theme. Those views hide the contents tree and use a wide measure.
