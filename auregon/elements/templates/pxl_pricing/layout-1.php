<?php
if ( ! empty( $settings['button_link']['url'] ) ) {
    $widget->add_render_attribute(
        'button',
        'href',
        esc_url( $settings['button_link']['url'] )
    );

    if ( ! empty( $settings['button_link']['is_external'] ) ) {
        $widget->add_render_attribute( 'button', 'target', '_blank' );
        $widget->add_render_attribute( 'button', 'rel', 'noopener noreferrer' );
    }

    if ( ! empty( $settings['button_link']['nofollow'] ) ) {
        $widget->add_render_attribute( 'button', 'rel', 'nofollow' );
    }
}

if ( ! empty( $settings['link_download']['url'] ) ) {
    $widget->add_render_attribute(
        'button2',
        'href',
        esc_url( $settings['link_download']['url'] )
    );

    if ( ! empty( $settings['link_download']['is_external'] ) ) {
        $widget->add_render_attribute( 'button2', 'target', '_blank' );
        $widget->add_render_attribute( 'button2', 'rel', 'noopener noreferrer' );
    }

    if ( ! empty( $settings['link_download']['nofollow'] ) ) {
        $widget->add_render_attribute( 'button2', 'rel', 'nofollow' );
    }
}

?>

<div class="pxl-pricing pxl-pricing1 <?php echo esc_attr( $settings['pxl_animate'] . ' ' . $settings['popular'] ); ?>"
     data-wow-delay="<?php echo esc_attr( $settings['pxl_animate_delay'] ); ?>ms">
    <div class="content-inner">
        <div class="pxl-pricing-bg">
            <?php if ( $settings['show_icon_bg'] == 'true') : ?>
                <svg class="pxl-pricing-bg-icon" width="262" height="286" viewBox="0 0 262 286" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <mask id="mask0_4_19108" style="mask-type:alpha" maskUnits="userSpaceOnUse" x="47" y="-102" width="328" height="340">
                    <g clip-path="url(#clip0_4_19108)">
                    <path fill-rule="evenodd" clip-rule="evenodd" d="M215.342 -20.8768C213.87 -25.8756 212.75 -30.9876 211.98 -36.2128V-51.2837C241.269 -50.9611 267.88 -39.4738 287.756 -20.8768H215.342ZM205.935 -20.8768C207.48 -25.9621 208.65 -31.1645 209.445 -36.4839V-51.2837C180.155 -50.9611 153.545 -39.4738 133.67 -20.8768H205.935ZM131.926 -18.3423H205.13C204.068 -15.1309 202.853 -11.9669 201.487 -8.85052C195.63 4.94336 187.635 16.9724 177.505 27.2367L131.926 -18.3423ZM128.342 -20.8768H87.7906V-18.3423H127.498C107.885 2.09498 95.7283 29.7423 95.4 60.2272H47.2383V62.7615H95.4C95.7281 93.246 107.885 120.894 127.498 141.331H87.7906V143.865H128.342V184.417H130.876V144.71C151.314 164.322 178.961 176.479 209.445 176.807V224.969H211.98V176.807C242.465 176.479 270.112 164.322 290.55 144.71V184.417H293.084V143.865H333.636V141.331H293.929C313.54 120.894 325.697 93.246 326.026 62.7617H374.188V60.2272H326.026C325.697 29.7425 313.54 2.09515 293.927 -18.3423H333.636V-20.8768H293.084V-61.4285H290.55V-21.7206C270.112 -41.3333 242.465 -53.4901 211.98 -53.8182V-101.98H209.445V-53.8182C178.961 -53.4901 151.313 -41.3333 130.876 -21.7206V-61.4285H128.342V-20.8768ZM211.98 174.272C241.269 173.95 267.88 162.462 287.756 143.865H215.342C213.87 148.865 212.75 153.977 211.98 159.201V174.272ZM209.445 159.472C208.65 154.154 207.479 148.95 205.935 143.865H133.67C153.545 162.462 180.155 173.95 209.445 174.272V159.472ZM97.9347 60.2272H113.006C118.231 59.4573 123.343 58.3368 128.342 56.8655V-15.548C109.745 4.32692 98.2571 30.9371 97.9347 60.2272ZM112.734 62.7615H97.9347C98.2571 92.0523 109.745 118.661 128.342 138.537V66.2725C123.256 64.7275 118.054 63.5573 112.734 62.7615ZM323.49 60.2272C323.168 30.9372 311.681 4.32692 293.084 -15.548V56.8655C298.084 58.3368 303.196 59.4573 308.42 60.2272H323.49ZM308.691 62.7617C303.371 63.5573 298.169 64.7277 293.084 66.2725V138.537C311.681 118.661 323.168 92.0523 323.49 62.7617H308.691ZM290.55 140.281V67.0768C287.338 68.1395 284.175 69.3531 281.058 70.7206C267.263 76.5784 255.234 84.5716 244.971 94.702L290.55 140.281ZM290.55 56.0865V-18.171L290.378 -18.3423H216.121C217.15 -15.1309 218.326 -11.9669 219.65 -8.85052C225.8 5.18005 234.064 17.3846 244.443 27.7634C254.822 38.1422 267.027 46.4067 281.058 52.5571C284.175 53.8806 287.338 55.0571 290.55 56.0865ZM130.876 141.16V67.0768C134.087 68.1395 137.251 69.3531 140.368 70.7206C154.398 76.6789 166.603 84.8458 176.982 95.2247C187.36 105.604 195.529 117.808 201.487 131.84C202.853 134.956 204.068 138.12 205.13 141.331H131.047L130.876 141.16ZM130.876 56.0865V-15.8079L175.705 29.0208C165.606 38.8118 153.827 46.6572 140.368 52.5571C137.251 53.8806 134.087 55.0571 130.876 56.0865ZM216.121 141.331H288.014L243.187 96.5019C233.395 106.602 225.55 118.38 219.65 131.84C218.326 134.956 217.15 138.12 216.121 141.331ZM184.15 34.9321C172.958 46.1246 159.847 55.0219 144.908 61.6353C159.849 68.0614 172.96 76.8662 184.15 88.0574C195.341 99.2469 204.146 112.357 210.572 127.3C217.185 112.359 226.083 99.2486 237.274 88.0574C248.465 76.8662 261.576 68.0614 276.518 61.6353C261.578 55.0219 248.467 46.1246 237.274 34.9321C226.083 23.7396 217.185 10.6292 210.572 -4.31052C204.146 10.6308 195.341 23.7418 184.15 34.9321Z" fill="black"/>
                    </g>
                    </mask>
                    <g mask="url(#mask0_4_19108)">
                    <g opacity="0.39" filter="url(#filter0_f_4_19108)">
                    <rect x="47.2383" y="-101.98" width="326.95" height="339.023" fill="url(#paint0_linear_4_19108)"/>
                    </g>
                    </g>
                    <defs>
                    <filter id="filter0_f_4_19108" x="-566.199" y="-715.418" width="1553.82" height="1565.9" filterUnits="userSpaceOnUse" color-interpolation-filters="sRGB">
                    <feFlood flood-opacity="0" result="BackgroundImageFix"/>
                    <feBlend mode="normal" in="SourceGraphic" in2="BackgroundImageFix" result="shape"/>
                    <feGaussianBlur stdDeviation="306.719" result="effect1_foregroundBlur_4_19108"/>
                    </filter>
                    <linearGradient id="paint0_linear_4_19108" x1="298.727" y1="-27.6455" x2="83.3637" y2="197.444" gradientUnits="userSpaceOnUse">
                    <stop stop-color="#72BEF9"/>
                    <stop offset="0.365385" stop-color="#5B57E7"/>
                    <stop offset="1" stop-color="#8A7EDB" stop-opacity="0"/>
                    </linearGradient>
                    <clipPath id="clip0_4_19108">
                    <rect width="326.95" height="339.023" fill="white" transform="translate(47.2383 -101.98)"/>
                    </clipPath>
                    </defs>
                </svg>
            <?php endif; ?>
        <svg class="pxl-pricing-bg-top" width="367" height="544" viewBox="0 0 367 544" fill="none" xmlns="http://www.w3.org/2000/svg">
        <g opacity="0.32" filter="url(#filter0_f_4_19141)">
        <path d="M316.094 -160.231C306.344 -212.528 237.307 -186.199 204.007 -166.497C200.006 -139.979 195.503 -70.5879 209.505 -5.17001C223.508 60.2479 319.292 88.0781 365.434 93.8159C356.584 123.264 339.661 192.512 342.762 233.915C345.863 275.319 461.774 324.476 519.341 343.879C532.971 307.898 554.855 216.201 533.354 137.265C511.852 58.3288 396.351 7.22651 341.288 -8.45763C336.953 -37.2581 325.845 -107.933 316.094 -160.231Z" fill="var(--primary-color)"/>
        </g>
        <defs>
        <filter id="filter0_f_4_19141" x="0" y="-390.862" width="742.387" height="934.741" filterUnits="userSpaceOnUse" color-interpolation-filters="sRGB">
        <feFlood flood-opacity="0" result="BackgroundImageFix"/>
        <feBlend mode="normal" in="SourceGraphic" in2="BackgroundImageFix" result="shape"/>
        <feGaussianBlur stdDeviation="100" result="effect1_foregroundBlur_4_19141"/>
        </filter>
        </defs>
        </svg>
        <svg class="pxl-pricing-bg-bottom" xmlns="http://www.w3.org/2000/svg" width="428" height="211" viewBox="0 0 428 211" fill="none">
        <g clip-path="url(#clip0_4_19103)">
        <g filter="url(#filter0_f_4_19103)">
        <path d="M311.296 338.567C372.809 262.874 468.88 220.18 525.877 243.208C582.875 266.235 579.215 346.265 517.702 421.958C456.19 497.652 360.119 540.345 303.121 517.318C246.123 494.29 249.784 414.261 311.296 338.567Z" fill="var(--four-color)"/>
        </g>
        <g filter="url(#filter1_f_4_19103)">
        </g>
        </g>
        <defs>
        <filter id="filter0_f_4_19103" x="-137.344" y="-163.032" width="1103.69" height="1086.59" filterUnits="userSpaceOnUse" color-interpolation-filters="sRGB">
        <feFlood flood-opacity="0" result="BackgroundImageFix"/>
        <feBlend mode="normal" in="SourceGraphic" in2="BackgroundImageFix" result="shape"/>
        <feGaussianBlur stdDeviation="200" result="effect1_foregroundBlur_4_19103"/>
        </filter>
        <filter id="filter1_f_4_19103" x="-1.79297" y="-7.48193" width="980.422" height="1045.1" filterUnits="userSpaceOnUse" color-interpolation-filters="sRGB">
        <feFlood flood-opacity="0" result="BackgroundImageFix"/>
        <feBlend mode="normal" in="SourceGraphic" in2="BackgroundImageFix" result="shape"/>
        <feGaussianBlur stdDeviation="200" result="effect1_foregroundBlur_4_19103"/>
        </filter>
        <clipPath id="clip0_4_19103">
        <rect width="840.947" height="876.332" fill="white"/>
        </clipPath>
        </defs>
        </svg>
        </div>
        <?php if ( ! empty( $settings['popular'] ) && 'is-popular' === $settings['popular'] ) : ?>
            <span class="pxl-popular el-empty">
                <?php echo pxl_print_html( $settings['popular_text'] ); ?>
            </span>
        <?php endif; ?>

        <?php if ( ! empty( $settings['pxl_icon']['value'] ) ) : ?>
            <div class="pxl-counter--icon">
                <?php \Elementor\Icons_Manager::render_icon(
                    $settings['pxl_icon'],
                    [ 'aria-hidden' => 'true', 'class' => '' ],
                    'i'
                ); ?>
            </div>
        <?php endif; ?>

        <?php if ( ! empty( $settings['title_box'] ) ) : ?>
            <h3 class="pxl-item--title">
                <?php echo pxl_print_html( $settings['title_box'] ); ?>
            </h3>
        <?php endif; ?>

        <?php if ( ! empty( $settings['desc'] ) ) : ?>
            <p class="pxl-item-description el-empty">
                <?php echo pxl_print_html( $settings['desc'] ); ?>
            </p>
        <?php endif; ?>

        <?php if ( ! empty( $settings['price'] ) ) : ?>
            <div class="pxl-item--price">
                <?php echo pxl_print_html( $settings['price'] ); ?>

                <?php if ( ! empty( $settings['time'] ) ) : ?>
                    <span class="time">
                        <?php echo pxl_print_html( $settings['time'] ); ?>
                    </span>
                <?php endif; ?>
            </div>
        <?php endif; ?>

        <?php if ( ! empty( $settings['button_text'] ) ) : ?>
            <div class="pxl-item--button">
                <a class="btn-see btn btn-text-nina"
                   <?php echo wp_kses_post( $widget->get_render_attribute_string( 'button' ) ); ?>>
                    <span class="pxl--btn-text"
                          data-text="<?php echo esc_attr( $settings['button_text'] ); ?>">
                        <?php
                        $chars = preg_split( '//u', $settings['button_text'], -1, PREG_SPLIT_NO_EMPTY );
                        foreach ( $chars as $char ) {
                            if ( ' ' === $char ) {
                                echo '<span class="spacer">&nbsp;</span>';
                            } else {
                                echo '<span>' . esc_html( $char ) . '</span>';
                            }
                        }
                        ?>
                    </span>
                </a>
            </div>
        <?php endif; ?>

        <?php if ( ! empty( $settings['options'] ) && is_array( $settings['options'] ) ) : ?>
            <div class="pxl-item--options">
                <?php foreach ( $settings['options'] as $key => $value ) : ?>
                    <div class="d-flex">
                        <div class="content">
                            <?php
                            if ( ! empty( $value['option_icon'] ) ) {
                                \Elementor\Icons_Manager::render_icon(
                                    $value['option_icon'],
                                    [ 'aria-hidden' => 'true', 'class' => '' ],
                                    'i'
                                );
                            }

                            if ( ! empty( $value['option_text'] ) ) {
                                echo pxl_print_html( $value['option_text'] );
                            }
                            ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <?php if ( ! empty( $settings['feature'] ) && is_array( $settings['feature'] ) ) : ?>
            <div class="pxl-item--feature">
                <?php foreach ( $settings['feature'] as $key => $value ) : ?>
                    <?php
                    $feature_class = ! empty( $value['active'] )
                        ? $value['active'] . ' d-flex'
                        : 'd-flex';
                    ?>
                    <div class="<?php echo esc_attr( $feature_class ); ?>">
                        <div class="content">
                            <?php if ( ! empty( $value['active'] ) && 'is-active' === $value['active'] ) : ?>
                                <svg width="24" height="24" viewBox="0 0 24 24" fill="none"
                                     xmlns="http://www.w3.org/2000/svg">
                                    <circle cx="12" cy="12" r="12" fill="#8A7EDB"/>
                                    <path d="M16.6654 8.75L10.2487 15.625L7.33203 12.5"
                                          stroke="white" stroke-width="2"
                                          stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            <?php else : ?>
                                <svg viewBox="0 0 32 32" xmlns="http://www.w3.org/2000/svg" id="fi_10412365">
                                    <path d="m6.81 25.19a2 2 0 0 0 2.83 0l6.36-6.36 6.36 6.36a2 2 0 0 0 2.83-2.83l-6.36-6.36 6.36-6.36a2 2 0 0 0 -2.83-2.83l-6.36 6.36-6.36-6.36a2 2 0 0 0 -2.83 2.83l6.36 6.36-6.36 6.36a2 2 0 0 0 0 2.83z"></path>
                                </svg>
                            <?php endif; ?>

                            <?php
                            if ( ! empty( $value['feature_text'] ) ) {
                                echo pxl_print_html( $value['feature_text'] );
                            }
                            ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

    </div>
</div>
