<?php
pxl_add_custom_widget(
    array(
        'name' => 'pxl_positions_list',
        'title' => esc_html__('Case Positions List', 'auregon'),
        'icon' => 'eicon-editor-list-ul icon-brand-elementor',
        'categories' => array('pxltheme-core'),
        'scripts' => [
            'imagesloaded',
            'isotope',
            'pxl-post-grid',
        ],
        'params' => array(
            'sections' => array(
                array(
                    'name' => 'section_content',
                    'label' => esc_html__('Content', 'auregon'),
                    'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
                    'controls' => array(
                        array(
                            'name' => 'show_fillter',
                            'label' => esc_html__('Show Filter', 'auregon'),
                            'default' => 'false',
                            'type' => \Elementor\Controls_Manager::SWITCHER,
                        ),
                        array(
                            'name' => 'title',
                            'label' => esc_html__('Title', 'auregon'),
                            'type' => \Elementor\Controls_Manager::TEXT,
                            'label_block' => true,
                        ),
                        array(
                            'name' => 'subtitle',
                            'label' => esc_html__('Subtitle', 'auregon'),
                            'type' => \Elementor\Controls_Manager::TEXT,
                            'label_block' => true,
                        ),
                        array(
                            'name' => 'list_name',
                            'label' => esc_html__('List Name Fillter', 'auregon'),
                            'type' => \Elementor\Controls_Manager::REPEATER,
                            'default' => [],
                            'controls' => array(
                                array(
                                    'name' => 'title_fillter',
                                    'label' => esc_html__('Title', 'auregon'),
                                    'type' => \Elementor\Controls_Manager::TEXT,
                                    'label_block' => true,
                                ),
                            ),
                            'title_field' => '{{{ title_fillter }}}',
                        ),
                        array(
                            'name' => 'limit',
                            'label' => esc_html__('Items Limit', 'auregon'),
                            'type' => \Elementor\Controls_Manager::NUMBER,
                            'default' => '',
                            'description' => esc_html__('Number of items to show initially. Leave empty to show all items.', 'auregon'),
                            'min' => 1,
                        ),
                        array(
                            'name' => 'show_load_more',
                            'label' => esc_html__('Show Load More', 'auregon'),
                            'type' => \Elementor\Controls_Manager::SWITCHER,
                            'default' => 'yes',
                        ),
                        array(
                            'name' => 'load_more_text',
                            'label' => esc_html__('Load More Text', 'auregon'),
                            'type' => \Elementor\Controls_Manager::TEXT,
                            'default' => esc_html__('Load More', 'auregon'),
                            'condition' => [
                                'limit!' => '',
                            ],
                        ),
                        array(
                            'name' => 'positions',
                            'label' => esc_html__('Content', 'auregon'),
                            'type' => \Elementor\Controls_Manager::REPEATER,
                            'controls' => array(
                                array(
                                    'name' => 'title_item',
                                    'label' => esc_html__('Title Item', 'auregon'),
                                    'type' => \Elementor\Controls_Manager::TEXT,
                                    'label_block' => true,
                                ),
                                array(
                                    'name' => 'label',
                                    'label' => esc_html__('Label', 'auregon'),
                                    'type' => \Elementor\Controls_Manager::TEXT,
                                    'rows' => 10,
                                    'show_label' => false,
                                ),
                                array(
                                    'name' => 'content',
                                    'label' => esc_html__('Content', 'auregon'),
                                    'type' => \Elementor\Controls_Manager::TEXTAREA,
                                    'rows' => 10,
                                    'show_label' => false,
                                ),
                                array(
                                    'name' => 'btn_text',
                                    'label' => esc_html__('Button Text', 'auregon'),
                                    'type' => \Elementor\Controls_Manager::TEXT,
                                ),
                                array(
                                    'name' => 'link',
                                    'label' => esc_html__('Link', 'auregon'),
                                    'type' => \Elementor\Controls_Manager::URL,
                                    'label_block' => true,
                                ),
                                array(
                                    'name' => 'social',
                                    'label' => esc_html__('Icon', 'auregon'),
                                    'type' => 'pxl_links',
                                ),
                            ),
                            'title_field' => '{{{ content }}}',
                        ),
                    ),
                ),
                array(
                    'name' => 'section_style',
                    'label' => esc_html__('Style', 'auregon'),
                    'tab' => \Elementor\Controls_Manager::TAB_STYLE,
                    'controls' => array(
                        array(
                            'name' => 'item_spacer',
                            'label' => esc_html__('Item Spacer', 'auregon'),
                            'type' => \Elementor\Controls_Manager::SLIDER,
                            'control_type' => 'responsive',
                            'size_units' => ['px'],
                            'range' => [
                                'px' => [
                                    'min' => 0,
                                    'max' => 3000,
                                ],
                            ],
                            'selectors' => [
                                '{{WRAPPER}} .pxl-positions-list1 .pxl-grid-item + .pxl-grid-item' => 'margin-top: {{SIZE}}{{UNIT}};padding-top: {{SIZE}}{{UNIT}};',
                            ],
                        ),
                        array(
                            'name' => 'content_width',
                            'label' => esc_html__('Content Width', 'auregon'),
                            'type' => \Elementor\Controls_Manager::SLIDER,
                            'control_type' => 'responsive',
                            'size_units' => ['px'],
                            'default' => [
                                'unit' => 'px',
                            ],
                            'range' => [
                                'px' => [
                                    'min' => 0,
                                    'max' => 3000,
                                ],
                            ],
                            'selectors' => [
                                '{{WRAPPER}} .pxl-positions-list1 .pxl-item--content' => 'max-width: {{SIZE}}{{UNIT}};',
                            ],
                            'separator' => 'after',
                        ),
                    ),
                ),
                auregon_widget_animation_settings(),
            ),
        ),
    ),
    auregon_get_class_widget_path()
);
