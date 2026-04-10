<?php
$settings = $widget->get_settings_for_display();

$widget_id  = 'pxl-icon-on-path-' . $widget->get_id();
$svg_id     = $widget_id . '-svg';

if (!function_exists('pxl_icon_on_path_sanitize_color')) {
    /**
     * Normalize color value: accept hex, rgba(), or 'transparent', else fallback.
     */
    function pxl_icon_on_path_sanitize_color($value, $default)
    {
        if (empty($value) && $value !== '0') {
            return $default;
        }

        $value = trim($value);

        if (strtolower($value) === 'transparent') {
            return 'transparent';
        }

        if (preg_match('/^rgba?\(/i', $value)) {
            return sanitize_text_field($value);
        }

        if (preg_match('/^#?([0-9a-fA-F]{8})$/', $value, $m)) {
            $hex = $m[1];
            $r = hexdec(substr($hex, 0, 2));
            $g = hexdec(substr($hex, 2, 2));
            $b = hexdec(substr($hex, 4, 2));
            $a = hexdec(substr($hex, 6, 2)) / 255;
            return sprintf('rgba(%d,%d,%d,%.3f)', $r, $g, $b, $a);
        }

        if (preg_match('/^[0-9a-fA-F]{3}([0-9a-fA-F]{3})?$/', $value)) {
            $value = '#' . $value;
        }

        $hex = sanitize_hex_color($value);
        if ($hex) {
            return $hex;
        }

        return $default;
    }
}

if (!function_exists('pxl_icon_on_path_get_config')) {
    /**
     * Build configuration for one path.
     */
    function pxl_icon_on_path_get_config($settings, $path_num)
    {
        $type     = isset($settings['path' . $path_num . '_type']) ? $settings['path' . $path_num . '_type'] : 'dot';
        $duration = !empty($settings['path' . $path_num . '_duration']) ? (float) $settings['path' . $path_num . '_duration'] : 4;

        $config = array(
            'id'       => 'path' . $path_num,
            'type'     => $type,
            'duration' => $duration,
        );

        if ($type === 'dot') {
            $config['dot'] = array(
                'radius'      => isset($settings['path' . $path_num . '_dot_radius']['size']) ? (float) $settings['path' . $path_num . '_dot_radius']['size'] : 4,
                'fill'        => pxl_icon_on_path_sanitize_color(!empty($settings['path' . $path_num . '_dot_color']) ? $settings['path' . $path_num . '_dot_color'] : '', '#72BEF9'),
                'stroke'      => pxl_icon_on_path_sanitize_color(!empty($settings['path' . $path_num . '_dot_border_color']) ? $settings['path' . $path_num . '_dot_border_color'] : '', '#5B57E7'),
                'strokeWidth' => isset($settings['path' . $path_num . '_dot_border_width']['size']) ? (float) $settings['path' . $path_num . '_dot_border_width']['size'] : 1,
            );
        } else {
            $icon_image = !empty($settings['path' . $path_num . '_icon_image']['url']) ? esc_url($settings['path' . $path_num . '_icon_image']['url']) : '';
            if (empty($icon_image) && !empty($settings['path' . $path_num . '_icon_image']['id'])) {
                $icon_image = esc_url(wp_get_attachment_image_url((int) $settings['path' . $path_num . '_icon_image']['id'], 'full'));
            }

            $icon_size         = isset($settings['path' . $path_num . '_icon_size']['size']) ? (float) $settings['path' . $path_num . '_icon_size']['size'] : 24;
            $icon_image_size   = isset($settings['path' . $path_num . '_icon_image_size']['size']) ? (float) $settings['path' . $path_num . '_icon_image_size']['size'] : 20;
            $icon_bg_color     = pxl_icon_on_path_sanitize_color(!empty($settings['path' . $path_num . '_icon_bg_color']) ? $settings['path' . $path_num . '_icon_bg_color'] : '', '#72BEF9');
            $icon_border_color = pxl_icon_on_path_sanitize_color(!empty($settings['path' . $path_num . '_icon_border_color']) ? $settings['path' . $path_num . '_icon_border_color'] : '', '#5B57E7');
            $icon_border_width = isset($settings['path' . $path_num . '_icon_border_width']['size']) ? (float) $settings['path' . $path_num . '_icon_border_width']['size'] : 1;

            $config['icon'] = array(
                'url'         => $icon_image,
                'size'        => $icon_size,
                'imageSize'   => $icon_image_size,
                'bgColor'     => $icon_bg_color,
                'borderColor' => $icon_border_color,
                'borderWidth' => $icon_border_width,
            );
        }

        return $config;
    }
}

$paths_config = array(
    pxl_icon_on_path_get_config($settings, 0),
    pxl_icon_on_path_get_config($settings, 1),
    pxl_icon_on_path_get_config($settings, 2),
    pxl_icon_on_path_get_config($settings, 3),
    pxl_icon_on_path_get_config($settings, 4),
);

$config = array(
    'paths'     => $paths_config,
    'translate' => array(
        'x' => -8,
        'y' => -10,
    ),
    'svgId'     => $svg_id,
);
?>

