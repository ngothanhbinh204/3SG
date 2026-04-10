<?php
// Register Banner Widget
pxl_add_custom_widget(
    array(
        'name' => 'pxl_banner',
        'title' => esc_html__('Case Banner', 'auregon'),
        'icon' => 'eicon-banner icon-brand-elementor',
        'categories' => array('pxltheme-core'),
        'params' => array(
            'sections' => array(
                array(
                    'name' => 'section_layout',
                    'label' => esc_html__('Layout', 'auregon'),
                    'tab' => \Elementor\Controls_Manager::TAB_LAYOUT,
                    'controls' => array(
                        array(
                            'name' => 'layout',
                            'label' => esc_html__('Templates', 'auregon'),
                            'type' => 'layoutcontrol',
                            'default' => '1',
                            'options' => [
                                '1' => [
                                    'label' => esc_html__('Layout 1', 'auregon'),
                                    'image' => get_template_directory_uri() . '/elements/widgets/img-layout/pxl_banner/layout1.jpg'
                                ],
                                '2' => [
                                    'label' => esc_html__('Layout 2', 'auregon'),
                                    'image' => get_template_directory_uri() . '/elements/widgets/img-layout/pxl_banner/layout2.jpg'
                                ],
                                '3' => [
                                    'label' => esc_html__('Layout 3', 'auregon'),
                                    'image' => get_template_directory_uri() . '/elements/widgets/img-layout/pxl_banner/layout3.jpg'
                                ],
                            ],
                        ),
                    ),
                ),
                array(
                    'name' => 'section_content_top',
                    'label' => esc_html__('Top Icon', 'auregon'),
                    'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
                    'condition' => [
                        'layout' => ['1', '3'],
                    ],
                    'controls' => array(
                        array(
                            'name' => 'icon_type_top',
                            'label' => esc_html__('Icon Type', 'auregon'),
                            'type' => \Elementor\Controls_Manager::SELECT,
                            'options' => [
                                'icon' => 'Icon',
                                'image' => 'Image',
                            ],
                            'default' => 'icon',
                        ),
                        array(
                            'name' => 'icon_top',
                            'label' => esc_html__('Icon', 'auregon'),
                            'type' => \Elementor\Controls_Manager::ICONS,
                            'fa4compatibility' => 'icon',
                            'condition' => [
                                'icon_type_top' => ['icon'],
                            ],
                        ),
                        array(
                            'name' => 'icon_image_top',
                            'label' => esc_html__('Icon Image', 'auregon'),
                            'type' => \Elementor\Controls_Manager::MEDIA,
                            'condition' => [
                                'icon_type_top' => ['image'],
                            ],
                        ),
                    ),
                ),
                array(
                    'name' => 'section_content_left',
                    'label' => esc_html__('Left Icon', 'auregon'),
                    'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
                    'controls' => array(
                        array(
                            'name' => 'icon_type_left',
                            'label' => esc_html__('Icon Type', 'auregon'),
                            'type' => \Elementor\Controls_Manager::SELECT,
                            'options' => [
                                'icon' => 'Icon',
                                'image' => 'Image',
                            ],
                            'default' => 'icon',
                        ),
                        array(
                            'name' => 'icon_left',
                            'label' => esc_html__('Icon', 'auregon'),
                            'type' => \Elementor\Controls_Manager::ICONS,
                            'fa4compatibility' => 'icon',
                            'condition' => [
                                'icon_type_left' => ['icon'],
                            ],
                        ),
                        array(
                            'name' => 'icon_image_left',
                            'label' => esc_html__('Icon Image', 'auregon'),
                            'type' => \Elementor\Controls_Manager::MEDIA,
                            'condition' => [
                                'icon_type_left' => ['image'],
                            ],
                        ),
                    ),
                ),
                array(
                    'name' => 'section_content_right',
                    'label' => esc_html__('Right Icon', 'auregon'),
                    'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
                    'controls' => array(
                        array(
                            'name' => 'icon_type_right',
                            'label' => esc_html__('Icon Type', 'auregon'),
                            'type' => \Elementor\Controls_Manager::SELECT,
                            'options' => [
                                'icon' => 'Icon',
                                'image' => 'Image',
                            ],
                            'default' => 'icon',
                        ),
                        array(
                            'name' => 'icon_right',
                            'label' => esc_html__('Icon', 'auregon'),
                            'type' => \Elementor\Controls_Manager::ICONS,
                            'fa4compatibility' => 'icon',
                            'condition' => [
                                'icon_type_right' => ['icon'],
                            ],
                        ),
                        array(
                            'name' => 'icon_image_right',
                            'label' => esc_html__('Icon Image', 'auregon'),
                            'type' => \Elementor\Controls_Manager::MEDIA,
                            'condition' => [
                                'icon_type_right' => ['image'],
                            ],
                        ),
                    ),
                ),
                array(
                    'name' => 'section_content_small_left',
                    'label' => esc_html__('Small Left Icon', 'auregon'),
                    'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
                    'condition' => [
                        'layout' => ['1', '3'],
                    ],
                    'controls' => array(
                        array(
                            'name' => 'icon_type_small_left',
                            'label' => esc_html__('Icon Type', 'auregon'),
                            'type' => \Elementor\Controls_Manager::SELECT,
                            'options' => [
                                'icon' => 'Icon',
                                'image' => 'Image',
                            ],
                            'default' => 'icon',
                        ),
                        array(
                            'name' => 'icon_small_left',
                            'label' => esc_html__('Icon', 'auregon'),
                            'type' => \Elementor\Controls_Manager::ICONS,
                            'fa4compatibility' => 'icon',
                            'condition' => [
                                'icon_type_small_left' => ['icon'],
                            ],
                        ),
                        array(
                            'name' => 'icon_image_small_left',
                            'label' => esc_html__('Icon Image', 'auregon'),
                            'type' => \Elementor\Controls_Manager::MEDIA,
                            'condition' => [
                                'icon_type_small_left' => ['image'],
                            ],
                        ),
                    ),
                ),
                array(
                    'name' => 'section_content_small_right',
                    'label' => esc_html__('Small Right Icon', 'auregon'),
                    'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
                    'controls' => array(
                        array(
                            'name' => 'icon_type_small_right',
                            'label' => esc_html__('Icon Type', 'auregon'),
                            'type' => \Elementor\Controls_Manager::SELECT,
                            'options' => [
                                'icon' => 'Icon',
                                'image' => 'Image',
                            ],
                            'default' => 'icon',
                        ),
                        array(
                            'name' => 'icon_small_right',
                            'label' => esc_html__('Icon', 'auregon'),
                            'type' => \Elementor\Controls_Manager::ICONS,
                            'fa4compatibility' => 'icon',
                            'condition' => [
                                'icon_type_small_right' => ['icon'],
                            ],
                        ),
                        array(
                            'name' => 'icon_image_small_right',
                            'label' => esc_html__('Icon Image', 'auregon'),
                            'type' => \Elementor\Controls_Manager::MEDIA,
                            'condition' => [
                                'icon_type_small_right' => ['image'],
                            ],
                        ),
                    ),
                ),
                array(
                    'name' => 'section_content_center',
                    'label' => esc_html__('Center Icon', 'auregon'),
                    'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
                    'condition' => [
                        'layout' => ['1', '3'],
                    ],
                    'controls' => array(
                        array(
                            'name' => 'icon_type_center',
                            'label' => esc_html__('Icon Type', 'auregon'),
                            'type' => \Elementor\Controls_Manager::SELECT,
                            'options' => [
                                'icon' => 'Icon',
                                'image' => 'Image',
                            ],
                            'default' => 'icon',
                        ),
                        array(
                            'name' => 'icon_center',
                            'label' => esc_html__('Icon', 'auregon'),
                            'type' => \Elementor\Controls_Manager::ICONS,
                            'fa4compatibility' => 'icon',
                            'condition' => [
                                'icon_type_center' => ['icon'],
                            ],
                        ),
                        array(
                            'name' => 'icon_image_center',
                            'label' => esc_html__('Icon Image', 'auregon'),
                            'type' => \Elementor\Controls_Manager::MEDIA,
                            'condition' => [
                                'icon_type_center' => ['image'],
                            ],
                        ),
                    ),
                ),
                auregon_widget_animation_settings(),
            ),
        ),
    ),
    auregon_get_class_widget_path()
);
