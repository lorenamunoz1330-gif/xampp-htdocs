<?php


new \Kirki\Panel(
    'pixora_panel',
    [
        'priority' => 10,
        'title' => esc_html__('Pixora Customizer', 'pixora'),
        'description' => esc_html__('pixora Theme Customizer.', 'pixora'),
    ]
);

function pixora_theme_settings()
{

    new \Kirki\Section(
        'pixora_theme_settings_section',
        [
            'title' => esc_html__('Theme Settings', 'pixora'),
            'description' => esc_html__('Theme Controls.', 'pixora'),
            'panel' => 'pixora_panel',
            'priority' => 100,
        ]
    );

    new \Kirki\Field\Checkbox_Switch(
        [
            'settings' => 'pixora_header_sticky',
            'label' => esc_html__('Header Sticky Switcher', 'pixora'),
            'description' => esc_html__('Header Sticky On/Off', 'pixora'),
            'section' => 'pixora_theme_settings_section',
            'default' => 'off',
            'choices' => [
                'on' => esc_html__('Enable', 'pixora'),
                'off' => esc_html__('Disable', 'pixora'),
            ],
        ]
    );

    new \Kirki\Field\Checkbox_Switch(
        [
            'settings' => 'pixora_theme_smooth_scroll_switch',
            'label' => esc_html__('Smooth Scroll Switcher', 'pixora'),
            'description' => esc_html__('Smooth Scroll On/Off', 'pixora'),
            'section' => 'pixora_theme_settings_section',
            'default' => 'off',
            'choices' => [
                'on' => esc_html__('Enable', 'pixora'),
                'off' => esc_html__('Disable', 'pixora'),
            ],
        ]
    );
       new \Kirki\Field\Checkbox_Switch(
        [
            'settings' => 'pixora_theme_blur_overlay_switch',
            'label' => esc_html__('Blur Overlay Switcher', 'pixora'),
            'description' => esc_html__('Smooth Scroll On/Off', 'pixora'),
            'section' => 'pixora_theme_settings_section',
            'default' => 'off',
            'choices' => [
                'on' => esc_html__('Enable', 'pixora'),
                'off' => esc_html__('Disable', 'pixora'),
            ],
        ]
    );



    new \Kirki\Field\Checkbox_Switch(
        [
            'settings' => 'pixora_theme_magic_cursor_switch',
            'label' => esc_html__('Magic Cursor Switcher', 'pixora'),
            'description' => esc_html__('Smooth Scroll On/Off', 'pixora'),
            'section' => 'pixora_theme_settings_section',
            'default' => 'off',
            'choices' => [
                'on' => esc_html__('Enable', 'pixora'),
                'off' => esc_html__('Disable', 'pixora'),
            ],
        ]
    );

    new \Kirki\Field\Color(
        [
            'settings' => 'pixora_theme_magic_cursor_small_pointer',
            'label' => __('Small Pointer Color', 'pixora'),
            'description' => esc_html__('Select Color For Small Pointer', 'pixora'),
            'section' => 'pixora_theme_settings_section',
            'default' => '#000000',
            'active_callback' => [
                [
                    'setting' => 'pixora_theme_magic_cursor_switch',
                    'operator' => '==',
                    'value' => true,
                ]
            ]
        ]
    );

    new \Kirki\Field\Color(
        [
            'settings' => 'pixora_theme_magic_cursor_big_pointer',
            'label' => __('Big Pointer Color', 'pixora'),
            'description' => esc_html__('Select Color For Big Pointer', 'pixora'),
            'section' => 'pixora_theme_settings_section',
            'default' => '#ffffff',
            'active_callback' => [
                [
                    'setting' => 'pixora_theme_magic_cursor_switch',
                    'operator' => '==',
                    'value' => true,
                ]
            ]
        ]
    );
    new \Kirki\Field\Color(
        [
            'settings' => 'pixora_theme_magic_cursor_text_color',
            'label' => __('Text Color', 'pixora'),
            'description' => esc_html__('Select Color For Big Pointer', 'pixora'),
            'section' => 'pixora_theme_settings_section',
            'default' => '#000000',
            'active_callback' => [
                [
                    'setting' => 'pixora_theme_magic_cursor_switch',
                    'operator' => '==',
                    'value' => true,
                ]
            ]
        ]
    );


}
pixora_theme_settings();


