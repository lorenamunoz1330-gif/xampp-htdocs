<?php

// tp metabox 
add_filter('tp_meta_boxes', 'themepure_metabox');

function themepure_metabox($meta_boxes)
{
	$prefix = 'pixora';

	$meta_boxes[] = array(
		'metabox_id' => $prefix . '_meta_service_icon_meta',
		'title' => esc_html__('Service SVG Icon', 'pixora'),
		'post_type' => ['tp-services'],
		'context' => 'normal',
		'priority' => 'core',

		'fields' => array(

			array(
				'label' => 'Enter Svg Code',
				'id' => "{$prefix}_meta_service_icon",
				'type' => 'textarea',
				'placeholder' => 'Type...',
				'default' => '',
				'conditional' => array()
			)
		),
	);


	$meta_boxes[] = array(
		'metabox_id' => $prefix . '_page_option_settings',
		'title' => esc_html__('TP Page Info', 'pixora'),
		'post_type' => ['page', 'tp-portfolios', 'tp-services', 'product', 'shop', 'post', 'tp-career'],
		'context' => 'normal',
		'priority' => 'core',
		'columns' => 4,
		'fields' => array(


			array(
				'label' => esc_html__('Smooth Scroll Controls', 'pixora'),
				'id' => "{$prefix}_smooth_scroll",
				'type' => 'select',
				'options' => array(
					'default' => esc_html__('Default', 'pixora'),
					'on' => esc_html__('On', 'pixora'),
					'off' => esc_html__('Off', 'pixora'),
				),
				'placeholder' => 'Select an item',
				'conditional' => array(),
				'default' => 'default',
				'multiple' => false,

			),

			// theme bg color 
			array(
				'label' => esc_html__('Theme Background Color', 'pixora'),
				'id' => "{$prefix}_theme_bg_color" ,
				'type' => 'select',
				'options' => array(
					'default' => esc_html__('Default', 'pixora'),
					'dark' => esc_html__('Dark', 'pixora'),
					'light' => esc_html__('Light', 'pixora'),
				),
				'placeholder' => 'Select an item',
				'conditional' => array(),
				'default' => 'default',
				'multiple' => false,

			),

			array(

				'label' => esc_html__('Magic Cursor Color', 'pixora'),
				'id' => "{$prefix}_magic_cursor_from_page",
				'type' => 'select',
				'options' => array(
					'default' => esc_html__('Default', 'pixora'),
					'on' => esc_html__('On', 'pixora'),
					'off' => esc_html__('Off', 'pixora'),
				),
				'placeholder' => 'Select an item',
				'conditional' => array(),
				'default' => 'default',
				'multiple' => false,
			),

			//small cursor color
			array(
				'label' => 'Samll Cursor Color',
				'id' => "{$prefix}_magic_cursor_from_page_small",
				'type' => 'colorpicker',
				'placeholder' => '',
				'default' => '#000',
				'conditional' => array(
					"{$prefix}_magic_cursor_from_page",
					"==",
					"on"
				),
			),
			//big cursor color
			array(
				'label' => 'Big Cursor Color',
				'id' => "{$prefix}_magic_cursor_from_page_big",
				'type' => 'colorpicker',
				'placeholder' => '',
				'default' => '#fff',
				'conditional' => array(
					"{$prefix}_magic_cursor_from_page",
					"==",
					"on"
				),
			),
			//big cursor color
			array(
				'label' => 'Cursor Text Color',
				'id' => "{$prefix}_magic_cursor_text_color_from_page",
				'type' => 'colorpicker',
				'placeholder' => '',
				'default' => '#fff',
				'conditional' => array(
					"{$prefix}_magic_cursor_from_page",
					"==",
					"on"
				),
			),

			// Blur Footer Overlay 
			array(
				'label' => esc_html__('Blur Footer Overlay', 'pixora'),
				'id' => "{$prefix}_blur_footer_overlay",
				'type' => 'select',
				'options' => array(
					'default' => esc_html__('Default', 'pixora'),
					'on' => esc_html__('On', 'pixora'),
					'off' => esc_html__('Off', 'pixora'),
				),
				'placeholder' => 'Select an item',
				'conditional' => array(),
				'default' => 'default',
				'multiple' => false,

			),

		),
	);

	// Breadcrumb 
	$meta_boxes[] = array(
		'metabox_id' => $prefix . '_page_breadcumb_meta',
		'title' => esc_html__('Bradcrumb', 'pixora'),
		'post_type' => ['page', 'tp-portfolios', 'tp-services', 'product', 'shop', 'post', 'tp-career'],
		'context' => 'normal',
		'priority' => 'core',
		'columns' => 2,
		'fields' => array(
			array(
				'label' => esc_html__('Show Breadcrumb ?', 'pixora'),
				'id' => "{$prefix}_is_breadcrumb_on",
				'type' => 'switch',
				'default' => 'on',
				'conditional' => array()
			),
			array(
				'label' => esc_html__('Breadcrumb', 'pixora'),
				'id' => "{$prefix}_breadcrumb_meta_tabs",
				'desc' => '',
				'type' => 'tabs',
				'choices' => array(
					'default' => esc_html__('Default', 'pixora'),
					'elementor' => esc_html__('Elementor', 'pixora'),
				),
				'default' => 'default',
				'conditional' => array(
					"{$prefix}_is_breadcrumb_on",
					"==",
					"on"
				),
			),

			array(
				'label' => esc_html__('Select Breadcrumb Template', 'pixora'),
				'id' => "{$prefix}_breadcrumb_meta_templates",
				'type' => 'select_posts',
				'placeholder' => esc_html__('Select a template', 'pixora'),
				'post_type' => 'tp-breadcrumb',
				'conditional' => array(
					"{$prefix}_breadcrumb_meta_tabs",
					"==",
					"elementor"
				),
				'default' => '',
				'parent' => "{$prefix}_breadcrumb_meta_tabs"
			),



		),
	);


	//for header and footer
	$meta_boxes[] = array(
		'metabox_id' => $prefix . '_page_header_footer_meta_box',
		'title' => esc_html__('Header & Footer', 'pixora'),
		'post_type' => ['page', 'tp-portfolios', 'tp-services', 'post', 'tp-career', 'product'],
		'context' => 'normal',
		'priority' => 'core',
		'columns' => 2,
		'fields' => array(

			array(
				'label' => esc_html__('Header', 'pixora'),
				'id' => "{$prefix}_header_tabs",
				'desc' => '',
				'type' => 'tabs',
				'choices' => array(
					'default' => esc_html__('Default', 'pixora'),
					'elementor' => esc_html__('Elementor', 'pixora'),
				),
				'default' => 'default',
				'conditional' => array()
			),

			// select field dropdown
			array(

				'label' => esc_html__('Select Header Template', 'pixora'),
				'id' => "{$prefix}_header_templates",
				'type' => 'select_posts',
				'placeholder' => esc_html__('Select a template', 'pixora'),
				'post_type' => 'tp-header',
				'conditional' => array(
					"{$prefix}_header_tabs",
					"==",
					"elementor"
				),
				'default' => '',
				'parent' => "{$prefix}_header_tabs"
			),

			array(
				'label' => esc_html__('Footer', 'pixora'),
				'id' => "{$prefix}_footer_tabs",
				'desc' => '',
				'type' => 'tabs',
				'choices' => array(
					'default' => esc_html__('Default', 'pixora'),
					'elementor' => esc_html__('Elementor', 'pixora'),
				),
				'default' => 'default',
				'conditional' => array()
			),

			// select field dropdown
			array(

				'label' => esc_html__('Select Footer Template', 'pixora'),
				'id' => "{$prefix}_footer_templates",
				'type' => 'select_posts',
				'placeholder' => esc_html__('Select a template', 'pixora'),
				'post_type' => 'tp-footer',
				'conditional' => array(
					"{$prefix}_footer_tabs",
					"==",
					"elementor"
				),
				'default' => '',
				'parent' => "{$prefix}_footer_tabs"
			),
			array(
				'label' => esc_html__('Sticky Footer ?', 'pixora'),
				'id' => "{$prefix}_is_sticky_on",
				'type' => 'switch',
				'default' => 'off',
				'conditional' => array(
					"{$prefix}_footer_tabs",
					"==",
					"elementor"
				),
				'parent' => "{$prefix}_footer_tabs"
			),

		),
	);


	// blog mesonary Image 

	$meta_boxes[] = array(
		'metabox_id' => "{$prefix}_post_mesonary_image_tab",
		'title' => esc_html__('Upload Mesonary Image', 'pixora'),
		'post_type' => 'post',
		'context' => 'normal',
		'priority' => 'core',
		'fields' => array(
			array(
				'label' => esc_html__('Upload', 'pixora'),
				'id' => "{$prefix}_post_mesonary_image",
				'type' => 'image', // specify the type field
				'default' => '',
				'conditional' => array()
			)
		),
	);


	// post single layout
	$meta_boxes[] = array(
		'metabox_id' => $prefix . '_post_single_layout_meta',
		'title' => esc_html__('Post Single Layout', 'pixora'),
		'post_type' => 'post',
		'context' => 'normal',
		'priority' => 'core',
		'fields' => array(

			array(

				'label' => esc_html__('Select Single Layout', 'pixora'),
				'id' => "{$prefix}_post_single_layout",
				'type' => 'select',
				'options' => array(
					'blog_single_standard' => esc_html__('Standard', 'pixora'),
					'blog_single_classic' => esc_html__('Full Width', 'pixora'),
				),
				'placeholder' => 'Select an item',
				'conditional' => array(),
				'default' => '',
				'multiple' => false,

			)
		),
	);

	$meta_boxes[] = array(
		'metabox_id' => $prefix . '_post_gallery_meta',
		'title' => esc_html__('TP Gallery Post', 'pixora'),
		'post_type' => 'post',
		'context' => 'normal',
		'priority' => 'core',
		'fields' => array(
			array(
				'label' => esc_html__('Gallery', 'pixora'),
				'id' => "{$prefix}_post_gallery",
				'type' => 'gallery',
				'default' => '',
				'conditional' => array(),
			),
		),
		'post_format' => 'gallery'
	);

	$meta_boxes[] = array(
		'metabox_id' => $prefix . '_post_video_meta',
		'title' => esc_html__('TP Video Post', 'pixora'),
		'post_type' => 'post',
		'context' => 'normal',
		'priority' => 'core',
		'fields' => array(
			array(
				'label' => esc_html__('Video', 'pixora'),
				'id' => "{$prefix}_post_video",
				'type' => 'text',
				'default' => '',
				'conditional' => array(),
				'placeholder' => esc_html__('Place your video url.', 'pixora'),
			),
		),
		'post_format' => 'video'
	);

	$meta_boxes[] = array(
		'metabox_id' => $prefix . '_post_audio_meta',
		'title' => esc_html__('TP Audio Post', 'pixora'),
		'post_type' => 'post',
		'context' => 'normal',
		'priority' => 'core',
		'fields' => array(
			array(
				'label' => esc_html__('Audio', 'pixora'),
				'id' => "{$prefix}_post_audio",
				'type' => 'text',
				'default' => '',
				'conditional' => array(),
				'placeholder' => esc_html__('Place your audio url..', 'pixora'),
			),
		),
		'post_format' => 'audio'
	);

	return $meta_boxes;
}

