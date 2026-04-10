<?php
$html_id  = pxl_get_element_id($settings);
$title    = ! empty($settings['widget_title']) ? $settings['widget_title'] : esc_html__('AI Text Generator', 'auregon');
$messages = ! empty($settings['messages']) ? $settings['messages'] : array();

$data_messages = ! empty($messages) ? wp_json_encode($messages) : '[]';
?>

<div id="pxl-<?php echo esc_attr($html_id); ?>" class="pxl-message-widget">
	<div class="chat-container">
		<div class="window-controls">
			<div class="control-dot red"></div>
			<div class="control-dot yellow"></div>
			<div class="control-dot green"></div>
		</div>

		<h2 class="title"><?php echo esc_html($title); ?></h2>

		<div class="messages-wrapper">
			<div class="sliding-content"
				data-messages='<?php echo esc_attr($data_messages); ?>'></div>
		</div>
	</div>
</div>