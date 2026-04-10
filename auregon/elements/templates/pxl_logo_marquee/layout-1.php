<?php if (isset($settings['marquee']) && !empty($settings['marquee']) && count($settings['marquee'])): ?>
    <div class="pxl-logo-marquee pxl-logo-marquee2">
        <div class="marquee-track">
            <?php foreach ($settings['marquee'] as $key => $value):
                $text = isset($value['text']) ? $value['text'] : '';
                $link_key = $widget->get_repeater_setting_key('link', 'value', $key);
                if (! empty($value['link']['url'])) {
                    $widget->add_render_attribute($link_key, 'href', $value['link']['url']);
                    if ($value['link']['is_external']) {
                        $widget->add_render_attribute($link_key, 'target', '_blank');
                    }
                    if ($value['link']['nofollow']) {
                        $widget->add_render_attribute($link_key, 'rel', 'nofollow');
                    }
                }
                $link_attributes = $widget->get_render_attribute_string($link_key);
            ?>
                <?php if (!empty($text)) { ?>
                    <h1 class="pxl-item--logo <?php echo esc_attr($value['style']); ?>">
                        <?php if (! empty($value['pxl_icon_marquee']['value'])) : ?>
                            <div class="pxl-item--icon">
                                <?php \Elementor\Icons_Manager::render_icon($value['pxl_icon_marquee'], ['aria-hidden' => 'true', 'class' => ''], 'i'); ?>
                            </div>
                        <?php endif; ?>
                        <?php if (! empty($value['link']['url'])) { ?>
                            <a <?php pxl_print_html($link_attributes); ?>>
                            <?php } ?>
                            <?php echo pxl_print_html($text); ?>
                            <?php if (! empty($value['link']['url'])) { ?>
                            </a>
                        <?php } ?>
                    </h1>
                <?php } ?>
            <?php endforeach; ?>

            <!-- Duplicate entire track -->
            <?php foreach ($settings['marquee'] as $key => $value):
                $text = isset($value['text']) ? $value['text'] : '';
                $link_key = $widget->get_repeater_setting_key('link_dup', 'value', $key);
                if (! empty($value['link']['url'])) {
                    $widget->add_render_attribute($link_key, 'href', $value['link']['url']);
                    if ($value['link']['is_external']) {
                        $widget->add_render_attribute($link_key, 'target', '_blank');
                    }
                    if ($value['link']['nofollow']) {
                        $widget->add_render_attribute($link_key, 'rel', 'nofollow');
                    }
                }
                $link_attributes = $widget->get_render_attribute_string($link_key);
            ?>
                <?php if (!empty($text)) { ?>
                    <h1 class="pxl-item--logo <?php echo esc_attr($value['style']); ?>">
                        <?php if (! empty($value['pxl_icon_marquee']['value'])) : ?>
                            <div class="pxl-item--icon">
                                <?php \Elementor\Icons_Manager::render_icon($value['pxl_icon_marquee'], ['aria-hidden' => 'true', 'class' => ''], 'i'); ?>
                            </div>
                        <?php endif; ?>
                        <?php if (! empty($value['link']['url'])) { ?>
                            <a <?php pxl_print_html($link_attributes); ?>>
                            <?php } ?>
                            <?php echo pxl_print_html($text); ?>
                            <?php if (! empty($value['link']['url'])) { ?>
                            </a>
                        <?php } ?>
                    </h1>
                <?php } ?>
            <?php endforeach; ?>
        </div>
    </div>
<?php endif; ?>