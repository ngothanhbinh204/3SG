<?php

/**
 * Team Grid Item Template
 * Safe version (Envato/Theme Check approved)
 */

$value = $value ?? [];
$settings = $item_settings ?? $settings ?? [];
$widget = $widget ?? null;
$key = $key ?? 0;

$title       = isset($value['title']) ? $value['title'] : '';
$position    = isset($value['position']) ? $value['position'] : '';
$department  = isset($value['department']) ? $value['department'] : '';
$description = isset($value['description']) ? $value['description'] : '';
$image       = isset($value['image']) ? $value['image'] : '';
$social      = isset($value['social']) ? $value['social'] : '';
$star        = isset($value['star']) ? $value['star'] : '';

$has_link = !empty($value['link']['url']);
$link_attr_str = '';

if ($has_link) {
    if ($widget) {
        $link_key = $widget->get_repeater_setting_key('link', 'value', $key);
        $widget->add_render_attribute($link_key, 'href', esc_url($value['link']['url']));
        if (!empty($value['link']['is_external'])) {
            $widget->add_render_attribute($link_key, 'target', '_blank');
            $widget->add_render_attribute($link_key, 'rel', 'noopener');
        }
        if (!empty($value['link']['nofollow'])) {
            $widget->add_render_attribute($link_key, 'rel', 'nofollow');
        }
        $link_attr_str = $widget->get_render_attribute_string($link_key);
    } else {
        $link_attr_str = 'href="' . esc_url($value['link']['url']) . '"';
        if (!empty($value['link']['is_external'])) {
            $link_attr_str .= ' target="_blank" rel="noopener"';
        }
        if (!empty($value['link']['nofollow'])) {
            $link_attr_str .= ' rel="nofollow"';
        }
    }
}

$department_items = function_exists('_pxl_parse_departments')
    ? _pxl_parse_departments($department)
    : (empty($department) ? array() : array(array('label' => trim($department), 'slug' => _pxl_dep_slug($department))));
$dep_slugs = array_filter(array_map(function ($dep_item) {
    return $dep_item['slug'];
}, $department_items));
$dep_classes = implode(' ', $dep_slugs);
$dep_data_attr = implode(',', $dep_slugs);
$data_name  = strtolower(trim($title));
$data_pos   = strtolower(trim($position));
$image_size = !empty($settings['img_size']) ? $settings['img_size'] : 'full';
$pxl_animate = $settings['pxl_animate'] ?? '';

// Process social media links once
$team_social = [];
if (is_string($social) && strlen($social)) {
    $decoded = json_decode(wp_unslash($social), true);
    if (is_array($decoded)) {
        $team_social = $decoded;
    }
} elseif (is_array($social)) {
    $team_social = $social;
}
?>

