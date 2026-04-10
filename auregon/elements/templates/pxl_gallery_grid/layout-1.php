<?php
$gallery_items = !empty($settings['box']) && is_array($settings['box']) ? $settings['box'] : array();
if (!empty($gallery_items)):
    $col_defaults = array(
        'col_xs' => 1,
        'col_sm' => 1,
        'col_md' => 2,
        'col_lg' => 2,
        'col_xl' => 2,
    );
    $col_values = array();
    foreach ($col_defaults as $col_key => $default_value) {
        $value = intval($widget->get_setting($col_key, $default_value));
        $col_values[$col_key] = max(1, $value);
    }

    $col_xs = 12 / $col_values['col_xs'];
    $col_sm = 12 / $col_values['col_sm'];
    $col_md = 12 / $col_values['col_md'];
    $col_lg = 12 / $col_values['col_lg'];
    $col_xl = 12 / $col_values['col_xl'];

    $grid_sizer = "col-xl-{$col_xl} col-lg-{$col_lg} col-md-{$col_md} col-sm-{$col_sm} col-{$col_xs}";
    $default_item_class = "pxl-grid-item col-xl-{$col_xl} col-lg-{$col_lg} col-md-{$col_md} col-sm-{$col_sm} col-{$col_xs}";

    $grid_masonry = !empty($settings['grid_masonry']) && is_array($settings['grid_masonry']) ? $settings['grid_masonry'] : array();
    $image_size = !empty($settings['img_size']) ? $settings['img_size'] : 'full';
    $image_size_popup = !empty($settings['img_size_popup']) ? $settings['img_size_popup'] : '1200x800';
    $gallery_id = !empty($pxl_g_id) ? $pxl_g_id : uniqid();
