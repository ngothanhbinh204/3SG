<?php

use Elementor\Embed;

if (!function_exists('auregon_get_post_grid')) {
    function auregon_get_post_grid($posts = [], $settings = [])
    {
        if (empty($posts) || !is_array($posts) || empty($settings) || !is_array($settings)) {
            return false;
        }
        switch ($settings['layout']) {
            case 'post-1':
                auregon_get_post_grid_layout1($posts, $settings);
                break;

            case 'portfolio-1':
                auregon_get_portfolio_grid_layout1($posts, $settings);
                break;

            case 'portfolio-2':
                auregon_get_portfolio_grid_layout2($posts, $settings);
                break;

            case 'portfolio-3':
                auregon_get_portfolio_grid_layout3($posts, $settings);
                break;

            case 'service-1':
                auregon_get_service_grid_layout1($posts, $settings);
                break;

            case 'service-2':
                auregon_get_service_grid_layout2($posts, $settings);
                break;

            default:
                return false;
                break;
        }
    }
}

// Start Post Grid
//--------------------------------------------------
function auregon_get_post_grid_layout1($posts = [], $settings = [])
{
    extract($settings);

    $images_size = !empty($img_size) ? $img_size : '767x544';

    if (is_array($posts)):
        foreach ($posts as $key => $post):
            $item_class = "pxl-grid-item col-xl-{$col_xl} col-lg-{$col_lg} col-md-{$col_md} col-sm-{$col_sm} col-{$col_xs}";
            if (isset($grid_masonry) && !empty($grid_masonry[$key]) && (count($grid_masonry) > 1)) {
                if ($grid_masonry[$key]['col_xl_m'] == 'col-66') {
                    $col_xl_m = '66-pxl';
                } else {
                    $col_xl_m = 12 / $grid_masonry[$key]['col_xl_m'];
                }
                if ($grid_masonry[$key]['col_lg_m'] == 'col-66') {
                    $col_lg_m = '66-pxl';
                } else {
                    $col_lg_m = 12 / $grid_masonry[$key]['col_lg_m'];
                }
                $col_md_m = 12 / $grid_masonry[$key]['col_md_m'];
                $col_sm_m = 12 / $grid_masonry[$key]['col_sm_m'];
                $col_xs_m = 12 / $grid_masonry[$key]['col_xs_m'];
                $item_class = "pxl-grid-item col-xl-{$col_xl_m} col-lg-{$col_lg_m} col-md-{$col_md_m} col-sm-{$col_sm_m} col-{$col_xs_m}";

                $img_size_m = $grid_masonry[$key]['img_size_m'];
                if (!empty($img_size_m)) {
                    $images_size = $img_size_m;
                }
            } elseif (!empty($img_size)) {
                $images_size = $img_size;
            }
            $author_id = $post->post_author;
            $author = get_user_by('id', $author_id);
            if (!empty($tax))
                $filter_class = pxl_get_term_of_post_to_class($post->ID, array_unique($tax));
            else
                $filter_class = ''; ?>
            <div class="<?php echo esc_attr($item_class . ' ' . $filter_class); ?>">
                <div class="pxl-post--inner <?php echo esc_attr($pxl_animate); ?>" data-wow-duration="1.2s">
                    <?php if (has_post_thumbnail($post->ID) && wp_get_attachment_image_src(get_post_thumbnail_id($post->ID), false)):
                        $img_id = get_post_thumbnail_id($post->ID);
                        $img          = pxl_get_image_by_size(array(
                            'attach_id'  => $img_id,
                            'thumb_size' => $images_size
                        ));
                        $thumbnail    = $img['thumbnail'];
                    ?>
                        <div class="pxl-post--featured hover-imge-ripple" data-image-url="<?php echo esc_url($img['url']); ?>">
                            <a href="<?php echo esc_url(get_permalink($post->ID)); ?>">
                                <?php echo wp_kses_post($thumbnail); ?>
                            </a>
                            <?php if ($show_date == 'true'): ?>
                                <div class="post-date d-flex">
                                    <div class="date-day-wrap">
                                        <span class="date-day"><?php echo get_the_date('d', $post->ID)  ?></span>
                                        <span class="date-month"><?php echo get_the_date('M', $post->ID)  ?></span>
                                    </div>
                                </div>
                            <?php endif; ?>
                        </div>
                    <?php endif; ?>

                    <?php if ($show_category == 'true'): ?>
                        <div class="pxl-post--category">
                            <?php the_terms($post->ID, 'category', '', ' '); ?>
                        </div>
                    <?php endif; ?>
                    <h4 class="pxl-post--title title-hover-line"><a href="<?php echo esc_url(get_permalink($post->ID)); ?>"><?php echo pxl_print_html(get_the_title($post->ID)); ?></a></h4>
                    <?php if ($show_excerpt == 'true'): ?>
                        <div class="pxl-post--content">
                            <?php if ($show_excerpt == 'true'): ?>
                                <?php
                                echo wp_trim_words($post->post_excerpt, $num_words, null);
                                ?>
                            <?php endif; ?>
                        </div>
                    <?php endif; ?>
                    <?php if ($show_button == 'true') : ?>
                        <a class="btn--readmore" href="<?php echo esc_url(get_permalink($post->ID)); ?>">
                            <span class="btn--text">
                                <?php if (!empty($button_text)) {
                                    echo esc_attr($button_text);
                                } else {
                                    echo esc_html__('Explore more', 'auregon');
                                } ?>
                            </span>
                            <span class="button-arrow-hover"><svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 14 14" fill="none">
                                    <path d="M0.75 12.4167L12.4167 0.75M12.4167 0.75H0.75M12.4167 0.75V12.4167" stroke="black" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                                </svg>
                                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 14 14" fill="none">
                                    <path d="M0.75 12.4167L12.4167 0.75M12.4167 0.75H0.75M12.4167 0.75V12.4167" stroke="black" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                                </svg></span>
                        </a>
                    <?php endif; ?>
                </div>
            </div>
        <?php
        endforeach;
    endif;
}

// End Post Grid
//--------------------------------------------------

