<?php
$rotate_speed = !empty($settings['rotate_speed']['size']) ? $settings['rotate_speed']['size'] : '';
$globe_color  = !empty($settings['globe_color']) ? $settings['globe_color'] : '';
$arc_color    = !empty($settings['arc_color']) ? $settings['arc_color'] : '';
$cloud_color  = !empty($settings['cloud_color']) ? $settings['cloud_color'] : '';
$dot_color    = !empty($settings['dot_color']) ? $settings['dot_color'] : '';
?>
<div class="pxl-globe BlogBodyRow BlogGlobe"
	data-map-img="<?php echo esc_url(get_template_directory_uri() . '/assets/img/world_alpha_mini.jpg'); ?>"
	data-rotate-speed="<?php echo esc_attr($rotate_speed); ?>"
	data-globe-color="<?php echo esc_attr($globe_color); ?>"
	data-arc-color="<?php echo esc_attr($arc_color); ?>"
	data-cloud-color="<?php echo esc_attr($cloud_color); ?>"
	data-dot-color="<?php echo esc_attr($dot_color); ?>">
	<canvas id="myCanvas"></canvas>
</div>