<?php

/**
 * Register widget area.
 *
 * @link https://developer.wordpress.org/themes/functionality/sidebars/#registering-a-sidebar
 */
function pixora_widgets_init()
{
    /**
     * blog sidebar
     */
    register_sidebar([
        'name'          => esc_html__('Blog Sidebar', 'pixora'),
        'id'            => 'blog-sidebar',
        'description'   => esc_html__('Set Your Blog Widget', 'pixora'),
        'before_widget' => '<div id="%1$s" class="sidebar-widget tp-blog-sidebar-widget mb-45 %2$s">',
        'after_widget'  => '</div>',
        'before_title'  => '<h3 class="sidebar-widget-title">',
        'after_title'   => '</h3>',
    ]);  

    $footer_widgets = get_theme_mod('footer_widget_number', 4);
}
add_action('widgets_init', 'pixora_widgets_init');