// Start Portfolio Grid
//--------------------------------------------------
function auregon_get_portfolio_grid_layout1($posts = [], $settings = [])
{
    extract($settings);
    $images_size = !empty($img_size) ? $img_size : 'full';
    if (is_array($posts)):
        foreach ($posts as $key => $post):
            $item_class = "pxl-grid-item pxl-flipbox col-xl-{$col_xl} col-lg-{$col_lg} col-md-{$col_md} col-sm-{$col_sm} col-{$col_xs}";
            if (isset($grid_masonry) && !empty($grid_masonry[$key]) && (count($grid_masonry) > 1)) {
                if ($grid_masonry[$key]['col_xl_m'] == 'col-66') {
                    $col_xl_m = '66-pxl';
                } else {
                    $col_xl_m = 12 / $grid_masonry[$key]['col_xl_m'];
                }
                if ($grid_masonry[$key]['col_lg_m'] == 'col-66') {
                    $col_lg_m = '66-pxl';
                } else {
                    $col_lg_m = 12 / $grid_masonry[$key]['col_lg_m'];
                }
                $col_md_m = 12 / $grid_masonry[$key]['col_md_m'];
                $col_sm_m = 12 / $grid_masonry[$key]['col_sm_m'];
                $col_xs_m = 12 / $grid_masonry[$key]['col_xs_m'];
                $item_class = "pxl-grid-item col-xl-{$col_xl_m} col-lg-{$col_lg_m} col-md-{$col_md_m} col-sm-{$col_sm_m} col-{$col_xs_m}";

                $img_size_m = $grid_masonry[$key]['img_size_m'];
                if (!empty($img_size_m)) {
                    $images_size = $img_size_m;
                }
            } elseif (!empty($img_size)) {
                $images_size = $img_size;
            }

            if (!empty($tax))
                $filter_class = pxl_get_term_of_post_to_class($post->ID, array_unique($tax));
            else
                $filter_class = '';
            $img_id = get_post_thumbnail_id($post->ID);
            $portfolio_excerpt = get_post_meta($post->ID, 'portfolio_excerpt', true);
            $portfolio_external_link = get_post_meta($post->ID, 'portfolio_external_link', true);
            $portfolio_icon_type = get_post_meta($post->ID, 'portfolio_icon_type', true);
            $portfolio_icon_font = get_post_meta($post->ID, 'portfolio_icon_font', true);
            $portfolio_icon_img = get_post_meta($post->ID, 'portfolio_icon_img', true);
            if ($img_id) {
                $img = pxl_get_image_by_size(array(
                    'attach_id'  => $img_id,
                    'thumb_size' => $images_size,
                    'class' => 'no-lazyload',
                ));
                $thumbnail = $img['thumbnail'];
            } else {
                $thumbnail = get_the_post_thumbnail($post->ID, $images_size);
            }  ?>
            <div class="<?php echo esc_attr($item_class . ' ' . $filter_class); ?>">
                <div class="pxl-flipbox--wrap">
                    <div class="pxl-post--inner pxl-flipbox--front <?php echo esc_attr($pxl_animate); ?>" data-wow-duration="1.2s">
                        <?php if (has_post_thumbnail($post->ID) && wp_get_attachment_image_src(get_post_thumbnail_id($post->ID), false)):
                            $img_id = get_post_thumbnail_id($post->ID);
                            $img          = pxl_get_image_by_size(array(
                                'attach_id'  => $img_id,
                                'thumb_size' => $images_size
                            ));
                            $thumbnail    = $img['thumbnail'];
                            $thumbnail_url    = $img['url'];
                        ?>
                        <?php endif; ?>
                        <div class="pxl-post-content">
                            <div class="pxl-post-content-inner">
                                <?php if ($show_icon == 'true' && $portfolio_icon_type == 'icon' && !empty($portfolio_icon_font)) : ?>
                                    <div class="pxl-post-icon-wrap">
                                        <div class="pxl-post--icon">
                                            <i class="<?php echo esc_attr($portfolio_icon_font); ?>"></i>
                                        </div>
                                    </div>
                                <?php endif; ?>
                                <?php if ($show_icon == 'true' && $portfolio_icon_type == 'image' && !empty($portfolio_icon_img)) :
                                    $icon_img = pxl_get_image_by_size(array(
                                        'attach_id'  => $portfolio_icon_img['id'],
                                        'thumb_size' => 'full',
                                    ));
                                    $icon_thumbnail = $icon_img['thumbnail'];
                                ?>
                                    <div class="pxl-post-icon-wrap">
                                        <div class="pxl-post--icon">
                                            <?php echo wp_kses_post($icon_thumbnail); ?>
                                        </div>
                                    </div>
                                <?php endif; ?>
                                <h4 class="pxl-post--title title-hover-line"><a href="<?php echo esc_url(get_permalink($post->ID)); ?>"><?php echo pxl_print_html(get_the_title($post->ID)); ?></a></h4>
                            </div>
                            <?php if ($show_excerpt == 'true'): ?>
                                <div class="pxl-post--content">
                                    <?php echo wp_trim_words($post->post_excerpt, $num_words, null); ?>
                                </div>
                            <?php endif; ?>

                            <div class="pxl-post--divider"></div>

                            <?php if ($show_category == 'true'): ?>
                                <div class="pxl-post--category">
                                    <?php the_terms($post->ID, 'portfolio-category', '', ''); ?>
                                </div>
                            <?php endif; ?>
                            <div class="pxl-post--featured ">
                                <a href="<?php echo esc_url(get_permalink($post->ID)); ?>">
                                    <?php echo wp_kses_post($thumbnail); ?>
                                </a>
                                <?php if ($show_button == 'true') : ?>
                                    <div class="pxl-post--button">
                                        <a class="btn--readmore" href="<?php echo esc_url(get_permalink($post->ID)); ?>">
                                            <span class="button-arrow-hover"><svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 14 14" fill="none">
                                                    <path d="M0.75 12.4167L12.4167 0.75M12.4167 0.75H0.75M12.4167 0.75V12.4167" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                                                </svg>
                                                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 14 14" fill="none">
                                                    <path d="M0.75 12.4167L12.4167 0.75M12.4167 0.75H0.75M12.4167 0.75V12.4167" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                                                </svg></span>
                                        </a>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                    <div class="pxl-post--inner pxl-flipbox--back <?php echo esc_attr($pxl_animate); ?>" data-wow-duration="1.2s">
                        <div class="pxl-post-content">
                            <a class="pxl-item--link" href="<?php echo esc_url(get_permalink($post->ID)); ?>"> </a>
                            <div class="pxl-post-content-inner">
                                <?php if ($show_icon == 'true' && $portfolio_icon_type == 'icon' && !empty($portfolio_icon_font)) : ?>
                                    <div class="pxl-post-icon-wrap">
                                        <div class="pxl-post--icon">
                                            <i class="<?php echo esc_attr($portfolio_icon_font); ?>"></i>
                                        </div>
                                    </div>
                                <?php endif; ?>
                                <?php if ($show_icon == 'true' && $portfolio_icon_type == 'image' && !empty($portfolio_icon_img)) :
                                    $icon_img = pxl_get_image_by_size(array(
                                        'attach_id'  => $portfolio_icon_img['id'],
                                        'thumb_size' => 'full',
                                    ));
                                    $icon_thumbnail = $icon_img['thumbnail'];
                                ?>
                                    <div class="pxl-post-icon-wrap">
                                        <div class="pxl-post--icon">
                                            <?php echo wp_kses_post($icon_thumbnail); ?>
                                        </div>
                                    </div>
                                <?php endif; ?>
                                <h4 class="pxl-post--title title-hover-line"><a href="<?php echo esc_url(get_permalink($post->ID)); ?>"><?php echo pxl_print_html(get_the_title($post->ID)); ?></a></h4>
                            </div>
                            <?php if ($show_excerpt == 'true'): ?>
                                <div class="pxl-post--content">
                                    <?php echo wp_trim_words($post->post_excerpt, $num_words, null); ?>
                                </div>
                            <?php endif; ?>

                            <div class="pxl-post--divider"></div>

                            <?php if ($show_category == 'true'): ?>
                                <div class="pxl-post--category">
                                    <?php the_terms($post->ID, 'portfolio-category', '', ''); ?>
                                </div>
                            <?php endif; ?>

                            <div class="pxl-post--featured hover-imge-ripple" style="background-image: url(<?php echo esc_url($thumbnail_url); ?>);" data-image-url="<?php echo esc_url($thumbnail_url); ?>">
                                <a href="<?php echo esc_url(get_permalink($post->ID)); ?>">
                                    <?php echo wp_kses_post($thumbnail); ?>
                                </a>
                                <?php if ($show_button == 'true') : ?>
                                    <div class="pxl-post--button">
                                        <a class="btn--readmore" href="<?php echo esc_url(get_permalink($post->ID)); ?>">
                                            <span class="button-arrow-hover"><svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 14 14" fill="none">
                                                    <path d="M0.75 12.4167L12.4167 0.75M12.4167 0.75H0.75M12.4167 0.75V12.4167" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                                                </svg>
                                                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 14 14" fill="none">
                                                    <path d="M0.75 12.4167L12.4167 0.75M12.4167 0.75H0.75M12.4167 0.75V12.4167" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                                                </svg></span>
                                        </a>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <?php endforeach;
    endif;
}

