<?php
$col_xs = $widget->get_setting('col_xs', '');
$col_sm = $widget->get_setting('col_sm', '');
$col_md = $widget->get_setting('col_md', '');
$col_lg = $widget->get_setting('col_lg', '');
$col_xl = $widget->get_setting('col_xl', '');
$col_xxl = $widget->get_setting('col_xxl', '');
if ($col_xxl == 'inherit') {
    $col_xxl = $col_xl;
}
$slides_to_scroll = $widget->get_setting('slides_to_scroll');
$arrows = $widget->get_setting('arrows', false);
$pagination = $widget->get_setting('pagination', false);
$pagination_type = $widget->get_setting('pagination_type', 'bullets');
$arrows_type = $widget->get_setting('arrows_type', '');
$pause_on_hover = $widget->get_setting('pause_on_hover', false);
$autoplay = $widget->get_setting('autoplay', false);
$autoplay_speed = $widget->get_setting('autoplay_speed', '5000');
$infinite = $widget->get_setting('infinite', false);
$speed = $widget->get_setting('speed', '500');
$drap = $widget->get_setting('drap', false);
$opts = [
    'slide_direction'               => 'horizontal',
    'slide_percolumn'               => 1,
    'slide_mode'                    => 'slide',
    'center_slide'                  => true,
    'slides_to_show'                => (int)$col_xl,
    'slides_to_show_xxl'            => (int)$col_xxl,
    'slides_to_show_lg'             => (int)$col_lg,
    'slides_to_show_md'             => (int)$col_md,
    'slides_to_show_sm'             => (int)$col_sm,
    'slides_to_show_xs'             => (int)$col_xs,
    'slides_to_scroll'              => (int)$slides_to_scroll,
    'arrow'                         => (bool)$arrows,
    'pagination'                    => (bool)$pagination,
    'pagination_type'               => $pagination_type,
    'autoplay'                      => (bool)$autoplay,
    'pause_on_hover'                => (bool)$pause_on_hover,
    'pause_on_interaction'          => true,
    'delay'                         => (int)$autoplay_speed,
    'loop'                          => (bool)$infinite,
    'speed'                         => (int)$speed
];
$opts_thumb = [
    'slide_direction'               => 'horizontal',
    'center_slide'                  => true,
    'slides_to_show'                => (int)$col_xl,
    'slide_mode'                    => 'slide',
    'speed'                         => (int)$speed,
    'loop'                          => (bool)$infinite,
    'allow_touch_move'              => false
];

