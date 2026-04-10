<?php
$col_xs = $widget->get_setting('col_xs', '1');
$col_sm = $widget->get_setting('col_sm', '2');
$col_md = $widget->get_setting('col_md', '3');
$col_lg = $widget->get_setting('col_lg', '3');
$col_xl = $widget->get_setting('col_xl', '3');
$col_xxl = $widget->get_setting('col_xxl', $col_xl);
if ($col_xxl === 'inherit' || empty($col_xxl)) {
    $col_xxl = $col_xl;
}
$slides_to_scroll = $widget->get_setting('slides_to_scroll', '1');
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
    'slide_direction'      => 'horizontal',
    'slide_percolumn'      => 1,
    'slide_mode'           => 'slide',
    'slides_to_show'       => (int)$col_xl,
    'slides_to_show_xxl'   => (int)$col_xxl,
    'slides_to_show_lg'    => (int)$col_lg,
    'slides_to_show_md'    => (int)$col_md,
    'slides_to_show_sm'    => (int)$col_sm,
    'slides_to_show_xs'    => (int)$col_xs,
    'slides_to_scroll'     => (int)$slides_to_scroll,
    'arrow'                => (bool)$arrows,
    'pagination'           => (bool)$pagination,
    'pagination_type'      => $pagination_type,
    'autoplay'             => (bool)$autoplay,
    'pause_on_hover'       => (bool)$pause_on_hover,
    'pause_on_interaction' => true,
    'delay'                => (int)$autoplay_speed,
    'loop'                 => (bool)$infinite,
    'speed'                => (int)$speed
];
$widget->add_render_attribute('carousel', [
    'class'         => 'pxl-swiper-container',
    'dir'           => is_rtl() ? 'rtl' : 'ltr',
    'data-settings' => wp_json_encode($opts)
]);
?>
<?php if (isset($settings['process']) && !empty($settings['process']) && count($settings['process'])): ?>
    <div class="pxl-swiper-slider pxl-process pxl-process1 <?php echo esc_attr($settings['pxl_animate']); ?>" data-wow-delay="<?php echo esc_attr($settings['pxl_animate_delay']); ?>ms" <?php if ($drap !== false) : ?>data-cursor-drap="<?php echo esc_html('DRAG', 'auregon'); ?>" <?php endif; ?>>
        <div class="pxl-carousel-inner">
            <div class="pxl-process-wrapper">
                <div <?php pxl_print_html($widget->get_render_attribute_string('carousel')); ?>>
                    <div class="pxl-swiper-wrapper">
                        <?php foreach ($settings['process'] as $key => $value):
                            $title = isset($value['title']) ? $value['title'] : '';
                            $desc = isset($value['desc']) ? $value['desc'] : '';
                            $step = isset($value['step']) ? $value['step'] : '';
                            $image = isset($value['image']) ? $value['image'] : '';
                        ?>
                            <div class="pxl-swiper-slide">
                                <div class="pxl-item--inner">
                                    <div class="pxl-item--content">
                                        <div class="pxl-item--step">
                                            <?php echo pxl_print_html($step); ?>
                                        </div>
                                        <<?php echo esc_attr($settings['title_tag']); ?> class="pxl-item--title el-empty">
                                            <?php echo pxl_print_html($title); ?>
                                        </<?php echo esc_attr($settings['title_tag']); ?>>
                                    </div>
                                    <div class="divide"></div>
                                    <div class="pxl-item--content">
                                        <div class="pxl-item--description el-empty">
                                            <?php echo pxl_print_html($desc); ?>
                                        </div>
                                        <?php if (!empty($image['id'])):
                                            $img = pxl_get_image_by_size(array(
                                                'attach_id'  => $image['id'],
                                                'thumb_size' => 'full',
                                            ));
                                            $thumbnail = $img['thumbnail'];
                                        ?>
                                            <div class="pxl-item--image">
                                                <?php echo wp_kses_post($thumbnail); ?>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
            <?php if ($pagination !== false): ?>
                <div class="pxl-swiper-dots style-1"></div>
            <?php endif; ?>

            <?php if ($arrows !== false): ?>
                <div class="pxl-swiper-arrow-wrap style-1">
                    <div class="pxl-swiper-arrow pxl-swiper-arrow-prev" tabindex="0" role="button" aria-label="<?php esc_attr_e('previous slide', 'auregon'); ?>">
                        <i class="fas fa-angle-right"></i>
                    </div>
                    <div class="pxl-swiper-arrow pxl-swiper-arrow-next" tabindex="0" role="button" aria-label="<?php esc_attr_e('next slide', 'auregon'); ?>">
                        <i class="fas fa-angle-left"></i>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>
<?php endif; ?>