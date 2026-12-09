# Viewport Fit Cover

Adds `viewport-fit=cover` to the page's existing `<meta name="viewport">` tag, so iPhones in landscape stop showing white bars beside the notch. Made for themes and page builders that print a hardcoded viewport tag with no setting or filter, such as Oxygen 6.

- Edits the first viewport tag in `<head>` only; never adds a second one.
- Core WordPress hooks only. No settings, no database entries, nothing loaded in the browser.
- Filter `viewport_fit_cover_enabled` (bool) turns it off for a request.

Once the page is allowed under the notch, keep content clear of it with `env(safe-area-inset-left)` / `env(safe-area-inset-right)` padding. `readme.txt` (the WordPress.org page) has an example.

## Requirements

WordPress 6.0+, PHP 7.4+.

## Install

Download the zip of the latest release (or `git archive`) and upload it under Plugins → Add New → Upload. A WordPress.org listing will follow.

## Contributing

Bug reports and pull requests are welcome. Please run `php -l` with PHP 7.4 or newer and [Plugin Check](https://wordpress.org/plugins/plugin-check/) before opening a pull request.

Releases are made by the repository owner only: publishing a GitHub release (tag = `Version:` = `Stable tag`, plain `2.0.2`) deploys to WordPress.org after the owner approves it. Contributors and agents prepare the version bump by pull request and never create tags or releases.

## License

GPL-2.0-or-later. See `LICENSE`.
