<?php
// Hạn chế dùng extract($settings) vì dễ đè biến,
// nhưng nếu bạn đang dùng nhiều chỗ thì tạm giữ nguyên:
extract($settings);

$html_id = pxl_get_element_id($settings);
$tax     = ['portfolio-category'];

$select_post_by = $widget->get_setting('select_post_by', '');

$source   = [];
$post_ids = [];

if ($select_post_by === 'post_selected') {
    $post_ids = $widget->get_setting('source_' . $settings['post_type'] . '_post_ids', '');
} else {
    $source = $widget->get_setting('source_' . $settings['post_type'], '');
}

$orderby = $widget->get_setting('orderby', 'date');
$order   = $widget->get_setting('order', 'desc');
$limit   = absint($widget->get_setting('limit', 6));

// Đề phòng key layout_* không tồn tại
if (! empty($settings['post_type']) && ! empty($settings['layout_' . $settings['post_type']])) {
    $settings['layout'] = $settings['layout_' . $settings['post_type']];
}

extract(pxl_get_posts_of_grid('portfolio', [
    'source'   => $source,
    'orderby'  => $orderby,
    'order'    => $order,
    'limit'    => $limit,
    'post_ids' => $post_ids,
    'tax'      => $tax,
]));

// ===== Swiper / settings =====
$pxl_animate       = $widget->get_setting('pxl_animate', '');
$col_xs            = $widget->get_setting('col_xs', '');
$col_sm            = $widget->get_setting('col_sm', '');
$col_md            = $widget->get_setting('col_md', '');
$col_lg            = $widget->get_setting('col_lg', '');
$col_xl            = $widget->get_setting('col_xl', '');
$col_xxl           = $widget->get_setting('col_xxl', '');
if ($col_xxl === 'inherit') {
    $col_xxl = $col_xl;
}
$slides_to_scroll  = $widget->get_setting('slides_to_scroll', '');

$arrows            = $widget->get_setting('arrows', false);
$pagination        = $widget->get_setting('pagination', false);
$pagination_type   = $widget->get_setting('pagination_type', 'bullets');
$effect            = $widget->get_setting('effect', 'carousel');
$style_l11         = $widget->get_setting('style_l11', 'pxl-post-style1');
$pause_on_hover    = $widget->get_setting('pause_on_hover', false);
$autoplay          = $widget->get_setting('autoplay', false);
$center            = $widget->get_setting('center', false);
$autoplay_speed    = absint($widget->get_setting('autoplay_speed', '5000'));
$infinite          = $widget->get_setting('infinite', false);
$speed             = absint($widget->get_setting('speed', '500'));
$drap              = $widget->get_setting('drap', false);

$img_size      = $widget->get_setting('img_size');
$show_excerpt  = $widget->get_setting('show_excerpt');
$show_category = $widget->get_setting('show_category');
$num_words     = absint($widget->get_setting('num_words'));
$show_button   = $widget->get_setting('show_button');
$show_title    = $widget->get_setting('show_title');
$button_text   = $widget->get_setting('button_text', 'Explore More');

$opts = [
    'slide_direction'      => 'horizontal',
    'slide_percolumn'      => 1,
    'slide_percolumnfill'  => 1,
    'slide_mode'           => $effect,
    'center_slide'         => (bool) $center,
    'slides_to_show'       => (int) $col_xl,
    'slides_to_show_xxl'   => (int) $col_xxl,
    'slides_to_show_lg'    => (int) $col_lg,
    'slides_to_show_md'    => (int) $col_md,
    'slides_to_show_sm'    => (int) $col_sm,
    'slides_to_show_xs'    => (int) $col_xs,
    'slides_to_scroll'     => (int) $slides_to_scroll,
    'slides_gutter'        => 30,
    'arrow'                => (bool) $arrows,
    'pagination'           => (bool) $pagination,
    'pagination_type'      => $pagination_type,
    'autoplay'             => (bool) $autoplay,
    'pause_on_hover'       => (bool) $pause_on_hover,
    'pause_on_interaction' => true,
    'delay'                => $autoplay_speed,
    'loop'                 => (bool) $infinite,
    'speed'                => $speed,

];

