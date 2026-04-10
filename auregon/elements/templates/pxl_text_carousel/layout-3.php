<?php
if (isset($settings['text3']) && !empty($settings['text3']) && count($settings['text3'])): ?>
    <div class="pxl-text-carousel pxl-text-carousel3 <?php echo esc_attr($settings['style3']); ?> <?php if($settings['show_shape'] !== false) {echo 'show-shape';} ?>">
        <div class="pxl-item--steps-wrapper">
            <div class="pxl-item--steps" id="pxl-item-steps">
                <div class="pxl-item--step-active-pill" id="pxl-item-step-active-pill"></div>
                <?php foreach ($settings['text3'] as $key => $value): ?>
                    <div class="pxl-item--step el-empty" data-step="<?php echo esc_attr($key + 1); ?>"><?php echo pxl_print_html($value['step_number3']); ?>
                        <?php if($settings['style3'] == 'default'): ?>
                            <svg xmlns="http://www.w3.org/2000/svg" width="30" height="13" viewBox="0 0 30 13" fill="none">
                                <path d="M29.7109 6.3768L18.4385 11.8993L18.4385 0.854329L29.7109 6.3768Z" fill="white" />
                                <rect y="5.20703" width="18.8882" height="2.15917" fill="url(#paint0_linear_201_4615)" />
                                <defs>
                                    <linearGradient id="paint0_linear_201_4615" x1="0" y1="6.28662" x2="18.8882" y2="6.28662" gradientUnits="userSpaceOnUse">
                                        <stop stop-color="#D9D9D9" stop-opacity="0" />
                                        <stop offset="1" stop-color="white" />
                                    </linearGradient>
                                </defs>
                            </svg>
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
        <div class="pxl-item--wrapper">
            <?php foreach ($settings['text3'] as $key => $value):
                $icon_key = $widget->get_repeater_setting_key('pxl_icon3', 'icons', $key);
                $widget->add_render_attribute($icon_key, [
                    'class' => $value['pxl_icon3'],
                    'aria-hidden' => 'true',
                ]);
                $link_key = $widget->get_repeater_setting_key('link3', 'value', $key);
                $title3 = isset($value['title3']) ? $value['title3'] : '';
                $desc3 = isset($value['desc3']) ? $value['desc3'] : '';
                if (! empty($value['link3']['url'])) {
                    $widget->add_render_attribute($link_key, 'href', $value['link3']['url']);

                    if ($value['link3']['is_external']) {
                        $widget->add_render_attribute($link_key, 'target', '_blank');
                    }

                    if ($value['link3']['nofollow']) {
                        $widget->add_render_attribute($link_key, 'rel', 'nofollow');
                    }
                }
                $link_attributes = $widget->get_render_attribute_string($link_key);
            ?>
                <div class="pxl-item--inner <?php echo esc_attr($settings['pxl_animate']); ?>" data-step="<?php echo esc_attr($key + 1); ?>" data-wow-delay="<?php echo esc_attr($settings['pxl_animate_delay']); ?>ms">
                    <a <?php echo implode(' ', [$link_attributes]); ?>></a>
                    <?php if (!empty($value['pxl_icon3'])) : ?>
                        <div class="pxl-item--icon-wrap">
                            <div class="pxl-item--icon-core">
                                <?php \Elementor\Icons_Manager::render_icon($value['pxl_icon3'], ['aria-hidden' => 'true'], 'i'); ?>
                            </div>
                            <?php if($settings['style3'] == 'style-2'): ?>
                                <svg class="pxl-item--icon-svg-bg" width="100" height="110" viewBox="0 0 100 110" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <g filter="url(#filter0_i_300_4121)">
                                    <path d="M38.0113 3.23196C45.3612 -1.07732 54.4168 -1.07732 61.7667 3.23196L87.9003 18.5541C95.2502 22.8635 99.778 30.8273 99.778 39.4459V70.0902C99.778 78.7088 95.2502 86.6726 87.9003 90.982L61.7667 106.304C54.4168 110.613 45.3612 110.613 38.0113 106.304L11.8777 90.982C4.5277 86.6726 0 78.7088 0 70.0902V39.4459C0 30.8273 4.5277 22.8635 11.8777 18.5541L38.0113 3.23196Z" fill="var(--primary-color)" fill-opacity="0.12"/>
                                    </g>
                                    <path d="M38.3083 3.75368C45.4743 -0.447679 54.3037 -0.447679 61.4698 3.75368L87.6031 19.076C94.7692 23.2775 99.1838 31.0426 99.1839 39.4457V70.0903C99.1838 78.4935 94.7692 86.2585 87.6031 90.46L61.4698 105.782C54.5274 109.853 46.0243 109.979 38.9845 106.163L38.3083 105.782L12.1749 90.46C5.00888 86.2585 0.594286 78.4935 0.594238 70.0903V39.4457C0.594286 31.0426 5.00888 23.2775 12.1749 19.076L38.3083 3.75368Z" stroke="url(#paint0_linear_300_4121)"/>
                                    <defs>
                                    <filter id="filter0_i_300_4121" x="0" y="0" width="99.7781" height="113.536" filterUnits="userSpaceOnUse" color-interpolation-filters="sRGB">
                                    <feFlood flood-opacity="0" result="BackgroundImageFix"/>
                                    <feBlend mode="normal" in="SourceGraphic" in2="BackgroundImageFix" result="shape"/>
                                    <feColorMatrix in="SourceAlpha" type="matrix" values="0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 127 0" result="hardAlpha"/>
                                    <feOffset dy="4"/>
                                    <feGaussianBlur stdDeviation="3.8"/>
                                    <feComposite in2="hardAlpha" operator="arithmetic" k2="-1" k3="1"/>
                                    <feColorMatrix type="matrix" values="0 0 0 0 0.975962 0 0 0 0 0.975962 0 0 0 0 0.975962 0 0 0 0.25 0"/>
                                    <feBlend mode="normal" in2="shape" result="effect1_innerShadow_300_4121"/>
                                    </filter>
                                    <linearGradient id="paint0_linear_300_4121" x1="48.1074" y1="72.8608" x2="49.9447" y2="-3.73063" gradientUnits="userSpaceOnUse">
                                    <stop stop-color="var(--primary-color)"/>
                                    <stop offset="1" stop-color="var(--primary-color)" stop-opacity="0"/>
                                    </linearGradient>
                                    </defs>
                                </svg>
                            <?php endif; ?>
                        </div>
                    <?php endif; ?>
                    <h4 class="pxl-item--title el-empty"><?php echo pxl_print_html($title3); ?></h4>
                    <p class="pxl-item--desc el-empty"><?php echo pxl_print_html($desc3); ?></p>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
<?php endif; ?>