# Contributing

Thank you for your interest in official AgoraPress extensions.

## Clean room

Official plugins and themes are clean-room work. Do not copy code
from WordPress, from WordPress plugins or themes, or from the private
addons repo.

## Quality gate

A pull request is welcome, but nothing is tagged or listed in
`catalog.json` until all of the following hold:

1. Tests for the extension pass.
2. The feature does what the README claims. It is not a thin stub.
3. Hand reviews the diff against core `docs/plugins.md` or
   `docs/themes.md` and `CODING_STANDARDS.md`.
4. Security-sensitive extensions also get a QA security pass.
5. The extension is compatible with the current AgoraPress release
   (`Requires at least` matches live core).
6. Ken approves the first public drop of an extension, and again if
   the drop includes a security-sensitive plugin.

## Version headers

Do not bump `Version` headers in drive-by pull requests. Version
bumps happen at release, when the extension is packed and signed.

Each extension has its own semver, independent of AgoraPress core and
of other extensions.

## Tests and style

Tests stay in the extension tree (for example `plugins/<slug>/tests/`).
They are kept in git and omitted from the release zip.

Coding style follows AgoraPress core `CODING_STANDARDS.md`. Required
plugin and theme headers are listed in core `docs/plugins.md` and
`docs/themes.md`.

## What does not belong here

Do not open pull requests that add private or client work, GitHub
Actions workflows, or copies of the fleet Agent Bridge, the
BlindVault theme, Ambition, Hall of Fame, Logos, or client themes.