function auregon_get_portfolio_grid_layout2($posts = [], $settings = [])
{
    extract($settings);

    $images_size = !empty($img_size) ? $img_size : '767x454';

    if (is_array($posts)):
        foreach ($posts as $key => $post):
            $item_class = "pxl-grid-item col-xl-{$col_xl} col-lg-{$col_lg} col-md-{$col_md} col-sm-{$col_sm} col-{$col_xs}";
            if (isset($grid_masonry) && !empty($grid_masonry[$key]) && (count($grid_masonry) > 1)) {
                if ($grid_masonry[$key]['col_xl_m'] == 'col-66') {
                    $col_xl_m = '66-pxl';
                } else {
                    $col_xl_m = 12 / $grid_masonry[$key]['col_xl_m'];
                }
                if ($grid_masonry[$key]['col_lg_m'] == 'col-66') {
                    $col_lg_m = '66-pxl';
                } else {
                    $col_lg_m = 12 / $grid_masonry[$key]['col_lg_m'];
                }
                $col_md_m = 12 / $grid_masonry[$key]['col_md_m'];
                $col_sm_m = 12 / $grid_masonry[$key]['col_sm_m'];
                $col_xs_m = 12 / $grid_masonry[$key]['col_xs_m'];
                $item_class = "pxl-grid-item col-xl-{$col_xl_m} col-lg-{$col_lg_m} col-md-{$col_md_m} col-sm-{$col_sm_m} col-{$col_xs_m}";

                $img_size_m = $grid_masonry[$key]['img_size_m'];
                if (!empty($img_size_m)) {
                    $images_size = $img_size_m;
                }
            } elseif (!empty($img_size)) {
                $images_size = $img_size;
            }

            if (!empty($tax))
                $filter_class = pxl_get_term_of_post_to_class($post->ID, array_unique($tax));
            else
                $filter_class = '';

            $img_id = get_post_thumbnail_id($post->ID);
            if (has_post_thumbnail($post->ID) && wp_get_attachment_image_src(get_post_thumbnail_id($post->ID), false)):
                if ($img_id) {
                    $img = pxl_get_image_by_size(array(
                        'attach_id'  => $img_id,
                        'thumb_size' => $images_size,
                        'class' => 'no-lazyload',
                    ));
                    $thumbnail = $img['thumbnail'];
                    $thumbnail_url = $img['url'];
                } else {
                    $thumbnail = get_the_post_thumbnail($post->ID, $images_size);
                    $thumbnail_url = get_the_post_thumbnail_url($post->ID, $images_size);
                }  ?>
                <div class="<?php echo esc_attr($item_class . ' ' . $filter_class); ?>">
                    <div class="pxl-post--inner <?php echo esc_attr($pxl_animate); ?>" data-wow-duration="1.2s">
                        <div class="pxl-post--featured hover-imge-ripple" style="background-image: url(<?php echo esc_url($thumbnail_url); ?>);" data-image-url="<?php echo esc_url($thumbnail_url); ?>">
                            <a href="<?php echo esc_url(get_permalink($post->ID)); ?>">
                                <?php echo wp_kses_post($thumbnail); ?>
                            </a>
                        </div>
                        <div class="pxl-post--content-inner">
                            <div class="pxl-post--holder-left">
                                <?php if ($show_number == 'true'): ?>
                                    <div class="pxl-post--number">
                                        <?php
                                        $number_offset = isset($already_displayed) ? (int)$already_displayed : 0;
                                        echo esc_html(str_pad((int)($number_offset + $key + 1), 2, '0', STR_PAD_LEFT));
                                        ?>
                                    </div>
                                <?php endif; ?>
                                <h4 class="pxl-post--title">
                                    <a href="<?php echo esc_url(get_permalink($post->ID)); ?>"><?php echo pxl_print_html(get_the_title($post->ID)); ?></a>
                                </h4>
                            </div>
                            <div class="pxl-post--holder">
                                <?php if ($show_excerpt == 'true'): ?>
                                    <div class="pxl-post--content">
                                        <?php if ($show_excerpt == 'true'): ?>
                                            <?php
                                            echo wp_trim_words($post->post_excerpt, $num_words, null);
                                            ?>
                                        <?php endif; ?>
                                    </div>
                                <?php endif; ?>
                                <?php if ($show_category == 'true' || $show_button == 'true'): ?>
                                    <div class="pxl-post--bottom">
                                        <?php if ($show_category == 'true'): ?>
                                            <div class="pxl-post--category">
                                                <?php the_terms($post->ID, 'portfolio-category', '', ''); ?>
                                            </div>
                                        <?php endif; ?>
                                        <?php if ($show_button == 'true') : ?>
                                            <div class="pxl-post--button">
                                                <a class="btn--readmore" href="<?php echo esc_url(get_permalink($post->ID)); ?>">
                                                    <svg xmlns="http://www.w3.org/2000/svg" width="12" height="18" viewBox="0 0 12 18" fill="none">
                                                        <path d="M1 1L10.3104 8.54671C10.5646 8.75269 10.5557 9.14318 10.2925 9.33743L1 16.1957" stroke="white" stroke-width="2" stroke-linecap="round" />
                                                    </svg>
                                                </a>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endif; ?>
        <?php endforeach;
    endif;
}

