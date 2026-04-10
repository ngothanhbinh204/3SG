<?php

function _pxl_int_between($v, $min = 1, $max = 12)
{
    $i = intval($v);
    if ($i < $min) $i = $min;
    if ($i > $max) $i = $max;
    return $i;
}
function _pxl_col_class($grid)
{
    $cols = _pxl_int_between($grid, 1, 12);
    $w = (int) floor(12 / $cols);
    if ($w < 1) $w = 1;
    if ($w > 12) $w = 12;
    return $w;
}
function _pxl_dep_slug($text)
{
    if (function_exists('sanitize_title')) {
        return sanitize_title($text);
    }
    $slug = strtolower(trim($text));
    $slug = preg_replace('/\s+/', '-', $slug);
    $slug = preg_replace('/[^a-z0-9\-]/', '', $slug);
    return $slug;
}

function _pxl_parse_departments($text)
{
    $departments = array();

    if (empty($text)) {
        return $departments;
    }

    if (is_array($text)) {
        $parts = $text;
    } else {
        $parts = preg_split('/[,|;]/', $text);
    }

    if (!is_array($parts)) {
        return $departments;
    }

    foreach ($parts as $part) {
        if (!is_string($part)) {
            continue;
        }
        $label = trim($part);
        if ($label === '') {
            continue;
        }
        $slug = _pxl_dep_slug($label);
        if ($slug === '') {
            continue;
        }
        $departments[] = array(
            'label' => $label,
            'slug' => $slug,
        );
    }

    return $departments;
}

$col_xs = $widget->get_setting('col_xs', 1);
$col_sm = $widget->get_setting('col_sm', 2);
$col_md = $widget->get_setting('col_md', 3);
$col_lg = $widget->get_setting('col_lg', 3);
$col_xl = $widget->get_setting('col_xl', 4);
$col_xxl = $widget->get_setting('col_xxl', 4);

$w_xl = _pxl_col_class($col_xl);
$w_lg = _pxl_col_class($col_lg);
$w_md = _pxl_col_class($col_md);
$w_sm = _pxl_col_class($col_sm);
$w_xs = _pxl_col_class($col_xs);
$w_xxl = _pxl_col_class($col_xxl);
$grid_sizer = "col-xxl-{$w_xxl} col-xl-{$w_xl} col-lg-{$w_lg} col-md-{$w_md} col-sm-{$w_sm} col-{$w_xs}";
$item_class = "pxl-grid-item col-xxl-{$w_xxl} col-xl-{$w_xl} col-lg-{$w_lg} col-md-{$w_md} col-sm-{$w_sm} col-{$w_xs}";

$image_size     = !empty($settings['img_size']) ? $settings['img_size'] : 'full';
$items_limit    = !empty($settings['items_limit']) ? max(0, intval($settings['items_limit'])) : 0;
$show_loadmore  = !empty($settings['show_loadmore']) && $settings['show_loadmore'] === 'yes';
$loadmore_label = !empty($settings['loadmore_label']) ? $settings['loadmore_label'] : esc_html__('Load more', 'auregon');

$layout_mode    = !empty($settings['layout_mode']) ? $settings['layout_mode'] : 'masonry';
$show_search_filter = !empty($settings['show_search_filter']) && $settings['show_search_filter'] === 'yes';
$show_filter_dropdown = !empty($settings['show_filter_dropdown']) && $settings['show_filter_dropdown'] === 'yes';

if (isset($settings['team']) && is_array($settings['team']) && count($settings['team'])):

    $departments = array();
    foreach ($settings['team'] as $tm) {
        if (empty($tm['department'])) {
            continue;
        }
        foreach (_pxl_parse_departments($tm['department']) as $dept_info) {
            if (!isset($departments[$dept_info['slug']])) {
                $departments[$dept_info['slug']] = $dept_info['label'];
            }
        }
    }
    if (!empty($departments)) {
        natcasesort($departments);
    }

    $total_items = count($settings['team']);

    // Prepare load-more data for AJAX
    $load_more_data = array(
        'widget_type' => 'team_grid',
        'team_data' => $settings['team'],
        'items_limit' => $items_limit,
        'current_page' => 1,
        'total_items' => $total_items,
        'image_size' => $image_size,
        'pxl_animate' => $settings['pxl_animate'] ?? '',
        'col_xxl' => $col_xxl,
        'col_xl' => $col_xl,
        'col_lg' => $col_lg,
        'col_md' => $col_md,
        'col_sm' => $col_sm,
        'col_xs' => $col_xs,
    );

    // Store all team data for client-side filtering
    $all_team_data = json_encode($settings['team']);