function pixora_header_settings()
{

    new \Kirki\Section(
        'header_main_section',
        [
            'title' => esc_html__('Header Main Settings', 'pixora'),
            'description' => esc_html__('Header Main Controls.', 'pixora'),
            'panel' => 'pixora_panel',
            'priority' => 101,
        ]
    );

    new \Kirki\Field\Checkbox_Switch(
        [
            'settings' => 'pixora_header_elementor_switch',
            'label' => esc_html__('Header Custom/Elementor Switch', 'pixora'),
            'description' => esc_html__('Header Custom/Elementor On/Off', 'pixora'),
            'section' => 'header_main_section',
            'default' => 'off',
            'choices' => [
                'on' => esc_html__('Enable', 'pixora'),
                'off' => esc_html__('Disable', 'pixora'),
            ],
        ]
    );

    new \Kirki\Field\Radio_Image(
        [
            'settings' => 'header_layout_custom',
            'label' => esc_html__('Chose Header Style', 'pixora'),
            'section' => 'header_main_section',
            'priority' => 10,
            'choices' => [
                'header_1' => get_template_directory_uri() . '/inc/img/header/header-1.jpg',
            ],
            'default' => 'header_1',
            'active_callback' => [
                [
                    'setting' => 'pixora_header_elementor_switch',
                    'operator' => '==',
                    'value' => false
                ]
            ]
        ]
    );

    $header_buildertype = array(
        'post_type' => 'tp-header',
        'posts_per_page' => -1,
    );
    $header_buildertype_loop = get_posts($header_buildertype);

    $header_post_obj_arr = array();
    foreach ($header_buildertype_loop as $post) {
        $header_post_obj_arr[$post->ID] = $post->post_title;
    }

    wp_reset_query();


    new \Kirki\Field\Select(
        [
            'settings' => 'pixora_header_templates',
            'label' => esc_html__('Elementor Header Template', 'pixora'),
            'section' => 'header_main_section',
            'placeholder' => esc_html__('Choose an option', 'pixora'),
            'choices' => $header_post_obj_arr,
            'active_callback' => [
                [
                    'setting' => 'pixora_header_elementor_switch',
                    'operator' => '==',
                    'value' => true
                ]
            ]
        ]
    );

    new \Kirki\Field\Checkbox_Switch(
        [
            'settings' => 'header_right_switch',
            'label' => esc_html__('Header Right Switch', 'pixora'),
            'description' => esc_html__('Header Right On/Off', 'pixora'),
            'section' => 'header_main_section',
            'default' => 'off',
            'choices' => [
                'on' => esc_html__('Enable', 'pixora'),
                'off' => esc_html__('Disable', 'pixora'),
            ],
        ]
    );

}
pixora_header_settings();

function pixora_logo_settings()
{
    // header_logo_section section 
    new \Kirki\Section(
        'header_logo_section',
        [
            'title' => esc_html__('Header Logo', 'pixora'),
            'description' => esc_html__('Header Logo Settings.', 'pixora'),
            'panel' => 'pixora_panel',
            'priority' => 101,
        ]
    );

    // header_logo_section section 
    new \Kirki\Field\Image(
        [
            'settings' => 'header_logo_black',
            'label' => esc_html__('Header Logo', 'pixora'),
            'description' => esc_html__('Theme Default/Primary Logo Here', 'pixora'),
            'section' => 'header_logo_section',
            'default' => get_template_directory_uri() . '/assets/img/logo/logo.png',
        ]
    );

    new \Kirki\Field\Dimension(
        [
            'settings' => 'pixora_header_logo_width',
            'label' => __('Logo Width', 'pixora'),
            'section' => 'header_logo_section',
            'responsive' => true,
            'default' => [
                'desktop' => [
                    'width' => '120px',
                ],
                'tablet' => [
                    'width' => '90px',
                ],
                'mobile' => [
                    'width' => '85px',
                ],
            ],
            'output' => [
                [
                    'element' => '.tp-logo img',
                    'property' => 'width',
                    'value_pattern' => '$ !important',
                    'media_query' => [
                        'desktop' => '@media (min-width: 1024px)',
                        'tablet' => '@media (min-width: 768px) and (max-width: 1023px)',
                        'mobile' => '@media (max-width: 767px)',
                    ],
                ],
            ],
        ]
    );
}
pixora_logo_settings();


function pixora_offcanvas_settings()
{

    new \Kirki\Section(
        'pixora_offcanvas_section',
        [
            'title' => esc_html__('Offcanvas Settings', 'pixora'),
            'description' => esc_html__('Offcanvas Controls.', 'pixora'),
            'panel' => 'pixora_panel',
            'priority' => 102,
        ]
    );

    new \Kirki\Field\Image(
        [
            'settings' => 'pixora_offcanvas_logo',
            'label' => esc_html__('Offcanvas Logo', 'pixora'),
            'section' => 'pixora_offcanvas_section',
            'default' => get_template_directory_uri() . '/assets/img/logo/logo.png',
            'priority' => 10,
        ]
    );

    new \Kirki\Field\Dimension(
        [
            'settings' => 'pixora_offcanvas_logo_width',
            'label' => __('Logo Width', 'pixora'),
            'section' => 'pixora_offcanvas_section',
            'responsive' => true,
            'default' => [
                'desktop' => '135px',
                'tablet' => '135px',
                'mobile' => '135px',
            ],
            'output' => [
                [
                    'element' => '.tp-offcanvas-logo img',
                    'property' => 'width',
                    'value_pattern' => '$',
                    'media_query' => [
                        'desktop' => '@media (min-width: 1024px)',
                        'tablet' => '@media (min-width: 768px) and (max-width: 1023px)',
                        'mobile' => '@media (max-width: 767px)',
                    ],
                ],
            ],
        ]
    );

    new \Kirki\Field\Checkbox_Switch(
        [
            'settings' => 'pixora_offcanvas_content_switch',
            'label' => esc_html__('Offcanvas Content Switch', 'pixora'),
            'description' => esc_html__('Offcanvas Content On/Off', 'pixora'),
            'section' => 'pixora_offcanvas_section',
            'default' => 'off',
            'choices' => [
                'on' => esc_html__('Enable', 'pixora'),
                'off' => esc_html__('Disable', 'pixora'),
            ],
        ]
    );

    new \Kirki\Field\Text(
        [
            'settings' => 'pixora_offcanvas_title',
            'label' => esc_html__('Offcanvas Title', 'pixora'),
            'section' => 'pixora_offcanvas_section',
            'default' => esc_html__('Hello There!', 'pixora'),
            'priority' => 10,
            'active_callback' => [
                [
                    'setting' => 'pixora_offcanvas_content_switch',
                    'operator' => '==',
                    'value' => true
                ]
            ]
        ]
    );

    new \Kirki\Field\Textarea(
        [
            'settings' => 'pixora_offcanvas_content',
            'label' => esc_html__('Offcanvas Content', 'pixora'),
            'section' => 'pixora_offcanvas_section',
            'default' => esc_html__('Lorem ipsum dolor sit amet, consectetur adipiscing elit, ', 'pixora'),
            'priority' => 10,
            'active_callback' => [
                [
                    'setting' => 'pixora_offcanvas_content_switch',
                    'operator' => '==',
                    'value' => true
                ]
            ]
        ]
    );
}

