<?php
/**
 * Plugin Name: Oxygen 6 viewport-fit=cover
 * Description: Adds viewport-fit=cover to the page's viewport meta tag, so on a landscape iPhone the page runs under the notch instead of being letterboxed in white. Oxygen 6 hardcodes its viewport tag without a filter; this edits that one tag and never adds a second.
 * Author: Henrik Nørgaard Ginnerup
 * License: GPLv2
 * Version: 1.0.0
 * Requires PHP: 7.4
 */

namespace Oxygen6ViewportFitCover;

defined('ABSPATH') || exit;

/*
 * Oxygen prints `<meta name="viewport" ...>` straight from its themeless template, before wp_head(),
 * so there is no hook to change it. This buffers the front-end page and rewrites the first viewport
 * tag in <head>, whatever its attribute order, quoting or existing values: an existing viewport-fit
 * is replaced, otherwise viewport-fit=cover is appended. Only WordPress core hooks are used, so an
 * Oxygen update cannot break it; if a page has no viewport tag in <head>, the page is left untouched.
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
  if (is_feed() || is_robots() || is_trackback())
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