?>
    <div class="pxl-grid pxl-team-grid pxl-team-grid1 pxl-team-layout1"
        data-layout="<?php echo esc_attr($layout_mode); ?>"
        data-limit="<?php echo esc_attr($items_limit); ?>"
        data-loadmore="<?php echo esc_attr(wp_json_encode($load_more_data)); ?>"
        data-all-team-data="<?php echo esc_attr($all_team_data); ?>"
        data-start-page="1"
        data-max-pages="<?php echo esc_attr(ceil($total_items / max(1, $items_limit))); ?>"
        data-total="<?php echo esc_attr($total_items); ?>"
        data-perpage="<?php echo esc_attr($items_limit); ?>">

        <?php if ($show_search_filter || !empty($departments)): ?>
            <div class="pxl-team-grid-inner">
                <?php if (!empty($departments) && $show_filter_dropdown): ?>
                    <div class="pxl-grid-filter">
                        <div class="pxl--filter-inner">
                            <select class="pxl-filter-dropdown" aria-label="<?php echo esc_attr__('Filter All', 'auregon'); ?>">
                                <option value="*"><?php echo esc_html($settings['filter_placeholder'] ?? 'All'); ?></option>
                                <?php foreach ($departments as $dept_slug => $dept_label): ?>
                                    <option value="<?php echo esc_attr('.' . $dept_slug); ?>">
                                        <?php echo esc_html($dept_label); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                <?php endif; ?>
                <?php if ($show_search_filter): ?>
                    <div class="pxl-team-search-filter">
                        <div class="pxl-search-filter-wrap">
                            <div class="pxl-search-box">
                                <input type="text"
                                    class="grid-search-input"
                                    placeholder="<?php echo esc_attr($settings['search_placeholder'] ?? 'Search....'); ?>" />
                                <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 15 15" fill="none">
                                    <path d="M13.875 13.875L10.7937 10.7937M12.4583 6.79167C12.4583 9.92128 9.92128 12.4583 6.79167 12.4583C3.66205 12.4583 1.125 9.92128 1.125 6.79167C1.125 3.66205 3.66205 1.125 6.79167 1.125C9.92128 1.125 12.4583 3.66205 12.4583 6.79167Z" stroke="#4A4A4A" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                </svg>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        <?php endif; ?>

        <div class="pxl-grid-inner pxl-grid-masonry row" data-gutter="15">
            <div class="grid-sizer <?php echo esc_attr($grid_sizer); ?>"></div>

            <?php
            $index_item = 0;
            foreach ($settings['team'] as $key => $value):
                $index_item++;
                $hidden_class = ($items_limit > 0 && $index_item > $items_limit) ? ' pxl-hidden' : '';

                // Prepare settings for team item template
                $item_settings = array_merge($settings, [
                    'item_class' => $item_class . $hidden_class,
                    'img_size' => $image_size,
                ]);

                // Include team item template
                ob_start();
                include get_template_directory() . '/elements/templates/pxl_team_grid/team-item.php';
                echo ob_get_clean();
            endforeach; ?>
        </div>

        <?php if ($show_loadmore && $items_limit > 0 && $total_items > $items_limit): ?>
            <div class="pxl-load-more">
                <span class="btn-grid-loadmore btn-submit">
                    <span class="pxl-loadmore-text"><?php echo esc_html($loadmore_label); ?></span>
                    <span class="pxl-load-icon"></span>
                    <svg xmlns="http://www.w3.org/2000/svg" width="11" height="11" viewBox="0 0 11 11" fill="none">
                        <path d="M0.542969 5.50008H10.4596M10.4596 5.50008L5.5013 0.541748M10.4596 5.50008L5.5013 10.4584" stroke="white" stroke-linecap="round" stroke-linejoin="round" />
                    </svg>
                </span>
            </div>
        <?php endif; ?>
    </div>
<?php endif; ?>