pixora_offcanvas_settings();

function pixora_back_to_top_section()
{

    new \Kirki\Section(
        'back_to_top_section',
        [
            'title' => esc_html__('Back To Top Settings', 'pixora'),
            'description' => esc_html__('Back To Top Controls.', 'pixora'),
            'panel' => 'pixora_panel',
            'priority' => 103,
        ]
    );

    new \Kirki\Field\Checkbox_Switch(
        [
            'settings' => 'pixora_backtotop_switch',
            'label' => esc_html__('Back To Top Switch', 'pixora'),
            'description' => esc_html__('Back To Top On/Off', 'pixora'),
            'section' => 'back_to_top_section',
            'default' => 'off',
            'choices' => [
                'on' => esc_html__('Enable', 'pixora'),
                'off' => esc_html__('Disable', 'pixora'),
            ],
        ]
    );

    new \Kirki\Field\Color(
        [
            'settings' => 'back_to_top_bg',
            'label' => __('Back To Top BG Color', 'pixora'),
            'description' => esc_html__('You can change Back To Top bg color from here.', 'pixora'),
            'section' => 'back_to_top_section',
            'default' => '#fff',
            'output' => [
                [
                    'element' => '.back-to-top-btn',
                    'property' => 'background',
                ],
            ],
            'active_callback' => [
                [
                    'setting' => 'pixora_backtotop_switch',
                    'operator' => '==',
                    'value' => true
                ]
            ]
        ]
    );

    new \Kirki\Field\Color(
        [
            'settings' => 'back_to_top_icon_color',
            'label' => __('Back To Top Icon Color', 'pixora'),
            'description' => esc_html__('You can change Back To Top icon color from here.', 'pixora'),
            'section' => 'back_to_top_section',
            'default' => '#141414',
            'output' => [
                [
                    'element' => '.back-to-top-btn',
                    'property' => 'color',
                ],
            ],
            'active_callback' => [
                [
                    'setting' => 'pixora_backtotop_switch',
                    'operator' => '==',
                    'value' => true
                ]
            ]
        ]
    );
}
pixora_back_to_top_section();


function pixora_preloader_settings()
{

    new \Kirki\Section(
        'preloader_section',
        [
            'title' => esc_html__('Preloader Settings', 'pixora'),
            'description' => esc_html__('Preloader Controls.', 'pixora'),
            'panel' => 'pixora_panel',
            'priority' => 104,
        ]
    );

    new \Kirki\Field\Checkbox_Switch(
        [
            'settings' => 'pixora_preloader_switch',
            'label' => esc_html__('Preloader Switch', 'pixora'),
            'description' => esc_html__('Preloader On/Off', 'pixora'),
            'section' => 'preloader_section',
            'default' => 'off',
            'choices' => [
                'on' => esc_html__('Enable', 'pixora'),
                'off' => esc_html__('Disable', 'pixora'),
            ],
        ]
    );

    new \Kirki\Field\Background(
        [
            'settings' => 'pixora_preloader_loading_bg',
            'label' => __('Background', 'pixora'),
            'description' => esc_html__('Background conrols are pretty complex! (but useful if used properly)', 'pixora'),
            'section' => 'preloader_section',
            'default' => [
                'background-color' => '#E11010',
                'background-image' => '',
                'background-repeat' => 'repeat',
                'background-position' => 'center center',
                'background-size' => 'cover',
                'background-attachment' => 'scroll',
            ],
            'transport' => 'auto',
            'output' => [
                [
                    'element' => '#preloader, .loader__wrapper ',
                ],
            ],
            'active_callback' => [
                [
                    'setting' => 'pixora_preloader_switch',
                    'operator' => '==',
                    'value' => true
                ]
            ],
        ]
    );

    new \Kirki\Field\Typography(
        [
            'settings' => 'preloader_typography_desktop',
            'label' => esc_html__('Typography Control', 'pixora'),
            'description' => esc_html__('Set typography for desktop', 'pixora'),
            'section' => 'preloader_section',
            'priority' => 10,
            'transport' => 'auto',
            'default' => [
                'font-family' => '',
                'variant' => '',
                'color' => '#fff',
                'font-size' => '',
                'line-height' => '',
            ],
            'active_callback' => [
                [
                    'setting' => 'pixora_preloader_switch',
                    'operator' => '==',
                    'value' => true
                ]
            ],
            'output' => [
                [
                    'element' => '.loader__count span',
                ],
            ],
        ]
    );
}

