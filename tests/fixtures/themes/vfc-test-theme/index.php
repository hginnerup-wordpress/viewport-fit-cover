<?php
// A classic theme with its own viewport tag, for tests/ci/run.sh.
?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo('charset'); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<p class="vfc-test">Viewport test page</p>
<?php wp_footer(); ?>
</body>
</html>
