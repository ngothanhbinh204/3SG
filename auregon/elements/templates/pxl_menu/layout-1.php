<?php
$p_menu = auregon()->get_page_opt('p_menu');
if (!empty($p_menu)) {
    $settings['menu'] = $p_menu;
}
$menu_item_icon = '';
if (!empty($settings['pxl_icon']['value'])) {
    $menu_item_icon = $settings['pxl_icon']['value'];
}

if (!empty($settings['menu'])) { ?>
    <div class="pxl-nav-menu pxl-nav-menu1 <?php echo esc_attr($settings['menu_mega_type'] . ' ' . $settings['menu_stype'] . ' ' . 'pxl-nav-' . $settings['menu_type'] . ' ' . $settings['hover_active_style'] . ' ' . $settings['sub_show_effect'] . ' ' . $settings['pxl_animate']); ?> <?php echo esc_attr($settings['hover_active_style_sub']); ?>" data-wow-delay="<?php echo esc_attr($settings['pxl_animate_delay']); ?>ms">
        <?php wp_nav_menu(
            array(
                'theme_location' => 'primary',
                'menu_class' => 'pxl-menu-primary clearfix',
                'walker'     => class_exists('PXL_Mega_Menu_Walker') ? new PXL_Mega_Menu_Walker : '',
                'link_before'     => '<span class="pxl-menu-item-text">',
                'link_after'      => '<svg class="pxl-hide" xmlns="http://www.w3.org/2000/svg" width="9" height="5" viewBox="0 0 9 5" fill="none">
  <path d="M4.05124 4.69322C3.9545 4.69322 3.85899 4.67478 3.77169 4.63925C3.6844 4.60373 3.60754 4.55201 3.54675 4.4879L0.14161 0.896213C0.0352163 0.782079 -0.0139389 0.636756 0.0048475 0.49189C0.0236339 0.347024 0.10884 0.214348 0.241913 0.122753C0.374986 0.0311584 0.545146 -0.0119361 0.71534 0.00285379C0.885533 0.0176437 1.04198 0.08912 1.1506 0.201718L4.05124 3.26122L6.95188 0.201718C7.06051 0.0891202 7.21695 0.0176439 7.38715 0.00285404C7.55734 -0.0119358 7.7275 0.0311587 7.86057 0.122753C7.99364 0.214348 8.07885 0.347024 8.09764 0.49189C8.11642 0.636756 8.06727 0.782079 7.96088 0.896213L4.55574 4.4879C4.49494 4.55201 4.41808 4.60373 4.33079 4.63925C4.2435 4.67478 4.14798 4.69322 4.05124 4.69322Z" fill="black"/>
</svg><span class="pxl-item-menu-icon pxl-hide ' . $menu_item_icon . '"></span></span>',
                'menu'        => wp_get_nav_menu_object($settings['menu'])
            )
        ); ?>
        <?php if ($settings['hover_active_style'] == 'fr-style-divider') : ?>
            <div class="pxl-divider-move"></div>
        <?php endif; ?>
    </div>
<?php } elseif (has_nav_menu('primary')) { ?>
    <div class="pxl-nav-menu pxl-nav-menu1 <?php echo esc_attr($settings['menu_mega_type'] . ' ' . $settings['menu_stype'] . ' ' . 'pxl-nav-' . $settings['menu_type'] . ' ' . $settings['hover_active_style'] . ' ' . $settings['sub_show_effect']); ?> <?php echo esc_attr($settings['hover_active_style_sub']); ?>">
        <?php $attr_menu = array(
            'theme_location' => 'primary',
            'menu_class' => 'pxl-menu-primary clearfix',
            'link_before'     => '<span class="pxl-menu-item-text">',
            'link_after'      => '<svg class="pxl-hide" xmlns="http://www.w3.org/2000/svg" width="9" height="5" viewBox="0 0 9 5" fill="none">
  <path d="M4.05124 4.69322C3.9545 4.69322 3.85899 4.67478 3.77169 4.63925C3.6844 4.60373 3.60754 4.55201 3.54675 4.4879L0.14161 0.896213C0.0352163 0.782079 -0.0139389 0.636756 0.0048475 0.49189C0.0236339 0.347024 0.10884 0.214348 0.241913 0.122753C0.374986 0.0311584 0.545146 -0.0119361 0.71534 0.00285379C0.885533 0.0176437 1.04198 0.08912 1.1506 0.201718L4.05124 3.26122L6.95188 0.201718C7.06051 0.0891202 7.21695 0.0176439 7.38715 0.00285404C7.55734 -0.0119358 7.7275 0.0311587 7.86057 0.122753C7.99364 0.214348 8.07885 0.347024 8.09764 0.49189C8.11642 0.636756 8.06727 0.782079 7.96088 0.896213L4.55574 4.4879C4.49494 4.55201 4.41808 4.60373 4.33079 4.63925C4.2435 4.67478 4.14798 4.69322 4.05124 4.69322Z" fill="black"/>
</svg></span><span class="pxl-item-menu-icon pxl-hide ' . $menu_item_icon . '"></span></span>',
            'walker'         => class_exists('PXL_Mega_Menu_Walker') ? new PXL_Mega_Menu_Walker : '',
        );
        wp_nav_menu($attr_menu); ?>
        <?php if ($settings['hover_active_style'] == 'fr-style-divider') : ?>
            <div class="pxl-divider-move"></div>
        <?php endif; ?>
    </div>
<?php } ?>