pixora_preloader_settings();



function pixora_breadcrumb_settings()
{

    new \Kirki\Section(
        'pixora_breadcrumb_section',
        [
            'title' => esc_html__('Breadcrumb Settings', 'pixora'),
            'description' => esc_html__('Breadcrumb Settings.', 'pixora'),
            'panel' => 'pixora_panel',
            'priority' => 105,
        ]
    );

    new \Kirki\Field\Checkbox_Switch(
        [
            'settings' => 'breadcrumb_switch',
            'label' => esc_html__('Show Breadcrumb Globally', 'pixora'),
            'description' => esc_html__('Breadcrumb On/Off', 'pixora'),
            'section' => 'pixora_breadcrumb_section',
            'default' => true,
            'choices' => [
                'on' => esc_html__('Show', 'pixora'),
                'off' => esc_html__('Hide', 'pixora'),
            ],

        ]
    );

    new \Kirki\Field\Checkbox_Switch(
        [
            'settings' => 'pixora_breadcrumb_elementor_switch',
            'label' => esc_html__('Breadcrumb Custom/Elementor Switch', 'pixora'),
            'description' => esc_html__('Breadcrumb Custom/Elementor On/Off', 'pixora'),
            'section' => 'pixora_breadcrumb_section',
            'default' => 'off',
            'choices' => [
                'on' => esc_html__('Enable', 'pixora'),
                'off' => esc_html__('Disable', 'pixora'),
            ],
        ]
    );

    $breadcrumb_buildertype = array(
        'post_type' => 'tp-breadcrumb',
        'posts_per_page' => -1,
    );
    $breadcrumb_buildertype_loop = get_posts($breadcrumb_buildertype);

    $breadcrumb_post_obj_arr = array();
    foreach ($breadcrumb_buildertype_loop as $post) {
        $breadcrumb_post_obj_arr[$post->ID] = $post->post_title;
    }

    wp_reset_query();

    new \Kirki\Field\Select(
        [
            'settings' => 'pixora_breadcrumb_templates_kirki',
            'label' => esc_html__('Elementor Breadcrumb Template', 'pixora'),
            'section' => 'pixora_breadcrumb_section',
            'placeholder' => esc_html__('Choose an option', 'pixora'),
            'choices' => $breadcrumb_post_obj_arr,
            'active_callback' => [
                [
                    'setting' => 'pixora_breadcrumb_elementor_switch',
                    'operator' => '==',
                    'value' => true
                ]
            ]
        ]
    );


    new \Kirki\Field\Radio_Image(
        [
            'settings' => 'breadcrumb_layout',
            'label' => esc_html__('Choose Default Breadcrumb', 'pixora'),
            'description' => esc_html__('Choose Breadcrumb For Single Blog Post page', 'pixora'),
            'section' => 'pixora_breadcrumb_section',
            'priority' => 10,
            'choices' => [
                'breadcrumb_1' => get_template_directory_uri() . '/inc/img/breadcrumb/b-1.jpg',
            ],
            'default' => 'breadcrumb_1',
            'active_callback' => [
                [
                    'setting' => 'pixora_breadcrumb_elementor_switch',
                    'operator' => '==',
                    'value' => false
                ]
            ]
        ]
    );

    new \Kirki\Field\Radio_Buttonset(
        [
            'settings' => 'breadcrumb_typography_responsive_control',
            'label' => esc_html__('Typography Control', 'pixora'),
            'section' => 'pixora_breadcrumb_section',
            'default' => 'desktop',
            'priority' => 10,
            'choices' => [
                'desktop' => esc_html__('Desktop', 'pixora'),
                'tablet' => esc_html__('Tablet', 'pixora'),
                'mobile' => esc_html__('Mobile', 'pixora'),
            ],
        ]
    );

    new \Kirki\Field\Typography(
        [
            'settings' => 'breadcrumb_typography_desktop',
            'label' => esc_html__('Typography Control', 'pixora'),
            'description' => esc_html__('Set typography for desktop', 'pixora'),
            'section' => 'pixora_breadcrumb_section',
            'priority' => 10,
            'transport' => 'auto',
            'default' => [
                'font-family' => '',
                'variant' => '',
                'color' => '#1E1E1E',
                'font-size' => '',
                'line-height' => '',
            ],
            'active_callback' => [
                [
                    'setting' => 'breadcrumb_typography_responsive_control',
                    'operator' => '==',
                    'value' => 'desktop'
                ]
            ],
            'output' => [
                [
                    'element' => '.tp-breadcrumb-title',
                ],
            ],
        ]
    );

    new \Kirki\Field\Typography(
        [
            'settings' => 'breadcrumb_typography_tablet',
            'label' => esc_html__('Typography Control', 'pixora'),
            'description' => esc_html__('Set typography for tablet', 'pixora'),
            'section' => 'pixora_breadcrumb_section',
            'priority' => 10,
            'transport' => 'auto',
            'default' => [
                'font-family' => '',
                'variant' => '',
                'color' => '#1E1E1E',
                'font-size' => '',
                'line-height' => '',
            ],
            'active_callback' => [
                [
                    'setting' => 'breadcrumb_typography_responsive_control',
                    'operator' => '==',
                    'value' => 'tablet'
                ]
            ],
            'output' => [
                [
                    'element' => '.tp-breadcrumb-title',
                ],
            ],
        ]
    );

    new \Kirki\Field\Typography(
        [
            'settings' => 'breadcrumb_typography_mobile',
            'label' => esc_html__('Typography Control', 'pixora'),
            'description' => esc_html__('Set typography for mobile', 'pixora'),
            'section' => 'pixora_breadcrumb_section',
            'priority' => 10,
            'transport' => 'auto',
            'default' => [
                'font-family' => '',
                'variant' => '',
                'color' => '#1E1E1E',
                'font-size' => '',
                'line-height' => '',
            ],
            'active_callback' => [
                [
                    'setting' => 'breadcrumb_typography_responsive_control',
                    'operator' => '==',
                    'value' => 'mobile'
                ]
            ],
            'output' => [
                [
                    'element' => '.tp-breadcrumb-title',
                ],
            ],
        ]
    );


    new \Kirki\Field\Background(
        [
            'settings' => 'breadcrumb_background_setting',
            'label' => esc_html__('Breadcrumb Background', 'pixora'),
            'description' => esc_html__('Background conrols for breadcrumb', 'pixora'),
            'section' => 'pixora_breadcrumb_section',
            'default' => [
                'background-color' => '#0E0F11',
                'background-image' => '',
                'background-repeat' => 'no-repeat',
                'background-position' => 'center center',
                'background-size' => 'cover',
                'background-attachment' => 'scroll',
            ],
            'transport' => 'auto',
            'output' => [
                [
                    'element' => '.tp-custom-breadcrumb-bg',
                ],
            ],
        ]
    );

    new \Kirki\Field\Dimensions(
        [
            'settings' => 'pixora_breadcrumb_padding',
            'label' => __('Padding', 'pixora'),
            'section' => 'pixora_breadcrumb_section',
            'responsive' => true,
            'default' => [
                'desktop' => [
                    'padding-top' => '180px',
                    'padding-bottom' => '20px',
                ],
                'tablet' => [
                    'padding-top' => '160px',
                    'padding-bottom' => '10px',
                ],
                'mobile' => [
                    'padding-top' => '150px',
                    'padding-bottom' => '10px',
                ],
            ],
            'output' => [
                [
                    'element' => '.tp-breadcrumb-space',
                    'media_query' => [
                        'desktop' => '@media (min-width: 1024px)',
                        'tablet' => '@media (min-width: 768px) and (max-width: 1023px)',
                        'mobile' => '@media (max-width: 767px)',
                    ],
                ],
            ],
        ]
    );
}
pixora_breadcrumb_settings();

