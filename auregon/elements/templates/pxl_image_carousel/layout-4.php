<?php
$pxl_g_id = uniqid();
$loading_text = auregon()->get_opt('loading_text');

$image_size = !empty($settings['img_size']) ? $settings['img_size'] : 'full';
if (isset($settings['image_4']) && !empty($settings['image_4']) && count($settings['image_4'])): ?>
    <div id="pxl-gallery-<?php echo esc_attr($pxl_g_id); ?>" class="pxl-image-carousel pxl-image-carousel4 <?php echo esc_attr($settings['style']); ?> <?php echo esc_attr($settings['pxl_animate']); ?>" data-wow-delay="<?php echo esc_attr($settings['pxl_animate_delay']); ?>ms">

        <?php if (!empty($loading_text)): ?>
            <div class="pxl-heading">
                <?php echo wp_kses_post($loading_text); ?>
            </div>
        <?php else: ?>
            <div class="pxl-heading">
                <?php echo pxl_print_html($settings['heading_4']); ?>
            </div>
        <?php endif; ?>
        <div class="pxl-gallery-inner">
            <?php foreach ($settings['image_4'] as $key => $value):
                $image_4 = isset($value['image_4']) ? $value['image_4'] : '';
                $icon = isset($value['icon_4']) ? $value['icon_4'] : '';
                $title_4 = isset($value['title_4']) ? $value['title_4'] : '';
                $description_4 = isset($value['description_4']) ? $value['description_4'] : '';
                $btn_text_4 = isset($value['btn_text_4']) ? $value['btn_text_4'] : '';
                $btn_link_4 = isset($value['btn_link_4']) ? $value['btn_link_4'] : '';
                $img_size = isset($value['img_size']) ? $value['img_size'] : '';
            ?>
                <div class="pxl-flipbox">
                    <div class="pxl-item--inner pxl-flipbox--wrap">
                        <?php if (!empty($image_4['id'])) {
                            $img_classes = 'no-lazyload';

                            $img = pxl_get_image_by_size(array(
                                'attach_id'  => $image_4['id'],
                                'thumb_size' => $image_size,
                                'class'      => $img_classes,
                            ));
                            $thumbnail = $img['thumbnail'];
                            $thumbnail_url = $img['url'];
                        ?>
                            <?php if ($settings['style_img'] == 'image') { ?>
                                <div class="pxl-item--image pxl-flipbox--front">
                                    <?php echo wp_kses_post($thumbnail); ?>
                                    <?php if ($settings['style'] == 'style-2'): ?>
                                        <a href="<?php echo esc_url($thumbnail_url); ?>" class="lightbox" data-elementor-lightbox-slideshow="pxl-gallery-<?php echo esc_attr($pxl_g_id); ?>"></a>
                                    <?php endif ?>
                                </div>
                            <?php } ?>
                            <?php if ($settings['style_img'] == 'bgr') { ?>
                                <div class="pxl-item--image pxl-flipbox--front" <?php if ($effect == 'slide') { ?> style="background-image: url(<?php echo esc_attr($thumbnail_url); ?>);" <?php } ?>>
                                    <?php echo wp_kses_post($thumbnail); ?>
                                    <?php if ($settings['style'] == 'style-2'): ?>
                                        <a href="<?php echo esc_url($thumbnail_url); ?>" class="lightbox" data-elementor-lightbox-slideshow="pxl-gallery-<?php echo esc_attr($pxl_g_id); ?>"></a>
                                    <?php endif ?>
                                </div>
                            <?php } ?>

                            <div class="pxl-item--content pxl-flipbox--back">

                                <a href="<?php echo esc_url($btn_link_4['url']); ?>" class="pxl-item--link" <?php if (!empty($btn_link_4['is_external'])) echo 'target="_blank"'; ?> <?php if (!empty($btn_link_4['nofollow'])) echo 'rel="nofollow"'; ?>></a>

                                <?php if (!empty($icon['value'])): ?>
                                    <div class="pxl-item--icon">
                                        <?php \Elementor\Icons_Manager::render_icon($icon, ['aria-hidden' => 'true', 'class' => ''], 'i'); ?>
                                    </div>
                                <?php endif; ?>
                                <?php if (!empty($title_4)): ?>
                                    <h4 class="pxl-item--title">
                                        <?php echo pxl_print_html($title_4); ?>
                                    </h4>
                                <?php endif; ?>
                                <?php if (!empty($description_4)): ?>
                                    <div class="pxl-item--description">
                                        <?php echo pxl_print_html($description_4); ?>
                                    </div>
                                <?php endif; ?>
                                <?php if (!empty($btn_text_4) && !empty($btn_link_4) && !empty($btn_link_4['url'])): ?>
                                    <div class="pxl-item--btn">
                                        <a href="<?php echo esc_url($btn_link_4['url']); ?>" class="btn btn-2-icons-linear" <?php if (!empty($btn_link_4['is_external'])) echo 'target="_blank"'; ?> <?php if (!empty($btn_link_4['nofollow'])) echo 'rel="nofollow"'; ?>>
                                            <span class="pxl--btn-text">
                                                <?php echo pxl_print_html($btn_text_4); ?>
                                            </span>
                                            <span class="btn-icon-left">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="17" height="14" viewBox="0 0 17 14" fill="none">
                                                    <path d="M0 6.9319L0 7.00332C0 8.2142 0.98507 9.19927 2.19576 9.19927H9.06635L8.08476 10.1809C7.22898 11.037 7.22882 12.4305 8.08533 13.2866C8.9429 14.1446 10.3328 14.1451 11.1909 13.2862L15.9584 8.51565C16.814 7.65964 16.8141 6.26724 15.958 5.41106L11.1906 0.643957C10.3329 -0.214577 8.94356 -0.214709 8.08566 0.643957C7.22822 1.501 7.22732 2.89261 8.08682 3.75047L9.07441 4.73631H2.19576C0.98507 4.73634 0 5.72141 0 6.9319ZM8.64543 3.1908C8.09592 2.64249 8.09552 1.75244 8.64467 1.2029C9.19381 0.653353 10.0826 0.653353 10.6318 1.2029L15.3991 5.97C15.9468 6.51812 15.947 7.40939 15.3993 7.95675L10.6316 12.7273C10.0834 13.2763 9.19341 13.2772 8.64427 12.7277L8.6437 12.7273C8.09622 12.1794 8.09595 11.2879 8.6437 10.7398L10.3002 9.08346C10.4135 8.96997 10.4475 8.80014 10.3859 8.65268C10.3247 8.50523 10.1805 8.40874 10.0207 8.40874H2.19576C1.42086 8.40874 0.790533 7.77841 0.790533 7.00332V6.9319C0.790533 6.1572 1.42086 5.52687 2.19576 5.52687H10.0298C10.1898 5.52687 10.334 5.43039 10.395 5.28253C10.456 5.13548 10.4222 4.96448 10.3091 4.85176L8.64543 3.1908Z" fill="#5B57E7"></path>
                                                </svg> </span>
                                        </a>
                                    </div>
                                <?php endif; ?>
                            </div>
                        <?php } ?>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
<?php endif; ?>