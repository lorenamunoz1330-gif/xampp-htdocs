<?php

/**
 * The template for displaying the footer
 *
 * Contains the closing of the #content div and all content after.
 *
 * @link https://developer.wordpress.org/themes/basics/template-files/#template-partials
 *
 * @package pixora
 */

$pixora_smooth_scroll = get_theme_mod('pixora_theme_smooth_scroll_switch', 'off');

$pixora_smooth_scroll_from_page = function_exists('tpmeta_field') ? tpmeta_field('pixora_smooth_scroll') : NULL;

$enable_smooth_scroll_condition = !empty($pixora_smooth_scroll_from_page) && $pixora_smooth_scroll_from_page == 'default' ? $pixora_smooth_scroll : $pixora_smooth_scroll_from_page;

$enable_smooth_scroll = ($enable_smooth_scroll_condition == 'on') ? true : false;

$pixora_sticky_footer = function_exists('tpmeta_field') ? tpmeta_field('pixora_is_sticky_on') : NULL;

?>

<?php
if ($pixora_sticky_footer == "off") {
    
    do_action('pixora_footer_style');

    if ($enable_smooth_scroll == 'on'): ?>
        </div> <!-- smooth scroll end -->
        </div> <!-- smooth scroll end -->
    <?php endif;

} else { ?>
    </div> <!-- smooth scroll end -->
    </div> <!-- smooth scroll end -->
    <?php
    do_action('pixora_footer_style');
}
?>

<?php wp_footer(); ?>

</body>

</html>