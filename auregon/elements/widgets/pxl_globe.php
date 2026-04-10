<?php
// Register Button Widget
pxl_add_custom_widget(
    array(
        'name' => 'pxl_globe',
        'title' => esc_html__('Case Globe', 'auregon'),
        'icon' => 'eicon-globe icon-brand-elementor',
        'categories' => array('pxltheme-core'),
        'scripts' => array(
            'auregon-three',
            'pxl-globe',
        ),
        'params' => array(
            'sections' => array(
                array(
                    'name' => 'source_section',
                    'label' => esc_html__('Globe Settings', 'auregon'),
                    'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
                    'controls' => array(
                        array(
                            'name' => 'globe_height',
                            'label' => esc_html__('Globe Height', 'auregon'),
                            'type' => \Elementor\Controls_Manager::SLIDER,
                            'control_type' => 'responsive',
                            'size_units' => ['px'],
                            'range' => [
                                'px' => [
                                    'min' => 0,
                                    'max' => 300,
                                ],
                            ],
                            'selectors' => [
                                '{{WRAPPER}} .pxl-globe' => 'height: {{SIZE}}{{UNIT}};',
                            ],
                        ),
                        array(
                            'name' => 'globe_width',
                            'label' => esc_html__('Globe Width', 'auregon'),
                            'type' => \Elementor\Controls_Manager::SLIDER,
                            'control_type' => 'responsive',
                            'size_units' => ['px'],
                            'range' => [
                                'px' => [
                                    'min' => 0,
                                    'max' => 300,
                                ],
                            ],
                            'selectors' => [
                                '{{WRAPPER}} .pxl-globe' => 'width: {{SIZE}}{{UNIT}};',
                            ],
                        ),
                        array(
                            'name' => 'rotate_speed',
                            'label' => esc_html__('Rotate Speed', 'auregon'),
                            'type' => \Elementor\Controls_Manager::SLIDER,
                            'size_units' => ['px'],
                            'range' => [
                                'px' => [
                                    'min' => 0,
                                    'max' => 10,
                                    'step' => 0.1,
                                ],
                            ],
                            'default' => [
                                'size' => 1.2,
                            ],
                        ),
                        array(
                            'name' => 'globe_color',
                            'label' => esc_html__('Globe Color', 'auregon'),
                            'type' => \Elementor\Controls_Manager::COLOR,
                            'default' => '#999999',
                        ),
                        array(
                            'name' => 'arc_color',
                            'label' => esc_html__('Arc Color', 'auregon'),
                            'type' => \Elementor\Controls_Manager::COLOR,
                            'default' => '#b8b8b8',
                        ),
                        array(
                            'name' => 'cloud_color',
                            'label' => esc_html__('Cloud Points Color', 'auregon'),
                            'type' => \Elementor\Controls_Manager::COLOR,
                            'default' => '#888888',
                        ),
                        array(
                            'name' => 'dot_color',
                            'label' => esc_html__('Dot Color', 'auregon'),
                            'type' => \Elementor\Controls_Manager::COLOR,
                            'description' => esc_html__('Defaults to theme primary color when empty.', 'auregon'),
                        ),
                    ),
                ),
            ),
        ),
    ),
    auregon_get_class_widget_path()
);
