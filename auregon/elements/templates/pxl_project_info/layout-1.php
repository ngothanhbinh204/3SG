<?php
// Get current post ID
$post_id = get_the_ID() ?: (isset($GLOBALS['post']) ? $GLOBALS['post']->ID : 0);

// Initialize variables
$categories = array();
$client = '';
$date = '';

if ($post_id) {
    // Get portfolio category
    $categories = get_the_terms($post_id, 'portfolio-category');
    if (is_wp_error($categories) || empty($categories)) {
        $categories = array();
    }

    // Get client from post author
    $author = get_userdata(get_post_field('post_author', $post_id));
    if ($author) {
        $client = $author->display_name;
    }

    // Get date
    $date = get_the_date('', $post_id);
}
?>
<div class="pxl-project-info2">
    <?php if (!empty($settings['items']) && is_array($settings['items'])) : ?>
        <?php foreach ($settings['items'] as $item) :
            $label = !empty($item['label']) ? $item['label'] : '';
            $content = !empty($item['content']) ? $item['content'] : '';

            if (empty($label) && empty($content)) {
                continue;
            }
        ?>
            <div class="pxl--item">
                <?php if (!empty($label)) : ?>
                    <label><?php echo esc_html($label); ?></label>
                <?php endif; ?>
                <?php if (!empty($content)) : ?>
                    <span><?php echo pxl_print_html($content); ?></span>
                <?php endif; ?>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>

    <?php if (!empty($settings['show_category']) && $settings['show_category'] == 'true' && !empty($categories)) : ?>
        <div class="pxl-item--category pxl--item">
            <label><?php echo esc_html__('Category', 'auregon'); ?></label>
            <span>
                <?php
                $category_links = array();
                foreach ($categories as $category) {
                    $term_link = get_term_link($category);
                    if (!is_wp_error($term_link) && !empty($term_link)) {
                        $category_links[] = '<a href="' . esc_url($term_link) . '" class="pxl-category-link">' . esc_html($category->name) . '</a>';
                    } elseif (!empty($category->name)) {
                        $category_links[] = esc_html($category->name);
                    }
                }
                if (!empty($category_links)) {
                    echo implode(', ', $category_links);
                }
                ?>
            </span>
        </div>
    <?php endif; ?>

    <?php if (!empty($settings['show_client']) && $settings['show_client'] == 'true' && !empty($client)) : ?>
        <div class="pxl-item--client pxl--item">
            <label><?php echo esc_html__('Client', 'auregon'); ?></label>
            <span><?php echo esc_html($client); ?></span>
        </div>
    <?php endif; ?>

    <?php if (!empty($settings['show_date']) && $settings['show_date'] == 'true' && !empty($date)) : ?>
        <div class="pxl-item--date pxl--item">
            <label><?php echo esc_html__('Start Date', 'auregon'); ?></label>
            <span><?php echo esc_html($date); ?></span>
        </div>
    <?php endif; ?>
</div>