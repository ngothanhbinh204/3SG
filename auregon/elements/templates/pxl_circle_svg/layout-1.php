<?php
$html_id = pxl_get_element_id($settings);

$width  = ! empty($settings['width_svg']['size']) ? (int) $settings['width_svg']['size'] : 300;
$height = ! empty($settings['bg_parallax_height']['size'])
    ? (int) $settings['bg_parallax_height']['size']
    : $width;

$grad_id_1 = 'grad-' . $html_id;
$grad_id_2 = 'grad1-' . $html_id;
?>
<div class="pxl-circle-svg">
    <svg xmlns="http://www.w3.org/2000/svg"
        width="<?php echo esc_attr($width); ?>"
        height="<?php echo esc_attr($height); ?>"
        viewBox="0 0 <?php echo esc_attr($width . ' ' . $height); ?>"
        fill="none">
        <defs>
            <linearGradient class="linear-dot1" id="<?php echo esc_attr($grad_id_1); ?>" x1="0%" y1="0%" x2="100%" y2="0%">
                <stop class="stop1" offset="0%" style="stop-color:#40CCFC;stop-opacity:1" />
                <stop class="stop2" offset="100%" style="stop-color:#1AECF5;stop-opacity:1" />
            </linearGradient>
            <linearGradient class="linear-dot2" id="<?php echo esc_attr($grad_id_2); ?>" x1="0%" y1="0%" x2="100%" y2="0%">
                <stop class="stop1" offset="0%" style="stop-color:#40CCFC;stop-opacity:1" />
                <stop class="stop2" offset="100%" style="stop-color:#1AECF5;stop-opacity:1" />
            </linearGradient>
        </defs>
        <g id="Layer_1" data-name="Layer 1">
            <?php
            echo pxl_print_html($settings['path_svg_text']);
            ?>
        </g>
    </svg>
</div>