#!/usr/bin/env bash
# Compatibility checks for this plugin. The organisation's shared workflow (hginnerup-wordpress/.github,
# wordpress-compat.yml) runs it on a fresh WordPress with the plugin active:
#   run.sh bare    the default (block) theme: WordPress prints the viewport tag
#   run.sh stack   a classic test theme that prints its own viewport tag
# It uses `wp` (WP-CLI for the test site), `wpci` (page checks, see the shared workflow) and the
# variables WP_DIR, STACK, FIXTURES_DIR and WPCI_TMP.
set -euo pipefail
pages="$WPCI_TMP"
status=0
check() { "$@" || status=1; }
cover='content="width=device-width, initial-scale=1, viewport-fit=cover"'

case "${1:-}" in
  bare)
    echo "Default theme ($(wp theme list --status=active --field=name))"
    check wpci get / "$pages/front-default.html"
    check wpci html "$pages/front-default.html" 'viewport-fit=cover'
    ;;

  stack)
    cp -r "$FIXTURES_DIR/themes/vfc-test-theme" "$WP_DIR/wp-content/themes/"
    wp theme activate vfc-test-theme --quiet
    echo "A theme that prints its own viewport tag"
    check wpci get / "$pages/front.html"
    check wpci html "$pages/front.html" "<meta name=\"viewport\" $cover>" 'Viewport test page'
    # Only the theme's one tag, changed in place.
    count=$(grep -o 'name="viewport"' "$pages/front.html" | wc -l)
    if [ "$count" = 1 ]; then echo "  ok: one viewport tag"; else echo "::error::$count viewport tags"; status=1; fi
    ;;

  *)
    echo "usage: run.sh bare|stack" >&2; exit 2 ;;
esac
exit "$status"
