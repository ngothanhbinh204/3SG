<?php
$uid = $widget->get_id() . '-' . uniqid();
$widget_id = $uid;
$settings = $widget->get_settings_for_display();

$render_icon_area = function($settings, $pos, $default_content_callback, $x, $y, $w, $h) {
    $type_key = 'icon_type_' . $pos;
    $icon_key = 'icon_' . $pos;
    $image_key = 'icon_image_' . $pos;
    
    $has_icon = false;
    if (isset($settings[$type_key]) && $settings[$type_key] === 'icon' && !empty($settings[$icon_key]['value'])) {
        $has_icon = true;
    } elseif (isset($settings[$type_key]) && $settings[$type_key] === 'image' && !empty($settings[$image_key]['id'])) {
        $has_icon = true;
    }

    if ($has_icon) {
        // Render ForeignObject
        echo '<foreignObject x="' . esc_attr($x) . '" y="' . esc_attr($y) . '" width="' . esc_attr($w) . '" height="' . esc_attr($h) . '">';
        echo '<div class="pxl-banner-icon-inner pxl-flex-middle pxl-flex-center" style="width:100%;height:100%;display:flex;justify-content:center;align-items:center;">';
        if ($settings[$type_key] === 'icon') {
            \Elementor\Icons_Manager::render_icon($settings[$icon_key], ['aria-hidden' => 'true']);
        } else {
             echo wp_get_attachment_image($settings[$image_key]['id'], 'full');
        }
        echo '</div>';
        echo '</foreignObject>';
    } else {
        // Render Default Content via Callback
        if (is_callable($default_content_callback)) {
            $default_content_callback();
        }
    }
};
?>
<div class="pxl-banner">
    <svg width="503" height="401" viewBox="-20 -20 503 401" fill="none" xmlns="http://www.w3.org/2000/svg">
        <!-- SVG_BODY_START -->
        <g clip-path="url(#clip0_<?php echo esc_attr($uid); ?>)">
            <mask id="mask0_<?php echo esc_attr($uid); ?>" style="mask-type:luminance" maskUnits="userSpaceOnUse" x="-20" y="-20" width="503" height="401">
                <path d="M-20 -20H483V381H-20V-20Z" fill="white"></path>
            </mask>
            <g mask="url(#mask0_<?php echo esc_attr($uid); ?>)">
                <g opacity="0.5">
                    <mask id="mask1_<?php echo esc_attr($uid); ?>" style="mask-type:luminance" maskUnits="userSpaceOnUse" x="0" y="37" width="460" height="233">
                        <g opacity="0.5">
                            <path d="M459.886 269.442C459.887 223.601 446.402 178.79 421.135 140.674C395.868 102.559 359.955 72.8526 317.938 55.3115C275.921 37.7687 229.687 33.1787 185.083 42.1218C140.478 51.065 99.5064 73.1397 67.3489 105.554C45.9965 127.076 29.0589 152.627 17.5031 180.746C5.94739 208.866 -0.000184422 239.005 4.28899e-09 269.442H1.24574C1.24551 231.533 10.5206 194.21 28.2494 160.777C45.9782 127.345 71.6135 98.8351 102.885 77.7741C134.156 56.7131 170.097 43.7506 207.525 40.0348C244.954 36.3191 282.714 41.9648 317.46 56.4719C345.207 68.0561 370.419 85.0358 391.656 106.441C412.892 127.847 429.738 153.259 441.231 181.227C452.724 209.195 458.64 239.17 458.64 269.442H459.886Z" fill="white"></path>
                        </g>
                    </mask>
                    <g mask="url(#mask1_<?php echo esc_attr($uid); ?>)">
                        <path class="me-orbit" d="M459.886 269.442C459.887 223.601 446.402 178.79 421.135 140.674C395.868 102.559 359.955 72.8526 317.938 55.3115C275.921 37.7687 229.687 33.1787 185.083 42.1218C140.478 51.065 99.5064 73.1397 67.3489 105.554C45.9965 127.076 29.0589 152.627 17.5031 180.746C5.94739 208.866 -0.000184422 239.005 4.28899e-09 269.442H1.24574C1.24551 231.533 10.5206 194.21 28.2494 160.777C45.9782 127.345 71.6135 98.8351 102.885 77.7741C134.156 56.7131 170.097 43.7506 207.525 40.0348C244.954 36.3191 282.714 41.9648 317.46 56.4719C345.207 68.0561 370.419 85.0358 391.656 106.441C412.892 127.847 429.738 153.259 441.231 181.227C452.724 209.195 458.64 239.17 458.64 269.442H459.886Z" stroke="url(#paint0_linear_<?php echo esc_attr($uid); ?>)" stroke-width="2" stroke-dasharray="6 6"></path>
                    </g>
                </g>
                
                <path opacity="0.2" d="M72.6682 279.906C72.6688 237.862 89.2389 197.541 118.734 167.812C148.228 138.082 188.231 121.38 229.943 121.38C271.654 121.38 311.658 138.082 341.153 167.811C370.647 197.54 387.217 237.862 387.218 279.906H72.6682Z" fill="url(#paint1_linear_<?php echo esc_attr($uid); ?>)"></path>

                <!-- TOP ICON -->
                <g class="me-icon me-icon--top">
                    <path d="M267.834 37.6696C267.834 16.8652 251.102 0 230.462 0C209.822 0 193.09 16.8652 193.09 37.6696C193.09 58.4739 209.822 75.3391 230.462 75.3391C251.102 75.3391 267.834 58.4739 267.834 37.6696Z" fill="#34304E"></path>
                    <?php
                    $render_icon_area($settings, 'top', function() use ($uid) {
                    ?>
                    <g>
                        <path d="M234.479 50.5693C230.78 49.142 226.975 48.9233 223.486 49.9101C221.056 50.5693 218.73 51.8877 216.616 53.5337L215.136 54.8521L214.713 55.2905L215.665 56.1695C215.77 56.1695 215.77 56.2783 215.875 56.3882C216.087 56.6079 216.299 56.7178 216.616 56.9375L217.25 57.377L217.884 56.8276C217.99 56.7178 218.202 56.498 218.413 56.3882C220.315 54.7412 222.429 53.6435 224.648 53.0942C227.503 52.3261 230.568 52.436 233.633 53.6435C236.171 54.6313 241.35 55.8399 247.586 53.0952L247.797 52.9854L248.114 52.6557C248.114 52.5459 248.22 52.5459 248.326 52.436C248.854 51.7768 249.383 51.1186 249.805 50.3495L251.92 46.9467L248.538 48.9233C243.569 51.7768 239.024 52.3261 234.479 50.5693Z" fill="url(#paint4_linear_<?php echo esc_attr($uid); ?>)"></path>
                        <path d="M219.999 38.7138C222.853 37.9447 225.918 38.0546 228.983 39.2632C232.366 40.5795 241.033 42.4463 250.757 33.3344L252.871 31.1391L252.66 30.5898C252.554 30.1503 252.342 29.602 252.132 29.0526L251.603 27.5155L250.545 28.6142C250.44 28.8339 250.229 28.9428 250.017 29.1625C245.366 34.1024 238.179 39.1523 229.935 36.0791C226.235 34.6518 222.429 34.4321 218.941 35.4198C215.559 36.4087 212.599 38.2744 209.851 40.9091V40.7993L208.266 42.5561C208.266 42.666 208.16 42.666 208.054 42.7759L207.738 43.1055L207.842 43.545C207.948 44.0933 208.16 44.6416 208.266 45.1909L208.9 46.9478L209.957 45.5205C210.063 45.3008 210.274 45.1909 210.38 44.9712C212.599 42.8857 215.665 39.9213 219.999 38.7138Z" fill="url(#paint5_linear_<?php echo esc_attr($uid); ?>)"></path>
                        <path d="M237.545 58.0352C237.228 57.9253 237.017 57.8155 236.7 57.7056C233 56.2794 229.195 56.0597 225.707 57.0474C224.967 57.2672 224.227 57.4869 223.487 57.8155L220.951 59.024L220.316 59.3526L222.43 60.1217L224.333 60.7809L224.65 60.8897L224.967 60.7799C225.284 60.67 225.601 60.4513 225.918 60.4513C226.13 60.4513 226.341 60.3414 226.552 60.2316C229.09 59.5723 231.837 59.5723 234.797 60.5601C235.114 60.67 235.325 60.7799 235.643 60.8897L236.172 61.1095L236.488 60.9996C237.228 60.7799 238.073 60.5601 238.708 60.2316L241.667 59.1329L238.602 58.3648C238.285 58.255 237.863 58.1451 237.545 58.0352Z" fill="url(#paint6_linear_<?php echo esc_attr($uid); ?>)"></path>
                        <path d="M253.717 35.31L252.13 36.957L251.496 37.6162C247.163 41.8969 240.187 46.5083 232.365 43.4341C228.665 42.0068 224.86 41.7871 221.372 42.7749C218.095 43.7637 215.135 45.5195 212.493 48.1553L211.119 49.6914L210.696 50.2407L211.119 50.9C211.436 51.3394 211.647 51.668 211.859 52.1075L212.493 53.0953L213.233 52.1075L213.656 51.668C216.193 48.8135 218.941 47.0566 222.112 46.1787C224.966 45.4107 228.03 45.5195 231.096 46.7281C233.692 47.7082 236.483 48.0469 239.235 47.7158C244.097 47.1665 248.96 44.312 252.554 41.1289C252.765 40.9092 252.976 40.7993 253.187 40.5796L253.505 40.2499V39.9214C253.505 39.2622 253.611 38.4941 253.611 37.8349L253.717 35.31Z" fill="url(#paint7_linear_<?php echo esc_attr($uid); ?>)"></path>
                        <path d="M213.551 25.2104C214.185 24.8808 214.925 24.661 215.56 24.4413C218.414 23.6732 221.479 23.7821 224.545 24.9906C226.552 25.7587 228.561 26.0883 230.781 26.0883C235.22 26.0883 239.66 24.4413 243.782 21.2582L245.896 19.5003L244.945 18.7322C244.604 18.3809 244.212 18.0847 243.782 17.8543L243.148 17.4149L242.619 17.8543C242.407 17.9642 242.302 18.1839 242.091 18.2938C236.488 22.6844 230.886 23.8919 225.601 21.8065C221.796 20.3792 217.991 20.0496 214.185 21.2582C213.869 21.367 213.551 21.4779 213.128 21.5868L212.917 21.6966L212.6 22.0262C212.6 22.1361 212.494 22.1361 212.388 22.246C211.966 22.9052 211.437 23.4535 211.015 24.1117L209.006 27.2958L212.282 25.5389C212.812 25.5389 213.234 25.3192 213.551 25.2104Z" fill="url(#paint8_linear_<?php echo esc_attr($uid); ?>)"></path>
                        <path d="M222.218 17.7444L222.535 17.8543C223.909 18.4026 226.023 18.953 228.666 18.953C231.414 18.953 234.057 18.2938 236.699 17.1951L239.976 15.5491L237.756 14.7801C237.121 14.5603 236.487 14.3406 235.748 14.2318H235.43L235.114 14.3406C234.796 14.4504 234.479 14.6702 234.162 14.7801C230.991 15.9876 227.82 16.2073 224.755 15.3294L223.803 14.9998L223.487 14.8899L223.169 14.9998C222.535 15.2195 221.9 15.4393 221.267 15.7678L218.836 16.8665L221.372 17.6346C221.584 17.5247 221.9 17.6346 222.218 17.7444Z" fill="url(#paint9_linear_<?php echo esc_attr($uid); ?>)"></path>
                    </g>
                    <?php
                    }, 193, 0, 75, 75);
                    ?>
                </g>

                <!-- LEFT ICON -->
                <!-- LEFT ICON -->
                <g class="me-icon me-icon--left">
                    <path d="M117.307 91.0348C117.307 74.2758 103.829 60.6899 87.2018 60.6899C70.5751 60.6899 57.0964 74.2758 57.0964 91.0348C57.0964 107.794 70.5751 121.38 87.2018 121.38C103.829 121.38 117.307 107.794 117.307 91.0348Z" fill="#34304E"></path>
                    <?php
                    $render_icon_area($settings, 'left', function() use ($uid) {
                    ?>
                    <g>
                        <path d="M87.2017 72.2C76.914 72.2 68.5156 80.6652 68.5156 91.0348C68.5156 101.404 76.914 109.87 87.2017 109.87C97.4895 109.87 105.888 101.404 105.888 91.0348C105.888 80.6652 97.4895 72.2 87.2017 72.2ZM73.7353 91.0348C73.7353 87.1454 75.4004 83.5616 78.0476 81.1214C79.1065 80.1305 80.9232 80.435 81.6789 81.7315L86.3692 89.8911C86.5918 90.2585 86.7096 90.6807 86.7096 91.1112C86.7096 91.5417 86.5918 91.9639 86.3692 92.3313L81.6789 100.49C80.9222 101.863 79.1065 102.091 77.9729 101.024C75.4004 98.4316 73.7353 94.9231 73.7353 91.0348ZM92.7245 100.337L88.0343 92.1785C87.8117 91.8111 87.6939 91.3889 87.6939 90.9584C87.6939 90.5279 87.8117 90.1057 88.0343 89.7383L92.7245 81.5797C93.4813 80.2822 95.2212 79.9788 96.3558 80.9697C97.7156 82.2315 98.8009 83.7639 99.5432 85.4701C100.285 87.1762 100.669 89.019 100.668 90.882C100.668 94.7714 99.003 98.3552 96.3558 100.795C95.2212 102.015 93.4803 101.709 92.7245 100.337Z" fill="url(#paint10_linear_<?php echo esc_attr($uid); ?>)"></path>
                    </g>
                    <?php
                    }, 57, 60, 60, 60);
                    ?>
                </g>

                <!-- RIGHT ICON -->
                <!-- RIGHT ICON -->
                <g class="me-icon me-icon--right">
                    <path d="M403.827 91.0348C403.827 74.2758 390.349 60.6899 373.722 60.6899C357.095 60.6899 343.617 74.2758 343.617 91.0348C343.617 107.794 357.095 121.38 373.722 121.38C390.349 121.38 403.827 107.794 403.827 91.0348Z" fill="#34304E"></path>
                    <?php
                    $render_icon_area($settings, 'right', function() use ($uid) {
                    ?>
                    <g>
                        <path d="M374.01 100.635L369.447 96.0365C366.22 92.7833 360.766 95.0832 360.766 99.6821V105.684H387.254V87.2867L374.01 100.635Z" fill="url(#paint11_linear_<?php echo esc_attr($uid); ?>)"></path>
                        <path d="M374.01 80.3868L378.573 84.9867C381.801 88.2399 387.254 85.94 387.254 81.3411V75.3391H360.766V93.7365L374.01 80.3868Z" fill="url(#paint12_linear_<?php echo esc_attr($uid); ?>)"></path>
                    </g>
                    <?php
                    }, 343, 60, 60, 60);
                    ?>
                </g>

                <!-- SMALL RIGHT -->
                <!-- SMALL RIGHT -->
                <g class="me-icon me-icon--small-right">
                    <path d="M463 184.686C463 172.839 453.472 163.235 441.719 163.235C429.965 163.235 420.437 172.839 420.437 184.686C420.437 196.532 429.965 206.136 441.719 206.136C453.472 206.136 463 196.532 463 184.686Z" fill="#34304E"></path>
                    <?php
                    $render_icon_area($settings, 'small_right', function() use ($uid) {
                    ?>
                    <g>
                        <path d="M447.011 172.652H437.464L429.78 180.397V190.02L437.464 197.765H447.011L454.695 190.02V180.397L447.011 172.652ZM438.786 190.14L433.863 185.178L438.786 180.216C440.646 178.34 443.709 178.34 445.57 180.216L450.493 185.178L445.57 190.14C443.709 192.016 440.706 192.016 438.786 190.14Z" fill="url(#paint13_linear_<?php echo esc_attr($uid); ?>)"></path>
                    </g>
                    <?php
                    }, 420, 163, 43, 43);
                    ?>
                </g>

                <!-- SMALL LEFT -->
                <!-- SMALL LEFT -->
                <g class="me-icon me-icon--small-left">
                    <path d="M42.5628 184.686C42.5628 172.839 33.0348 163.235 21.2814 163.235C9.528 163.235 0 172.839 0 184.686C0 196.532 9.528 206.136 21.2814 206.136C33.0348 206.136 42.5628 196.532 42.5628 184.686Z" fill="#34304E"></path>
                    <?php
                    $render_icon_area($settings, 'small_left', function() use ($uid) {
                    ?>
                    <g>
                        <path d="M27.8361 187.88L31.3034 184.385C31.3034 181.989 30.7096 179.692 29.6196 177.695L21.5461 185.234V197.765H23.0815C28.4797 197.765 32.8886 193.372 32.8886 187.88H27.8361Z" fill="url(#paint14_linear_<?php echo esc_attr($uid); ?>)"></path>
                        <path d="M15.3538 182.537L11.8865 186.032C11.8865 188.429 12.4803 190.725 13.5703 192.723L21.6437 185.184V172.652H20.1084C14.7102 172.652 10.3013 177.046 10.3013 182.537H15.3538Z" fill="url(#paint15_linear_<?php echo esc_attr($uid); ?>)"></path>
                    </g>
                    <?php
                    }, 0, 163, 43, 43);
                    ?>
                </g>

                <!-- CENTER -->
                <g class="me-center-glow">
                    <path d="M307.268 280.429C307.268 238.828 273.81 205.104 232.538 205.104C191.266 205.104 157.808 238.828 157.808 280.429C157.808 322.03 191.266 355.753 232.538 355.753C273.81 355.753 307.268 322.03 307.268 280.429Z" fill="#120640"></path>
                    <g opacity="0.2">
                        <path d="M303.173 280.428C303.173 241.107 271.548 209.231 232.538 209.231C193.527 209.231 161.903 241.107 161.903 280.428C161.903 319.749 193.527 351.625 232.538 351.625C271.548 351.625 303.173 319.749 303.173 280.428Z" fill="url(#paint16_linear_<?php echo esc_attr($uid); ?>)"></path>
                        <path d="M303.173 280.428C303.173 241.107 271.548 209.231 232.538 209.231C193.527 209.231 161.903 241.107 161.903 280.428C161.903 319.749 193.527 351.625 232.538 351.625C271.548 351.625 303.173 319.749 303.173 280.428Z" stroke="#B0AEF9" stroke-width="5.917"></path>
                        <path d="M303.173 280.428C303.173 241.107 271.548 209.231 232.538 209.231C193.527 209.231 161.903 241.107 161.903 280.428C161.903 319.749 193.527 351.625 232.538 351.625C271.548 351.625 303.173 319.749 303.173 280.428Z" stroke="black" stroke-opacity="0.2" stroke-width="5.917"></path>
                    </g>
                    <path opacity="0.5" d="M232.538 360.913C276.637 360.913 312.387 324.879 312.387 280.429C312.387 235.979 276.637 199.945 232.538 199.945C188.439 199.945 152.689 235.979 152.689 280.429C152.689 324.879 188.439 360.913 232.538 360.913Z" fill="url(#paint17_radial_<?php echo esc_attr($uid); ?>)"></path>
                    <path opacity="0.4" d="M299.078 280.429C299.078 243.387 269.287 213.359 232.538 213.359C195.789 213.359 165.998 243.387 165.998 280.429C165.998 317.471 195.789 347.499 232.538 347.499C269.287 347.499 299.078 317.471 299.078 280.429Z" stroke="url(#paint18_linear_<?php echo esc_attr($uid); ?>)" stroke-width="1.972"></path>
                    <g filter="url(#filter0_d_<?php echo esc_attr($uid); ?>)">
                        <?php
                        $render_icon_area($settings, 'center', function() use ($uid) {
                        ?>
                        <path d="M223.434 283.581H207.34C205.059 283.581 203.795 280.902 205.225 279.101L237.323 238.686C238.93 236.662 242.153 237.814 242.153 240.412V272.484C242.153 273.092 242.639 273.585 243.239 273.585H257.737C259.951 273.585 261.234 276.125 259.941 277.946L229.44 320.927C227.9 323.097 224.521 321.993 224.521 319.32V284.681C224.521 284.39 224.407 284.111 224.203 283.904C223.999 283.698 223.723 283.581 223.434 283.581Z" fill="url(#paint19_linear_<?php echo esc_attr($uid); ?>)"></path>
                        <?php
                        }, 192, 240, 80, 80);
                        ?>
                    </g>
                    <path d="M307.268 280.429C307.268 238.828 273.81 205.104 232.538 205.104C191.266 205.104 157.808 238.828 157.808 280.429C157.808 322.03 191.266 355.753 232.538 355.753C273.81 355.753 307.268 322.03 307.268 280.429Z" stroke="url(#paint20_linear_<?php echo esc_attr($uid); ?>)" stroke-width="1.972"></path>
                </g>
                <!-- SVG_BODY_END -->
            </g>
        </g>
        <defs>
            <filter id="filter0_d_<?php echo esc_attr($uid); ?>" x="173.672" y="215.548" width="117.734" height="146.32" filterUnits="userSpaceOnUse" color-interpolation-filters="sRGB">
                <feFlood flood-opacity="0" result="BackgroundImageFix"></feFlood>
                <feColorMatrix in="SourceAlpha" type="matrix" values="0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 127 0" result="hardAlpha"></feColorMatrix>
                <feOffset dy="8.842"></feOffset>
                <feGaussianBlur stdDeviation="15.474"></feGaussianBlur>
                <feComposite in2="hardAlpha" operator="out"></feComposite>
                <feColorMatrix type="matrix" values="0 0 0 0 1 0 0 0 0 1 0 0 0 0 1 0 0 0 0.25 0"></feColorMatrix>
                <feBlend mode="normal" in2="BackgroundImageFix" result="effect1_dropShadow_<?php echo esc_attr($uid); ?>"></feBlend>
                <feBlend mode="normal" in="SourceGraphic" in2="effect1_dropShadow_<?php echo esc_attr($uid); ?>" result="shape"></feBlend>
            </filter>

            <linearGradient id="paint0_linear_<?php echo esc_attr($uid); ?>" x1="229.943" y1="37.6696" x2="229.943" y2="248.428" gradientUnits="userSpaceOnUse">
                <stop stop-color="#BF98FF"></stop>
                <stop offset="0.544" stop-color="white" stop-opacity="0"></stop>
            </linearGradient>

            <linearGradient id="paint1_linear_<?php echo esc_attr($uid); ?>" x1="237.924" y1="48.0318" x2="237.924" y2="311.138" gradientUnits="userSpaceOnUse">
                <stop offset="0.186" stop-color="#AD7AFF"></stop>
                <stop offset="1" stop-color="#17141E" stop-opacity="0"></stop>
            </linearGradient>

            <linearGradient id="paint2_linear_<?php echo esc_attr($uid); ?>" x1="0.519043" y1="284.091" x2="460.405" y2="284.091" gradientUnits="userSpaceOnUse">
                <stop offset="0.002" stop-color="white" stop-opacity="0"></stop>
                <stop offset="0.505" stop-color="#B4A8FF"></stop>
                <stop offset="1" stop-color="white" stop-opacity="0"></stop>
            </linearGradient>

            <linearGradient id="paint3_linear_<?php echo esc_attr($uid); ?>" x1="230.463" y1="14.2318" x2="230.463" y2="75.7577" gradientUnits="userSpaceOnUse">
                <stop stop-color="white"></stop>
                <stop offset="1" stop-color="white" stop-opacity="0"></stop>
            </linearGradient>
            <linearGradient id="paint4_linear_<?php echo esc_attr($uid); ?>" x1="230.463" y1="14.2317" x2="230.463" y2="75.7577" gradientUnits="userSpaceOnUse">
                <stop stop-color="white"></stop>
                <stop offset="1" stop-color="white" stop-opacity="0"></stop>
            </linearGradient>
            <linearGradient id="paint5_linear_<?php echo esc_attr($uid); ?>" x1="230.463" y1="14.2318" x2="230.463" y2="75.7577" gradientUnits="userSpaceOnUse">
                <stop stop-color="white"></stop>
                <stop offset="1" stop-color="white" stop-opacity="0"></stop>
            </linearGradient>
            <linearGradient id="paint6_linear_<?php echo esc_attr($uid); ?>" x1="230.463" y1="14.2318" x2="230.463" y2="75.7577" gradientUnits="userSpaceOnUse">
                <stop stop-color="white"></stop>
                <stop offset="1" stop-color="white" stop-opacity="0"></stop>
            </linearGradient>
            <linearGradient id="paint7_linear_<?php echo esc_attr($uid); ?>" x1="230.463" y1="14.2318" x2="230.463" y2="75.7577" gradientUnits="userSpaceOnUse">
                <stop stop-color="white"></stop>
                <stop offset="1" stop-color="white" stop-opacity="0"></stop>
            </linearGradient>
            <linearGradient id="paint8_linear_<?php echo esc_attr($uid); ?>" x1="230.463" y1="14.2318" x2="230.463" y2="75.7577" gradientUnits="userSpaceOnUse">
                <stop stop-color="white"></stop>
                <stop offset="1" stop-color="white" stop-opacity="0"></stop>
            </linearGradient>
            <linearGradient id="paint9_linear_<?php echo esc_attr($uid); ?>" x1="230.463" y1="14.2318" x2="230.463" y2="75.7577" gradientUnits="userSpaceOnUse">
                <stop stop-color="white"></stop>
                <stop offset="1" stop-color="white" stop-opacity="0"></stop>
            </linearGradient>
            <linearGradient id="paint10_linear_<?php echo esc_attr($uid); ?>" x1="87.2017" y1="72.2" x2="87.2017" y2="121.641" gradientUnits="userSpaceOnUse">
                <stop stop-color="white"></stop>
                <stop offset="1" stop-color="white" stop-opacity="0"></stop>
            </linearGradient>
            <linearGradient id="paint11_linear_<?php echo esc_attr($uid); ?>" x1="374.01" y1="75.3392" x2="374.01" y2="115.166" gradientUnits="userSpaceOnUse">
                <stop stop-color="white"></stop>
                <stop offset="1" stop-color="white" stop-opacity="0"></stop>
            </linearGradient>
            <linearGradient id="paint12_linear_<?php echo esc_attr($uid); ?>" x1="374.01" y1="75.3391" x2="374.01" y2="115.166" gradientUnits="userSpaceOnUse">
                <stop stop-color="white"></stop>
                <stop offset="1" stop-color="white" stop-opacity="0"></stop>
            </linearGradient>
            <linearGradient id="paint13_linear_<?php echo esc_attr($uid); ?>" x1="442.238" y1="172.652" x2="442.238" y2="205.613" gradientUnits="userSpaceOnUse">
                <stop stop-color="white"></stop>
                <stop offset="1" stop-color="white" stop-opacity="0"></stop>
            </linearGradient>
            <linearGradient id="paint14_linear_<?php echo esc_attr($uid); ?>" x1="27.2174" y1="177.695" x2="27.2174" y2="204.037" gradientUnits="userSpaceOnUse">
                <stop stop-color="white"></stop>
                <stop offset="1" stop-color="white" stop-opacity="0"></stop>
            </linearGradient>
            <linearGradient id="paint15_linear_<?php echo esc_attr($uid); ?>" x1="15.9725" y1="172.652" x2="15.9725" y2="198.995" gradientUnits="userSpaceOnUse">
                <stop stop-color="white"></stop>
                <stop offset="1" stop-color="white" stop-opacity="0"></stop>
            </linearGradient>
            <linearGradient id="paint16_linear_<?php echo esc_attr($uid); ?>" x1="228.798" y1="389.096" x2="228.798" y2="265.792" gradientUnits="userSpaceOnUse">
                <stop offset="0.182" stop-color="#AD7AFF"></stop>
                <stop offset="1" stop-color="#17141E" stop-opacity="0"></stop>
            </linearGradient>
            <radialGradient id="paint17_radial_<?php echo esc_attr($uid); ?>" cx="0" cy="0" r="1" gradientUnits="userSpaceOnUse" gradientTransform="translate(232.538 280.429) rotate(90) scale(74.2928 73.7063)">
                <stop offset="0.161" stop-color="#6646EB" stop-opacity="0.54"></stop>
                <stop offset="1" stop-color="#040D15" stop-opacity="0"></stop>
            </radialGradient>
            <linearGradient id="paint18_linear_<?php echo esc_attr($uid); ?>" x1="162.927" y1="234.33" x2="293.445" y2="345.532" gradientUnits="userSpaceOnUse">
                <stop stop-color="#1D0062" stop-opacity="0"></stop>
                <stop offset="1" stop-color="#070317"></stop>
            </linearGradient>
            <linearGradient id="paint19_linear_<?php echo esc_attr($uid); ?>" x1="232.351" y1="232.604" x2="232.351" y2="327.86" gradientUnits="userSpaceOnUse">
                <stop stop-color="white"></stop>
                <stop offset="1" stop-color="#CAC5FF"></stop>
            </linearGradient>
            <linearGradient id="paint20_linear_<?php echo esc_attr($uid); ?>" x1="232.538" y1="206.136" x2="232.538" y2="354.722" gradientUnits="userSpaceOnUse">
                <stop stop-color="#DECFFF" stop-opacity="0.36"></stop>
                <stop offset="1" stop-color="white" stop-opacity="0"></stop>
            </linearGradient>

            <clipPath id="clip0_<?php echo esc_attr($uid); ?>">
                <rect x="-20" y="-20" width="503" height="401" fill="white"></rect>
            </clipPath>
        </defs>
    </svg>
</div>
