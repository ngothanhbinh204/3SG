<?php
$editor_content = $widget->get_settings_for_display('text_ed');
$editor_content = $widget->parse_text_editor($editor_content);
$sg_post_title_text = auregon()->get_theme_opt('custom_ptitle_desc');
$is_page_title_context = !empty($GLOBALS['auregon_rendering_page_title']);

?>
<div class="pxl-text-editor <?php echo esc_attr($settings['style_hv']); ?>">
	<div class="pxl-item--inner <?php echo esc_attr($settings['pxl_animate']); ?>" data-wow-delay="<?php echo esc_attr($settings['pxl_animate_delay']); ?>ms">
		<?php if ($is_page_title_context && !empty($sg_post_title_text)) { ?>
			<?php echo pxl_print_html($sg_post_title_text); ?>
		<?php } else { ?>
			<?php echo wp_kses_post($editor_content); ?>
		<?php } ?>
	</div>
</div>