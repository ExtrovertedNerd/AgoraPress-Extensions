# Merch Hub: Marquee

A creator hub for AgoraPress, in the spirit of a link-in-bio, a video channel, and a merch table.

The theme name is **Merch Hub: Marquee**. The files live in `ap-content/themes/Merch-hub-marquee`.

AgoraPress only registers a theme when the directory name is already a lowercase slug. `ap-content/themes/merch-hub-marquee` is a link to this folder, so Appearance → Themes can activate it. The registered slug is `merch-hub-marquee`. A release zip does not keep that link: the packager stores `merch-hub-marquee` as an empty directory and leaves the files under `Merch-hub-marquee`, which is not listed. A git checkout keeps the link and can activate the theme.

## Hub

- A slim header with the name, menu, search, and an appearance toggle
- The front page opens on a 16:9 stage beside the latest episode
- YouTube, Vimeo, Spotify, and SoundCloud links in the episode become the embed. Other addresses stay ordinary links
- Social links line up under the stage when a site sets them
- Featured drops are cards. Series, tags, creators, and search use the same cards without the stage
- An episode page keeps the stage, the text, and the newsletter
- A static front page keeps its own text, then lists recent episodes

## Newsletter

The signup is a link, not a form. It looks for a published page named `newsletter`, then `subscribe`, then the RSS feed, then the admin email. A widget in the Newsletter area replaces that box.

## Appearance

Light and dark follow the device until a visitor chooses otherwise. The header control cycles Auto, Light, and Dark. The choice is stored in the browser under `merch-hub-marquee-color-mode`.

The site-wide default is the option `merch_hub_marquee_color_mode`: `system` (default), `light`, or `dark`. With JavaScript off, the CSS media query follows the device, and a site default of light or dark is pinned on the `<html>` element.

## Filters

- `merch_hub_marquee_hero` — kicker, title, dek, button label, button URL, and embed URL. The embed URL is checked again after the filter.
- `merch_hub_marquee_social` — a `links` list of `label` and `url` pairs. Empty until a site sets them.
- `merch_hub_marquee_newsletter` — kicker, title, lead, button label, and button URL.

The default lines name YouTubers, streamers, podcasters, and musicians. A site tagline replaces the empty-stage dek.

```php
ap_add_filter('merch_hub_marquee_social', function (array $data): array {
    $data['links'] = [
        ['label' => 'YouTube', 'url' => 'https://www.youtube.com/@yourchannel'],
        ['label' => 'Twitch', 'url' => 'https://www.twitch.tv/yourchannel'],
    ];

    return $data;
});
```

## Forums

Forum index, forum, topic, and forum search templates ship with the theme. Those views use the wide measure. The hub stays the front of the site.
