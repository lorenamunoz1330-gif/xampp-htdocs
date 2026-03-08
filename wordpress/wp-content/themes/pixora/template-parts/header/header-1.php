<?php

/**
 * Template part for displaying header layout one
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package pixora
 */


// main header settings

$pixora_header_sticky = get_theme_mod('pixora_header_sticky', false);
$sticky_id = $pixora_header_sticky ? 'tp-header-sticky' : '';


$header_right_switch = get_theme_mod('header_right_switch', false);
$pixora_header_menu_col = $header_right_switch ? 'col-lg-7 col-md-8 col-5 d-none d-xl-block' : 'col-xl-8 d-none d-xl-block';
$pixora_menu_position = $header_right_switch ? 'text-end mr-85' : 'text-xxl-end mr-0';
?>
<header>

    <div id="<?php echo esc_attr($sticky_id); ?>"
        class="px-header-area px-header-style-black header-transparent px-header-ptb tp-pixora-default-header">
        <div class="container container-1870">
            <div class="row align-items-center">
                <div class="col-lg-4 col-md-3 col-6">
                    <div class="tp-header-logo px-header-logo">
                        <?php pixora_header_logo(); ?>
                    </div>
                </div>
                <div class="<?php echo esc_attr($pixora_header_menu_col); ?>">
                    <div class="px-header-box text-end">
                        <div class="px-header-menu tp-header-dropdown dropdown-white-bg d-none d-lg-block">
                            <div
                                class="px-header-menu tp-header-dropdown px-megamenu-style dropdown-white-bg d-none d-xl-block">
                                <nav class="tp-mobile-menu-active">
                                    <?php pixora_header_menu(); ?>
                                </nav>
                            </div>
                        </div>
                    </div>
                </div>

                <?php if ($header_right_switch): ?>
                    <div class="col-xl-1 col-lg-8 col-md-9 col-6">
                        <div class="px-header-action text-end">
                            <button class="px-header-bar tp-offcanvas-open-btn m-0">
                                <span></span>
                                <span></span>
                            </button>
                        </div>
                    </div>
                <?php endif; ?>

                <?php if (!$header_right_switch): ?>
                    <div class="col-lg-8 col-md-9 col-6">
                        <div class="px-header-action text-end d-xl-none d-block">
                            <button class="px-header-bar tp-offcanvas-open-btn m-0">
                                <span></span>
                                <span></span>
                            </button>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</header>

<?php do_action('pixora_offcanvas_style'); ?>