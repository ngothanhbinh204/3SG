<?php
pxl_add_custom_widget(
    array(
        'name' => 'pxl_services_list',
        'title' => esc_html__('Case Services List', 'auregon'),
        'icon' => 'eicon-post-list icon-brand-elementor',
        'categories' => array('pxltheme-core'),
        'scripts' => array(
            'pxl-services-list',
        ),
        'params' => array(
            'sections' => array(
                array(
                    'name' => 'section_content',
                    'label' => esc_html__('Content', 'auregon'),
                    'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
                    'controls' => array(
                        array(
                            'name' => 'layout',
                            'label' => esc_html__('Layout', 'auregon'),
                            'type' => \Elementor\Controls_Manager::SELECT,
                            'default' => '1',
                            'options' => [
                                '1' => esc_html__('Layout 1', 'auregon'),
                            ],
                        ),
                        array(
                            'name' => 'limit',
                            'label' => esc_html__('Total items', 'auregon'),
                            'type' => \Elementor\Controls_Manager::NUMBER,
                            'default' => '8',
                            'min' => 1,
                            'max' => 50,
                        ),
                        array(
                            'name' => 'active_item',
                            'label' => esc_html__('Active Item', 'auregon'),
                            'type' => \Elementor\Controls_Manager::NUMBER,
                            'default' => '1',
                            'min' => 1,
                            'description' => esc_html__('Set which item should be active by default (1-based index)', 'auregon'),
                        ),
                    ),
                ),
                array(
                    'name' => 'section_style',
                    'label' => esc_html__('Style', 'auregon'),
                    'tab' => \Elementor\Controls_Manager::TAB_STYLE,
                    'controls' => array(
                        array(
                            'name' => 'item_spacing',
                            'label' => esc_html__('Item Spacing', 'auregon'),
                            'type' => \Elementor\Controls_Manager::SLIDER,
                            'control_type' => 'responsive',
                            'size_units' => ['px'],
                            'range' => [
                                'px' => [
                                    'min' => 0,
                                    'max' => 100,
                                ],
                            ],
                            'selectors' => [
                                '{{WRAPPER}} .pxl-services-list .pxl-service-item + .pxl-service-item' => 'margin-top: {{SIZE}}{{UNIT}};',
                            ],
                        ),
                        array(
                            'name' => 'item_padding',
                            'label' => esc_html__('Item Padding', 'auregon'),
                            'type' => \Elementor\Controls_Manager::DIMENSIONS,
                            'size_units' => ['px'],
                            'default' => [
                                'top' => '15',
                                'right' => '20',
                                'bottom' => '15',
                                'left' => '20',
                            ],
                            'selectors' => [
                                '{{WRAPPER}} .pxl-services-list .pxl-service-item' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                            ],
                        ),
                        array(
                            'name' => 'item_border_radius',
                            'label' => esc_html__('Border Radius', 'auregon'),
                            'type' => \Elementor\Controls_Manager::DIMENSIONS,
                            'size_units' => ['px'],
                            'selectors' => [
                                '{{WRAPPER}} .pxl-services-list .pxl-service-item' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                            ],
                        ),
                        array(
                            'name' => 'item_border',
                            'label' => esc_html__('Border', 'auregon'),
                            'type' => \Elementor\Controls_Manager::DIMENSIONS,
                            'size_units' => ['px'],
                            'selectors' => [
                                '{{WRAPPER}} .pxl-services-list .pxl-service-item' => 'border-width: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}}; border-style: solid;',
                            ],
                        ),
                        array(
                            'name' => 'item_border_color',
                            'label' => esc_html__('Border Color', 'auregon'),
                            'type' => \Elementor\Controls_Manager::COLOR,
                            'selectors' => [
                                '{{WRAPPER}} .pxl-services-list .pxl-service-item' => 'border-color: {{VALUE}};',
                            ],
                        ),
                        array(
                            'name' => 'item_bg_color',
                            'label' => esc_html__('Background Color', 'auregon'),
                            'type' => \Elementor\Controls_Manager::COLOR,
                            'selectors' => [
                                '{{WRAPPER}} .pxl-services-list .pxl-service-item' => 'background-color: {{VALUE}};',
                            ],
                        ),
                        array(
                            'name' => 'item_bg_color_hover',
                            'label' => esc_html__('Background Color Hover', 'auregon'),
                            'type' => \Elementor\Controls_Manager::COLOR,
                            'selectors' => [
                                '{{WRAPPER}} .pxl-services-list .pxl-service-item:hover' => 'background-color: {{VALUE}};',
                            ],
                        ),
                        array(
                            'name' => 'active_bg_color',
                            'label' => esc_html__('Active Background Color', 'auregon'),
                            'type' => \Elementor\Controls_Manager::COLOR,
                            'selectors' => [
                                '{{WRAPPER}} .pxl-services-list .pxl-service-item.active' => 'background-color: {{VALUE}};',
                            ],
                        ),
                        array(
                            'name' => 'active_text_color',
                            'label' => esc_html__('Active Text Color', 'auregon'),
                            'type' => \Elementor\Controls_Manager::COLOR,
                            'selectors' => [
                                '{{WRAPPER}} .pxl-services-list .pxl-service-item.active .service-title' => 'color: {{VALUE}};',
                            ],
                        ),
                    ),
                ),
                array(
                    'name' => 'section_style_title',
                    'label' => esc_html__('Title', 'auregon'),
                    'tab' => \Elementor\Controls_Manager::TAB_STYLE,
                    'controls' => array(
                        array(
                            'name' => 'title_color',
                            'label' => esc_html__('Color', 'auregon'),
                            'type' => \Elementor\Controls_Manager::COLOR,
                            'selectors' => [
                                '{{WRAPPER}} .pxl-services-list .service-title' => 'color: {{VALUE}};',
                            ],
                        ),
                        array(
                            'name' => 'title_color_hover',
                            'label' => esc_html__('Color Hover', 'auregon'),
                            'type' => \Elementor\Controls_Manager::COLOR,
                            'selectors' => [
                                '{{WRAPPER}} .pxl-services-list .pxl-service-item:hover .service-title' => 'color: {{VALUE}};',
                            ],
                        ),
                        array(
                            'name' => 'title_typography',
                            'label' => esc_html__('Typography', 'auregon'),
                            'type' => \Elementor\Group_Control_Typography::get_type(),
                            'control_type' => 'group',
                            'selector' => '{{WRAPPER}} .pxl-services-list .service-title',
                        ),
                        array(
                            'name' => 'title_margin',
                            'label' => esc_html__('Margin', 'auregon'),
                            'type' => \Elementor\Controls_Manager::DIMENSIONS,
                            'size_units' => ['px'],
                            'selectors' => [
                                '{{WRAPPER}} .pxl-services-list .service-title' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                            ],
                        ),
                    ),
                ),
            ),
        ),
    ),
    auregon_get_class_widget_path()
);