function pixora_blog_settings()
{
    // blog_section section 
    new \Kirki\Section(
        'blog_section',
        [
            'title' => esc_html__('Blog Settings', 'pixora'),
            'description' => esc_html__('Blog Section Settings.', 'pixora'),
            'panel' => 'pixora_panel',
            'priority' => 106,
        ]
    );


    new \Kirki\Field\Radio_Image(
        [
            'settings' => 'pixora_blog_single_layout',
            'label' => esc_html__('Choose Blog Layout', 'pixora'),
            'section' => 'blog_section',
            'priority' => 10,
            'choices' => [
                'blog_single_default' => get_template_directory_uri() . '/inc/img/blog/blog-standard.jpg',
                'blog_single_full_width' => get_template_directory_uri() . '/inc/img/blog/blog-classic.jpg',
            ],
            'default' => 'blog_single_default',
        ]
    );

    new \Kirki\Field\Radio_Buttonset(
        [
            'settings' => 'pixora_blog_sidebar_system',
            'label' => esc_html__('Sidebar Controls', 'pixora'),
            'section' => 'blog_section',
            'default' => 'right',
            'priority' => 10,
            'choices' => [
                'right' => esc_html__('Right', 'pixora'),
                'left' => esc_html__('Left', 'pixora'),
                'no_sidebar' => esc_html__('No Sidebar', 'pixora'),
            ],
            'active_callback' => [
                [
                    'setting' => 'pixora_blog_single_layout',
                    'operator' => '==',
                    'value' => 'blog_single_default'
                ]
            ],
        ]
    );

    // blog_section BTN 
    new \Kirki\Field\Checkbox_Switch(
        [
            'settings' => 'pixora_blog_button',
            'label' => esc_html__('Blog Read more Button On/Off', 'pixora'),
            'section' => 'blog_section',
            'default' => true,
            'priority' => 10,

        ]
    );

    // blog_section BTN text
    new \Kirki\Field\Text(
        [
            'settings' => 'pixora_blog_button_text',
            'label' => esc_html__('Button Text', 'pixora'),
            'section' => 'blog_section',
            'default' => esc_html__('Read More', 'pixora'),
            'priority' => 10,
            'active_callback' => [
                [
                    'setting' => 'pixora_blog_button',
                    'operator' => '==',
                    'value' => true
                ]
            ],
        ]
    );

    // blog_section category Meta 
    new \Kirki\Field\Checkbox_Switch(
        [
            'settings' => 'pixora_blog_cat',
            'label' => esc_html__('Blog Category Meta On/Off', 'pixora'),
            'section' => 'blog_section',
            'default' => true,
            'priority' => 10,
        ]
    );

    // blog_section Author Meta 
    new \Kirki\Field\Checkbox_Switch(
        [
            'settings' => 'pixora_blog_author',
            'label' => esc_html__('Blog Author Meta On/Off', 'pixora'),
            'section' => 'blog_section',
            'default' => true,
            'priority' => 10,
        ]
    );

    new \Kirki\Field\Checkbox_Switch(
        [
            'settings' => 'pixora_blog_date',
            'label' => esc_html__('Blog Date Meta On/Off', 'pixora'),
            'section' => 'blog_section',
            'default' => true,
            'priority' => 10,
        ]
    );

    new \Kirki\Field\Checkbox_Switch(
        [
            'settings' => 'pixora_blog_tags',
            'label' => esc_html__('Blog Tags Meta On/Off', 'pixora'),
            'section' => 'blog_section',
            'default' => true,
            'priority' => 10,
        ]
    );

    new \Kirki\Field\Checkbox_Switch(
        [
            'settings' => 'pixora_blog_single_social',
            'label' => esc_html__('Single Blog Social Share', 'pixora'),
            'section' => 'blog_section',
            'default' => false,
            'priority' => 10,
        ]
    );
}
pixora_blog_settings();

