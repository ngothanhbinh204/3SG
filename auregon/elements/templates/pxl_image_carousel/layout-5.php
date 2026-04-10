<?php
$pxl_g_id = uniqid();
$image_size = !empty($settings['img_size']) ? $settings['img_size'] : 'full';
if (isset($settings['image']) && !empty($settings['image']) && count($settings['image'])): ?>
    <div id="pxl-gallery-<?php echo esc_attr($pxl_g_id); ?>" class="pxl-image-carousel pxl-image-carousel6 <?php echo esc_attr($settings['pxl_animate']); ?>" data-wow-delay="<?php echo esc_attr($settings['pxl_animate_delay']); ?>ms">
        <div class="pxl-gallery-inner">
            <?php foreach ($settings['image'] as $key => $value):
                $image = isset($value['image']) ? $value['image'] : '';

                $link_key = $widget->get_repeater_setting_key('link_text', 'value', $key);
                if (! empty($value['link_text']['url'])) {
                    $widget->add_render_attribute($link_key, 'href', $value['link_text']['url']);

                    if ($value['link_text']['is_external']) {
                        $widget->add_render_attribute($link_key, 'target', '_blank');
                    }

                    if ($value['link_text']['nofollow']) {
                        $widget->add_render_attribute($link_key, 'rel', 'nofollow');
                    }
                }
                $link_attributes = $widget->get_render_attribute_string($link_key);
            ?>
                <div class="pxl-item--inner">
                    <?php if (!empty($image['id'])) {
                        $img_classes = 'no-lazyload';

                        $img = pxl_get_image_by_size(array(
                            'attach_id'  => $image['id'],
                            'thumb_size' => $image_size,
                            'class'      => $img_classes,
                        ));
                        $thumbnail = $img['thumbnail'];
                    ?>
                        <div class="pxl-item--image">
                            <a <?php echo implode(' ', [$link_attributes]); ?>>
                                <?php echo wp_kses_post($thumbnail); ?>
                            </a>
                        </div>
                    <?php } ?>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
<?php endif; ?>