<?php

use \Elementor\Controls_Manager;

pxl_add_custom_widget(
    array(
        'name'       => 'pxl_message',
        'title'      => esc_html__('PXL Message', 'auregon'),
        'icon'       => 'eicon-editor-link icon-brand-elementor',
        'categories' => array('pxltheme-core'),
        'scripts'    => array(
            'pxl-message',
        ),
        'params'     => array(
            'sections' => array(
                array(
                    'name'  => 'section_content',
                    'label' => esc_html__('Content', 'auregon'),
                    'tab'   => Controls_Manager::TAB_CONTENT,
                    'controls' => array(
                        array(
                            'name'        => 'widget_title',
                            'label'       => esc_html__('Title', 'auregon'),
                            'type'        => Controls_Manager::TEXT,
                            'default'     => esc_html__('AI Text Generator', 'auregon'),
                            'label_block' => true,
                        ),
                        array(
                            'name'     => 'messages',
                            'label'    => esc_html__('Messages', 'auregon'),
                            'type'     => Controls_Manager::REPEATER,
                            'controls' => array(
                                array(
                                    'name'        => 'image',
                                    'label'       => esc_html__('User Avatar Image', 'auregon'),
                                    'type'        => Controls_Manager::MEDIA,
                                    'condition'   => array(
                                        'role' => 'user',
                                    ),
                                ),
                                array(
                                    'name'    => 'role',
                                    'label'   => esc_html__('Role', 'auregon'),
                                    'type'    => Controls_Manager::SELECT,
                                    'default' => 'user',
                                    'options' => array(
                                        'user'      => esc_html__('User', 'auregon'),
                                        'assistant' => esc_html__('Assistant', 'auregon'),
                                    ),
                                ),
                                array(
                                    'name'        => 'text',
                                    'label'       => esc_html__('Text', 'auregon'),
                                    'type'        => Controls_Manager::TEXTAREA,
                                    'label_block' => true,
                                ),
                            ),
                            'title_field' => '{{{ role }}}: {{{ text }}}',
                        ),
                    ),
                ),
            ),
        ),
    ),
    auregon_get_class_widget_path()
);