function auregon_get_portfolio_grid_layout3($posts = [], $settings = [])
{
    extract($settings);
    $images_size = !empty($img_size) ? $img_size : '782x581';
    if (is_array($posts)):
        foreach ($posts as $key => $post):
            $item_class = "pxl-grid-item col-xl-{$col_xl} col-lg-{$col_lg} col-md-{$col_md} col-sm-{$col_sm} col-{$col_xs}";
            if (isset($grid_masonry) && !empty($grid_masonry[$key]) && (count($grid_masonry) > 1)) {
                if ($grid_masonry[$key]['col_xl_m'] == 'col-66') {
                    $col_xl_m = '66-pxl';
                } else {
                    $col_xl_m = 12 / $grid_masonry[$key]['col_xl_m'];
                }
                if ($grid_masonry[$key]['col_lg_m'] == 'col-66') {
                    $col_lg_m = '66-pxl';
                } else {
                    $col_lg_m = 12 / $grid_masonry[$key]['col_lg_m'];
                }
                $col_md_m = 12 / $grid_masonry[$key]['col_md_m'];
                $col_sm_m = 12 / $grid_masonry[$key]['col_sm_m'];
                $col_xs_m = 12 / $grid_masonry[$key]['col_xs_m'];
                $item_class = "pxl-grid-item col-xl-{$col_xl_m} col-lg-{$col_lg_m} col-md-{$col_md_m} col-sm-{$col_sm_m} col-{$col_xs_m}";

                $img_size_m = $grid_masonry[$key]['img_size_m'];
                if (!empty($img_size_m)) {
                    $images_size = $img_size_m;
                }
            } elseif (!empty($img_size)) {
                $images_size = $img_size;
            }

            if (!empty($tax))
                $filter_class = pxl_get_term_of_post_to_class($post->ID, array_unique($tax));
            else
                $filter_class = '';
            $img_id = get_post_thumbnail_id($post->ID);
            $portfolio_excerpt = get_post_meta($post->ID, 'portfolio_excerpt', true);
            $portfolio_external_link = get_post_meta($post->ID, 'portfolio_external_link', true);
            $portfolio_icon_type = get_post_meta($post->ID, 'portfolio_icon_type', true);
            $portfolio_icon_font = get_post_meta($post->ID, 'portfolio_icon_font', true);
            $portfolio_icon_img = get_post_meta($post->ID, 'portfolio_icon_img', true);
            if ($img_id) {
                $img = pxl_get_image_by_size(array(
                    'attach_id'  => $img_id,
                    'thumb_size' => $images_size,
                    'class' => 'no-lazyload',
                ));
                $thumbnail = $img['thumbnail'];
                $thumbnail_url = $img['url'];
            } else {
                $thumbnail = get_the_post_thumbnail($post->ID, $images_size);
                $thumbnail_url = get_the_post_thumbnail_url($post->ID, $images_size);
            }  ?>
            <div class="<?php echo esc_attr($item_class . ' ' . $filter_class); ?>">
                <div class="pxl-post--inner <?php echo esc_attr($pxl_animate); ?>" data-wow-duration="1.2s">
                    <div class="pxl-post-content">
                        <div class="pxl-post--featured hover-imge-ripple" style="background-image: url(<?php echo esc_url($thumbnail_url); ?>);" data-image-url="<?php echo esc_url($thumbnail_url); ?>">
                            <a href="<?php echo esc_url(get_permalink($post->ID)); ?>">
                                <?php echo wp_kses_post($thumbnail); ?>
                            </a>
                        </div>
                        <div class="pxl-post-content-inner">
                            <h4 class="pxl-post--title title-hover-line">
                                <a href="<?php echo esc_url(get_permalink($post->ID)); ?>">
                                    <?php echo esc_html(get_the_title($post->ID)); ?>
                                </a>
                            </h4>
                            <?php if ('true' === $show_excerpt) : ?>
                                <div class="pxl-post--content">
                                    <?php echo wp_kses_post(wp_trim_words($post->post_excerpt, $num_words, '')); ?>
                                </div>
                            <?php endif; ?>

                            <div class="pxl-post--divider"></div>
                            <?php if ('true' === $show_category || 'true' === $show_button) : ?>
                                <div class="pxl-post--bottom">
                                    <?php if ('true' === $show_category) : ?>
                                        <div class="pxl-post--category">
                                            <?php the_terms($post->ID, 'portfolio-category', '', ''); ?>
                                        </div>
                                    <?php endif; ?>
                                    <?php if ('true' === $show_button) : ?>
                                        <div class="pxl-post--button">
                                            <a class="btn--readmore" href="<?php echo esc_url(get_permalink($post->ID)); ?>">
                                                <span class="btn--text">
                                                    <?php if (!empty($button_text)) {
                                                        echo esc_attr($button_text);
                                                    } else {
                                                        echo esc_html__('Read more', 'auregon');
                                                    } ?>
                                                </span>
                                                <span class="button-arrow-hover">
                                                    <svg xmlns="http://www.w3.org/2000/svg" width="11" height="11" viewBox="0 0 11 11" fill="none">
                                                        <path d="M0.5 5.16667H9.83333M9.83333 5.16667L5.16667 0.5M9.83333 5.16667L5.16667 9.83333" stroke="black" stroke-linecap="round" stroke-linejoin="round" />
                                                    </svg>
                                                    <svg xmlns="http://www.w3.org/2000/svg" width="11" height="11" viewBox="0 0 11 11" fill="none">
                                                        <path d="M0.5 5.16667H9.83333M9.83333 5.16667L5.16667 0.5M9.83333 5.16667L5.16667 9.83333" stroke="black" stroke-linecap="round" stroke-linejoin="round" />
                                                    </svg>
                                                </span>
                                            </a>
                                        </div>
                                    <?php endif; ?>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        <?php endforeach;
    endif;
}
// End Portfolio Grid
//--------------------------------------------------

