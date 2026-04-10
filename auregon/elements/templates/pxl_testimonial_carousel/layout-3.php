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

$widget->add_render_attribute('carousel', [
    'class'         => 'pxl-swiper-container',
    'dir'           => is_rtl() ? 'rtl' : 'ltr',
    'data-settings' => wp_json_encode($opts)
]);
if (isset($settings['testimonial2']) && !empty($settings['testimonial2']) && count($settings['testimonial2'])): ?>
    <div class="pxl-swiper-slider pxl-testimonial-carousel pxl-testimonial-carousel3" <?php if ($drap !== false) : ?>data-cursor-drap="<?php echo esc_html('drag', 'maiko'); ?>" <?php endif; ?>>
        <div class="pxl-carousel-inner">
            <div <?php pxl_print_html($widget->get_render_attribute_string('carousel')); ?>>
                <div class="pxl-swiper-wrapper">
                    <?php foreach ($settings['testimonial2'] as $key => $value):
                        $desc = isset($value['desc2']) ? $value['desc2'] : '';
                        $title = isset($value['title2']) ? $value['title2'] : '';
                        $position = isset($value['position2']) ? $value['position2'] : '';
                        $image = isset($value['image2']) ? $value['image2'] : '';
                        $star = isset($value['star2']) ? $value['star2'] : '';
                    ?>
                        <div class="pxl-swiper-slide">
                            <div class="pxl-item--inner <?php echo esc_attr($settings['pxl_animate']); ?>" data-wow-delay="<?php echo esc_attr($settings['pxl_animate_delay']); ?>ms">
                                <div class="pxl-item--content-top">
                                    <div class="pxl-item--meta">
                                        <div class="pxl-item--avatar">
                                            <?php echo wp_get_attachment_image($image['id'], 'full'); ?>
                                        </div>
                                        <div class="pxl-item--content">
                                            <h3 class="pxl-item--title el-empty"><?php echo pxl_print_html($title); ?></h3>
                                            <div class="pxl-item--position el-empty"><?php echo pxl_print_html($position); ?></div>
                                        </div>
                                    </div>
                                    <?php if (!empty($star)) { ?>
                                        <div class="pxl-item--star pxl-item--<?php echo esc_attr($star); ?>-star">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="19" height="18" viewBox="0 0 19 18" fill="none">
                                                <path d="M7.69866 0.961495C8.11521 -0.320498 9.92889 -0.320499 10.3454 0.961494L11.5213 4.58049C11.7076 5.15382 12.2419 5.54199 12.8447 5.54199H16.6499C17.9979 5.54199 18.5584 7.2669 17.4678 8.05921L14.3893 10.2959C13.9016 10.6502 13.6976 11.2783 13.8838 11.8516L15.0597 15.4706C15.4763 16.7526 14.009 17.8187 12.9184 17.0263L9.83994 14.7897C9.35224 14.4353 8.69185 14.4353 8.20415 14.7897L5.12565 17.0263C4.03512 17.8187 2.56782 16.7526 2.98437 15.4706L4.16025 11.8516C4.34653 11.2783 4.14246 10.6502 3.65476 10.2959L0.576259 8.05921C-0.514269 7.2669 0.0461875 5.54199 1.39415 5.54199H5.19939C5.80222 5.54199 6.33649 5.15382 6.52278 4.58049L7.69866 0.961495Z" fill="#9488E5" />
                                            </svg>
                                            <svg xmlns="http://www.w3.org/2000/svg" width="19" height="18" viewBox="0 0 19 18" fill="none">
                                                <path d="M7.69866 0.961495C8.11521 -0.320498 9.92889 -0.320499 10.3454 0.961494L11.5213 4.58049C11.7076 5.15382 12.2419 5.54199 12.8447 5.54199H16.6499C17.9979 5.54199 18.5584 7.2669 17.4678 8.05921L14.3893 10.2959C13.9016 10.6502 13.6976 11.2783 13.8838 11.8516L15.0597 15.4706C15.4763 16.7526 14.009 17.8187 12.9184 17.0263L9.83994 14.7897C9.35224 14.4353 8.69185 14.4353 8.20415 14.7897L5.12565 17.0263C4.03512 17.8187 2.56782 16.7526 2.98437 15.4706L4.16025 11.8516C4.34653 11.2783 4.14246 10.6502 3.65476 10.2959L0.576259 8.05921C-0.514269 7.2669 0.0461875 5.54199 1.39415 5.54199H5.19939C5.80222 5.54199 6.33649 5.15382 6.52278 4.58049L7.69866 0.961495Z" fill="#9488E5" />
                                            </svg>
                                            <svg xmlns="http://www.w3.org/2000/svg" width="19" height="18" viewBox="0 0 19 18" fill="none">
                                                <path d="M7.69866 0.961495C8.11521 -0.320498 9.92889 -0.320499 10.3454 0.961494L11.5213 4.58049C11.7076 5.15382 12.2419 5.54199 12.8447 5.54199H16.6499C17.9979 5.54199 18.5584 7.2669 17.4678 8.05921L14.3893 10.2959C13.9016 10.6502 13.6976 11.2783 13.8838 11.8516L15.0597 15.4706C15.4763 16.7526 14.009 17.8187 12.9184 17.0263L9.83994 14.7897C9.35224 14.4353 8.69185 14.4353 8.20415 14.7897L5.12565 17.0263C4.03512 17.8187 2.56782 16.7526 2.98437 15.4706L4.16025 11.8516C4.34653 11.2783 4.14246 10.6502 3.65476 10.2959L0.576259 8.05921C-0.514269 7.2669 0.0461875 5.54199 1.39415 5.54199H5.19939C5.80222 5.54199 6.33649 5.15382 6.52278 4.58049L7.69866 0.961495Z" fill="#9488E5" />
                                            </svg>
                                            <svg xmlns="http://www.w3.org/2000/svg" width="19" height="18" viewBox="0 0 19 18" fill="none">
                                                <path d="M7.69866 0.961495C8.11521 -0.320498 9.92889 -0.320499 10.3454 0.961494L11.5213 4.58049C11.7076 5.15382 12.2419 5.54199 12.8447 5.54199H16.6499C17.9979 5.54199 18.5584 7.2669 17.4678 8.05921L14.3893 10.2959C13.9016 10.6502 13.6976 11.2783 13.8838 11.8516L15.0597 15.4706C15.4763 16.7526 14.009 17.8187 12.9184 17.0263L9.83994 14.7897C9.35224 14.4353 8.69185 14.4353 8.20415 14.7897L5.12565 17.0263C4.03512 17.8187 2.56782 16.7526 2.98437 15.4706L4.16025 11.8516C4.34653 11.2783 4.14246 10.6502 3.65476 10.2959L0.576259 8.05921C-0.514269 7.2669 0.0461875 5.54199 1.39415 5.54199H5.19939C5.80222 5.54199 6.33649 5.15382 6.52278 4.58049L7.69866 0.961495Z" fill="#9488E5" />
                                            </svg>
                                            <svg xmlns="http://www.w3.org/2000/svg" width="19" height="18" viewBox="0 0 19 18" fill="none">
                                                <path d="M7.69866 0.961495C8.11521 -0.320498 9.92889 -0.320499 10.3454 0.961494L11.5213 4.58049C11.7076 5.15382 12.2419 5.54199 12.8447 5.54199H16.6499C17.9979 5.54199 18.5584 7.2669 17.4678 8.05921L14.3893 10.2959C13.9016 10.6502 13.6976 11.2783 13.8838 11.8516L15.0597 15.4706C15.4763 16.7526 14.009 17.8187 12.9184 17.0263L9.83994 14.7897C9.35224 14.4353 8.69185 14.4353 8.20415 14.7897L5.12565 17.0263C4.03512 17.8187 2.56782 16.7526 2.98437 15.4706L4.16025 11.8516C4.34653 11.2783 4.14246 10.6502 3.65476 10.2959L0.576259 8.05921C-0.514269 7.2669 0.0461875 5.54199 1.39415 5.54199H5.19939C5.80222 5.54199 6.33649 5.15382 6.52278 4.58049L7.69866 0.961495Z" fill="#9488E5" />
                                            </svg>
                                        </div>
                                    <?php } ?>
                                </div>
                                <svg class="pxl-item--quote" width="32" height="29" viewBox="0 0 32 29" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <g clip-path="url(#clip0_4_4500)">
                                        <path d="M11.0768 13.3849H6.76909C6.25623 13.3849 5.82023 13.2223 5.46122 12.8969C5.10241 12.5716 4.92277 12.1766 4.92277 11.7117V11.1542C4.92277 9.92258 5.40363 8.87119 6.36528 7.99969C7.32687 7.1285 8.48723 6.69272 9.84615 6.69272H11.0768C11.4101 6.69272 11.6985 6.58229 11.9422 6.36162C12.1857 6.14083 12.3075 5.87951 12.3075 5.57741V3.34644C12.3075 3.04441 12.1857 2.78284 11.9422 2.56205C11.6985 2.34157 11.4102 2.23096 11.0768 2.23096H9.84615C8.51269 2.23096 7.24052 2.46646 6.02884 2.93679C4.81729 3.40742 3.76935 4.04361 2.88462 4.8454C1.99996 5.64682 1.29817 6.59657 0.778914 7.69466C0.25966 8.79263 0 9.94584 0 11.1542V23.4231C0 24.3531 0.35881 25.1427 1.07677 25.7936C1.79479 26.4441 2.66679 26.7694 3.69236 26.7694H11.0773C12.1028 26.7694 12.9745 26.4441 13.6926 25.7936C14.4104 25.1427 14.7695 24.3531 14.7695 23.4231V16.7311C14.7695 15.8013 14.4104 15.0117 13.6922 14.3607C12.9744 13.7103 12.1023 13.3849 11.0768 13.3849Z" fill="#5B57E7" />
                                        <path d="M30.9239 14.3607C30.2062 13.7103 29.3344 13.3849 28.3086 13.3849H24.0009C23.4884 13.3849 23.0519 13.2223 22.6935 12.8969C22.3344 12.5716 22.1551 12.1766 22.1551 11.7117V11.1542C22.1551 9.92258 22.636 8.87119 23.5971 7.99969C24.5584 7.1285 25.7187 6.69272 27.0783 6.69272H28.3087C28.642 6.69272 28.9306 6.58229 29.1741 6.36162C29.4174 6.14083 29.5397 5.87951 29.5397 5.57741V3.34644C29.5397 3.04441 29.4175 2.78284 29.1741 2.56205C28.9306 2.34157 28.6421 2.23096 28.3087 2.23096H27.0783C25.7441 2.23096 24.4722 2.46646 23.2601 2.93679C22.0488 3.40742 21.0012 4.04361 20.1165 4.8454C19.2317 5.64682 18.5296 6.59657 18.0106 7.69466C17.4914 8.79263 17.2314 9.94584 17.2314 11.1542V23.4231C17.2314 24.3531 17.5906 25.1427 18.3083 25.7936C19.0262 26.4441 19.898 26.7694 20.9237 26.7694H28.3082C29.334 26.7694 30.2057 26.4441 30.9235 25.7936C31.6418 25.1427 32.0002 24.3531 32.0002 23.4231V16.7311C32.0002 15.8013 31.6418 15.0117 30.9239 14.3607Z" fill="#5B57E7" />
                                    </g>
                                    <defs>
                                        <clipPath id="clip0_4_4500">
                                            <rect width="32" height="29" fill="white" />
                                        </clipPath>
                                    </defs>
                                </svg>

                                <div class="pxl-item--desc el-empty"><?php echo pxl_print_html($desc); ?></div>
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
    </div>
<?php endif; ?>