function error_404_section()
{
    // 404_section section 
    new \Kirki\Section(
        'error_404_section',
        [
            'title' => esc_html__('404 Page', 'pixora'),
            'description' => esc_html__('404 Page Settings.', 'pixora'),
            'panel' => 'pixora_panel',
            'priority' => 107,
        ]
    );

    new \Kirki\Field\Image(
        [
            'settings' => 'pixora_error_thumb',
            'label' => esc_html__('Error Image', 'pixora'),
            'description' => esc_html__('rror Image Here', 'pixora'),
            'section' => 'error_404_section',
            'default' => get_template_directory_uri() . '/assets/img/error/error.png',
        ]
    );

    // 404_section 
    new \Kirki\Field\Text(
        [
            'settings' => 'pixora_error_title',
            'label' => esc_html__('Not Found Title', 'pixora'),
            'section' => 'error_404_section',
            'default' => "Oops!",
            'priority' => 10,
        ]
    );
    new \Kirki\Field\Text(
        [
            'settings' => 'pixora_error_title_sm',
            'label' => esc_html__('Something went Wrong...', 'pixora'),
            'section' => 'error_404_section',
            'default' => "Oops! Page not found",
            'priority' => 10,
        ]
    );

    // 404_section description
    new \Kirki\Field\Textarea(
        [
            'settings' => 'pixora_error_desc',
            'label' => esc_html__('Not Found description', 'pixora'),
            'section' => 'error_404_section',
            'default' => "Sorry, we couldn\'t find your page.",
            'priority' => 10,
        ]
    );

    // 404_section description
    new \Kirki\Field\Text(
        [
            'settings' => 'pixora_error_link_text',
            'label' => esc_html__('Error Link Text', 'pixora'),
            'section' => 'error_404_section',
            'default' => "Back To Home",
            'priority' => 10,
        ]
    );
}
error_404_section();

