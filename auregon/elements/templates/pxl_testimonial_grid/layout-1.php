<?php
$col_xs = $widget->get_setting('col_xs', '');
$col_sm = $widget->get_setting('col_sm', '');
$col_md = $widget->get_setting('col_md', '');
$col_lg = $widget->get_setting('col_lg', '');
$col_xl = $widget->get_setting('col_xl', '');

$col_xl = 12 / intval($col_xl);
$col_lg = 12 / intval($col_lg);
$col_md = 12 / intval($col_md);
$col_sm = 12 / intval($col_sm);
$col_xs = 12 / intval($col_xs);

$grid_sizer = "col-xl-{$col_xl} col-lg-{$col_lg} col-md-{$col_md} col-sm-{$col_sm} col-{$col_xs}";
$item_class = "pxl-grid-item col-xl-{$col_xl} col-lg-{$col_lg} col-md-{$col_md} col-sm-{$col_sm} col-{$col_xs}";
?>
<?php if (isset($settings['testimonial']) && !empty($settings['testimonial']) && count($settings['testimonial'])): ?>
    <div class="pxl-grid pxl-testimonial-grid pxl-testimonial-grid1" data-layout="<?php echo esc_attr($settings['layout_mode']); ?>">
        <div class="pxl-grid-inner pxl-grid-masonry row" data-gutter="15">
            <div class="grid-sizer <?php echo esc_attr($grid_sizer); ?>"></div>
            <?php foreach ($settings['testimonial'] as $key => $value):
                $title = isset($value['title']) ? $value['title'] : '';
                $position = isset($value['position']) ? $value['position'] : '';
                $desc = isset($value['description']) ? $value['description'] : '';
                $image = isset($value['image']) ? $value['image'] : '';
                $star = isset($value['star']) ? $value['star'] : '';
            ?>
                <div class="<?php echo esc_attr($item_class); ?>">
                    <div class="pxl-item--inner <?php echo esc_attr($settings['pxl_animate']); ?>">
                        <p class="pxl-item--description"><?php echo pxl_print_html($desc); ?></p>
                        <div class="bottom-content">
                            <div class="pxl-item--holder">
                                <?php if (!empty($image['id'])) {
                                    $img = pxl_get_image_by_size(array(
                                        'attach_id'  => $image['id'],
                                        'thumb_size' => '90x90',
                                        'class' => 'no-lazyload',
                                    ));
                                    $thumbnail = $img['thumbnail']; ?>
                                    <div class="pxl-item--avatar ">
                                        <?php echo wp_kses_post($thumbnail); ?>
                                    </div>
                                <?php } ?>
                                <div class="info">
                                    <h3 class="pxl-item--title">
                                        <?php echo pxl_print_html($title); ?>
                                    </h3>
                                    <div class="pxl-item--position"><?php echo pxl_print_html($position); ?></div>
                                </div>
                            </div>
                            <?php if (!empty($star)) { ?>
                                <div class="pxl-item--star">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="19" height="18" viewBox="0 0 19 18" fill="none">
                                        <path d="M8.43371 0.690968C8.73306 -0.230342 10.0365 -0.230344 10.3358 0.690967L11.8658 5.39982C11.9997 5.81184 12.3837 6.0908 12.8169 6.0908H17.7681C18.7368 6.0908 19.1396 7.33042 18.3558 7.89982L14.3503 10.81C13.9998 11.0647 13.8531 11.5161 13.987 11.9281L15.517 16.6369C15.8163 17.5582 14.7619 18.3244 13.9781 17.755L9.97255 14.8447C9.62206 14.5901 9.14747 14.5901 8.79698 14.8447L4.79139 17.755C4.00768 18.3244 2.9532 17.5582 3.25255 16.6369L4.78255 11.9281C4.91642 11.5161 4.76976 11.0647 4.41928 10.81L0.413691 7.89982C-0.370023 7.33042 0.0327523 6.0908 1.00148 6.0908H5.95265C6.38588 6.0908 6.76984 5.81184 6.90371 5.39982L8.43371 0.690968Z" fill="#8A7EDB" />
                                    </svg>
                                    <?php echo pxl_print_html($star); ?>
                                </div>
                            <?php } ?>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
<?php endif; ?>