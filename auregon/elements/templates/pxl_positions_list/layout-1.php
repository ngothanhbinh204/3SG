<?php
$positions_items = !empty($settings['positions']) && is_array($settings['positions']) ? $settings['positions'] : array();
$positions_list_id = !empty($pxl_p_id) ? $pxl_p_id : uniqid();
$limit = !empty($settings['limit']) ? intval($settings['limit']) : 0;
$total_items = count($positions_items);
$show_load_more = !empty($settings['show_load_more']) && $limit > 0 && $total_items > $limit;
$load_more_text = !empty($settings['load_more_text']) ? $settings['load_more_text'] : esc_html__('Load More', 'auregon');
if (!empty($positions_items)):

?>
    <div id="pxl-positions-list-<?php echo esc_attr($positions_list_id); ?>" class="pxl-grid pxl-positions-list pxl-positions-list1 <?php echo esc_attr($settings['pxl_animate']); ?>" data-wow-delay="<?php echo esc_attr($settings['pxl_animate_delay']); ?>ms" data-layout="masonry" data-gutter="15" data-limit="<?php echo esc_attr($limit); ?>" data-total="<?php echo esc_attr($total_items); ?>">
        <?php if (!empty($settings['show_fillter'])): ?>
            <div class="pxl-grid-filter normal style-2">
                <div class="pxl-grid-filter-inner">
                    <?php if (!empty($settings['subtitle'])): ?>
                        <p class="pxl-filter-subtitle"><?php echo pxl_print_html($settings['subtitle']); ?></p>
                    <?php endif; ?>
                    <?php if (!empty($settings['title'])): ?>
                        <h1 class="pxl-filter-title"><?php echo pxl_print_html($settings['title']); ?></h1>
                    <?php endif; ?>
                </div>
                <div class="pxl--filter-inner">
                    <span class="filter-item active" data-filter="*">All</span>
                    <?php if (!empty($settings['list_name']) && is_array($settings['list_name'])): ?>
                        <?php foreach ($settings['list_name'] as $key2 => $value2):
                            $title_fillter = isset($value2['title_fillter']) ? $value2['title_fillter'] : '';
                            $filter_slug = sanitize_title($title_fillter);
                            if (empty($filter_slug)) {
                                continue;
                            }
                        ?>
                            <span class="filter-item" data-filter="<?php echo esc_attr('.' . $filter_slug); ?>">
                                <?php echo esc_html($title_fillter); ?>
                            </span>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>
        <?php endif; ?>
        <div class="pxl-grid-inner pxl-grid-masonry">
            <div class="grid-sizer "></div>
            <?php foreach ($positions_items as $key => $value):
                $label = isset($value['label']) ? $value['label'] : '';
                $content = isset($value['content']) ? $value['content'] : '';
                $btn_text = isset($value['btn_text']) ? $value['btn_text'] : '';
                $link = isset($value['link']) ? $value['link'] : '';
                $social = isset($value['social']) ? $value['social'] : '';
                $item_class = 'pxl-grid-item ';
                $title_class = '';
                if (!empty($value['title_item'])) {
                    $title_items = explode(',', $value['title_item']);
                    $title_classes = array();
                    foreach ($title_items as $title_item) {
                        $sanitized = sanitize_title(trim($title_item));
                        if (!empty($sanitized)) {
                            $title_classes[] = $sanitized;
                        }
                    }
                    $title_class = implode(' ', $title_classes);
                }
                $link_attributes = '';
                if (!empty($widget)) {
                    $link_key = $widget->get_repeater_setting_key('link', 'value', $key);
                    if (! empty($link['url'])) {
                        $widget->add_render_attribute($link_key, 'href', $link['url']);

                        if ($link['is_external']) {
                            $widget->add_render_attribute($link_key, 'target', '_blank');
                        }

                        if ($link['nofollow']) {
                            $widget->add_render_attribute($link_key, 'rel', 'nofollow');
                        }
                    }
                    $link_attributes = $widget->get_render_attribute_string($link_key);
                } elseif (!empty($link['url'])) {
                    // Fallback if widget is not available
                    $link_attributes = 'href="' . esc_url($link['url']) . '"';
                    if (!empty($link['is_external'])) {
                        $link_attributes .= ' target="_blank"';
                    }
                    if (!empty($link['nofollow'])) {
                        $link_attributes .= ' rel="nofollow"';
                    }
                }
                // Add hidden class for items beyond limit
                $hidden_class = ($limit > 0 && $key >= $limit) ? 'pxl-hidden-item' : '';
            ?>
                <div class="<?php echo esc_attr(trim($item_class . ' ' . $title_class . ' ' . $hidden_class)); ?> elementor-repeater-item-<?php echo esc_attr($value['_id']); ?>">
                    <div class="pxl-item--inner">
                        <?php if (!empty($label)): ?>
                            <h4 class="pxl-item--title"><?php echo wp_kses_post($label); ?></h4>
                        <?php endif; ?>
                        <?php if (!empty($content)): ?>
                            <div class="pxl-item--content"><?php echo wp_kses_post($content); ?></div>
                        <?php endif; ?>
                        <?php if (!empty($social)): ?>
                            <div class="pxl-social">
                                <?php $team_social = json_decode($social, true); ?>
                                <?php if (!empty($team_social) && is_array($team_social)): ?>
                                    <?php foreach ($team_social as $social_item): ?>
                                        <a class="pxl-flex-center" href="<?php echo esc_url($social_item['url']); ?>" target="_blank"><?php echo pxl_print_html($social_item['content']); ?></a>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </div>
                        <?php endif; ?>
                    </div>
                    <?php if (!empty($btn_text)): ?>
                        <a <?php echo implode(' ', [$link_attributes]); ?> class="pxl-item--button btn btn-glossy">
                            <?php echo wp_kses_post($btn_text); ?>
                            <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 12 12" fill="none">
                                <path d="M6.35156 2.84522C2.83113 3.02855 0 5.95057 0 9.51562V12L0.888867 9.9307C1.94013 7.82855 4.02591 6.48443 6.35156 6.36084V9.20423L11.9917 4.59375L6.35156 0V2.84522Z" fill="white" />
                            </svg>
                        </a>
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>
        </div>
        <?php if ($show_load_more): ?>
            <div class="pxl-load-more">
                <span class="btn-grid-loadmore btn-submit">
                    <span class="pxl-loadmore-text"><?php echo esc_html($load_more_text); ?></span>
                    <span class="pxl-load-icon"></span>
                </span>
            </div>
        <?php endif; ?>
    </div>
<?php endif; ?>