?>
    <div id="pxl-gallery-<?php echo esc_attr($gallery_id); ?>" class="pxl-grid pxl-gallery-grid pxl-gallery-grid1" data-layout="<?php echo esc_attr($settings['layout_mode']); ?>" data-gutter="15">
        <?php if ($settings['show_fillter'] == 'true'): ?>
            <div class="pxl-grid-filter normal style-2">
                <div class="pxl--filter-inner">
                    <span class="filter-item active" data-filter="*">All</span>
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
                </div>
            </div>
        <?php endif ?>
        <div class="pxl-grid-inner pxl-grid-masonry row">
            <div class="grid-sizer <?php echo esc_attr($grid_sizer); ?>"></div>
            <?php foreach ($gallery_items as $key => $value):
                $image = isset($value['image']) ? $value['image'] : array();
                if (empty($image['id'])) {
                    continue;
                }

                $item_class = $default_item_class;
                $current_image_size = $image_size;

                if (!empty($grid_masonry[$key]) && count($grid_masonry) > 1) {
                    $masonry = $grid_masonry[$key];

                    $col_xl_m = isset($masonry['col_xl_m']) && $masonry['col_xl_m'] === 'col-66' ? '66-pxl' : (isset($masonry['col_xl_m']) && floatval($masonry['col_xl_m']) > 0 ? 12 / floatval($masonry['col_xl_m']) : $col_xl);
                    $col_lg_m = isset($masonry['col_lg_m']) && $masonry['col_lg_m'] === 'col-66' ? '66-pxl' : (isset($masonry['col_lg_m']) && floatval($masonry['col_lg_m']) > 0 ? 12 / floatval($masonry['col_lg_m']) : $col_lg);
                    $col_md_m = isset($masonry['col_md_m']) && floatval($masonry['col_md_m']) > 0 ? 12 / floatval($masonry['col_md_m']) : $col_md;
                    $col_sm_m = isset($masonry['col_sm_m']) && floatval($masonry['col_sm_m']) > 0 ? 12 / floatval($masonry['col_sm_m']) : $col_sm;
                    $col_xs_m = isset($masonry['col_xs_m']) && floatval($masonry['col_xs_m']) > 0 ? 12 / floatval($masonry['col_xs_m']) : $col_xs;
                    $item_class = "pxl-grid-item col-xl-{$col_xl_m} col-lg-{$col_lg_m} col-md-{$col_md_m} col-sm-{$col_sm_m} col-{$col_xs_m}";

                    if (!empty($masonry['img_size_m'])) {
                        $current_image_size = $masonry['img_size_m'];
                    }
                }

                $img_thumb = pxl_get_image_by_size(array(
                    'attach_id'  => $image['id'],
                    'thumb_size' => $current_image_size,
                    'class' => 'no-lazyload',
                ));
                $thumbnail = !empty($img_thumb['thumbnail']) ? $img_thumb['thumbnail'] : '';

                $img_popup = pxl_get_image_by_size(array(
                    'attach_id'  => $image['id'],
                    'thumb_size' => $image_size_popup,
                    'class' => 'no-lazyload',
                ));
                $thumbnail_popup = !empty($img_popup['url']) ? $img_popup['url'] : '';

                $title_class = !empty($value['title']) ? sanitize_title($value['title']) : '';

                if (empty($thumbnail)) {
                    continue;
                }
            ?>
                <div class="<?php echo esc_attr(trim($item_class . ' ' . $title_class)); ?> pxl-flipbox elementor-repeater-item-<?php echo esc_attr($value['_id']); ?>">
                    <?php if ($settings['style'] == 'default'): ?>
                        <div class="pxl-item--inner">
                            <div class="pxl-item--image">
                                <a href="<?php echo esc_url($thumbnail_popup); ?>" class="lightbox" data-elementor-lightbox-slideshow="pxl-gallery-<?php echo esc_attr($gallery_id); ?>"><?php echo wp_kses_post($thumbnail); ?></a>
                            </div>
                        </div>
                    <?php endif; ?>
                    <?php if ($settings['style'] == 'style-2'): ?>
                        <div class="pxl-flipbox--wrap">
                            <div class="pxl-flipbox--front pxl-item--inner">
                                <div class="pxl-item--image">
                                    <a href="<?php echo esc_url($thumbnail_popup); ?>" class="lightbox" data-elementor-lightbox-slideshow="pxl-gallery-<?php echo esc_attr($gallery_id); ?>"><?php echo wp_kses_post($thumbnail); ?></a>
                                </div>
                            </div>
                            <div class="pxl-flipbox--back pxl-item--inner">
                                <a href="<?php echo esc_url($thumbnail_popup); ?>" class="popup-link" data-elementor-lightbox-slideshow="pxl-gallery-<?php echo esc_attr($gallery_id); ?>"></a>
                                <div class="pxl-item--image">
                                    <?php if (!empty($value['title'])): ?>
                                        <h3 class="pxl-item--title"><?php echo wp_kses_post($value['title']); ?></h3>
                                    <?php endif; ?>
                                    <a href="<?php echo esc_url($thumbnail_popup); ?>" class="lightbox" data-elementor-lightbox-slideshow="pxl-gallery-<?php echo esc_attr($gallery_id); ?>">
                                        <?php echo wp_kses_post($thumbnail); ?>
                                    </a>
                                    <a href="<?php echo esc_url($thumbnail_popup); ?>" data-elementor-lightbox-slideshow="pxl-gallery-<?php echo esc_attr($gallery_id); ?>">
                                        <div class="icon-box">
                                            <svg width="25" height="24" viewBox="0 0 25 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <path d="M16.7545 0C16.2884 0 15.9107 0.363773 15.9107 0.8125C15.9107 1.26123 16.2884 1.625 16.7545 1.625H21.3067L14.8721 7.82131C14.5426 8.13861 14.5426 8.65306 14.8721 8.97036C15.2016 9.28766 15.7358 9.28766 16.0653 8.97036L22.5 2.77405V7.15774C22.5 7.60647 22.8777 7.97024 23.3437 7.97024C23.8097 7.97024 24.1875 7.60647 24.1875 7.15774V0.8125C24.1875 0.363773 23.8097 0 23.3437 0H16.7545Z" fill="white" />
                                                <path d="M7.43303 23.2917C7.89903 23.2917 8.27678 22.9279 8.27678 22.4792C8.27678 22.0305 7.89903 21.6667 7.43303 21.6667H2.88074L9.31537 15.4703C9.64487 15.153 9.64487 14.6387 9.31537 14.3214C8.98587 14.004 8.45163 14.004 8.12213 14.3214L1.6875 20.5176V16.134C1.6875 15.6852 1.30974 15.3215 0.84375 15.3215C0.377764 15.3215 0 15.6852 0 16.134V22.4792C0 22.9279 0.377764 23.2917 0.84375 23.2917H7.43303Z" fill="white" />
                                            </svg>
                                        </div>
                                    </a>
                                </div>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
<?php endif; ?>