<div class="pxl-icon-on-path-wrapper" id="<?php echo esc_attr($widget_id); ?>">
    <svg id="<?php echo esc_attr($svg_id); ?>" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="523" height="467" viewBox="0 0 523 467" fill="none">
        <defs>
            <linearGradient id="paint0_linear_1296_3926" x1="460.666" y1="238.537" x2="525.282" y2="253.116" gradientUnits="userSpaceOnUse">
                <stop stop-color="#72BEF9" />
                <stop offset="0.254808" stop-color="#5B57E7" />
                <stop offset="0.8125" stop-color="#72BEF9" stop-opacity="0" />
            </linearGradient>
            <linearGradient id="paint1_linear_1296_3926" x1="384.998" y1="236.885" x2="470.406" y2="243.447" gradientUnits="userSpaceOnUse">
                <stop stop-color="#72BEF9" />
                <stop offset="0.254808" stop-color="#5B57E7" />
                <stop offset="0.658654" stop-color="#72BEF9" stop-opacity="0" />
            </linearGradient>
            <linearGradient id="paint2_linear_1296_3926" x1="276.758" y1="228.229" x2="387.201" y2="236.715" gradientUnits="userSpaceOnUse">
                <stop stop-color="#72BEF9" />
                <stop offset="0.254808" stop-color="#5B57E7" />
                <stop offset="0.658654" stop-color="#72BEF9" stop-opacity="0" />
            </linearGradient>
            <linearGradient id="paint3_linear_1296_3926" x1="143.037" y1="212.912" x2="279.48" y2="223.396" gradientUnits="userSpaceOnUse">
                <stop stop-color="#72BEF9" />
                <stop offset="0.254808" stop-color="#5B57E7" />
                <stop offset="0.658654" stop-color="#72BEF9" stop-opacity="0" />
            </linearGradient>
            <linearGradient id="paint4_linear_1296_3926" x1="8.00424e-07" y1="205.717" x2="164.511" y2="218.357" gradientUnits="userSpaceOnUse">
                <stop stop-color="#72BEF9" />
                <stop offset="0.254808" stop-color="#5B57E7" />
                <stop offset="0.658654" stop-color="#72BEF9" stop-opacity="0" />
            </linearGradient>
        </defs>
        <!-- Paths -->
        <path id="path0" d="M491.75 174.582C495.861 174.582 499.828 176.649 503.487 180.491C507.148 184.335 510.467 189.924 513.266 196.871C518.861 210.763 522.334 229.989 522.334 251.251C522.334 272.513 518.861 291.739 513.266 305.631C510.467 312.578 507.148 318.167 503.487 322.011C499.828 325.853 495.861 327.92 491.75 327.92C487.639 327.92 483.672 325.853 480.013 322.011C476.352 318.167 473.033 312.578 470.234 305.631C464.639 291.739 461.166 272.513 461.166 251.251C461.166 229.989 464.639 210.763 470.234 196.871C473.033 189.924 476.352 184.335 480.013 180.491C483.672 176.649 487.639 174.582 491.75 174.582Z" stroke="url(#paint0_linear_1296_3926)" />
        <path id="path1" d="M426.851 130.584C432.418 130.584 437.795 133.85 442.754 139.922C447.71 145.991 452.196 154.803 455.973 165.736C463.524 187.598 468.203 217.831 468.203 251.25C468.203 284.669 463.524 314.902 455.973 336.764C452.196 347.697 447.71 356.509 442.754 362.578C437.795 368.65 432.418 371.916 426.851 371.916C421.283 371.916 415.906 368.65 410.947 362.578C405.991 356.509 401.505 347.697 397.729 336.764C390.177 314.902 385.498 284.669 385.498 251.25C385.498 217.831 390.177 187.598 397.729 165.736C401.505 154.803 405.991 145.991 410.947 139.922C415.906 133.85 421.283 130.584 426.851 130.584Z" stroke="url(#paint1_linear_1296_3926)" />
        <path id="path2" d="M330.878 90.623C338.139 90.623 345.13 94.8823 351.557 102.752C357.98 110.618 363.787 122.031 368.674 136.178C378.445 164.466 384.498 203.579 384.498 246.805C384.498 290.031 378.445 329.143 368.674 357.432C363.787 371.578 357.98 382.991 351.557 390.857C345.13 398.727 338.139 402.986 330.878 402.986C323.617 402.986 316.626 398.727 310.199 390.857C303.775 382.991 297.969 371.578 293.082 357.432C283.311 329.143 277.258 290.031 277.258 246.805C277.258 203.579 283.311 164.466 293.082 136.178C297.969 122.031 303.775 110.618 310.199 102.752C316.626 94.8823 323.617 90.6231 330.878 90.623Z" stroke="url(#paint2_linear_1296_3926)" />
        <path id="path3" d="M209.897 42.7949C218.918 42.7949 227.585 48.0861 235.536 57.8223C243.484 67.5547 250.664 81.6683 256.703 99.1523C268.78 134.116 276.259 182.45 276.259 235.861C276.259 289.273 268.78 337.607 256.703 372.57C250.664 390.054 243.484 404.168 235.536 413.9C227.585 423.637 218.918 428.928 209.897 428.928C200.877 428.928 192.211 423.636 184.26 413.9C176.312 404.168 169.132 390.054 163.093 372.57C151.016 337.607 143.537 289.273 143.537 235.861C143.537 182.45 151.016 134.116 163.093 99.1523C169.132 81.6683 176.312 67.5547 184.26 57.8223C192.211 48.0863 200.877 42.7951 209.897 42.7949Z" stroke="url(#paint3_linear_1296_3926)" />
        <path id="path4" d="M80.6152 0.5C91.5346 0.5 102.011 6.90601 111.607 18.6572C121.201 30.4046 129.863 47.4336 137.146 68.5205C151.712 110.69 160.73 168.979 160.73 233.387C160.73 297.794 151.712 356.083 137.146 398.253C129.863 419.34 121.201 436.369 111.607 448.116C102.011 459.867 91.5346 466.273 80.6152 466.273C69.6958 466.273 59.2197 459.867 49.623 448.116C40.0296 436.369 31.3677 419.34 24.084 398.253C9.51802 356.083 0.5 297.794 0.5 233.387C0.5 168.979 9.51802 110.69 24.084 68.5205C31.3677 47.4336 40.0296 30.4046 49.623 18.6572C59.2197 6.90601 69.6958 0.5 80.6152 0.5Z" stroke="url(#paint4_linear_1296_3926)" />
    </svg>
