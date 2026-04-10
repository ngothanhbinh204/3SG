<?php
pxl_add_custom_widget(
    array(
        'name' => 'pxl_divider',
        'title' => esc_html__('Case Divider', 'auregon' ),
        'icon' => 'eicon-divider icon-brand-elementor',
        'categories' => array('pxltheme-core'),
        'params' => array(
            'sections' => array(
                array(
                    'name' => 'section_content',
                    'label' => esc_html__('Content', 'auregon' ),
                    'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
                    'controls' => array(
                        array(
                            'name' => 'divider_style',
                            'label' => esc_html__('Type', 'auregon' ),
                            'type' => \Elementor\Controls_Manager::SELECT,
                            'default' => 'default',
                            'options' => [
                                'default' => esc_html__('Default', 'auregon' ),
                                'gradient' => esc_html__('Gradient', 'auregon' ),
                            ],
                        ),

                        array(
                            'name' => 'divider_color',
                            'label' => esc_html__('Background Color', 'auregon' ),
                            'type' => \Elementor\Controls_Manager::COLOR,
                            'selectors' => [
                                '{{WRAPPER}} .pxl-el-divider' => 'background-color: {{VALUE}};',
                            ],
                            'condition' => ['divider_style!' => 'gradient'],
                        ),

                        array(
                            'name' => 'divider_start_color',
                            'label' => esc_html__('Start Color', 'auregon'),
                            'type' => \Elementor\Controls_Manager::COLOR,
                            'selectors' => [
                                '{{WRAPPER}}' => '--divider-start-color: {{VALUE}};',
                            ],
                            'condition' => ['divider_style' => 'gradient'],
                        ),
                        array(
                            'name' => 'divider_color_center',
                            'label' => esc_html__('Center Color', 'auregon'),
                            'type' => \Elementor\Controls_Manager::COLOR,
                            'selectors' => [
                                '{{WRAPPER}}' => '--divider-center-color: {{VALUE}};',
                            ],
                            'condition' => ['divider_style' => 'gradient'],
                        ),
                        array(
                            'name' => 'divider_end_color',
                            'label' => esc_html__('End Color', 'auregon'),
                            'type' => \Elementor\Controls_Manager::COLOR,
                            'selectors' => [
                                '{{WRAPPER}} .pxl-el-divider.gradient' => 'background: linear-gradient(90deg, var(--divider-start-color, #000) 0%, var(--divider-center-color, #000) 50%, {{VALUE}} 100%);',
                            ],
                            'condition' => ['divider_style' => 'gradient'],
                        ),
                        
                        array(
                            'name' => 'dots',
                            'label' => esc_html__('Show dots', 'auregon'),
                            'default'=>'false',
                            'type' => \Elementor\Controls_Manager::SWITCHER,
                        ),
                        array(
                            'name' => 'dot_color',
                            'label' => esc_html__('column Hover Background Color', 'auregon' ),
                            'type' => \Elementor\Controls_Manager::COLOR,
                            'selectors' => [
                                '.elementor-column:hover .pxl-el-divider' => 'background-color: {{VALUE}} !important;',
                            ],
                        ),
                        
                        array(
                            'name' => 'divider_width',
                            'label' => esc_html__('Width', 'auregon' ),
                            'type' => \Elementor\Controls_Manager::SLIDER,
                            'control_type' => 'responsive',
                            'size_units' => [ 'px', '%' ],
                            'range' => [
                                'px' => [
                                    'min' => 0,
                                    'max' => 10000,
                                ],
                                '%' => [
                                    'min' => 0,
                                    'max' => 100,
                                ],
                            ],
                            'selectors' => [
                                '{{WRAPPER}} .pxl-el-divider' => 'width: {{SIZE}}{{UNIT}};',
                            ],
                        ),
                        array(
                            'name' => 'divider_height',
                            'label' => esc_html__('Height', 'auregon' ),
                            'type' => \Elementor\Controls_Manager::SLIDER,
                            'control_type' => 'responsive',
                            'size_units' => [ 'px' ],
                            'range' => [
                                'px' => [
                                    'min' => 0,
                                    'max' => 10000,
                                ],
                            ],
                            'selectors' => [
                                '{{WRAPPER}} .pxl-el-divider' => 'height: {{SIZE}}{{UNIT}};',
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