// Start Service Grid
//--------------------------------------------------
function auregon_get_service_grid_layout1($posts = [], $settings = [])
{
    extract($settings);
    $images_size = !empty($img_size) ? $img_size : 'full';
    if (is_array($posts)):
        foreach ($posts as $key => $post):
            $item_class = "pxl-grid-item pxl-flipbox col-xl-{$col_xl} col-lg-{$col_lg} col-md-{$col_md} col-sm-{$col_sm} col-{$col_xs} col-xxl-{$col_xxl}";
            if (isset($grid_masonry) && !empty($grid_masonry[$key]) && (count($grid_masonry) > 1)) {
                if ($grid_masonry[$key]['col_xl_m'] == 'col-66') {
                    $col_xl_m = '66-pxl';
                } else {
                    $col_xl_m = 12 / $grid_masonry[$key]['col_xl_m'];
                }
                if ($grid_masonry[$key]['col_lg_m'] == 'col-66') {
                    $col_lg_m = '66-pxl';
                } else {
                    $col_lg_m = 12 / $grid_masonry[$key]['col_lg_m'];
                }
                $col_md_m = 12 / $grid_masonry[$key]['col_md_m'];
                $col_sm_m = 12 / $grid_masonry[$key]['col_sm_m'];
                $col_xs_m = 12 / $grid_masonry[$key]['col_xs_m'];
                $col_xxl = 12 / $grid_masonry[$key]['col_xxl'];
                $item_class = "pxl-grid-item col-xl-{$col_xl_m} col-lg-{$col_lg_m} col-md-{$col_md_m} col-sm-{$col_sm_m} col-{$col_xs_m} col-xxl-{$col_xxl}";

                $img_size_m = $grid_masonry[$key]['img_size_m'];
                if (!empty($img_size_m)) {
                    $images_size = $img_size_m;
                }
            } elseif (!empty($img_size)) {
                $images_size = $img_size;
            }

            if (!empty($tax))
                $filter_class = pxl_get_term_of_post_to_class($post->ID, array_unique($tax));
            else
                $filter_class = '';
            $img_id = get_post_thumbnail_id($post->ID);
            $service_excerpt = get_post_meta($post->ID, 'service_excerpt', true);
            $service_external_link = get_post_meta($post->ID, 'service_external_link', true);
            $service_icon_type = get_post_meta($post->ID, 'service_icon_type', true);
            $service_icon_font = get_post_meta($post->ID, 'service_icon_font', true);
            $service_icon_img = get_post_meta($post->ID, 'service_icon_img', true);
            $multi_text_title = get_post_meta($post->ID, 'multi_text_country_ser', true);
            if ($img_id) {
                $img = pxl_get_image_by_size(array(
                    'attach_id'  => $img_id,
                    'thumb_size' => $images_size,
                    'class' => 'no-lazyload',
                ));
                $thumbnail = $img['thumbnail'];
            } else {
                $thumbnail = get_the_post_thumbnail($post->ID, $images_size);
            }  ?>
            <div class="<?php echo esc_attr($item_class . ' ' . $filter_class); ?>">
                <div class="pxl-flipbox--wrap">
                    <div class="pxl-post--inner pxl-flipbox--front <?php echo esc_attr($pxl_animate); ?>" data-wow-duration="1.2s">
                        <?php if (has_post_thumbnail($post->ID) && wp_get_attachment_image_src(get_post_thumbnail_id($post->ID), false)):
                            $img_id = get_post_thumbnail_id($post->ID);
                            $img          = pxl_get_image_by_size(array(
                                'attach_id'  => $img_id,
                                'thumb_size' => $images_size
                            ));
                            $thumbnail    = $img['thumbnail'];
                            $thumbnail_url    = $img['url'];
                        ?>
                        <?php endif; ?>
                        <div class="pxl-post-content">
                            <div class="pxl-post-content-inner">
                                <?php if ($service_icon_type == 'icon' && !empty($service_icon_font)) : ?>
                                    <div class="pxl-post-icon-wrap">
                                        <div class="pxl-post--icon">
                                            <i class="<?php echo esc_attr($service_icon_font); ?>"></i>
                                        </div>
                                    </div>
                                <?php endif; ?>
                                <?php if ($service_icon_type == 'image' && !empty($service_icon_img)) :
                                    $icon_img = pxl_get_image_by_size(array(
                                        'attach_id'  => $service_icon_img['id'],
                                        'thumb_size' => 'full',
                                    ));
                                    $icon_thumbnail = $icon_img['thumbnail'];
                                ?>
                                    <div class="pxl-post-icon-wrap">
                                        <div class="pxl-post--icon">
                                            <?php echo wp_kses_post($icon_thumbnail); ?>
                                        </div>
                                    </div>
                                <?php endif; ?>
                                <h4 class="pxl-post--title title-hover-line"><a href="<?php echo esc_url(get_permalink($post->ID)); ?>"><?php echo pxl_print_html(get_the_title($post->ID)); ?></a></h4>
                            </div>
                            <?php if ($show_excerpt == 'true'): ?>
                                <div class="pxl-post--content">
                                    <?php echo wp_trim_words($post->post_excerpt, $num_words, null); ?>
                                </div>
                            <?php endif; ?>
                            <?php if (!empty($multi_text_title)): ?>
                                <ul class="multi-text">
                                    <?php foreach ($multi_text_title as $index => $text): ?>
                                        <li class="box-multi">
                                            <?php echo pxl_print_html($text); ?>
                                        </li>
                                    <?php endforeach; ?>
                                </ul>
                            <?php endif; ?>

                            <div class="pxl-post--featured ">
                                <a href="<?php echo esc_url(get_permalink($post->ID)); ?>">
                                    <?php echo wp_kses_post($thumbnail); ?>
                                </a>
                                <?php if ($show_button == 'true') : ?>
                                    <div class="pxl-post--button">
                                        <a class="btn--readmore" href="<?php echo esc_url(get_permalink($post->ID)); ?>">
                                            <span class="button-arrow-hover"><svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 14 14" fill="none">
                                                    <path d="M0.75 12.4167L12.4167 0.75M12.4167 0.75H0.75M12.4167 0.75V12.4167" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                                                </svg>
                                                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 14 14" fill="none">
                                                    <path d="M0.75 12.4167L12.4167 0.75M12.4167 0.75H0.75M12.4167 0.75V12.4167" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                                                </svg></span>
                                        </a>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                    <div class="pxl-post--inner pxl-flipbox--back <?php echo esc_attr($pxl_animate); ?>" data-wow-duration="1.2s">
                        <a class="pxl-item--link" href="<?php echo esc_url(get_permalink($post->ID)); ?>"> </a>
                        <div class="pxl-post-content">
                            <div class="pxl-post-content-inner">
                                <?php if ($service_icon_type == 'icon' && !empty($service_icon_font)) : ?>
                                    <div class="pxl-post-icon-wrap">
                                        <div class="pxl-post--icon">
                                            <i class="<?php echo esc_attr($service_icon_font); ?>"></i>
                                        </div>
                                    </div>
                                <?php endif; ?>
                                <?php if ($service_icon_type == 'image' && !empty($service_icon_img)) :
                                    $icon_img = pxl_get_image_by_size(array(
                                        'attach_id'  => $service_icon_img['id'],
                                        'thumb_size' => 'full',
                                    ));
                                    $icon_thumbnail = $icon_img['thumbnail'];
                                ?>
                                    <div class="pxl-post-icon-wrap">
                                        <div class="pxl-post--icon">
                                            <?php echo wp_kses_post($icon_thumbnail); ?>
                                        </div>
                                    </div>
                                <?php endif; ?>
                                <h4 class="pxl-post--title title-hover-line"><a href="<?php echo esc_url(get_permalink($post->ID)); ?>"><?php echo pxl_print_html(get_the_title($post->ID)); ?></a></h4>
                            </div>
                            <?php if ($show_excerpt == 'true'): ?>
                                <div class="pxl-post--content">
                                    <?php echo wp_trim_words($post->post_excerpt, $num_words, null); ?>
                                </div>
                            <?php endif; ?>
                            <?php if (!empty($multi_text_title)): ?>
                                <ul class="multi-text">
                                    <?php foreach ($multi_text_title as $index => $text): ?>
                                        <li class="box-multi">
                                            <?php echo pxl_print_html($text); ?>
                                        </li>
                                    <?php endforeach; ?>
                                </ul>
                            <?php endif; ?>

                            <div class="pxl-post--featured ">
                                <a href="<?php echo esc_url(get_permalink($post->ID)); ?>">
                                    <?php echo wp_kses_post($thumbnail); ?>
                                </a>
                                <?php if ($show_button == 'true') : ?>
                                    <div class="pxl-post--button">
                                        <a class="btn--readmore" href="<?php echo esc_url(get_permalink($post->ID)); ?>">
                                            <span class="button-arrow-hover"><svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 14 14" fill="none">
                                                    <path d="M0.75 12.4167L12.4167 0.75M12.4167 0.75H0.75M12.4167 0.75V12.4167" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                                                </svg>
                                                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 14 14" fill="none">
                                                    <path d="M0.75 12.4167L12.4167 0.75M12.4167 0.75H0.75M12.4167 0.75V12.4167" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                                                </svg></span>
                                        </a>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        <?php endforeach;
    endif;
}