function full_site_typography()
{
    new \Kirki\Section(
        'full_site_typography',
        [
            'title' => esc_html__('Typography', 'pixora'),
            'description' => esc_html__('Typography Settings.', 'pixora'),
            'panel' => 'pixora_panel',
            'priority' => 190,
        ]
    );

    new \Kirki\Field\Typography(
        [
            'settings' => 'full_site_typography_settings_h1',
            'label' => esc_html__('H1 Typography Control', 'pixora'),
            'description' => esc_html__('The full set of options.', 'pixora'),
            'section' => 'full_site_typography',
            'priority' => 10,
            'transport' => 'auto',
            'default' => [
                'font-family' => '',
                'variant' => '',
                'color' => '',
                'font-size' => '',
                'line-height' => '',
                'text-align' => '',
            ],
            'output' => [
                [
                    'element' => 'h1',
                ],
            ],
        ]
    );

    new \Kirki\Field\Typography(
        [
            'settings' => 'full_site_typography_settings_h2',
            'label' => esc_html__('H2 Typography Control', 'pixora'),
            'description' => esc_html__('The full set of options.', 'pixora'),
            'section' => 'full_site_typography',
            'priority' => 10,
            'transport' => 'auto',
            'default' => [
                'font-family' => '',
                'variant' => '',
                'color' => '',
                'font-size' => '',
                'line-height' => '',
                'text-align' => '',
            ],
            'output' => [
                [
                    'element' => 'h2',
                ],
            ],
        ]
    );

    new \Kirki\Field\Typography(
        [
            'settings' => 'full_site_typography_settings_h3',
            'label' => esc_html__('H3 Typography Control', 'pixora'),
            'description' => esc_html__('The full set of options.', 'pixora'),
            'section' => 'full_site_typography',
            'priority' => 10,
            'transport' => 'auto',
            'default' => [
                'font-family' => '',
                'variant' => '',
                'color' => '',
                'font-size' => '',
                'line-height' => '',
                'text-align' => '',
            ],
            'output' => [
                [
                    'element' => 'h3',
                ],
            ],
        ]
    );

    new \Kirki\Field\Typography(
        [
            'settings' => 'full_site_typography_settings_h4',
            'label' => esc_html__('H4 Typography Control', 'pixora'),
            'description' => esc_html__('The full set of options.', 'pixora'),
            'section' => 'full_site_typography',
            'priority' => 10,
            'transport' => 'auto',
            'default' => [
                'font-family' => '',
                'variant' => '',
                'color' => '',
                'font-size' => '',
                'line-height' => '',
                'text-align' => '',
            ],
            'output' => [
                [
                    'element' => 'h4',
                ],
            ],
        ]
    );

    new \Kirki\Field\Typography(
        [
            'settings' => 'full_site_typography_settings_h5',
            'label' => esc_html__('H5 Typography Control', 'pixora'),
            'description' => esc_html__('The full set of options.', 'pixora'),
            'section' => 'full_site_typography',
            'priority' => 10,
            'transport' => 'auto',
            'default' => [
                'font-family' => '',
                'variant' => '',
                'color' => '',
                'font-size' => '',
                'line-height' => '',
                'text-align' => '',
            ],
            'output' => [
                [
                    'element' => 'h5',
                ],
            ],
        ]
    );

    new \Kirki\Field\Typography(
        [
            'settings' => 'full_site_typography_settings_h6',
            'label' => esc_html__('H6 Typography Control', 'pixora'),
            'description' => esc_html__('The full set of options.', 'pixora'),
            'section' => 'full_site_typography',
            'priority' => 10,
            'transport' => 'auto',
            'default' => [
                'font-family' => '',
                'variant' => '',
                'color' => '',
                'font-size' => '',
                'line-height' => '',
                'text-align' => '',
            ],
            'output' => [
                [
                    'element' => 'h6',
                ],
            ],
        ]
    );

    new \Kirki\Field\Typography(
        [
            'settings' => 'full_site_typography_settings_body',
            'label' => esc_html__('Body Typography Control', 'pixora'),
            'description' => esc_html__('The full set of options.', 'pixora'),
            'section' => 'full_site_typography',
            'priority' => 10,
            'transport' => 'auto',
            'default' => [
                'font-family' => '',
                'variant' => '',
                'color' => '',
                'font-size' => '',
                'line-height' => '',
                'text-align' => '',
            ],
            'output' => [
                [
                    'element' => 'body',
                ],
            ],
        ]
    );

    new \Kirki\Field\Typography(
        [
            'settings' => 'full_site_typography_settings_p',
            'label' => esc_html__('Paragraph Typography Control', 'pixora'),
            'description' => esc_html__('The full set of options.', 'pixora'),
            'section' => 'full_site_typography',
            'priority' => 10,
            'transport' => 'auto',
            'default' => [
                'font-family' => '',
                'variant' => '',
                'color' => '',
                'font-size' => '',
                'line-height' => '',
                'text-align' => '',
            ],
            'output' => [
                [
                    'element' => 'p',
                ],
            ],
        ]
    );
}
full_site_typography();

