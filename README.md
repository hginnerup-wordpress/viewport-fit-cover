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

## Automatic tests

`.github/workflows/compat.yml` runs the organisation's shared compatibility workflow ([hginnerup-wordpress/.github](https://github.com/hginnerup-wordpress/.github)):

- **When:** every Monday, on pushes to `main`, on pull requests from branches of this repository (never from forks), and when started by hand under Actions.
- **Weekly:** it compares the newest WordPress with `Tested up to` in `readme.txt`. With nothing new it stops.
- **What:** on a fresh install of the newest WordPress, with the lowest and highest supported PHP: `php -l`, Plugin Check, activation, no PHP warnings or notices from the plugin, and the plugin's own checks in `tests/ci/run.sh`:
- with the default theme, where WordPress prints the viewport tag, and with a test theme that prints its own: the front page's single viewport tag gets `viewport-fit=cover`.
- **On a pass with a newer WordPress:** it commits `Tested up to` to `readme.txt` on `main`. When the plugin is on WordPress.org and nothing but `readme.txt` and `.wordpress-org/` changed since the last release, it sends only `readme.txt` (and the assets) to WordPress.org, from the environment `wordpress-org-readme`. Code and versions only change with a release.
- **On a failure:** it opens an issue named after the WordPress version, or updates the open one.

Tests with licensed packages (Oxygen, ACF Pro) need organisation secrets. Without them those tests are skipped with a note, and `Tested up to` stays as it is. The test files in `tests/` are not part of the plugin package.

## Contributing

Bug reports and pull requests are welcome. Please run `php -l` with PHP 7.4 or newer and [Plugin Check](https://wordpress.org/plugins/plugin-check/) before opening a pull request.

Releases are made by the repository owner only: publishing a GitHub release (tag = `Version:` = `Stable tag`, plain `2.0.2`) deploys to WordPress.org after the owner approves it. Contributors and agents prepare the version bump by pull request and never create tags or releases.

## License

GPL-2.0-or-later. See `LICENSE`.
