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
    <div class="pxl-swiper-slider pxl-testimonial-carousel pxl-testimonial-carousel2 <?php echo esc_attr($settings['style']); ?>" <?php if ($drap !== false) : ?>data-cursor-drap="<?php echo esc_html('drag', 'maiko'); ?>" <?php endif; ?>>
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
                                    <?php if (!empty($star) && $settings['style'] == 'style-1') { ?>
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
                                    <?php } else if (!empty($star) && $settings['style'] == 'style-2') { ?>
                                        <div class="pxl-item--star">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="19" height="18" viewBox="0 0 19 18" fill="none">
                                                <path d="M8.43371 0.691212C8.73306 -0.230098 10.0365 -0.230099 10.3358 0.691211L11.8658 5.40006C11.9997 5.81209 12.3837 6.09105 12.8169 6.09105H17.7681C18.7368 6.09105 19.1396 7.33066 18.3558 7.90006L14.3503 10.8103C13.9998 11.0649 13.8531 11.5163 13.987 11.9283L15.517 16.6372C15.8163 17.5585 14.7619 18.3246 13.9781 17.7552L9.97255 14.845C9.62206 14.5903 9.14747 14.5903 8.79698 14.845L4.79139 17.7552C4.00768 18.3246 2.9532 17.5585 3.25255 16.6372L4.78255 11.9283C4.91642 11.5163 4.76976 11.0649 4.41928 10.8103L0.413691 7.90006C-0.370023 7.33066 0.0327523 6.09105 1.00148 6.09105H5.95265C6.38588 6.09105 6.76984 5.81209 6.90371 5.40006L8.43371 0.691212Z" fill="#8A7EDB" />
                                            </svg>
                                            <?php echo wp_kses_post($star) . '.0'; ?>
                                        </div>
                                    <?php } else if (!empty($star) && $settings['style'] == 'style-3') { ?>
                                        <div class="pxl-item--star">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="45" height="33" viewBox="0 0 45 33" fill="none">
                                                <path d="M44.1807 -4.95911e-05V9.68893C44.1807 12.4402 43.6238 15.2512 42.51 18.122C41.3962 20.9928 39.9266 23.6991 38.1012 26.241C36.2758 28.7828 34.2957 30.9061 32.161 32.6106L23.4363 27.6315C25.1689 24.9999 26.592 22.2487 27.7058 19.3779C28.7887 16.5071 29.3301 13.3074 29.3301 9.77869V-4.95911e-05H44.1807ZM20.7446 -4.95911e-05V9.68893C20.7446 12.4402 20.1877 15.2512 19.0739 18.122C17.9601 20.9928 16.4906 23.6991 14.6652 26.241C12.8398 28.7828 10.8597 30.9061 8.72498 32.6106L0.000240326 27.6315C1.73283 24.9999 3.15599 22.2487 4.26979 19.3779C5.35266 16.5071 5.89405 13.3074 5.89405 9.77869V-4.95911e-05H20.7446Z" fill="url(#paint0_linear_274_4979)"/>
                                                <defs>
                                                    <linearGradient id="paint0_linear_274_4979" x1="22.0905" y1="-4.95911e-05" x2="22.0905" y2="32.6106" gradientUnits="userSpaceOnUse">
                                                    <stop stop-color="var(--gradient-color-from)"/>
                                                    <stop offset="0.528846" stop-color="var(--gradient-color-center)"/>
                                                    <stop offset="1" stop-color="var(--gradient-color-to)"/>
                                                    </linearGradient>
                                                </defs>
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
                <?php if ($pagination !== false && $settings['style'] != 'style-3'): ?>
                    <div class="pxl-swiper-dots style-4"></div>
                <?php endif; ?>
                <?php if ($pagination !== false && $settings['style'] == 'style-3'): ?>
                    <div class="pxl-swiper-dots style-1"></div>
                <?php endif; ?>
                <?php if ($settings['style'] != 'style-3') { ?>
                    <svg xmlns="http://www.w3.org/2000/svg" width="32" height="25" viewBox="0 0 32 25" fill="none">
                        <path d="M20.9232 11.1539H25.2309C25.7438 11.1539 26.1798 10.9913 26.5388 10.666C26.8976 10.3406 27.0772 9.94561 27.0772 9.48071V8.92327C27.0772 7.69163 26.5964 6.64023 25.6347 5.76873C24.6731 4.89754 23.5128 4.46176 22.1539 4.46176H20.9232C20.5899 4.46176 20.3015 4.35133 20.0578 4.13067C19.8143 3.90988 19.6925 3.64855 19.6925 3.34646V1.11549C19.6925 0.813449 19.8143 0.551883 20.0578 0.331093C20.3015 0.110609 20.5898 0 20.9232 0H22.1539C23.4873 0 24.7595 0.235501 25.9712 0.705831C27.1827 1.17647 28.2306 1.81265 29.1154 2.61444C30 3.41586 30.7018 4.36562 31.2211 5.46371C31.7403 6.56167 32 7.71488 32 8.92321V21.1922C32 22.1221 31.6412 22.9118 30.9232 23.5627C30.2052 24.2132 29.3332 24.5384 28.3076 24.5384H20.9227C19.8972 24.5384 19.0255 24.2132 18.3074 23.5627C17.5896 22.9118 17.2305 22.1221 17.2305 21.1922V14.5002C17.2305 13.5704 17.5896 12.7807 18.3078 12.1298C19.0256 11.4793 19.8977 11.1539 20.9232 11.1539Z" fill="#5B57E7" />
                        <path d="M1.07704 12.1298C1.7948 11.4793 2.6666 11.1539 3.69237 11.1539H8.00004C8.51263 11.1539 8.94903 10.9913 9.30744 10.666C9.66658 10.3406 9.84589 9.94561 9.84589 9.48071V8.92327C9.84589 7.69163 9.36503 6.64023 8.40384 5.76873C7.4426 4.89754 6.28231 4.46176 4.92271 4.46176H3.6923C3.35896 4.46176 3.0704 4.35133 2.8269 4.13067C2.58354 3.90988 2.46129 3.64855 2.46129 3.34646V1.11549C2.46129 0.813449 2.58348 0.551883 2.8269 0.331093C3.07033 0.110609 3.35889 0 3.6923 0H4.92271C6.25691 0 7.52881 0.235501 8.74083 0.705831C9.95217 1.17647 10.9998 1.81265 11.8845 2.61444C12.7692 3.41586 13.4714 4.36562 13.9904 5.46371C14.5095 6.56167 14.7695 7.71488 14.7695 8.92321V21.1922C14.7695 22.1221 14.4104 22.9118 13.6926 23.5627C12.9748 24.2132 12.103 24.5384 11.0773 24.5384H3.69277C2.667 24.5384 1.79527 24.2132 1.07751 23.5627C0.35922 22.9118 0.00081556 22.1221 0.00081556 21.1922V14.5002C0.000748203 13.5703 0.359221 12.7807 1.07704 12.1298Z" fill="#5B57E7" />
                    </svg>
                <?php } ?>
            </div>
        <?php endif; ?>

    </div>
<?php endif; ?>