$widget->add_render_attribute('thumb', [
    'class'         => 'pxl-swiper-thumbs',
    'data-settings' => wp_json_encode($opts_thumb)
]);
$widget->add_render_attribute('carousel', [
    'class'         => 'pxl-swiper-container',
    'dir'           => is_rtl() ? 'rtl' : 'ltr',
    'data-settings' => wp_json_encode($opts)
]);
if (isset($settings['testimonial']) && !empty($settings['testimonial']) && count($settings['testimonial'])): ?>
    <div class="pxl-swiper-slider pxl-testimonial-carousel pxl-testimonial-carousel5 <?php echo esc_attr($settings['style']); ?>" <?php if ($drap !== false) : ?>data-cursor-drap="<?php echo esc_html('DRAG', 'auregon'); ?>" <?php endif; ?>>
        <?php if ($settings['show_overlay'] == 'true') { ?>
            <div class="pxl-overlay"></div>
        <?php } ?>
        <div class="pxl-carousel-inner">
            <div <?php pxl_print_html($widget->get_render_attribute_string('thumb')); ?>>
                <div class="pxl-swiper-wrapper">
                    <?php foreach ($settings['testimonial'] as $key => $value):

                    ?>
                        <div class="pxl-swiper-slide">
                            <div class="pxl-item--inner <?php echo esc_attr($settings['pxl_animate']); ?>" data-wow-delay="<?php echo esc_attr($settings['pxl_animate_delay']); ?>ms">
                                <div class="content--wrapper">
                                    <?php
                                    $item_number = $key + 1;
                                    echo '<span class="number">' . esc_html(str_pad($item_number, 2, '0', STR_PAD_LEFT)) . '</span>';
                                    ?>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
            <div <?php pxl_print_html($widget->get_render_attribute_string('carousel')); ?>>
                <div class="pxl-swiper-wrapper">
                    <?php foreach ($settings['testimonial'] as $key => $value):
                        $title = isset($value['title']) ? $value['title'] : '';
                        $position = isset($value['position']) ? $value['position'] : '';
                        $avatar = isset($value['avatar']) ? $value['avatar'] : '';
                        $desc = isset($value['desc']) ? $value['desc'] : '';
                        $star = isset($value['star']) ? $value['star'] : '';
                    ?>
                        <div class="pxl-swiper-slide">
                            <div class="pxl-item--inner <?php echo esc_attr($settings['pxl_animate']); ?>">
                                <div class="bottom-content">
                                    <div class="pxl-item--holder">
                                        <?php if (!empty($avatar['id'])) {
                                            $img = pxl_get_image_by_size(array(
                                                'attach_id'  => $avatar['id'],
                                                'thumb_size' => '90x90',
                                                'class' => 'no-lazyload',
                                            ));
                                            $thumbnail = $img['thumbnail']; ?>
                                            <div class="pxl-item--avatar ">
                                                <?php echo wp_kses_post($thumbnail); ?>
                                            </div>
                                        <?php } ?>
                                        <div class="info">
                                            <h3 class="pxl-item--title">
                                                <?php echo pxl_print_html($title); ?>
                                            </h3>
                                            <div class="pxl-item--position"><?php echo pxl_print_html($position); ?></div>
                                        </div>
                                    </div>
                                    <?php if (!empty($star)) { ?>
                                        <div class="pxl-item--star">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="19" height="18" viewBox="0 0 19 18" fill="none">
                                                <path d="M8.43371 0.690968C8.73306 -0.230342 10.0365 -0.230344 10.3358 0.690967L11.8658 5.39982C11.9997 5.81184 12.3837 6.0908 12.8169 6.0908H17.7681C18.7368 6.0908 19.1396 7.33042 18.3558 7.89982L14.3503 10.81C13.9998 11.0647 13.8531 11.5161 13.987 11.9281L15.517 16.6369C15.8163 17.5582 14.7619 18.3244 13.9781 17.755L9.97255 14.8447C9.62206 14.5901 9.14747 14.5901 8.79698 14.8447L4.79139 17.755C4.00768 18.3244 2.9532 17.5582 3.25255 16.6369L4.78255 11.9281C4.91642 11.5161 4.76976 11.0647 4.41928 10.81L0.413691 7.89982C-0.370023 7.33042 0.0327523 6.0908 1.00148 6.0908H5.95265C6.38588 6.0908 6.76984 5.81184 6.90371 5.39982L8.43371 0.690968Z" fill="#8A7EDB" />
                                            </svg>
                                            <?php echo pxl_print_html($star) . '.0'; ?>
                                        </div>
                                    <?php } ?>
                                </div>
                                <p class="pxl-item--description"><?php echo pxl_print_html($desc); ?></p>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>

        </div>
        <?php if ($pagination !== false || $arrows !== false): ?>
            <div class="pxl-swiper-bottom ">
                <?php if ($pagination !== false): ?>
                    <div class="pxl-swiper-dots style-3"></div>
                <?php endif; ?>
            </div>
            <?php if ($arrows !== false): ?>
                <div class="pxl-swiper-arrow-wrap <?php echo esc_attr($settings['arrows_type']); ?>">
                    <div class="pxl-swiper-arrow pxl-swiper-arrow-prev">
                        <svg xmlns="http://www.w3.org/2000/svg" width="12" height="18" viewBox="0 0 12 18" fill="none">
                            <path d="M11.4094 8.75333C11.4094 8.9624 11.3645 9.16883 11.2782 9.35748C11.1918 9.54613 11.0661 9.71223 10.9102 9.84362L2.17872 17.2026C1.90126 17.4326 1.54797 17.5388 1.1958 17.4982C0.843627 17.4576 0.521087 17.2734 0.298417 16.9858C0.0757478 16.6983 -0.0290163 16.3305 0.00693833 15.9627C0.042893 15.5949 0.216654 15.2568 0.490384 15.022L7.92812 8.75333L0.490384 2.48462C0.216654 2.24987 0.042893 1.91177 0.00693833 1.54396C-0.0290163 1.17615 0.0757478 0.808405 0.298417 0.520816C0.521087 0.233227 0.843627 0.0490822 1.1958 0.00848187C1.54797 -0.0321184 1.90126 0.0741137 2.17872 0.304045L10.9102 7.66304C11.0661 7.79443 11.1918 7.96053 11.2782 8.14919C11.3645 8.33784 11.4094 8.54426 11.4094 8.75333Z" fill="#676767" />
                        </svg>
                    </div>
                    <div class="pxl-swiper-arrow pxl-swiper-arrow-next">
                        <svg xmlns="http://www.w3.org/2000/svg" width="12" height="18" viewBox="0 0 12 18" fill="none">
                            <path d="M0.000782967 8.75333C0.00079155 8.9624 0.0456209 9.16883 0.131987 9.35748C0.218352 9.54613 0.344069 9.71223 0.499923 9.84362L9.23143 17.2026C9.5089 17.4326 9.86218 17.5388 10.2144 17.4982C10.5665 17.4576 10.8891 17.2734 11.1117 16.9858C11.3344 16.6983 11.4392 16.3305 11.4032 15.9627C11.3673 15.5949 11.1935 15.2568 10.9198 15.022L3.48204 8.75333L10.9198 2.48462C11.1935 2.24987 11.3673 1.91177 11.4032 1.54396C11.4392 1.17615 11.3344 0.808405 11.1117 0.520816C10.8891 0.233227 10.5665 0.0490822 10.2144 0.00848187C9.86218 -0.0321184 9.5089 0.0741137 9.23143 0.304045L0.499923 7.66304C0.344069 7.79443 0.218352 7.96053 0.131987 8.14919C0.0456209 8.33784 0.00079155 8.54426 0.000782967 8.75333Z" fill="#676767" />
                        </svg>
                    </div>
                </div>
            <?php endif; ?>
        <?php endif; ?>

    </div>
<?php endif; ?>