# AI Crawler Control

Blocks or allows known AI training crawlers (GPTBot, CCBot, Google-Extended, ClaudeBot, PerplexityBot, Bytespider, etc.) by injecting `Disallow:` rules into `robots.txt`. Official AgoraPress extension. Not bundled in core.

## Settings

Configure crawler control from **Settings > AI Crawler Control**:

- **Block known crawlers**: Toggle to block or allow each recognized AI crawler token.
- **Extra blocked tokens**: Add custom crawler user-agent tokens to block. Tokens are validated to contain only alphanumeric characters, dots, hyphens, and underscores (max 64 characters).

## Shortcodes

This plugin does not provide shortcodes.

## Compatibility

Works on SQLite and MySQL/MariaDB databases.

## Uninstall

Uninstalling the plugin (Plugins, Delete) permanently removes all stored crawler settings and cleans up related database tables and options.