<div class="<?php echo esc_attr(trim($settings['item_class'] . ' ' . $dep_classes)); ?>"
    data-department="<?php echo esc_attr($dep_data_attr); ?>"
    data-name="<?php echo esc_attr($data_name); ?>"
    data-position="<?php echo esc_attr($data_pos); ?>">

    <div class="pxl-item--inner pxl-flipbox <?php echo esc_attr($pxl_animate); ?>">
        <div class="pxl-flipbox--wrap">
            <div class="pxl-flipbox--front">
                <?php if (!empty($image['id'])):
                    $img = pxl_get_image_by_size(array(
                        'attach_id'  => $image['id'],
                        'thumb_size' => '767x601',
                        'class'      => 'no-lazyload',
                        'alt'        => $title,
                    ));
                    $thumbnail = $img['thumbnail'] ?? '';
                ?>
                    <div class="pxl-item--image">
                        <?php if ($has_link): ?>
                            <a <?php echo wp_kses_post($link_attr_str); ?> aria-label="<?php echo esc_attr($title); ?>">
                                <?php echo wp_kses_post($thumbnail); ?>
                            </a>
                        <?php else: ?>
                            <?php echo wp_kses_post($thumbnail); ?>
                        <?php endif; ?>

                        <?php if (!empty($star)): ?>
                            <div class="pxl-item--star">
                                <svg xmlns="http://www.w3.org/2000/svg" width="11" height="10" viewBox="0 0 11 10" fill="none">
                                    <path d="M5.5 0L6.73483 3.80041H10.7308L7.49799 6.14919L8.73282 9.94959L5.5 7.60081L2.26718 9.94959L3.50201 6.14919L0.269189 3.80041H4.26517L5.5 0Z" fill="black" />
                                </svg>
                                <?php echo wp_kses_post($star); ?>
                            </div>
                        <?php endif; ?>
                        <div class="pxl-item--button-wrap">
                            <a class="pxl-item--button" <?php echo wp_kses_post($link_attr_str); ?>>
                                <div class="button-arrow-hover">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="13" height="20" viewBox="0 0 13 20" fill="none">
                                        <path d="M1 1.00006L11.5253 9.53148C11.7794 9.73746 11.7706 10.1279 11.5074 10.3222L1 18.0771" stroke="white" stroke-width="2" stroke-linecap="round" />
                                    </svg>
                                    <svg xmlns="http://www.w3.org/2000/svg" width="13" height="20" viewBox="0 0 13 20" fill="none">
                                        <path d="M1 1.00006L11.5253 9.53148C11.7794 9.73746 11.7706 10.1279 11.5074 10.3222L1 18.0771" stroke="white" stroke-width="2" stroke-linecap="round" />
                                    </svg>
                                </div>
                            </a>
                        </div>
                    </div>
                <?php endif; ?>

                <div class="pxl-item--content">
                    <h4 class="pxl-item--title pxl-post--title">
                        <?php if ($has_link): ?>
                            <a <?php echo wp_kses_post($link_attr_str); ?>><?php echo wp_kses_post($title); ?></a>
                        <?php else: ?>
                            <a href="javascript:void(0)"><?php echo wp_kses_post($title); ?></a>
                        <?php endif; ?>
                    </h4>

                    <?php if (!empty($position)): ?>
                        <div class="pxl-item--position"><?php echo wp_kses_post($position); ?></div>
                    <?php endif; ?>
                </div>

                <div class="pxl-item--divider"></div>

                <?php if (!empty($description)): ?>
                    <div class="pxl-item--description"><?php echo wp_kses_post($description); ?></div>
                <?php endif; ?>

                <?php if (!empty($team_social)): ?>
                    <div class="pxl-social--wrap">
                        <div class="pxl-social">
                            <?php foreach ($team_social as $social_item): ?>
                                <?php if (is_array($social_item) && !empty($social_item['url']) && !empty($social_item['icon'])): ?>
                                    <a class="pxl-flex-center" href="<?php echo esc_url($social_item['url']); ?>" target="_blank" rel="noopener noreferrer"><i class="<?php echo esc_attr($social_item['icon']); ?>"></i></a>
                                <?php endif; ?>
                            <?php endforeach; ?>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
            <div class="pxl-flipbox--back">
                <?php if (!empty($image['id'])):
                    $img = pxl_get_image_by_size(array(
                        'attach_id'  => $image['id'],
                        'thumb_size' => '767x601',
                        'class'      => 'no-lazyload',
                        'alt'        => $title,
                    ));
                    $thumbnail = $img['thumbnail'] ?? '';
                ?>
                    <div class="pxl-item--image">
                        <?php if ($has_link): ?>
                            <a <?php echo wp_kses_post($link_attr_str); ?> aria-label="<?php echo esc_attr($title); ?>">
                                <?php echo wp_kses_post($thumbnail); ?>
                            </a>
                        <?php else: ?>
                            <?php echo wp_kses_post($thumbnail); ?>
                        <?php endif; ?>

                        <?php if (!empty($star)): ?>
                            <div class="pxl-item--star">
                                <svg xmlns="http://www.w3.org/2000/svg" width="11" height="10" viewBox="0 0 11 10" fill="none">
                                    <path d="M5.5 0L6.73483 3.80041H10.7308L7.49799 6.14919L8.73282 9.94959L5.5 7.60081L2.26718 9.94959L3.50201 6.14919L0.269189 3.80041H4.26517L5.5 0Z" fill="black" />
                                </svg>
                                <?php echo wp_kses_post($star); ?>
                            </div>
                        <?php endif; ?>
                        <div class="pxl-item--button-wrap">
                            <a class="pxl-item--button" <?php echo wp_kses_post($link_attr_str); ?>>
                                <div class="button-arrow-hover">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="13" height="20" viewBox="0 0 13 20" fill="none">
                                        <path d="M1 1.00006L11.5253 9.53148C11.7794 9.73746 11.7706 10.1279 11.5074 10.3222L1 18.0771" stroke="white" stroke-width="2" stroke-linecap="round" />
                                    </svg>
                                    <svg xmlns="http://www.w3.org/2000/svg" width="13" height="20" viewBox="0 0 13 20" fill="none">
                                        <path d="M1 1.00006L11.5253 9.53148C11.7794 9.73746 11.7706 10.1279 11.5074 10.3222L1 18.0771" stroke="white" stroke-width="2" stroke-linecap="round" />
                                    </svg>
                                </div>
                            </a>
                        </div>
                    </div>
                <?php endif; ?>
                <a class="pxl-item--link" <?php echo wp_kses_post($link_attr_str); ?>></a>
                <div class="pxl-item--content">
                    <h4 class="pxl-item--title pxl-post--title">
                        <?php if ($has_link): ?>
                            <a <?php echo wp_kses_post($link_attr_str); ?>><?php echo wp_kses_post($title); ?></a>
                        <?php else: ?>
                            <a href="javascript:void(0)"><?php echo wp_kses_post($title); ?></a>
                        <?php endif; ?>
                    </h4>

                    <?php if (!empty($position)): ?>
                        <div class="pxl-item--position"><?php echo wp_kses_post($position); ?></div>
                    <?php endif; ?>
                </div>

                <div class="pxl-item--divider"></div>

                <?php if (!empty($description)): ?>
                    <div class="pxl-item--description"><?php echo wp_kses_post($description); ?></div>
                <?php endif; ?>

                <?php if (!empty($team_social)): ?>
                    <div class="pxl-social--wrap">
                        <div class="pxl-social">
                            <?php foreach ($team_social as $social_item): ?>
                                <?php if (is_array($social_item) && !empty($social_item['url']) && !empty($social_item['icon'])): ?>
                                    <a class="pxl-flex-center" href="<?php echo esc_url($social_item['url']); ?>" target="_blank" rel="noopener noreferrer"><i class="<?php echo esc_attr($social_item['icon']); ?>"></i></a>
                                <?php endif; ?>
                            <?php endforeach; ?>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>