# AgoraPress Extensions

Official plugins and themes for AgoraPress. This is the public catalog
repo, not [AgoraPress core](https://github.com/ExtrovertedNerd/AgoraPress)
and not the private addons repo.

Release zips are packed and signed locally on Roland. This repository
has no GitHub Actions workflows.

## Install today

Until the AgoraPress Admin Control Panel can browse this catalog,
install a release zip by hand:

1. Download the signed zip and its checksum from the GitHub Release.
2. In the Admin Control Panel, open Plugins, then Upload plugin
   (capability `install_plugins`). For a theme, use the theme upload
   form.
3. Activate the extension after the upload succeeds.

`catalog.json` is the signed published index. Later, the Admin Control
Panel Add Plugins and Themes screens will read it and install from
here. Those screens are planned and are not in core yet.

Core installer contracts are in `docs/plugins.md` and `docs/themes.md`
in the AgoraPress repository.

## Layout

- `plugins/<slug>/` official plugins (for example `plugins/ap-gallery/`)
- `themes/<slug>/` official themes (for example `themes/cedar/`)
- `catalog.json` signed published index (schema version 1)
- `minisign.pub` public key used to verify `catalog.json` and, later,
  release zips

Each official plugin or theme is added here only when it is ready:
tests pass, the feature is not a stub, Hand has reviewed it, QA has
cleared security-sensitive work, and Ken has approved the drop.

## Private work stays private

Custom and fleet work is not published here. That includes the fleet
Agent Bridge, the BlindVault theme, Ambition, Hall of Fame, Logos, and
client themes. A public Agent Bridge, if released, will be a
clean-room plugin, not a copy of the private one.

## Verify a signature

Once a signed `catalog.json` is published, verify it with:

```
minisign -Vm catalog.json -p minisign.pub
```

or:

```
minisign -Vm catalog.json -P RWSLydGy04pSdvP3v1HrOtpIy6/tipJLqWQG1JK95XYnjohyKcKr/jFu
```

## License

GNU General Public License v2.0. See `LICENSE`. Official extensions
use `GPL-2.0-or-later`.

## Security

See `SECURITY.md`. Report vulnerabilities privately. Clients must
verify signatures before install.
