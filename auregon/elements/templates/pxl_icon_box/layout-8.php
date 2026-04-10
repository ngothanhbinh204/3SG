<div class="pxl-icon-box pxl-icon-box8 <?php echo esc_attr($settings['style'] . ' ' . $settings['animate_hover'] . ' ' . $settings['pxl_animate']); ?>" data-wow-delay="<?php echo esc_attr($settings['pxl_animate_delay']); ?>ms">
    <?php foreach ($settings['icons'] as $key => $value): ?>
        <?php $icon_key = $widget->get_repeater_setting_key('pxl_icon_8', 'icons', $key);
        $widget->add_render_attribute($icon_key, [
            'class' => $value['pxl_icon_8'],
            'aria-hidden' => 'true',
        ]);
        $link_key = $widget->get_repeater_setting_key('item_link_8', 'value', $key);
        if (! empty($value['item_link_8']['url'])) {
            $widget->add_render_attribute($link_key, 'href', $value['item_link_8']['url']);
            if ($value['item_link_8']['is_external']) {
                $widget->add_render_attribute($link_key, 'target', '_blank');
            }
            if ($value['item_link_8']['nofollow']) {
                $widget->add_render_attribute($link_key, 'rel', 'nofollow');
            }
        }
        ?>
        <div class="pxl-item--inner <?php echo esc_attr($value['active_8'] == 'true' ? 'is-active' : 'is-inactive'); ?>">
            <?php if ($value['active_8'] == 'true') { ?>
                <div class="pxl-item--icon-wrap"></div>
            <?php } ?>
            <?php if ($value['icon_type_8'] == 'icon' && !empty($value['pxl_icon_8']['value'])) : ?>
                <div class="pxl-item--icon pxl-flex-center">
                    <?php if (! empty($value['item_link_8']['url'])) { ?>
                        <a <?php pxl_print_html($widget->get_render_attribute_string($link_key)); ?>>
                        <?php } ?>
                        <?php \Elementor\Icons_Manager::render_icon($value['pxl_icon_8'], ['aria-hidden' => 'true', 'class' => ''], 'i'); ?>
                        <span class="icon-box-outline"></span>
                        <span class="icon-box-outline-2"></span>
                        <span class="icon-box-outline-3"></span>
                        <span class="icon-box-outline-4"></span>
                        <?php if (! empty($value['item_link_8']['url'])) { ?>
                        </a>
                    <?php } ?>
                </div>
            <?php endif; ?>
            <?php if ($value['icon_type_8'] == 'image' && !empty($value['icon_image_8']['id'])) : ?>
                <div class="pxl-item--icon pxl-flex-center pxl-mr-25">
                    <?php if (! empty($value['item_link_8']['url'])) { ?>
                        <a <?php pxl_print_html($widget->get_render_attribute_string($link_key)); ?>>
                        <?php } ?>
                        <?php $img_icon  = pxl_get_image_by_size(array(
                            'attach_id'  => $value['icon_image_8']['id'],
                            'thumb_size' => 'full',
                        ));
                        $thumbnail_icon    = $img_icon['thumbnail'];
                        echo pxl_print_html($thumbnail_icon); ?>
                        <span class="icon-box-outline"></span>
                        <span class="icon-box-outline-2"></span>
                        <span class="icon-box-outline-3"></span>
                        <span class="icon-box-outline-4"></span>
                        <?php if (! empty($value['item_link_8']['url'])) { ?>
                        </a>
                    <?php } ?>
                </div>
            <?php endif; ?>
            <<?php echo esc_attr($settings['title_tag']); ?> class="pxl-item--title el-empty">
                <?php if (! empty($value['item_link_8']['url'])) { ?>
                    <a <?php pxl_print_html($widget->get_render_attribute_string($link_key)); ?>>
                    <?php } ?>
                    <?php echo pxl_print_html($value['title_8']); ?>
                    <?php if (! empty($value['item_link_8']['url'])) { ?>
                    </a>
                <?php } ?>
            </<?php echo esc_attr($settings['title_tag']); ?>>
        </div>
        <?php if ($key < count($settings['icons']) - 1) { ?>
            <div class="pxl-item--separator">
                <span class="pxl-item--separator-line"></span>
            </div>
        <?php } ?>
    <?php endforeach; ?>
</div>