<?php

add_action('pxl_post_metabox_register', 'auregon_page_options_register');
function auregon_page_options_register($metabox)
{

	$panels = [
		'post' => [
			'opt_name'            => 'post_option',
			'display_name'        => esc_html__('Post Settings', 'auregon'),
			'show_options_object' => false,
			'context'  => 'advanced',
			'priority' => 'default',
			'sections'  => [
				'post_settings' => [
					'title'  => esc_html__('Post Settings', 'auregon'),
					'icon'   => 'el el-refresh',
					'fields' => array_merge(
						auregon_sidebar_pos_opts(['prefix' => 'post_', 'default' => true, 'default_value' => '-1']),
						auregon_page_title_opts([
							'default'         => true,
							'default_value'   => '-1'
						]),
						array(
							array(
								'id'          => 'featured-video-url',
								'type'        => 'text',
								'title'       => esc_html__('Video URL', 'auregon'),
								'description' => esc_html__('Video will show when set post format is video', 'auregon'),
								'validate'    => 'url',
								'msg'         => 'Url error!',
							),
							array(
								'id'          => 'featured-audio-url',
								'type'        => 'text',
								'title'       => esc_html__('Audio URL', 'auregon'),
								'description' => esc_html__('Audio that will show when set post format is audio', 'auregon'),
								'validate'    => 'url',
								'msg'         => 'Url error!',
							),
							array(
								'id' => 'featured-quote-text',
								'type' => 'textarea',
								'title' => esc_html__('Quote Text', 'auregon'),
								'default' => '',
							),
							array(
								'id'          => 'featured-quote-cite',
								'type'        => 'text',
								'title'       => esc_html__('Quote Cite', 'auregon'),
								'description' => esc_html__('Quote will show when set post format is quote', 'auregon'),
							),
							array(
								'id'       => 'featured-link-url',
								'type'     => 'text',
								'title'    => esc_html__('Format Link URL', 'auregon'),
								'description' => esc_html__('Link will show when set post format is link', 'auregon'),
							),
							array(
								'id'          => 'featured-link-text',
								'type'        => 'text',
								'title'       => esc_html__('Format Link Text', 'auregon'),
							),
						)
					)
				]
			]
		],
		'page' => [
			'opt_name'            => 'pxl_page_options',
			'display_name'        => esc_html__('Page Options', 'auregon'),
			'show_options_object' => false,
			'context'  => 'advanced',
			'priority' => 'default',
			'sections'  => [
				'header' => [
					'title'  => esc_html__('Header', 'auregon'),
					'icon'   => 'el-icon-website',
					'fields' => array_merge(
						auregon_header_opts([
							'default'         => true,
							'default_value'   => '-1'
						]),
						auregon_header_mobile_opts([
							'default'         => true,
							'default_value'   => '-1'
						]),
						array(
							array(
								'id'       => 'header_display',
								'type'     => 'button_set',
								'title'    => esc_html__('Header Display', 'auregon'),
								'options'  => array(
									'show' => esc_html__('Show', 'auregon'),
									'hide'  => esc_html__('Hide', 'auregon'),
								),
								'default'  => 'show',
							),
							array(
								'id'       => 'p_menu',
								'type'     => 'select',
								'title'    => esc_html__('Menu', 'auregon'),
								'options'  => auregon_get_nav_menu_slug(),
								'default' => '',
							),
						),
						array(
							array(
								'id'       => 'sticky_scroll',
								'type'     => 'button_set',
								'title'    => esc_html__('Sticky Scroll', 'auregon'),
								'options'  => array(
									'-1' => esc_html__('Inherit', 'auregon'),
									'pxl-sticky-stt' => esc_html__('Scroll To Top', 'auregon'),
									'pxl-sticky-stb'  => esc_html__('Scroll To Bottom', 'auregon'),
								),
								'default'  => '-1',
							),
						)
					)

				],
				'page_title' => [
					'title'  => esc_html__('Page Title', 'auregon'),
					'icon'   => 'el el-indent-left',
					'fields' => array_merge(
						auregon_page_title_opts([
							'default'         => true,
							'default_value'   => '-1'
						]),
					)
				],
				'content' => [
					'title'  => esc_html__('Content', 'auregon'),
					'icon'   => 'el-icon-pencil',
					'fields' => array_merge(
						auregon_sidebar_pos_opts(['prefix' => 'page_', 'default' => false, 'default_value' => '0']),
						array(
							array(
								'id'             => 'content_spacing',
								'type'           => 'spacing',
								'output'         => array('#pxl-wapper #pxl-main'),
								'right'          => false,
								'left'           => false,
								'mode'           => 'padding',
								'units'          => array('px'),
								'units_extended' => 'false',
								'title'          => esc_html__('Spacing Top/Bottom', 'auregon'),
								'default'        => array(
									'padding-top'    => '',
									'padding-bottom' => '',
									'units'          => 'px',
								)
							),
						),
						array(
							array(
								'id'       => 'shape_display',
								'type'     => 'button_set',
								'title'    => esc_html__('Shape Display', 'auregon'),
								'options'  => array(
									'show' => esc_html__('Show', 'auregon'),
									'hide'  => esc_html__('Hide', 'auregon'),
								),
								'default'  => 'show',
							),
							array(
								'id'       => 'background_shape',
								'type'     => 'background',
								'title'    => esc_html__('Select Background Shape', 'auregon'),
								'output' => [
									'.pxl-shape-body-show #pxl-wapper::before',
								],
								'description' => esc_html__('This background will only show when shape display is show.', 'auregon'),
								'url'      => false
							),
						),
						array(
							array(
								'id'    => 'loader_style',
								'type'  => 'select',
								'title' => esc_html__('Loader Style', 'auregon'),
								'options' => [
									'style-text'           => esc_html__('Text', 'auregon'),
									'style-logo'     => esc_html__('Logo', 'auregon'),
								],
							),
							array(
								'id'             => 'loading_text',
								'type'           => 'text',
								'title'          => esc_html__('Loading Text', 'auregon'),
								'default'        => '',
								'desc'           => esc_html__('Enter the text displayed on load.', 'auregon'),
								'force_output'   => true,
								'required'       => array(0 => 'loader_style', 1 => 'equals', 2 => array('style-text')),
							),
							array(
								'id'       => 'percentage_intro',
								'type'     => 'text',
								'title'    => esc_html__('Percentage Intro', 'auregon'),
								'default'  => esc_html__('Please wait, content is loading...', 'auregon'),
								'desc'     => esc_html__('Enter the text displayed on load.', 'auregon'),
								'force_output' => true,
								'required' => array(0 => 'loader_style', 1 => 'equals', 2 => array('style-text')),
							),
							array(
								'id'       => 'loader_logo',
								'type'     => 'media',
								'title'    => esc_html__('Logo', 'auregon'),
								'url'      => false,
								'required' => array(0 => 'loader_style', 1 => 'equals', 2 => array('style-logo')),
							),
							array(
								'id'       => 'loader_logo_height',
								'type'     => 'dimensions',
								'title'    => esc_html__('Logo Height', 'auregon'),
								'width'    => false,
								'unit'     => 'px',
								'output'    => array('.pxl-loader .loader-logo img'),
								'required' => array(0 => 'loader_style', 1 => 'equals', 2 => array('style-logo')),
							),
						)
					)
				],
				'footer' => [
					'title'  => esc_html__('Footer', 'auregon'),
					'icon'   => 'el el-website',
					'fields' => array_merge(
						auregon_footer_opts([
							'default'         => true,
							'default_value'   => '-1'
						]),
						array(
							array(
								'id'       => 'footer_display',
								'type'     => 'button_set',
								'title'    => esc_html__('Footer Display', 'auregon'),
								'options'  => array(
									'show' => esc_html__('Show', 'auregon'),
									'hide'  => esc_html__('Hide', 'auregon'),
								),
								'default'  => 'show',
							),
							array(
								'id'       => 'p_footer_fixed',
								'type'     => 'button_set',
								'title'    => esc_html__('Footer Fixed', 'auregon'),
								'options'  => array(
									'inherit' => esc_html__('Inherit', 'auregon'),
									'on' => esc_html__('On', 'auregon'),
									'off' => esc_html__('Off', 'auregon'),
								),
								'default'  => 'inherit',
							),
							array(
								'id'          => 'body_bg_color_ct',
								'type'        => 'background',
								'title'       => esc_html__('Body Background Color Custom', 'auregon'),
								'transparent' => false,
								'output' => [
									'.pxl-footer-fixed #pxl-main',
								],
								'required' => array(0 => 'p_footer_fixed', 1 => 'equals', 2 => 'on'),
								'url'      => false
							),
							array(
								'id'       => 'back_top_top_style',
								'type'     => 'button_set',
								'title'    => esc_html__('Back to Top Style', 'auregon'),
								'options'  => array(
									'style-default' => esc_html__('Default', 'auregon'),
									'style-round' => esc_html__('Round', 'auregon'),
								),
								'default'  => 'style-default',
							),
						)
					)
				],
				'colors' => [
					'title'  => esc_html__('Colors', 'auregon'),
					'icon'   => 'el el-website',
					'fields' => array_merge(
						array(
							array(
								'id'       => 'body_bg_color',
								'type'     => 'color',
								'title'    => esc_html__('Body Background Color', 'auregon'),
								'transparent' => false,
								'default'     => ''
							),
							array(
								'id'          => 'primary_color',
								'type'        => 'color',
								'title'       => esc_html__('Primary Color', 'auregon'),
								'transparent' => false,
								'default'     => ''
							),
							array(
								'id'          => 'third_color',
								'type'        => 'color',
								'title'       => esc_html__('Third Color', 'auregon'),
								'transparent' => false,
								'default'     => ''
							),
							array(
								'id'          => 'four_color',
								'type'        => 'color',
								'title'       => esc_html__('Four Color', 'auregon'),
								'transparent' => false,
								'default'     => ''
							),
							array(
								'id'          => 'gradient_color',
								'type'        => 'color_gradient',
								'title'       => esc_html__('Gradient Color One', 'auregon'),
								'transparent' => false,
								'default'  => array(
									'from' => '',
									'to'   => '',
								),
							),
							array(
								'id'          => 'gradient_color_center',
								'type'        => 'color',
								'title'       => esc_html__('Gradient Color Center', 'auregon'),
								'transparent' => false,
								'default'     => ''
							),
							array(
								'id'          => 'gradient_color_two',
								'type'        => 'color_gradient',
								'title'       => esc_html__('Gradient Color Two', 'auregon'),
								'transparent' => false,
								'default'  => array(
									'from' => '',
									'to'   => '',
								),
							),
							array(
								'id'          => 'gradient_color_two_center',
								'type'        => 'color',
								'title'       => esc_html__('Gradient Color Two Center', 'auregon'),
								'transparent' => false,
								'default'     => ''
							),
						)
					)
				],
				'extra' => [
					'title'  => esc_html__('Extra', 'auregon'),
					'icon'   => 'el el-website',
					'fields' => array_merge(
						array(
							array(
								'id' => 'body_custom_class',
								'type' => 'text',
								'title' => esc_html__('Body Custom Class', 'auregon'),
							),
						)
					)
				]
			]
		],
		'portfolio' => [
			'opt_name'            => 'pxl_portfolio_options',
			'display_name'        => esc_html__('Portfolio Options', 'auregon'),
			'show_options_object' => false,
			'context'  => 'advanced',
			'priority' => 'default',
			'sections'  => [
				'header1' => [
					'title'  => esc_html__('Header', 'auregon'),
					'icon'   => 'el-icon-website',
					'fields' => array_merge(
						auregon_header_opts([
							'default'         => true,
							'default_value'   => '-1'
						]),
						auregon_header_mobile_opts([
							'default'         => true,
							'default_value'   => '-1'
						]),
						array(
							array(
								'id'       => 'header_display',
								'type'     => 'button_set',
								'title'    => esc_html__('Header Display', 'auregon'),
								'options'  => array(
									'show' => esc_html__('Show', 'auregon'),
									'hide'  => esc_html__('Hide', 'auregon'),
								),
								'default'  => 'show',
							),
							array(
								'id'       => 'p_menu',
								'type'     => 'select',
								'title'    => esc_html__('Menu', 'auregon'),
								'options'  => auregon_get_nav_menu_slug(),
								'default' => '',
							),
						),
						array(
							array(
								'id'       => 'sticky_scroll',
								'type'     => 'button_set',
								'title'    => esc_html__('Sticky Scroll', 'auregon'),
								'options'  => array(
									'-1' => esc_html__('Inherit', 'auregon'),
									'pxl-sticky-stt' => esc_html__('Scroll To Top', 'auregon'),
									'pxl-sticky-stb'  => esc_html__('Scroll To Bottom', 'auregon'),
								),
								'default'  => '-1',
							),
						)
					)

				],
				'page_title' => [
					'title'  => esc_html__('Page Title', 'auregon'),
					'icon'   => 'el el-indent-left',
					'fields' => array_merge(
						auregon_page_title_opts([
							'default'         => true,
							'default_value'   => '-1'
						]),
					)
				],
				'content' => [
					'title'  => esc_html__('Content', 'auregon'),
					'icon'   => 'el-icon-pencil',
					'fields' => array_merge(
						auregon_sidebar_pos_opts(['prefix' => 'page_', 'default' => false, 'default_value' => '0']),
						array(
							array(
								'id'             => 'content_spacing',
								'type'           => 'spacing',
								'output'         => array('#pxl-wapper #pxl-main'),
								'right'          => false,
								'left'           => false,
								'mode'           => 'padding',
								'units'          => array('px'),
								'units_extended' => 'false',
								'title'          => esc_html__('Spacing Top/Bottom', 'auregon'),
								'default'        => array(
									'padding-top'    => '',
									'padding-bottom' => '',
									'units'          => 'px',
								)
							),
							array(
								'id' => 'multi_text_country',
								'type' => 'multi_text',
								'title' => ('Multi Text Option'),
								'title'    => esc_html('Mutil Text', 'auregon'),
							),
						),
						array(
							array(
								'id'       => 'portfolio_icon_type',
								'type'     => 'button_set',
								'title'    => esc_html__('Icon Type', 'auregon'),
								'options'  => array(
									'icon'  => esc_html__('Icon', 'auregon'),
									'image'  => esc_html__('Image', 'auregon'),
								),
								'default'  => 'icon'
							),
							array(
								'id'       => 'portfolio_icon_font',
								'type'     => 'pxl_iconpicker',
								'title'    => esc_html__('Icon', 'auregon'),
								'required' => array(0 => 'portfolio_icon_type', 1 => 'equals', 2 => 'icon'),
								'force_output' => true
							),
							array(
								'id'       => 'portfolio_icon_img',
								'type'     => 'media',
								'title'    => esc_html__('Icon Image', 'auregon'),
								'default' => '',
								'required' => array(0 => 'portfolio_icon_type', 1 => 'equals', 2 => 'image'),
								'force_output' => true
							),
						)
					)
				],
				'footer' => [
					'title'  => esc_html__('Footer', 'auregon'),
					'icon'   => 'el el-website',
					'fields' => array_merge(
						auregon_footer_opts([
							'default'         => true,
							'default_value'   => '-1'
						]),
						array(
							array(
								'id'       => 'footer_display',
								'type'     => 'button_set',
								'title'    => esc_html__('Footer Display', 'auregon'),
								'options'  => array(
									'show' => esc_html__('Show', 'auregon'),
									'hide'  => esc_html__('Hide', 'auregon'),
								),
								'default'  => 'show',
							),
							array(
								'id'       => 'p_footer_fixed',
								'type'     => 'button_set',
								'title'    => esc_html__('Footer Fixed', 'auregon'),
								'options'  => array(
									'inherit' => esc_html__('Inherit', 'auregon'),
									'on' => esc_html__('On', 'auregon'),
									'off' => esc_html__('Off', 'auregon'),
								),
								'default'  => 'inherit',
							),
							array(
								'id'       => 'back_top_top_style',
								'type'     => 'button_set',
								'title'    => esc_html__('Back to Top Style', 'auregon'),
								'options'  => array(
									'style-default' => esc_html__('Default', 'auregon'),
									'style-round' => esc_html__('Round', 'auregon'),
								),
								'default'  => 'style-default',
							),
						)
					)
				],
			]
		],
		'product' => [
			'opt_name'            => 'pxl_product_options',
			'display_name'        => esc_html__('Product Options', 'auregon'),
			'show_options_object' => false,
			'context'  => 'advanced',
			'priority' => 'default',
			'sections'  => [
				'header1' => [
					'title'  => esc_html__('Header', 'auregon'),
					'icon'   => 'el-icon-website',
					'fields' => array_merge(
						auregon_header_opts([
							'default'         => true,
							'default_value'   => '-1'
						]),
						auregon_header_mobile_opts([
							'default'         => true,
							'default_value'   => '-1'
						]),
						array(
							array(
								'id'       => 'header_display',
								'type'     => 'button_set',
								'title'    => esc_html__('Header Display', 'auregon'),
								'options'  => array(
									'show' => esc_html__('Show', 'auregon'),
									'hide'  => esc_html__('Hide', 'auregon'),
								),
								'default'  => 'show',
							),
							array(
								'id'       => 'p_menu',
								'type'     => 'select',
								'title'    => esc_html__('Menu', 'auregon'),
								'options'  => auregon_get_nav_menu_slug(),
								'default' => '',
							),
						),
						array(
							array(
								'id'       => 'sticky_scroll',
								'type'     => 'button_set',
								'title'    => esc_html__('Sticky Scroll', 'auregon'),
								'options'  => array(
									'-1' => esc_html__('Inherit', 'auregon'),
									'pxl-sticky-stt' => esc_html__('Scroll To Top', 'auregon'),
									'pxl-sticky-stb'  => esc_html__('Scroll To Bottom', 'auregon'),
								),
								'default'  => '-1',
							),
						),
					)

				],
				'page_title' => [
					'title'  => esc_html__('Page Title', 'auregon'),
					'icon'   => 'el el-indent-left',
					'fields' => array_merge(
						auregon_page_title_opts([
							'default'         => true,
							'default_value'   => '-1'
						]),
					)
				],
				'content' => [
					'title'  => esc_html__('Content', 'auregon'),
					'icon'   => 'el-icon-pencil',
					'fields' => array_merge(
						auregon_sidebar_pos_opts(['prefix' => 'page_', 'default' => false, 'default_value' => '0']),
						array(
							array(
								'id'             => 'content_spacing',
								'type'           => 'spacing',
								'output'         => array('#pxl-wapper #pxl-main'),
								'right'          => false,
								'left'           => false,
								'mode'           => 'padding',
								'units'          => array('px'),
								'units_extended' => 'false',
								'title'          => esc_html__('Spacing Top/Bottom', 'auregon'),
								'default'        => array(
									'padding-top'    => '',
									'padding-bottom' => '',
									'units'          => 'px',
								)
							),
						),
					)
				],
				'footer' => [
					'title'  => esc_html__('Footer', 'auregon'),
					'icon'   => 'el el-website',
					'fields' => array_merge(
						auregon_footer_opts([
							'default'         => true,
							'default_value'   => '-1'
						]),
					)
				],
			]
		],
		'service' => [
			'opt_name'            => 'pxl_service_options',
			'display_name'        => esc_html__('Service Options', 'auregon'),
			'show_options_object' => false,
			'context'  => 'advanced',
			'priority' => 'default',
			'sections'  => [
				'header' => [
					'title'  => esc_html__('General', 'auregon'),
					'icon'   => 'el-icon-website',
					'fields' => array_merge(
						array(
							array(
								'id' => 'service_external_link',
								'type' => 'text',
								'title' => esc_html__('External Link', 'auregon'),
								'validate' => 'url',
								'default' => '',
							),
							array(
								'id'       => 'service_icon_type',
								'type'     => 'button_set',
								'title'    => esc_html__('Icon Type', 'auregon'),
								'options'  => array(
									'icon'  => esc_html__('Icon', 'auregon'),
									'image'  => esc_html__('Image', 'auregon'),
								),
								'default'  => 'icon'
							),
							array(
								'id'       => 'service_icon_font',
								'type'     => 'pxl_iconpicker',
								'title'    => esc_html__('Icon', 'auregon'),
								'required' => array(0 => 'service_icon_type', 1 => 'equals', 2 => 'icon'),
								'force_output' => true
							),
							array(
								'id'       => 'service_icon_img',
								'type'     => 'media',
								'title'    => esc_html__('Icon Image', 'auregon'),
								'default' => '',
								'required' => array(0 => 'service_icon_type', 1 => 'equals', 2 => 'image'),
								'force_output' => true
							),
						)
					)
				],
				'header1' => [
					'title'  => esc_html__('Header', 'auregon'),
					'icon'   => 'el-icon-website',
					'fields' => array_merge(
						auregon_header_opts([
							'default'         => true,
							'default_value'   => '-1'
						]),
						auregon_header_mobile_opts([
							'default'         => true,
							'default_value'   => '-1'
						]),
						array(
							array(
								'id'       => 'header_display',
								'type'     => 'button_set',
								'title'    => esc_html__('Header Display', 'auregon'),
								'options'  => array(
									'show' => esc_html__('Show', 'auregon'),
									'hide'  => esc_html__('Hide', 'auregon'),
								),
								'default'  => 'show',
							),
							array(
								'id'       => 'p_menu',
								'type'     => 'select',
								'title'    => esc_html__('Menu', 'auregon'),
								'options'  => auregon_get_nav_menu_slug(),
								'default' => '',
							),
						),
						array(
							array(
								'id'       => 'sticky_scroll',
								'type'     => 'button_set',
								'title'    => esc_html__('Sticky Scroll', 'auregon'),
								'options'  => array(
									'-1' => esc_html__('Inherit', 'auregon'),
									'pxl-sticky-stt' => esc_html__('Scroll To Top', 'auregon'),
									'pxl-sticky-stb'  => esc_html__('Scroll To Bottom', 'auregon'),
								),
								'default'  => '-1',
							),
						)
					)

				],
				'page_title' => [
					'title'  => esc_html__('Page Title', 'auregon'),
					'icon'   => 'el el-indent-left',
					'fields' => array_merge(
						auregon_page_title_opts([
							'default'         => true,
							'default_value'   => '-1'
						]),
					)
				],
				'content' => [
					'title'  => esc_html__('Content', 'auregon'),
					'icon'   => 'el-icon-pencil',
					'fields' => array_merge(
						auregon_sidebar_pos_opts(['prefix' => 'page_', 'default' => false, 'default_value' => '0']),
						array(
							array(
								'id'             => 'content_spacing',
								'type'           => 'spacing',
								'output'         => array('#pxl-wapper #pxl-main'),
								'right'          => false,
								'left'           => false,
								'mode'           => 'padding',
								'units'          => array('px'),
								'units_extended' => 'false',
								'title'          => esc_html__('Spacing Top/Bottom', 'auregon'),
								'default'        => array(
									'padding-top'    => '',
									'padding-bottom' => '',
									'units'          => 'px',
								)
							),
							array(
								'id' => 'multi_text_country_ser',
								'type' => 'multi_text',
								'title' => ('Multi Text Option'),
								'title'    => esc_html('Mutil Text', 'auregon'),
							),
						)
					)
				],
				'footer' => [
					'title'  => esc_html__('Footer', 'auregon'),
					'icon'   => 'el el-website',
					'fields' => array_merge(
						auregon_footer_opts([
							'default'         => true,
							'default_value'   => '-1'
						]),
						array(
							array(
								'id'       => 'footer_display',
								'type'     => 'button_set',
								'title'    => esc_html__('Footer Display', 'auregon'),
								'options'  => array(
									'show' => esc_html__('Show', 'auregon'),
									'hide'  => esc_html__('Hide', 'auregon'),
								),
								'default'  => 'show',
							),
							array(
								'id'       => 'p_footer_fixed',
								'type'     => 'button_set',
								'title'    => esc_html__('Footer Fixed', 'auregon'),
								'options'  => array(
									'inherit' => esc_html__('Inherit', 'auregon'),
									'on' => esc_html__('On', 'auregon'),
									'off' => esc_html__('Off', 'auregon'),
								),
								'default'  => 'inherit',
							),
							array(
								'id'       => 'back_top_top_style',
								'type'     => 'button_set',
								'title'    => esc_html__('Back to Top Style', 'auregon'),
								'options'  => array(
									'style-default' => esc_html__('Default', 'auregon'),
									'style-round' => esc_html__('Round', 'auregon'),
								),
								'default'  => 'style-default',
							),
						)
					)
				],
			]
		],

		'pxl-template' => [ //post_type
			'opt_name'            => 'pxl_hidden_template_options',
			'display_name'        => esc_html__('Template Options', 'auregon'),
			'show_options_object' => false,
			'context'  => 'advanced',
			'priority' => 'default',
			'sections'  => [
				'header' => [
					'title'  => esc_html__('General', 'auregon'),
					'icon'   => 'el-icon-website',
					'fields' => array(
						array(
							'id'    => 'template_type',
							'type'  => 'select',
							'title' => esc_html__('Type', 'auregon'),
							'options' => [
								'df'       	   => esc_html__('Select Type', 'auregon'),
								'header'       => esc_html__('Header Desktop', 'auregon'),
								'header-mobile'       => esc_html__('Header Mobile', 'auregon'),
								'footer'       => esc_html__('Footer', 'auregon'),
								'mega-menu'    => esc_html__('Mega Menu', 'auregon'),
								'page-title'   => esc_html__('Page Title', 'auregon'),
								'tab' => esc_html__('Tab', 'auregon'),
								'hidden-panel' => esc_html__('Hidden Panel', 'auregon'),
								'popup' => esc_html__('Popup', 'auregon'),
								'widget' => esc_html__('Widget Sidebar', 'auregon'),
								'page' => esc_html__('Page', 'auregon'),
								'slider' => esc_html__('Slider', 'auregon'),
							],
							'default' => 'df',
						),
						array(
							'id'    => 'header_type',
							'type'  => 'select',
							'title' => esc_html__('Header Type', 'auregon'),
							'options' => [
								'px-header--default'       	   => esc_html__('Default', 'auregon'),
								'px-header--transparent'       => esc_html__('Transparent', 'auregon'),
								'px-header--left_sidebar'       => esc_html__('Left Sidebar', 'auregon'),
							],
							'default' => 'px-header--default',
							'indent' => true,
							'required' => array(0 => 'template_type', 1 => 'equals', 2 => 'header'),
						),

						array(
							'id'    => 'header_mobile_type',
							'type'  => 'select',
							'title' => esc_html__('Header Type', 'auregon'),
							'options' => [
								'px-header--default'       	   => esc_html__('Default', 'auregon'),
								'px-header--transparent'       => esc_html__('Transparent', 'auregon'),
							],
							'default' => 'px-header--default',
							'indent' => true,
							'required' => array(0 => 'template_type', 1 => 'equals', 2 => 'header-mobile'),
						),

						array(
							'id'    => 'hidden_panel_position',
							'type'  => 'select',
							'title' => esc_html__('Hidden Panel Position', 'auregon'),
							'options' => [
								'top'       	   => esc_html__('Top', 'auregon'),
								'right'       	   => esc_html__('Right', 'auregon'),
							],
							'default' => 'right',
							'required' => array(0 => 'template_type', 1 => 'equals', 2 => 'hidden-panel'),
						),
						array(
							'id'          => 'hidden_panel_height',
							'type'        => 'text',
							'title'       => esc_html__('Hidden Panel Height', 'auregon'),
							'subtitle'       => esc_html__('Enter number.', 'auregon'),
							'transparent' => false,
							'default'     => '',
							'force_output' => true,
							'required' => array(0 => 'hidden_panel_position', 1 => 'equals', 2 => 'top'),
						),
						array(
							'id'          => 'hidden_panel_boxcolor',
							'type'        => 'color',
							'title'       => esc_html__('Box Color', 'auregon'),
							'transparent' => false,
							'default'     => '',
							'required' => array(0 => 'template_type', 1 => 'equals', 2 => 'hidden-panel'),
						),

						array(
							'id'          => 'header_sidebar_width',
							'type'        => 'slider',
							'title'       => esc_html__('Header Sidebar Width', 'auregon'),
							"default"   => 300,
							"min"       => 50,
							"step"      => 1,
							"max"       => 900,
							'force_output' => true,
							'required' => array(0 => 'header_type', 1 => 'equals', 2 => 'px-header--left_sidebar'),
						),

						array(
							'id'          => 'header_sidebar_border',
							'type'        => 'border',
							'title'       => esc_html__('Header Sidebar Border', 'auregon'),
							'force_output' => true,
							'required' => array(0 => 'header_type', 1 => 'equals', 2 => 'px-header--left_sidebar'),
							'default' => '',
						),
					),

				],
			]
		],
	];

	$metabox->add_meta_data($panels);
}
