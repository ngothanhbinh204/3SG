<?php if (!function_exists('auregon_configs')) {
    function auregon_configs($value)
    {
        $configs = [
            'theme_colors' => [
                'primary'   => [
                    'title' => esc_html__('Primary', 'auregon'),
                    'value' => auregon()->get_opt('primary_color', '#5B57E7')
                ],
                'secondary'   => [
                    'title' => esc_html__('Secondary', 'auregon'),
                    'value' => auregon()->get_opt('secondary_color', '#000000')
                ],
                'third'   => [
                    'title' => esc_html__('Third', 'auregon'),
                    'value' => auregon()->get_opt('third_color', '#676767')
                ],
                'four'   => [
                    'title' => esc_html__('Four', 'auregon'),
                    'value' => auregon()->get_opt('four_color', '#483886')
                ],
                'body_bg'   => [
                    'title' => esc_html__('Body Background Color', 'auregon'),
                    'value' => auregon()->get_opt('body_bg_color', '#fff')
                ]
            ],

            'link' => [
                'color' => auregon()->get_opt('link_color', ['regular' => '#000000'])['regular'],
                'color-hover'   => auregon()->get_opt('link_color', ['hover' => '#5B57E7'])['hover'],
                'color-active'  => auregon()->get_opt('link_color', ['active' => '#5B57E7'])['active'],
            ],
            'gradient' => [
                'color-from' => auregon()->get_opt('gradient_color', ['from' => '#A493FF'])['from'],
                'color-center' => auregon()->get_opt('gradient_color_center', '#5B57E7'),
                'color-to' => auregon()->get_opt('gradient_color', ['to' => '#72BEF9'])['to'],
            ],
            'gradient_two' => [
                'color-from' => auregon()->get_opt('gradient_color_two', ['from' => '#8160C7'])['from'],
                'color-center' => auregon()->get_opt('gradient_color_two_center', '#62489A'),
                'color-to' => auregon()->get_opt('gradient_color_two', ['to' => '#503687'])['to'],
            ],
        ];
        return $configs[$value];
    }
}
if (!function_exists('auregon_inline_styles')) {
    function auregon_inline_styles()
    {

        $theme_colors      = auregon_configs('theme_colors');
        $link_color        = auregon_configs('link');
        $gradient_color        = auregon_configs('gradient');
        $gradient_two_color    = auregon_configs('gradient_two');
        ob_start();
        echo ':root{';

        foreach ($theme_colors as $color => $value) {
            printf('--%1$s-color: %2$s;', str_replace('#', '', $color),  $value['value']);
        }
        foreach ($theme_colors as $color => $value) {
            printf('--%1$s-color-rgb: %2$s;', str_replace('#', '', $color),  auregon_hex_rgb($value['value']));
        }
        foreach ($link_color as $color => $value) {
            printf('--link-%1$s: %2$s;', $color, $value);
        }
        foreach ($gradient_color as $color => $value) {
            printf('--gradient-%1$s: %2$s;', $color, $value);
        }
        foreach ($gradient_two_color as $color => $value) {
            printf('--gradient-two-%1$s: %2$s;', $color, $value);
        }
        echo '}';

        return ob_get_clean();
    }
}
