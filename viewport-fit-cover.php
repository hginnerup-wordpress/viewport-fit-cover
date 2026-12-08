<?php
/**
 * Plugin Name:       Viewport Fit Cover
 * Plugin URI:        https://github.com/hginnerup-wordpress/viewport-fit-cover
 * Description:       Adds viewport-fit=cover to the page's existing viewport meta tag, so on a landscape iPhone the page runs under the notch instead of being letterboxed in white. Works with themes and page builders that print a hardcoded viewport tag, such as Oxygen 6.
 * Version:           1.1.1
 * Requires at least: 6.0
 * Requires PHP:      7.4
 * Author:            Henrik Nørgaard Ginnerup
 * License:           GPL-2.0-or-later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       viewport-fit-cover
 */

namespace ViewportFitCover;

defined('ABSPATH') || exit;

/*
 * Many themes and page builders (Oxygen 6 among them) print `<meta name="viewport" ...>` straight from
 * their template, before wp_head(), so there is no hook to change it. This buffers the front-end page
 * and rewrites the first viewport tag in <head>, whatever its attribute order, quoting or existing
 * values: an existing viewport-fit is replaced, otherwise viewport-fit=cover is appended. Only
 * WordPress core hooks are used, so a theme or builder update cannot break it; a page without a
 * viewport tag in <head> is left untouched. Turn it off for a request with:
 * add_filter('viewport_fit_cover_enabled', '__return_false');
 *
 * With viewport-fit=cover the content must keep clear of the notch itself, e.g. horizontal padding of
 * max(<gutter>, env(safe-area-inset-left), env(safe-area-inset-right)).
 */
const TAG = '/<meta\b(?=[^>]*\bname\s*=\s*(?:"viewport"|\'viewport\'|viewport(?=[\s\/>])))[^>]*>/i';
const CONTENT = '/(\bcontent\s*=\s*)(["\'])(.*?)\2/is';

function add_cover(string $content): string
{
  $parts = array_filter(array_map('trim', explode(',', $content)), fn($part) => $part !== '' && stripos($part, 'viewport-fit') !== 0);
  $parts[] = 'viewport-fit=cover';
  return implode(', ', $parts);
}

function rewrite_tag(array $tag): string
{
  return preg_replace_callback(CONTENT, fn($m) => $m[1] . $m[2] . esc_attr(add_cover(html_entity_decode($m[3], ENT_QUOTES))) . $m[2], $tag[0], 1);
}

function is_html_response(): bool
{
  foreach (headers_list() as $header)
    if (stripos($header, 'content-type:') === 0)
      return stripos($header, 'text/html') !== false;
  return true;
}

add_action('template_redirect', function () {
  // phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedHooknameFound -- viewport_fit_cover_ is the plugin's slug as prefix.
  if (is_feed() || is_robots() || is_trackback() || !apply_filters('viewport_fit_cover_enabled', true))
    return;
  $done = false;
  ob_start(function ($html) use (&$done) {
    // A partial flush only matters for the chunk that holds </head>; later chunks pass through.
    if ($done || !is_string($html) || !is_html_response() || ($end = stripos($html, '</head>')) === false)
      return $html;
    $done = true;
    $head = preg_replace_callback(TAG, __NAMESPACE__ . '\\rewrite_tag', substr($html, 0, $end), 1);
    return $head === null ? $html : $head . substr($html, $end);
  });
}, PHP_INT_MAX);
