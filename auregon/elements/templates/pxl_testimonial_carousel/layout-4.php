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
    'slide_mode'                    => 'cards',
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
    'centeredSlides'                => true,
    'loop'                          => (bool)$infinite,
    'speed'                         => (int)$speed
];

$widget->add_render_attribute('carousel', [
    'class'         => 'pxl-swiper-container',
    'dir'           => is_rtl() ? 'rtl' : 'ltr',
    'data-settings' => wp_json_encode($opts)
]);
if (isset($settings['testimonial2']) && !empty($settings['testimonial2']) && count($settings['testimonial2'])): ?>
    <div class="pxl-swiper-slider pxl-testimonial-carousel pxl-testimonial-carousel4 <?php echo esc_attr($settings['style']); ?>" <?php if ($drap !== false) : ?>data-cursor-drap="<?php echo esc_html('drag', 'maiko'); ?>" <?php endif; ?>>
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
                                <div class="pxl-item--desc el-empty"><?php echo pxl_print_html($desc); ?></div>
                            </div>
                        </div>
                    <?php endforeach; ?>

                </div>
            </div>
        </div>
        <?php if ($arrows !== false): ?>
            <div class="pxl-wrap-arrow pxl-flex-middle">
                <div class="pxl-swiper-arrow pxl-swiper-arrow-prev">
                    <svg xmlns="http://www.w3.org/2000/svg" id="Layer_1" width="33px" height="35px" data-name="Layer 1" viewBox="0 0 57.7 60.45">
                        <defs>
                            <style>
                                .cls-1 {
                                    fill: none;
                                    stroke: #000;
                                    stroke-miterlimit: 10;
                                    stroke-width: 2px;
                                }
                            </style>
                        </defs>
                        <polyline class="cls-1" points="26.8 0.71 56.28 30.23 26.8 59.74" />
                        <line class="cls-1" x1="56.28" y1="30.23" y2="30.23" />
                    </svg>
                </div>
                <div class="pxl-swiper-arrow pxl-swiper-arrow-next">
                    <svg xmlns="http://www.w3.org/2000/svg" id="Layer_1" width="33px" height="35px" data-name="Layer 1" viewBox="0 0 57.7 60.45">
                        <defs>
                            <style>
                                .cls-1 {
                                    fill: none;
                                    stroke: #000;
                                    stroke-miterlimit: 10;
                                    stroke-width: 2px;
                                }
                            </style>
                        </defs>
                        <polyline class="cls-1" points="26.8 0.71 56.28 30.23 26.8 59.74" />
                        <line class="cls-1" x1="56.28" y1="30.23" y2="30.23" />
                    </svg>
                </div>
            </div>
        <?php endif; ?>
        <?php if ($pagination !== false): ?>
            <div class="pxl-swiper-bottom pxl-flex-middle">
                <?php if ($pagination !== false): ?>
                    <div class="pxl-swiper-dots style-4"></div>
                <?php endif; ?>
                <svg xmlns="http://www.w3.org/2000/svg" width="32" height="25" viewBox="0 0 32 25" fill="none">
                    <path d="M20.9232 11.1539H25.2309C25.7438 11.1539 26.1798 10.9913 26.5388 10.666C26.8976 10.3406 27.0772 9.94561 27.0772 9.48071V8.92327C27.0772 7.69163 26.5964 6.64023 25.6347 5.76873C24.6731 4.89754 23.5128 4.46176 22.1539 4.46176H20.9232C20.5899 4.46176 20.3015 4.35133 20.0578 4.13067C19.8143 3.90988 19.6925 3.64855 19.6925 3.34646V1.11549C19.6925 0.813449 19.8143 0.551883 20.0578 0.331093C20.3015 0.110609 20.5898 0 20.9232 0H22.1539C23.4873 0 24.7595 0.235501 25.9712 0.705831C27.1827 1.17647 28.2306 1.81265 29.1154 2.61444C30 3.41586 30.7018 4.36562 31.2211 5.46371C31.7403 6.56167 32 7.71488 32 8.92321V21.1922C32 22.1221 31.6412 22.9118 30.9232 23.5627C30.2052 24.2132 29.3332 24.5384 28.3076 24.5384H20.9227C19.8972 24.5384 19.0255 24.2132 18.3074 23.5627C17.5896 22.9118 17.2305 22.1221 17.2305 21.1922V14.5002C17.2305 13.5704 17.5896 12.7807 18.3078 12.1298C19.0256 11.4793 19.8977 11.1539 20.9232 11.1539Z" fill="#5B57E7" />
                    <path d="M1.07704 12.1298C1.7948 11.4793 2.6666 11.1539 3.69237 11.1539H8.00004C8.51263 11.1539 8.94903 10.9913 9.30744 10.666C9.66658 10.3406 9.84589 9.94561 9.84589 9.48071V8.92327C9.84589 7.69163 9.36503 6.64023 8.40384 5.76873C7.4426 4.89754 6.28231 4.46176 4.92271 4.46176H3.6923C3.35896 4.46176 3.0704 4.35133 2.8269 4.13067C2.58354 3.90988 2.46129 3.64855 2.46129 3.34646V1.11549C2.46129 0.813449 2.58348 0.551883 2.8269 0.331093C3.07033 0.110609 3.35889 0 3.6923 0H4.92271C6.25691 0 7.52881 0.235501 8.74083 0.705831C9.95217 1.17647 10.9998 1.81265 11.8845 2.61444C12.7692 3.41586 13.4714 4.36562 13.9904 5.46371C14.5095 6.56167 14.7695 7.71488 14.7695 8.92321V21.1922C14.7695 22.1221 14.4104 22.9118 13.6926 23.5627C12.9748 24.2132 12.103 24.5384 11.0773 24.5384H3.69277C2.667 24.5384 1.79527 24.2132 1.07751 23.5627C0.35922 22.9118 0.00081556 22.1221 0.00081556 21.1922V14.5002C0.000748203 13.5703 0.359221 12.7807 1.07704 12.1298Z" fill="#5B57E7" />
                </svg>
            </div>
        <?php endif; ?>

    </div>
<?php endif; ?>