function auregon_get_service_grid_layout2($posts = [], $settings = [])
{
    extract($settings);
    $images_size = !empty($img_size) ? $img_size : 'full';
    if (is_array($posts)):
        foreach ($posts as $key => $post):
            $item_class = "pxl-grid-item col-xl-{$col_xl} col-lg-{$col_lg} col-md-{$col_md} col-sm-{$col_sm} col-{$col_xs}";
            if (isset($grid_masonry) && !empty($grid_masonry[$key]) && (count($grid_masonry) > 1)) {
                if ($grid_masonry[$key]['col_xl_m'] == 'col-66') {
                    $col_xl_m = '66-pxl';
                } else {
                    $col_xl_m = 12 / $grid_masonry[$key]['col_xl_m'];
                }
                if ($grid_masonry[$key]['col_lg_m'] == 'col-66') {
                    $col_lg_m = '66-pxl';
                } else {
                    $col_lg_m = 12 / $grid_masonry[$key]['col_lg_m'];
                }
                $col_md_m = 12 / $grid_masonry[$key]['col_md_m'];
                $col_sm_m = 12 / $grid_masonry[$key]['col_sm_m'];
                $col_xs_m = 12 / $grid_masonry[$key]['col_xs_m'];
                $item_class = "pxl-grid-item col-xl-{$col_xl_m} col-lg-{$col_lg_m} col-md-{$col_md_m} col-sm-{$col_sm_m} col-{$col_xs_m}";

                $img_size_m = $grid_masonry[$key]['img_size_m'];
                if (!empty($img_size_m)) {
                    $images_size = $img_size_m;
                }
            } elseif (!empty($img_size)) {
                $images_size = $img_size;
            }

            if (!empty($tax))
                $filter_class = pxl_get_term_of_post_to_class($post->ID, array_unique($tax));
            else
                $filter_class = '';
            $img_id = get_post_thumbnail_id($post->ID);
            $service_excerpt = get_post_meta($post->ID, 'service_excerpt', true);
            $service_external_link = get_post_meta($post->ID, 'service_external_link', true);
            $service_icon_type = get_post_meta($post->ID, 'service_icon_type', true);
            $service_icon_font = get_post_meta($post->ID, 'service_icon_font', true);
            $service_icon_img = get_post_meta($post->ID, 'service_icon_img', true);
            if ($img_id) {
                $img = pxl_get_image_by_size(array(
                    'attach_id'  => $img_id,
                    'thumb_size' => $images_size,
                    'class' => 'no-lazyload',
                ));
                $thumbnail = $img['thumbnail'];
            } else {
                $thumbnail = get_the_post_thumbnail($post->ID, $images_size);
            }  ?>
            <div class="<?php echo esc_attr($item_class . ' ' . $filter_class); ?>">
                <div class="pxl-post--inner <?php echo esc_attr($pxl_animate); ?>" data-wow-duration="1.2s">
                    <div class="pxl-post-content-hide">
                        <a class="pxl-item--link" href="<?php echo esc_url(get_permalink($post->ID)); ?>"></a>
                        <?php if ($service_icon_type == 'icon' && !empty($service_icon_font)) : ?>
                            <div class="pxl-post--icon">
                                <i class="<?php echo esc_attr($service_icon_font); ?>"></i>
                            </div>
                        <?php endif; ?>
                        <?php if ($service_icon_type == 'image' && !empty($service_icon_img)) :
                            $icon_img = pxl_get_image_by_size(array(
                                'attach_id'  => $service_icon_img['id'],
                                'thumb_size' => 'full',
                            ));
                            $icon_thumbnail = $icon_img['thumbnail'];
                        ?>
                            <div class="pxl-post-icon-wrap">
                                <div class="pxl-post--icon">
                                    <?php echo wp_kses_post($icon_thumbnail); ?>
                                </div>
                            </div>
                        <?php endif; ?>
                        <h4 class="pxl-post--title title-hover-line"><a href="<?php echo esc_url(get_permalink($post->ID)); ?>"><?php echo pxl_print_html(get_the_title($post->ID)); ?></a></h4>
                        <?php if ($show_excerpt == 'true'): ?>
                            <div class="pxl-post--content">
                                <p>
                                    <?php echo wp_trim_words($post->post_excerpt, $num_words, null); ?>
                                </p>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
<?php endforeach;
    endif;
}
// End Service Grid
//-------------------------------------------------