function pixora_footer_settings()
{

    new \Kirki\Section(
        'pixora_footer_section',
        [
            'title' => esc_html__('Footer', 'pixora'),
            'description' => esc_html__('Footer Settings.', 'pixora'),
            'panel' => 'pixora_panel',
            'priority' => 190,
        ]
    );
    
    new \Kirki\Field\Checkbox_Switch(
        [
            'settings' => 'pixora_footer_elementor_switch',
            'label' => esc_html__('Footer Custom/Elementor Switch', 'pixora'),
            'description' => esc_html__('Footer Custom/Elementor On/Off', 'pixora'),
            'section' => 'pixora_footer_section',
            'default' => 'off',
            'choices' => [
                'on' => esc_html__('Enable', 'pixora'),
                'off' => esc_html__('Disable', 'pixora'),
            ],
        ]
    );

    new \Kirki\Field\Radio_Image(
        [
            'settings' => 'footer_layout_custom',
            'label' => esc_html__('Footer Layout Control', 'pixora'),
            'section' => 'pixora_footer_section',
            'priority' => 10,
            'choices' => [
                'footer_1' => get_template_directory_uri() . '/inc/img/footer/footer-1.jpg',

            ],
            'default' => 'footer_1',
            'active_callback' => [
                [
                    'setting' => 'pixora_footer_elementor_switch',
                    'operator' => '==',
                    'value' => false
                ]
            ]
        ]
    );

    $footer_buildertype = array(
        'post_type' => 'tp-footer',
        'posts_per_page' => -1,
    );
    $footer_buildertype_loop = get_posts($footer_buildertype);
    $footer_post_obj_arr = array();
    foreach ($footer_buildertype_loop as $post) {
        $footer_post_obj_arr[$post->ID] = $post->post_title;
    }

    wp_reset_postdata();

    new \Kirki\Field\Select(
        [
            'settings' => 'pixora_footer_templates',
            'label' => esc_html__('Elementor Footer Template', 'pixora'),
            'section' => 'pixora_footer_section',
            'placeholder' => esc_html__('Choose an option', 'pixora'),
            'choices' => $footer_post_obj_arr,
            'active_callback' => [
                [
                    'setting' => 'pixora_footer_elementor_switch',
                    'operator' => '==',
                    'value' => true
                ]
            ]
        ]
    );

    new \Kirki\Field\Text(
        [
            'settings' => 'pixora_copyright',
            'label' => esc_html__('Footer Copyright', 'pixora'),
            'section' => 'pixora_footer_section',
            'default' => esc_html__('© Copyright 2025 | Allright Reserved Pixora', 'pixora'),
            'priority' => 10,
        ]
    );
}
pixora_footer_settings();

function pixora_theme_colors()
{
    new \Kirki\Section(
        'pixora_theme_color_section',
        [
            'title' => esc_html__('Theme Colors', 'pixora'),
            'description' => esc_html__('Theme Color Settings.', 'pixora'),
            'panel' => 'pixora_panel',
            'priority' => 190,
        ]
    );

    new \Kirki\Field\Color(
        [
            'settings' => 'pixora_color_1',
            'label' => __('Color 1', 'pixora'),
            'description' => esc_html__('Choose Your Color 1', 'pixora'),
            'section' => 'pixora_theme_color_section',
            'default' => '#ff5e14',
        ]
    );

    new \Kirki\Field\Color(
        [
            'settings' => 'pixora_color_2',
            'label' => __('Color 2', 'pixora'),
            'description' => esc_html__('Choose Your Color 2', 'pixora'),
            'section' => 'pixora_theme_color_section',
            'default' => '#00235a',
        ]
    );

    new \Kirki\Field\Color(
        [
            'settings' => 'pixora_color_3',
            'label' => __('Color 3', 'pixora'),
            'description' => esc_html__('Choose Your Color 3', 'pixora'),
            'section' => 'pixora_theme_color_section',
            'default' => '#0a1229',
        ]
    );

    new \Kirki\Field\Color(
        [
            'settings' => 'pixora_color_4',
            'label' => __('Color 4', 'pixora'),
            'description' => esc_html__('Choose Your Color 4', 'pixora'),
            'section' => 'pixora_theme_color_section',
            'default' => '#F94D1C',
        ]
    );

    new \Kirki\Field\Color(
        [
            'settings' => 'pixora_color_5',
            'label' => __('Color 5', 'pixora'),
            'description' => esc_html__('Choose Your Color 5', 'pixora'),
            'section' => 'pixora_theme_color_section',
            'default' => '#1B2335',
        ]
    );

    new \Kirki\Field\Color(
        [
            'settings' => 'pixora_color_6',
            'label' => __('Color 6', 'pixora'),
            'description' => esc_html__('Choose Your Color 6', 'pixora'),
            'section' => 'pixora_theme_color_section',
            'default' => '#eb003d',
        ]
    );

}

pixora_theme_colors();


// pixora_post_type_slug_section
function pixora_post_type_slug_section()
{
    $options = get_option('pixora_options');
    if (isset($options['pixora_portfolios_slug']) && !empty($options['pixora_portfolios_slug'])) {
        $portfolios_slug = $options['pixora_portfolios_slug'];
    } else {
        $portfolios_slug = 'tp-portfolios';
    }
    if (isset($options['pixora_services_slug']) && !empty($options['pixora_services_slug'])) {
        $services_slug = $options['pixora_services_slug'];
    } else {
        $services_slug = 'tp-services';
    }
    new \Kirki\Section(
        'pixora_post_type_slug_section',
        [
            'title' => esc_html__('Slug Settings', 'pixora'),
            'panel' => 'pixora_panel',
            'priority' => 190,
        ]
    );

    new \Kirki\Field\URL(
        [
            'settings' => 'pixora_portfolios_slug',
            'label' => esc_html__('Portfolios Slug', 'pixora'),
            'section' => 'pixora_post_type_slug_section',
            'default' => $portfolios_slug,
            'priority' => 10,
        ]
    );

    new \Kirki\Field\URL(
        [
            'settings' => 'pixora_services_slug',
            'label' => esc_html__('Services Slug', 'pixora'),
            'section' => 'pixora_post_type_slug_section',
            'default' => $services_slug,
            'priority' => 10,
        ]
    );

}
// pixora_post_type_slug_section();