</div>
<script>
    (function() {
        var config = <?php echo wp_json_encode($config); ?>;
        var svg = document.getElementById(config.svgId);
        if (!svg) return;

        var svgNS = 'http://www.w3.org/2000/svg';

        // Ensure defs element exists
        var defs = svg.querySelector('defs');
        if (!defs) {
            defs = document.createElementNS(svgNS, 'defs');
            svg.insertBefore(defs, svg.firstChild);
        }

        config.paths.forEach(function(p) {
            var pathEl = svg.querySelector('#' + p.id);
            if (!pathEl) return;

            var iconId = config.svgId + '-icon-symbol-' + p.id;

            var oldSymbol = svg.querySelector('#' + iconId);
            if (oldSymbol && oldSymbol.parentNode) {
                oldSymbol.parentNode.removeChild(oldSymbol);
            }

            var symbol = document.createElementNS(svgNS, 'g');
            symbol.setAttribute('id', iconId);

            if (p.type === 'dot') {
                var c = document.createElementNS(svgNS, 'circle');
                c.setAttribute('cx', '0');
                c.setAttribute('cy', '0');
                c.setAttribute('r', p.dot.radius);
                c.setAttribute('fill', p.dot.fill);
                c.setAttribute('stroke', p.dot.stroke);
                c.setAttribute('stroke-width', p.dot.strokeWidth);
                symbol.appendChild(c);
            } else if (p.icon.url) {
                var bgRadius = (p.icon.size / 2) + (p.icon.borderWidth || 0);

                if (p.icon.bgColor) {
                    var bgCircle = document.createElementNS(svgNS, 'circle');
                    bgCircle.setAttribute('cx', '0');
                    bgCircle.setAttribute('cy', '0');
                    bgCircle.setAttribute('r', bgRadius);
                    bgCircle.setAttribute('fill', p.icon.bgColor || '#72BEF9');
                    if (p.icon.borderColor && p.icon.borderWidth > 0) {
                        bgCircle.setAttribute('stroke', p.icon.borderColor || '#5B57E7');
                        bgCircle.setAttribute('stroke-width', p.icon.borderWidth || 1);
                    }
                    symbol.appendChild(bgCircle);
                }

                var imgSize = p.icon.imageSize || p.icon.size || 20;
                var img = document.createElementNS(svgNS, 'image');
                img.setAttributeNS('http://www.w3.org/1999/xlink', 'href', p.icon.url);
                img.setAttribute('width', imgSize);
                img.setAttribute('height', imgSize);
                img.setAttribute('x', -imgSize / 2);
                img.setAttribute('y', -imgSize / 2);
                img.setAttribute('preserveAspectRatio', 'xMidYMid meet');
                symbol.appendChild(img);
            }

            defs.appendChild(symbol);

            var g = document.createElementNS(svgNS, 'g');
            g.setAttribute('class', 'pxl-icon-on-path-icon');

            if (config.translate) {
                g.setAttribute('transform', 'translate(' + config.translate.x + ',' + config.translate.y + ')');
            }

            var useEl = document.createElementNS(svgNS, 'use');
            useEl.setAttributeNS('http://www.w3.org/1999/xlink', 'href', '#' + iconId);

            var anim = document.createElementNS(svgNS, 'animateMotion');
            anim.setAttribute('dur', p.duration + 's');
            anim.setAttribute('repeatCount', 'indefinite');

            var mpath = document.createElementNS(svgNS, 'mpath');
            mpath.setAttributeNS('http://www.w3.org/1999/xlink', 'href', '#' + p.id);

            anim.appendChild(mpath);
            g.appendChild(useEl);
            g.appendChild(anim);
            svg.appendChild(g);
        });
    })();
</script>