add_action('wp_ajax_auregon_load_more_post_grid', 'auregon_load_more_post_grid');
add_action('wp_ajax_nopriv_auregon_load_more_post_grid', 'auregon_load_more_post_grid');
add_action('wp_ajax_auregon_load_more_team_grid', 'auregon_load_more_team_grid');
add_action('wp_ajax_nopriv_auregon_load_more_team_grid', 'auregon_load_more_team_grid');

function auregon_get_team_grid_items($team_data = [], $settings = [])
{
    if (empty($team_data) || !is_array($team_data)) {
        return;
    }

    extract($settings);

    // Helper functions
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

    if (!function_exists('_pxl_parse_departments')) {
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
    }

    $w_xxl = _pxl_col_class($col_xxl);
    $w_xl = _pxl_col_class($col_xl);
    $w_lg = _pxl_col_class($col_lg);
    $w_md = _pxl_col_class($col_md);
    $w_sm = _pxl_col_class($col_sm);
    $w_xs = _pxl_col_class($col_xs);

    $item_class = "pxl-grid-item col-xxl-{$w_xxl} col-xl-{$w_xl} col-lg-{$w_lg} col-md-{$w_md} col-sm-{$w_sm} col-{$w_xs}";

    foreach ($team_data as $key => $value):
        // Prepare settings for team item template
        $item_settings = array_merge($settings, [
            'item_class' => $item_class,
            'img_size' => $img_size,
        ]);

        // Include team item template
        ob_start();
        include get_template_directory() . '/elements/templates/pxl_team_grid/team-item.php';
        echo ob_get_clean();
    endforeach;
}

function auregon_load_more_post_grid()
{
    try {
        if (isset($_POST['nonce'])) {
            check_ajax_referer('auregon_nonce', 'nonce');
        }
        if (!isset($_POST['settings'])) {
            throw new Exception(__('Something went wrong while requesting. Please try again!', 'auregon'));
        }

        $settings = isset($_POST['settings']) ? $_POST['settings'] : null;

        $source = isset($settings['source']) ? $settings['source'] : '';
        $term_slug = isset($settings['term_slug']) ? $settings['term_slug'] : '';

        if (!empty($term_slug) && $term_slug != '*') {
            $term_slug = str_replace('.', '', $term_slug);
            $source = [$term_slug . '|' . $settings['tax'][0]];
        }

        if (isset($_POST['handler_click']) && sanitize_text_field(wp_unslash($_POST['handler_click'])) == 'filter') {
            set_query_var('paged', 1);
            $settings['paged'] = 1;
        } elseif (isset($_POST['handler_click']) && sanitize_text_field(wp_unslash($_POST['handler_click'])) == 'select_orderby') {
            set_query_var('paged', 1);
            $settings['paged'] = 1;
        } else {
            set_query_var('paged', (int)$settings['paged']);
        }

        extract(pxl_get_posts_of_grid($settings['post_type'], [
            'source'      => $source,
            'orderby'     => isset($settings['orderby']) ? $settings['orderby'] : 'date',
            'order'       => isset($settings['order']) ? ($settings['orderby'] == 'title' ? 'asc' : sanitize_text_field($settings['order'])) : 'desc',
            'limit'       => isset($settings['limit']) ? $settings['limit'] : '6',
            'post_ids'    => isset($settings['post_ids']) ? $settings['post_ids'] : [],
            'post_not_in' => isset($settings['post_not_in']) ? $settings['post_not_in'] : [],
        ], $settings['tax']));

        // Calculate already displayed items for load more functionality (before template call)
        $already_displayed = 0;
        if (isset($settings['pagination_type']) && $settings['pagination_type'] == 'loadmore') {
            // For load more, already_displayed should be the items shown before this page
            // Page 1: already_displayed = 0, Page 2: already_displayed = limit, Page 3: already_displayed = 2*limit, etc.
            $already_displayed = ((int)$settings['paged'] - 1) * (int)$settings['limit'];
        }
        // Add already_displayed to settings so templates can use it for numbering
        $settings['already_displayed'] = $already_displayed;

        ob_start();
        if (isset($settings['wg_type']) && $settings['wg_type'] == 'post-list') {
            auregon_get_post_list($posts, $settings);
        } else {
            auregon_get_post_grid($posts, $settings);
        }
        $html = ob_get_clean();

        $pagin_html = '';
        if (isset($settings['pagination_type']) && $settings['pagination_type'] == 'pagination') {
            ob_start();
            auregon()->page->get_pagination($query, true);
            $pagin_html = ob_get_clean();
        }

        $result_count = '';
        if (isset($settings['show_toolbar']) && $settings['show_toolbar'] == 'show') {
            ob_start();
            if ((int)$settings['paged'] == 0) {
                $limit_start = 1;
                $limit_end = ((int)$settings['limit'] >= $total) ? $total : (int)$settings['limit'];
            } else {
                $limit_start = (((int)$settings['paged'] - 1) * (int)$settings['limit']) + 1;
                $limit_end = (int)$settings['paged'] * (int)$settings['limit'];
                $limit_end = ($limit_end >= $total) ? $total : $limit_end;
            }

            if (isset($settings['pagination_type']) && $settings['pagination_type'] == 'loadmore') {
                printf(
                    '<span class="result-count">%1$s %2$s %3$s %4$s %5$s</span>',
                    esc_html__('Showing', 'auregon'),
                    '1-' . $limit_end,
                    esc_html__('of', 'auregon'),
                    $total,
                    esc_html__('results', 'auregon')
                );
            } else {
                printf(
                    '<span class="result-count">%1$s %2$s %3$s %4$s %5$s</span>',
                    esc_html__('Showing', 'auregon'),
                    $limit_start . '-' . $limit_end,
                    esc_html__('of', 'auregon'),
                    $total,
                    esc_html__('results', 'auregon')
                );
            }

            $result_count = ob_get_clean();
        }

        // Recalculate already_displayed for response (after getting total)
        $already_displayed = 0;
        if (isset($settings['pagination_type']) && $settings['pagination_type'] == 'loadmore') {
            $already_displayed = ((int)$settings['paged'] - 1) * (int)$settings['limit'];
            // Make sure we don't exceed the total
            if ($already_displayed > $total) {
                $already_displayed = $total;
            }
        }

        wp_send_json(array(
            'status' => true,
            'message' => esc_attr__('Load Successfully!', 'auregon'),
            'data' => array(
                'html' => $html,
                'pagin_html' => $pagin_html,
                'paged' => $settings['paged'],
                'posts' => $posts,
                'max' => $max,
                'total' => $total,
                'already_displayed' => $already_displayed,
                'result_count' => $result_count,
            ),
        ));
    } catch (Exception $e) {
        wp_send_json(array('status' => false, 'message' => $e->getMessage()));
    }
    die;
}