$opts_thumb = [
    'slide_direction'               => 'horizontal',
    'center_slide'                  => (bool) $center,
    'slides_to_show'                => 1,
    'slide_mode'                    => 'fade',
    'speed'                         => (int)$speed,
    'loop'                          => (bool)$infinite,
    'allow_touch_move'              => false
];

$widget->add_render_attribute('thumb', [
    'class'         => 'pxl-swiper-thumbs',
    'data-settings' => wp_json_encode($opts_thumb)
]);

$class = 'pxl-swiper-container';

$widget->add_render_attribute('carousel', [
    'class'         => $class,
    'dir'           => is_rtl() ? 'rtl' : 'ltr',
    'data-settings' => wp_json_encode($opts),
]);
?>

<?php if (! empty($posts) && is_array($posts)) : ?>
    <div class="pxl-swiper-slider pxl-portfolio-carousel pxl-portfolio-carousel4 <?php echo esc_attr($style_l11); ?>">
        <?php
        $has_filter   = ! empty($settings['filter']) && $settings['filter'] === 'true';
        $filter_type  = ! empty($settings['filter_type']) ? $settings['filter_type'] : 'df';
        if ($has_filter && ! empty($categories) && is_array($categories)) : ?>
            <div class="pxl-swiper-filter">
                <div class="pxl-grid-filter normal <?php echo esc_attr($filter_type); ?>">
                    <div class="pxl--filter-inner">
                        <div class="pxl-item--step-active-pill" id="pxl-item-step-active-pill"></div>
                        <?php if (! empty($filter_default_title)) : ?>
                            <span class="filter-item active" data-filter-target="all">
                                <span class="cat-name"><?php echo esc_html($filter_default_title); ?></span>
                            </span>
                        <?php endif; ?>

                        <?php foreach ($categories as $category) :
                            $category_arr = explode('|', $category);
                            if (empty($category_arr[0]) || empty($category_arr[1])) {
                                continue;
                            }

                            $term = get_term_by('slug', $category_arr[0], $category_arr[1]);
                            if (! $term || is_wp_error($term)) {
                                continue;
                            }

                            $tax_count = 0;
                            foreach ($posts as $p) {
                                $this_terms = get_the_terms($p->ID, 'portfolio-category');
                                if (! $this_terms || is_wp_error($this_terms)) {
                                    continue;
                                }
                                foreach ($this_terms as $t) {
                                    if ($t->slug === $term->slug) {
                                        $tax_count++;
                                        break;
                                    }
                                }
                            }

                            if ($tax_count > 0) : ?>
                                <span class="filter-item" data-filter-target="<?php echo esc_attr($term->slug); ?>">
                                    <span class="cat-name"><?php echo esc_html($term->name); ?></span>
                                </span>
                            <?php endif; ?>
                        <?php endforeach; ?>

                    </div>
                </div>
            </div>
        <?php endif; ?>

        <div class="pxl-carousel-inner">
            <div <?php pxl_print_html($widget->get_render_attribute_string('carousel')); ?>>
                <div class="pxl-swiper-wrapper">
                    <?php foreach ($posts as $post) :
                        $image_size             = ! empty($img_size) ? $img_size : '849x475';
                        $multi_text_country     = get_post_meta($post->ID, 'multi_text_country', true);
                        $portfolio_excerpt      = get_post_meta($post->ID, 'portfolio_excerpt', true);
                        $portfolio_external_link = get_post_meta($post->ID, 'portfolio_external_link', true);
                        $portfolio_icon_type    = get_post_meta($post->ID, 'portfolio_icon_type', true);
                        $portfolio_icon_font    = get_post_meta($post->ID, 'portfolio_icon_font', true);
                        $portfolio_icon_img     = get_post_meta($post->ID, 'portfolio_icon_img', true);

                        $thumbnail     = '';
                        $thumbnail_url = '';

                        if (has_post_thumbnail($post->ID)) {
                            $img_id = get_post_thumbnail_id($post->ID);
                            $img    = pxl_get_image_by_size([
                                'attach_id'  => $img_id,
                                'thumb_size' => $image_size,
                            ]);
                            if (! empty($img['thumbnail'])) {
                                $thumbnail     = $img['thumbnail'];
                                $thumbnail_url = ! empty($img['url']) ? $img['url'] : '';
                            }
                        }

                        $term_list_markup = '';
                        if ($show_category == 'true') {
                            $terms_list = get_the_term_list($post->ID, 'portfolio-category', '', '');
                            if ($terms_list && !is_wp_error($terms_list)) {
                                $term_list_markup = $terms_list;
                            }
                        }

                        $filter_class = '';
                        if ($select_post_by === 'term_selected') {
                            $filter_class = pxl_get_term_of_post_to_class($post->ID, array_unique($tax));
                        }
                    ?>
                        <div class="pxl-swiper-slide visible" data-filter="<?php echo esc_attr($filter_class); ?>" <?php if ($drap !== false) : ?> data-cursor-drap="<?php echo esc_attr__('Drag.', 'auregon'); ?>" <?php endif; ?>>
                            <div class="pxl-post--inner <?php echo esc_attr($pxl_animate); ?> wow" data-wow-duration="1.2s">
                                <?php if (! empty($thumbnail_url)) : ?>
                                    <div class="pxl-post--featured hover-imge-ripple" data-image-url="<?php echo esc_url($thumbnail_url); ?>" style="background-image: url(<?php echo esc_url($thumbnail_url); ?>);">
                                        <a href="<?php echo esc_url(get_permalink($post->ID)); ?>">
                                            <?php echo wp_kses_post($thumbnail); ?>
                                        </a>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>

            <div class="wrap-arrow <?php echo ! empty($settings['style-pa']) ? esc_attr($settings['style-pa']) : ''; ?>">
            <div <?php pxl_print_html($widget->get_render_attribute_string('thumb')); ?>>
                <div class="pxl-swiper-wrapper">
                    <?php
                    global $post;
                    foreach ($posts as $p) :
                        $post = $p;
                        setup_postdata($post);

                        $term_list_markup = '';
                        if ($show_category === 'true') {
                            $terms_list = get_the_term_list($post->ID, 'portfolio-category', '', ', ');
                            if ($terms_list && ! is_wp_error($terms_list)) {
                                $term_list_markup = $terms_list;
                            }
                        }
                    ?>
                        <div class="pxl-swiper-slide">
                            <div class="pxl-item--inner <?php echo esc_attr($settings['pxl_animate']); ?>" data-wow-delay="<?php echo esc_attr($settings['pxl_animate_delay']); ?>ms">
                                <?php if ($show_category === 'true' && ! empty($term_list_markup)) : ?>
                                    <div class="pxl-post--category">
                                        <?php echo wp_kses_post($term_list_markup); ?>
                                    </div>
                                <?php endif; ?>
                                <h4 class="pxl-post--title-s">
                                    <a href="<?php echo esc_url(get_permalink($post->ID)); ?>">
                                        <?php echo esc_html(get_the_title($post->ID)); ?>
                                    </a>
                                </h4>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
                <?php if ($pagination !== false) : ?>
                    <div class="pxl-swiper-dots style-1"></div>
                <?php endif; ?>
                <?php if ($arrows !== false) : ?>
                    <div class="pxl-swiper-arrow-wrap style-3">
                        <div class="pxl-swiper-arrow pxl-swiper-arrow-prev">
                            <svg xmlns="http://www.w3.org/2000/svg" width="11" height="16" viewBox="0 0 11 16" fill="none">
                                <path d="M9.30054 1L1.18309 7.648C0.931616 7.85395 0.940423 8.24134 1.201 8.43565L9.30054 14.4755" stroke="black" stroke-width="2" stroke-linecap="round"/>
                            </svg>
                        </div>
                        <div class="pxl-swiper-arrow pxl-swiper-arrow-next">
                            <svg xmlns="http://www.w3.org/2000/svg" width="11" height="16" viewBox="0 0 11 16" fill="none">
                                <path d="M1 1L9.11744 7.648C9.36892 7.85395 9.36011 8.24134 9.09954 8.43565L1 14.4755" stroke="black" stroke-width="2" stroke-linecap="round"/>
                            </svg>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
<?php endif; ?>