function add_user_metas()
{
	$meta = array(
		'id' => 'pixora_user_meta_sec',
		'label' => 'User Social Information',
		'fields' => array(

			array(
				'id' => 'pixora_facebook',
				'label' => 'Facebook URL',
				'type' => 'text',
				'default' => '',
				'placeholder' => 'Facebook URL...',
				'show_in_admin_table' => 1
			),
			array(
				'id' => 'pixora_twitter',
				'label' => 'Twitter URL',
				'type' => 'text',
				'default' => '',
				'placeholder' => 'Twitter URL...',
				'show_in_admin_table' => 1
			),
			array(
				'id' => 'pixora_dribbble',
				'label' => 'Dribbble URL',
				'type' => 'text',
				'default' => '',
				'placeholder' => 'Dribbble URL...',
				'show_in_admin_table' => 1
			),
			array(
				'id' => 'pixora_instagram',
				'label' => 'Instagram URL',
				'type' => 'text',
				'default' => '',
				'placeholder' => 'Instagram URL...',
				'show_in_admin_table' => 1
			),
			array(
				'id' => 'pixora_dasignation',
				'label' => 'User Dasignation',
				'type' => 'text',
				'default' => '',
				'placeholder' => 'Administrator',
				'show_in_admin_table' => 1
			),
			array(
				'label' => esc_html__('Avater', 'pixora'),
				'id' => "pixora_author_avater",
				'type' => 'image', // specify the type field
				'default' => '',
				'show_in_admin_table' => 1
			)
		)
	);

	return $meta;
}
add_filter('tp_user_meta', 'add_user_metas');
