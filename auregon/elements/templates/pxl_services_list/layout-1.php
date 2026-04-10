<?php
/**
 * Services List Layout 1
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit; // Exit if accessed directly
}

$settings = $widget->get_settings_for_display();
$active_item = !empty($settings['active_item']) ? intval($settings['active_item']) : 1;

// Query arguments
$args = array(
    'post_type' => 'service',
    'post_status' => 'publish',
    'posts_per_page' => !empty($settings['limit']) ? intval($settings['limit']) : 8,
    'orderby' => !empty($settings['orderby']) ? sanitize_text_field($settings['orderby']) : 'date',
    'order' => !empty($settings['order']) ? strtoupper(sanitize_text_field($settings['order'])) : 'DESC',
);

// Validate order values
$allowed_orderby = array('date', 'ID', 'author', 'title', 'menu_order', 'rand');
if (!in_array($args['orderby'], $allowed_orderby, true)) {
    $args['orderby'] = 'date';
}

$allowed_order = array('ASC', 'DESC');
if (!in_array($args['order'], $allowed_order, true)) {
    $args['order'] = 'DESC';
}

// Handle post selection
$select_post_by = isset($settings['select_post_by']) ? $settings['select_post_by'] : 'term_selected';

if ($select_post_by === 'term_selected' && !empty($settings['service_cat'])) {
    $service_cat = is_array($settings['service_cat']) ? $settings['service_cat'] : array($settings['service_cat']);
    $service_cat = array_map('intval', $service_cat);
    $service_cat = array_filter($service_cat);
    
    if (!empty($service_cat)) {
        $args['tax_query'] = array(
            array(
                'taxonomy' => 'service-category',
                'field' => 'term_id',
                'terms' => $service_cat,
            ),
        );
    }
    
    if (!empty($settings['exclude_service_ids'])) {
        $exclude_ids = is_array($settings['exclude_service_ids']) ? $settings['exclude_service_ids'] : array($settings['exclude_service_ids']);
        $exclude_ids = array_map('intval', $exclude_ids);
        $exclude_ids = array_filter($exclude_ids);
        
        if (!empty($exclude_ids)) {
            $args['post__not_in'] = $exclude_ids;
        }
    }
} elseif ($select_post_by === 'post_selected' && !empty($settings['service_ids'])) {
    $service_ids = is_array($settings['service_ids']) ? $settings['service_ids'] : array($settings['service_ids']);
    $service_ids = array_map('intval', $service_ids);
    $service_ids = array_filter($service_ids);
    
    if (!empty($service_ids)) {
        $args['post__in'] = $service_ids;
    }
}

// Query services - get more posts to ensure we have enough categories
$args['posts_per_page'] = -1; // Get all posts to collect all categories
$services_query = new WP_Query($args);

// Collect unique categories from all services
$unique_categories = array();
if ($services_query->have_posts()) {
    while ($services_query->have_posts()) {
        $services_query->the_post();
        $categories = get_the_terms(get_the_ID(), 'service-category');
        
        if (!empty($categories) && !is_wp_error($categories)) {
            foreach ($categories as $category) {
                // Use term_id as key to avoid duplicates
                if (!isset($unique_categories[$category->term_id])) {
                    $unique_categories[$category->term_id] = array(
                        'name' => $category->name,
                        'slug' => $category->slug,
                        'term_id' => $category->term_id,
                        'url' => get_term_link($category->term_id, 'service-category')
                    );
                }
            }
        }
    }
    wp_reset_postdata();
}

// Apply limit
$limit = !empty($settings['limit']) ? intval($settings['limit']) : 8;
$unique_categories = array_slice($unique_categories, 0, $limit);

if (!empty($unique_categories)) :
    $item_index = 0;
    $total_categories = count($unique_categories);
    // Validate active_item to ensure it doesn't exceed total categories
    if ($active_item > $total_categories) {
        $active_item = 1;
    }
    ?>
    <div class="pxl-services-list layout-1">
        <?php foreach ($unique_categories as $category) : 
            $item_index++;
            $is_active = ($item_index === $active_item) ? 'active' : '';
        ?>
        <a href="<?php echo esc_url($category['url']); ?>" class="pxl-service-item <?php echo esc_attr($is_active); ?>">
            <span class="service-title"><?php echo esc_html($category['name']); ?></span>
        </a>
        <?php endforeach; ?>
    </div>
    <?php
else :
    ?>
    <div class="pxl-services-list no-services">
        <p><?php esc_html_e('No categories found.', 'auregon'); ?></p>
    </div>
    <?php
endif;
?>
