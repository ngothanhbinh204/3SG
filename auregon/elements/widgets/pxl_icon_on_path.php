<?php
// Register Icon On Path Widget
pxl_add_custom_widget(
    array(
        'name' => 'pxl_icon_on_path',
        'title' => esc_html__('PXL Icon On Path', 'auregon'),
        'icon' => 'eicon-animation icon-brand-elementor',
        'categories' => array('pxltheme-core'),
        'params' => array(
            'sections' => array(
                // --- Path 0 (inner) ---
                array(
                    'name' => 'section_path0',
                    'label' => esc_html__('Path 0 (Inner)', 'auregon'),
                    'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
                    'controls' => array(
                        array(
                            'name' => 'path0_type',
                            'label' => esc_html__('Type', 'auregon'),
                            'type' => \Elementor\Controls_Manager::SELECT,
                            'default' => 'dot',
                            'options' => array(
                                'dot' => esc_html__('Dot', 'auregon'),
                                'icon' => esc_html__('Image Icon', 'auregon'),
                            ),
                        ),
                        array(
                            'name' => 'path0_dot_radius',
                            'label' => esc_html__('Dot Radius', 'auregon'),
                            'type' => \Elementor\Controls_Manager::SLIDER,
                            'size_units' => array('px'),
                            'range' => array(
                                'px' => array(
                                    'min' => 1,
                                    'max' => 20,
                                ),
                            ),
                            'default' => array(
                                'size' => 4,
                                'unit' => 'px',
                            ),
                            'condition' => array(
                                'path0_type' => 'dot',
                            ),
                        ),
                        array(
                            'name' => 'path0_dot_color',
                            'label' => esc_html__('Dot Fill Color', 'auregon'),
                            'type' => \Elementor\Controls_Manager::COLOR,
                            'default' => '#72BEF9',
                            'condition' => array(
                                'path0_type' => 'dot',
                            ),
                        ),
                        array(
                            'name' => 'path0_dot_border_color',
                            'label' => esc_html__('Dot Border Color', 'auregon'),
                            'type' => \Elementor\Controls_Manager::COLOR,
                            'default' => '#5B57E7',
                            'condition' => array(
                                'path0_type' => 'dot',
                            ),
                        ),
                        array(
                            'name' => 'path0_dot_border_width',
                            'label' => esc_html__('Dot Border Width', 'auregon'),
                            'type' => \Elementor\Controls_Manager::SLIDER,
                            'size_units' => array('px'),
                            'range' => array(
                                'px' => array(
                                    'min' => 0,
                                    'max' => 10,
                                ),
                            ),
                            'default' => array(
                                'size' => 1,
                                'unit' => 'px',
                            ),
                            'condition' => array(
                                'path0_type' => 'dot',
                            ),
                        ),
                        array(
                            'name' => 'path0_icon_image',
                            'label' => esc_html__('Icon Image', 'auregon'),
                            'type' => \Elementor\Controls_Manager::MEDIA,
                            'condition' => array(
                                'path0_type' => 'icon',
                            ),
                        ),
                        array(
                            'name' => 'path0_icon_size',
                            'label' => esc_html__('Background Size', 'auregon'),
                            'type' => \Elementor\Controls_Manager::SLIDER,
                            'size_units' => array('px'),
                            'range' => array(
                                'px' => array(
                                    'min' => 10,
                                    'max' => 200,
                                ),
                            ),
                            'default' => array(
                                'size' => 24,
                                'unit' => 'px',
                            ),
                            'condition' => array(
                                'path0_type' => 'icon',
                            ),
                        ),
                        array(
                            'name' => 'path0_icon_image_size',
                            'label' => esc_html__('Image Size', 'auregon'),
                            'type' => \Elementor\Controls_Manager::SLIDER,
                            'size_units' => array('px'),
                            'range' => array(
                                'px' => array(
                                    'min' => 10,
                                    'max' => 200,
                                ),
                            ),
                            'default' => array(
                                'size' => 20,
                                'unit' => 'px',
                            ),
                            'condition' => array(
                                'path0_type' => 'icon',
                            ),
                        ),
                        array(
                            'name' => 'path0_icon_bg_color',
                            'label' => esc_html__('Icon Background Color', 'auregon'),
                            'type' => \Elementor\Controls_Manager::COLOR,
                            'default' => '#72BEF9',
                            'condition' => array(
                                'path0_type' => 'icon',
                            ),
                        ),
                        array(
                            'name' => 'path0_icon_border_color',
                            'label' => esc_html__('Icon Border Color', 'auregon'),
                            'type' => \Elementor\Controls_Manager::COLOR,
                            'default' => '#5B57E7',
                            'condition' => array(
                                'path0_type' => 'icon',
                            ),
                        ),
                        array(
                            'name' => 'path0_icon_border_width',
                            'label' => esc_html__('Icon Border Width', 'auregon'),
                            'type' => \Elementor\Controls_Manager::SLIDER,
                            'size_units' => array('px'),
                            'range' => array(
                                'px' => array(
                                    'min' => 0,
                                    'max' => 10,
                                ),
                            ),
                            'default' => array(
                                'size' => 1,
                                'unit' => 'px',
                            ),
                            'condition' => array(
                                'path0_type' => 'icon',
                            ),
                        ),
                        array(
                            'name' => 'path0_duration',
                            'label' => esc_html__('Duration', 'auregon'),
                            'type' => \Elementor\Controls_Manager::NUMBER,
                            'default' => 4,
                        ),
                    ),
                ),
                // --- Path 1 ---
                array(
                    'name' => 'section_path1',
                    'label' => esc_html__('Path 1', 'auregon'),
                    'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
                    'controls' => array(
                        array(
                            'name' => 'path1_type',
                            'label' => esc_html__('Type', 'auregon'),
                            'type' => \Elementor\Controls_Manager::SELECT,
                            'default' => 'dot',
                            'options' => array(
                                'dot' => esc_html__('Dot', 'auregon'),
                                'icon' => esc_html__('Image Icon', 'auregon'),
                            ),
                        ),
                        array(
                            'name' => 'path1_dot_radius',
                            'label' => esc_html__('Dot Radius', 'auregon'),
                            'type' => \Elementor\Controls_Manager::SLIDER,
                            'size_units' => array('px'),
                            'range' => array(
                                'px' => array(
                                    'min' => 1,
                                    'max' => 20,
                                ),
                            ),
                            'default' => array(
                                'size' => 4,
                                'unit' => 'px',
                            ),
                            'condition' => array(
                                'path1_type' => 'dot',
                            ),
                        ),
                        array(
                            'name' => 'path1_dot_color',
                            'label' => esc_html__('Dot Fill Color', 'auregon'),
                            'type' => \Elementor\Controls_Manager::COLOR,
                            'default' => '#72BEF9',
                            'condition' => array(
                                'path1_type' => 'dot',
                            ),
                        ),
                        array(
                            'name' => 'path1_dot_border_color',
                            'label' => esc_html__('Dot Border Color', 'auregon'),
                            'type' => \Elementor\Controls_Manager::COLOR,
                            'default' => '#5B57E7',
                            'condition' => array(
                                'path1_type' => 'dot',
                            ),
                        ),
                        array(
                            'name' => 'path1_dot_border_width',
                            'label' => esc_html__('Dot Border Width', 'auregon'),
                            'type' => \Elementor\Controls_Manager::SLIDER,
                            'size_units' => array('px'),
                            'range' => array(
                                'px' => array(
                                    'min' => 0,
                                    'max' => 10,
                                ),
                            ),
                            'default' => array(
                                'size' => 1,
                                'unit' => 'px',
                            ),
                            'condition' => array(
                                'path1_type' => 'dot',
                            ),
                        ),
                        array(
                            'name' => 'path1_icon_image',
                            'label' => esc_html__('Icon Image', 'auregon'),
                            'type' => \Elementor\Controls_Manager::MEDIA,
                            'condition' => array(
                                'path1_type' => 'icon',
                            ),
                        ),
                        array(
                            'name' => 'path1_icon_size',
                            'label' => esc_html__('Background Size', 'auregon'),
                            'type' => \Elementor\Controls_Manager::SLIDER,
                            'size_units' => array('px'),
                            'range' => array(
                                'px' => array(
                                    'min' => 10,
                                    'max' => 200,
                                ),
                            ),
                            'default' => array(
                                'size' => 24,
                                'unit' => 'px',
                            ),
                            'condition' => array(
                                'path1_type' => 'icon',
                            ),
                        ),
                        array(
                            'name' => 'path1_icon_image_size',
                            'label' => esc_html__('Image Size', 'auregon'),
                            'type' => \Elementor\Controls_Manager::SLIDER,
                            'size_units' => array('px'),
                            'range' => array(
                                'px' => array(
                                    'min' => 10,
                                    'max' => 200,
                                ),
                            ),
                            'default' => array(
                                'size' => 20,
                                'unit' => 'px',
                            ),
                            'condition' => array(
                                'path1_type' => 'icon',
                            ),
                        ),
                        array(
                            'name' => 'path1_icon_bg_color',
                            'label' => esc_html__('Icon Background Color', 'auregon'),
                            'type' => \Elementor\Controls_Manager::COLOR,
                            'default' => '#72BEF9',
                            'condition' => array(
                                'path1_type' => 'icon',
                            ),
                        ),
                        array(
                            'name' => 'path1_icon_border_color',
                            'label' => esc_html__('Icon Border Color', 'auregon'),
                            'type' => \Elementor\Controls_Manager::COLOR,
                            'default' => '#5B57E7',
                            'condition' => array(
                                'path1_type' => 'icon',
                            ),
                        ),
                        array(
                            'name' => 'path1_icon_border_width',
                            'label' => esc_html__('Icon Border Width', 'auregon'),
                            'type' => \Elementor\Controls_Manager::SLIDER,
                            'size_units' => array('px'),
                            'range' => array(
                                'px' => array(
                                    'min' => 0,
                                    'max' => 10,
                                ),
                            ),
                            'default' => array(
                                'size' => 1,
                                'unit' => 'px',
                            ),
                            'condition' => array(
                                'path1_type' => 'icon',
                            ),
                        ),
                        array(
                            'name' => 'path1_duration',
                            'label' => esc_html__('Duration', 'auregon'),
                            'type' => \Elementor\Controls_Manager::NUMBER,
                            'default' => 5,
                        ),
                    ),
                ),
                // --- Path 2 ---
                array(
                    'name' => 'section_path2',
                    'label' => esc_html__('Path 2', 'auregon'),
                    'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
                    'controls' => array(
                        array(
                            'name' => 'path2_type',
                            'label' => esc_html__('Type', 'auregon'),
                            'type' => \Elementor\Controls_Manager::SELECT,
                            'default' => 'dot',
                            'options' => array(
                                'dot' => esc_html__('Dot', 'auregon'),
                                'icon' => esc_html__('Image Icon', 'auregon'),
                            ),
                        ),
                        array(
                            'name' => 'path2_dot_radius',
                            'label' => esc_html__('Dot Radius', 'auregon'),
                            'type' => \Elementor\Controls_Manager::SLIDER,
                            'size_units' => array('px'),
                            'range' => array(
                                'px' => array(
                                    'min' => 1,
                                    'max' => 20,
                                ),
                            ),
                            'default' => array(
                                'size' => 4,
                                'unit' => 'px',
                            ),
                            'condition' => array(
                                'path2_type' => 'dot',
                            ),
                        ),
                        array(
                            'name' => 'path2_dot_color',
                            'label' => esc_html__('Dot Fill Color', 'auregon'),
                            'type' => \Elementor\Controls_Manager::COLOR,
                            'default' => '#72BEF9',
                            'condition' => array(
                                'path2_type' => 'dot',
                            ),
                        ),
                        array(
                            'name' => 'path2_dot_border_color',
                            'label' => esc_html__('Dot Border Color', 'auregon'),
                            'type' => \Elementor\Controls_Manager::COLOR,
                            'default' => '#5B57E7',
                            'condition' => array(
                                'path2_type' => 'dot',
                            ),
                        ),
                        array(
                            'name' => 'path2_dot_border_width',
                            'label' => esc_html__('Dot Border Width', 'auregon'),
                            'type' => \Elementor\Controls_Manager::SLIDER,
                            'size_units' => array('px'),
                            'range' => array(
                                'px' => array(
                                    'min' => 0,
                                    'max' => 10,
                                ),
                            ),
                            'default' => array(
                                'size' => 1,
                                'unit' => 'px',
                            ),
                            'condition' => array(
                                'path2_type' => 'dot',
                            ),
                        ),
                        array(
                            'name' => 'path2_icon_image',
                            'label' => esc_html__('Icon Image', 'auregon'),
                            'type' => \Elementor\Controls_Manager::MEDIA,
                            'condition' => array(
                                'path2_type' => 'icon',
                            ),
                        ),
                        array(
                            'name' => 'path2_icon_size',
                            'label' => esc_html__('Background Size', 'auregon'),
                            'type' => \Elementor\Controls_Manager::SLIDER,
                            'size_units' => array('px'),
                            'range' => array(
                                'px' => array(
                                    'min' => 10,
                                    'max' => 200,
                                ),
                            ),
                            'default' => array(
                                'size' => 24,
                                'unit' => 'px',
                            ),
                            'condition' => array(
                                'path2_type' => 'icon',
                            ),
                        ),
                        array(
                            'name' => 'path2_icon_image_size',
                            'label' => esc_html__('Image Size', 'auregon'),
                            'type' => \Elementor\Controls_Manager::SLIDER,
                            'size_units' => array('px'),
                            'range' => array(
                                'px' => array(
                                    'min' => 10,
                                    'max' => 200,
                                ),
                            ),
                            'default' => array(
                                'size' => 20,
                                'unit' => 'px',
                            ),
                            'condition' => array(
                                'path2_type' => 'icon',
                            ),
                        ),
                        array(
                            'name' => 'path2_icon_bg_color',
                            'label' => esc_html__('Icon Background Color', 'auregon'),
                            'type' => \Elementor\Controls_Manager::COLOR,
                            'default' => '#72BEF9',
                            'condition' => array(
                                'path2_type' => 'icon',
                            ),
                        ),
                        array(
                            'name' => 'path2_icon_border_color',
                            'label' => esc_html__('Icon Border Color', 'auregon'),
                            'type' => \Elementor\Controls_Manager::COLOR,
                            'default' => '#5B57E7',
                            'condition' => array(
                                'path2_type' => 'icon',
                            ),
                        ),
                        array(
                            'name' => 'path2_icon_border_width',
                            'label' => esc_html__('Icon Border Width', 'auregon'),
                            'type' => \Elementor\Controls_Manager::SLIDER,
                            'size_units' => array('px'),
                            'range' => array(
                                'px' => array(
                                    'min' => 0,
                                    'max' => 10,
                                ),
                            ),
                            'default' => array(
                                'size' => 1,
                                'unit' => 'px',
                            ),
                            'condition' => array(
                                'path2_type' => 'icon',
                            ),
                        ),
                        array(
                            'name' => 'path2_duration',
                            'label' => esc_html__('Duration', 'auregon'),
                            'type' => \Elementor\Controls_Manager::NUMBER,
                            'default' => 6,
                        ),
                    ),
                ),
                // --- Path 3 (outer) ---
                array(
                    'name' => 'section_path3',
                    'label' => esc_html__('Path 3 (Outer)', 'auregon'),
                    'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
                    'controls' => array(
                        array(
                            'name' => 'path3_type',
                            'label' => esc_html__('Type', 'auregon'),
                            'type' => \Elementor\Controls_Manager::SELECT,
                            'default' => 'dot',
                            'options' => array(
                                'dot' => esc_html__('Dot', 'auregon'),
                                'icon' => esc_html__('Image Icon', 'auregon'),
                            ),
                        ),
                        array(
                            'name' => 'path3_dot_radius',
                            'label' => esc_html__('Dot Radius', 'auregon'),
                            'type' => \Elementor\Controls_Manager::SLIDER,
                            'size_units' => array('px'),
                            'range' => array(
                                'px' => array(
                                    'min' => 1,
                                    'max' => 20,
                                ),
                            ),
                            'default' => array(
                                'size' => 4,
                                'unit' => 'px',
                            ),
                            'condition' => array(
                                'path3_type' => 'dot',
                            ),
                        ),
                        array(
                            'name' => 'path3_dot_color',
                            'label' => esc_html__('Dot Fill Color', 'auregon'),
                            'type' => \Elementor\Controls_Manager::COLOR,
                            'default' => '#72BEF9',
                            'condition' => array(
                                'path3_type' => 'dot',
                            ),
                        ),
                        array(
                            'name' => 'path3_dot_border_color',
                            'label' => esc_html__('Dot Border Color', 'auregon'),
                            'type' => \Elementor\Controls_Manager::COLOR,
                            'default' => '#5B57E7',
                            'condition' => array(
                                'path3_type' => 'dot',
                            ),
                        ),
                        array(
                            'name' => 'path3_dot_border_width',
                            'label' => esc_html__('Dot Border Width', 'auregon'),
                            'type' => \Elementor\Controls_Manager::SLIDER,
                            'size_units' => array('px'),
                            'range' => array(
                                'px' => array(
                                    'min' => 0,
                                    'max' => 10,
                                ),
                            ),
                            'default' => array(
                                'size' => 1,
                                'unit' => 'px',
                            ),
                            'condition' => array(
                                'path3_type' => 'dot',
                            ),
                        ),
                        array(
                            'name' => 'path3_icon_image',
                            'label' => esc_html__('Icon Image', 'auregon'),
                            'type' => \Elementor\Controls_Manager::MEDIA,
                            'condition' => array(
                                'path3_type' => 'icon',
                            ),
                        ),
                        array(
                            'name' => 'path3_icon_size',
                            'label' => esc_html__('Background Size', 'auregon'),
                            'type' => \Elementor\Controls_Manager::SLIDER,
                            'size_units' => array('px'),
                            'range' => array(
                                'px' => array(
                                    'min' => 10,
                                    'max' => 200,
                                ),
                            ),
                            'default' => array(
                                'size' => 24,
                                'unit' => 'px',
                            ),
                            'condition' => array(
                                'path3_type' => 'icon',
                            ),
                        ),
                        array(
                            'name' => 'path3_icon_image_size',
                            'label' => esc_html__('Image Size', 'auregon'),
                            'type' => \Elementor\Controls_Manager::SLIDER,
                            'size_units' => array('px'),
                            'range' => array(
                                'px' => array(
                                    'min' => 10,
                                    'max' => 200,
                                ),
                            ),
                            'default' => array(
                                'size' => 20,
                                'unit' => 'px',
                            ),
                            'condition' => array(
                                'path3_type' => 'icon',
                            ),
                        ),
                        array(
                            'name' => 'path3_icon_bg_color',
                            'label' => esc_html__('Icon Background Color', 'auregon'),
                            'type' => \Elementor\Controls_Manager::COLOR,
                            'default' => '#72BEF9',
                            'condition' => array(
                                'path3_type' => 'icon',
                            ),
                        ),
                        array(
                            'name' => 'path3_icon_border_color',
                            'label' => esc_html__('Icon Border Color', 'auregon'),
                            'type' => \Elementor\Controls_Manager::COLOR,
                            'default' => '#5B57E7',
                            'condition' => array(
                                'path3_type' => 'icon',
                            ),
                        ),
                        array(
                            'name' => 'path3_icon_border_width',
                            'label' => esc_html__('Icon Border Width', 'auregon'),
                            'type' => \Elementor\Controls_Manager::SLIDER,
                            'size_units' => array('px'),
                            'range' => array(
                                'px' => array(
                                    'min' => 0,
                                    'max' => 10,
                                ),
                            ),
                            'default' => array(
                                'size' => 1,
                                'unit' => 'px',
                            ),
                            'condition' => array(
                                'path3_type' => 'icon',
                            ),
                        ),
                        array(
                            'name' => 'path3_duration',
                            'label' => esc_html__('Duration', 'auregon'),
                            'type' => \Elementor\Controls_Manager::NUMBER,
                            'default' => 7,
                        ),
                    ),
                ),
                // --- Path 4 (outermost) ---
                array(
                    'name' => 'section_path4',
                    'label' => esc_html__('Path 4 (Outermost)', 'auregon'),
                    'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
                    'controls' => array(
                        array(
                            'name' => 'path4_type',
                            'label' => esc_html__('Type', 'auregon'),
                            'type' => \Elementor\Controls_Manager::SELECT,
                            'default' => 'dot',
                            'options' => array(
                                'dot' => esc_html__('Dot', 'auregon'),
                                'icon' => esc_html__('Image Icon', 'auregon'),
                            ),
                        ),
                        array(
                            'name' => 'path4_dot_radius',
                            'label' => esc_html__('Dot Radius', 'auregon'),
                            'type' => \Elementor\Controls_Manager::SLIDER,
                            'size_units' => array('px'),
                            'range' => array(
                                'px' => array(
                                    'min' => 1,
                                    'max' => 20,
                                ),
                            ),
                            'default' => array(
                                'size' => 4,
                                'unit' => 'px',
                            ),
                            'condition' => array(
                                'path4_type' => 'dot',
                            ),
                        ),
                        array(
                            'name' => 'path4_dot_color',
                            'label' => esc_html__('Dot Fill Color', 'auregon'),
                            'type' => \Elementor\Controls_Manager::COLOR,
                            'default' => '#72BEF9',
                            'condition' => array(
                                'path4_type' => 'dot',
                            ),
                        ),
                        array(
                            'name' => 'path4_dot_border_color',
                            'label' => esc_html__('Dot Border Color', 'auregon'),
                            'type' => \Elementor\Controls_Manager::COLOR,
                            'default' => '#5B57E7',
                            'condition' => array(
                                'path4_type' => 'dot',
                            ),
                        ),
                        array(
                            'name' => 'path4_dot_border_width',
                            'label' => esc_html__('Dot Border Width', 'auregon'),
                            'type' => \Elementor\Controls_Manager::SLIDER,
                            'size_units' => array('px'),
                            'range' => array(
                                'px' => array(
                                    'min' => 0,
                                    'max' => 10,
                                ),
                            ),
                            'default' => array(
                                'size' => 1,
                                'unit' => 'px',
                            ),
                            'condition' => array(
                                'path4_type' => 'dot',
                            ),
                        ),
                        array(
                            'name' => 'path4_icon_image',
                            'label' => esc_html__('Icon Image', 'auregon'),
                            'type' => \Elementor\Controls_Manager::MEDIA,
                            'condition' => array(
                                'path4_type' => 'icon',
                            ),
                        ),
                        array(
                            'name' => 'path4_icon_size',
                            'label' => esc_html__('Background Size', 'auregon'),
                            'type' => \Elementor\Controls_Manager::SLIDER,
                            'size_units' => array('px'),
                            'range' => array(
                                'px' => array(
                                    'min' => 10,
                                    'max' => 200,
                                ),
                            ),
                            'default' => array(
                                'size' => 24,
                                'unit' => 'px',
                            ),
                            'condition' => array(
                                'path4_type' => 'icon',
                            ),
                        ),
                        array(
                            'name' => 'path4_icon_image_size',
                            'label' => esc_html__('Image Size', 'auregon'),
                            'type' => \Elementor\Controls_Manager::SLIDER,
                            'size_units' => array('px'),
                            'range' => array(
                                'px' => array(
                                    'min' => 10,
                                    'max' => 200,
                                ),
                            ),
                            'default' => array(
                                'size' => 20,
                                'unit' => 'px',
                            ),
                            'condition' => array(
                                'path4_type' => 'icon',
                            ),
                        ),
                        array(
                            'name' => 'path4_icon_bg_color',
                            'label' => esc_html__('Icon Background Color', 'auregon'),
                            'type' => \Elementor\Controls_Manager::COLOR,
                            'default' => '#72BEF9',
                            'condition' => array(
                                'path4_type' => 'icon',
                            ),
                        ),
                        array(
                            'name' => 'path4_icon_border_color',
                            'label' => esc_html__('Icon Border Color', 'auregon'),
                            'type' => \Elementor\Controls_Manager::COLOR,
                            'default' => '#5B57E7',
                            'condition' => array(
                                'path4_type' => 'icon',
                            ),
                        ),
                        array(
                            'name' => 'path4_icon_border_width',
                            'label' => esc_html__('Icon Border Width', 'auregon'),
                            'type' => \Elementor\Controls_Manager::SLIDER,
                            'size_units' => array('px'),
                            'range' => array(
                                'px' => array(
                                    'min' => 0,
                                    'max' => 10,
                                ),
                            ),
                            'default' => array(
                                'size' => 1,
                                'unit' => 'px',
                            ),
                            'condition' => array(
                                'path4_type' => 'icon',
                            ),
                        ),
                        array(
                            'name' => 'path4_duration',
                            'label' => esc_html__('Duration', 'auregon'),
                            'type' => \Elementor\Controls_Manager::NUMBER,
                            'default' => 8,
                        ),
                    ),
                ),
            ),
        ),
    ),
    auregon_get_class_widget_path()
);
