=== Viewport Fit Cover ===
Contributors: hginnerup
Tags: viewport, iphone, notch, safe area, oxygen
Requires at least: 6.0
Tested up to: 7.1
Requires PHP: 7.4
Stable tag: 1.1.1
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Adds viewport-fit=cover to the page's viewport tag, so a landscape iPhone shows your page under the notch instead of white bars.

== Description ==

On an iPhone held sideways, Safari keeps a page out of the areas beside the notch and the rounded corners and fills them with white, unless the page's viewport tag says `viewport-fit=cover`.

Many themes and page builders print their viewport tag straight from a template, with no setting or filter to change it. Oxygen 6 is one of them. This plugin edits that one existing tag on the way out:

* It adds `viewport-fit=cover` to the first `<meta name="viewport">` in `<head>`, or replaces an existing `viewport-fit` value.
* It never adds a second viewport tag. A page without one is left untouched.
* Any attribute order and quoting works.
* It uses only WordPress core hooks, so a theme or builder update cannot break it.
* No settings, no database entries, nothing loaded in the browser.

= Keep content clear of the notch =

With `viewport-fit=cover`, backgrounds reach the screen edges, and so does your content unless you pad it. Give full-width rows a horizontal padding that respects the safe areas, for example:

`padding-inline: max(1.5rem, env(safe-area-inset-left), env(safe-area-inset-right));`

= Turn it off for some requests =

`add_filter( 'viewport_fit_cover_enabled', '__return_false' );`

Return false only where you need to, e.g. inside a check for a specific page.

= Development =

Development happens on GitHub: https://github.com/hginnerup-wordpress/viewport-fit-cover. Bug reports and pull requests are welcome.

== Installation ==

1. Install and activate the plugin.
2. Check a page's source: its viewport tag now ends in `viewport-fit=cover`.
3. Add safe-area padding to your layout (see the description).

== Frequently Asked Questions ==

= My theme already sets viewport-fit=cover. =

Then the plugin keeps it as `cover` and changes nothing else. You do not need the plugin.

= Does it work with page caching? =

Yes. The tag is rewritten before the page is cached, so the cached page has it too.

= Does it change the admin, feeds or REST responses? =

No. It runs only for front-end HTML pages.

== Changelog ==

= 1.1.1 =
* Plugin URI points to the source repository. No change in behaviour.

= 1.1.0 =
* First public release. Works with any theme that prints a viewport tag, not only Oxygen 6.
* New filter `viewport_fit_cover_enabled`.