function auregon_load_more_team_grid()
{
    try {
        if (isset($_POST['nonce'])) {
            check_ajax_referer('auregon_nonce', 'nonce');
        }
        if (!isset($_POST['settings'])) {
            throw new Exception(__('Something went wrong while requesting. Please try again!', 'auregon'));
        }

        $settings = isset($_POST['settings']) ? $_POST['settings'] : null;

        if (!isset($settings['widget_type']) || $settings['widget_type'] !== 'team_grid') {
            throw new Exception(__('Invalid widget type!', 'auregon'));
        }

        $team_data = isset($settings['team_data']) ? $settings['team_data'] : [];

        // Handle team_data passed as JSON string (e.g., via AJAX with slashes)
        if (is_string($team_data)) {
            $decoded = json_decode(wp_unslash($team_data), true);
            if (is_array($decoded)) {
                $team_data = $decoded;
            }
        }

        $items_limit_setting = isset($settings['items_limit']) ? intval($settings['items_limit']) : 0;
        if ($items_limit_setting <= 0) {
            $items_limit = count($team_data);
        } else {
            $items_limit = $items_limit_setting;
        }

        // For load more, we need to calculate how many items are already displayed
        $current_page = isset($settings['paged']) ? max(1, intval($settings['paged'])) : 1;

        // If this is a filter action, always start from page 1
        $handler_click = isset($_POST['handler_click']) ? sanitize_text_field(wp_unslash($_POST['handler_click'])) : '';
        if ($handler_click === 'filter') {
            $current_page = 1;
        }

        // Calculate how many items are already displayed
        $already_displayed = ($current_page - 1) * $items_limit;

        $term_slug = isset($settings['term_slug']) ? $settings['term_slug'] : '';

        // Filter by department if term_slug is provided
        $filtered_team_data = $team_data;
        if (!empty($term_slug) && $term_slug !== '*') {
            $department_slug = ltrim($term_slug, '.');

            $filtered_team_data = array_filter($team_data, function ($item) use ($department_slug) {
                if (empty($item['department'])) {
                    return false;
                }

                $departments = is_array($item['department'])
                    ? $item['department']
                    : preg_split('/[,|;]/', $item['department']);

                if (!is_array($departments)) {
                    $departments = array($item['department']);
                }

                foreach ($departments as $department_label) {
                    if (!is_string($department_label)) {
                        continue;
                    }
                    $label = trim($department_label);
                    if ($label === '') {
                        continue;
                    }
                    $slug = sanitize_title($label);
                    if ($slug === $department_slug) {
                        return true;
                    }
                }

                return false;
            });
        }

        $total_items = count($filtered_team_data);
        $max_pages = ceil($total_items / $items_limit);

        // For load more, get the next batch of items
        $paged_team_data = array_slice($filtered_team_data, $already_displayed, $items_limit);

        // Prepare settings for template
        $template_settings = array(
            'team' => $paged_team_data,
            'img_size' => $settings['image_size'] ?? 'full',
            'pxl_animate' => $settings['pxl_animate'] ?? '',
            'col_xxl' => $settings['col_xxl'] ?? 4,
            'col_xl' => $settings['col_xl'] ?? 4,
            'col_lg' => $settings['col_lg'] ?? 3,
            'col_md' => $settings['col_md'] ?? 3,
            'col_sm' => $settings['col_sm'] ?? 2,
            'col_xs' => $settings['col_xs'] ?? 1,
        );

        ob_start();
        auregon_get_team_grid_items($paged_team_data, $template_settings);
        $html = ob_get_clean();

        wp_send_json(array(
            'status' => true,
            'message' => esc_attr__('Load Successfully!', 'auregon'),
            'data' => array(
                'html' => $html,
                'paged' => $current_page,
                'max' => $max_pages,
                'total' => $total_items,
                'already_displayed' => $already_displayed + count($paged_team_data),
            ),
        ));
    } catch (Exception $e) {
        wp_send_json(array('status' => false, 'message' => $e->getMessage()));
    }
    die;
}
