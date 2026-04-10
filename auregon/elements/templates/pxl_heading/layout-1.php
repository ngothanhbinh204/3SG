<?php
$html_id = pxl_get_element_id($settings);
$editor_title = $widget->get_settings_for_display('title');
if (!empty($editor_title)) {
	$editor_title = $widget->parse_text_editor($editor_title);
}
$sg_post_title = auregon()->get_theme_opt('sg_post_title', 'default');
$sg_post_title_text = auregon()->get_theme_opt('sg_post_title_text');

$sg_product_ptitle = auregon()->get_theme_opt('sg_product_ptitle', 'default');
$sg_product_ptitle_text = auregon()->get_theme_opt('sg_product_ptitle_text');

$sg_service_title = auregon()->get_theme_opt('sg_service_title', 'default');
$sg_service_title_text = auregon()->get_theme_opt('sg_service_title_text');

$sg_portfolio_title = auregon()->get_theme_opt('sg_portfolio_title', 'default');
$sg_portfolio_title_text = auregon()->get_theme_opt('sg_portfolio_title_text');

?>

<div id="pxl-<?php echo esc_attr($html_id) ?>" class="pxl-heading <?php echo esc_attr($settings['sub_title_style']); ?>-style <?php if (!empty($settings['highlight_text_image']['id'])) {
																																	echo 'highlight-text-image';
																																} ?>">
	<div class="pxl-heading--inner">
		<?php if (!empty($settings['sub_title'])) : ?>
			<div class="pxl-item--subtitle <?php echo esc_attr($settings['sub_title_style'] . ' ' . $settings['pxl_animate_sub'] . ' ' . $settings['sub_title_style_icon']); ?>" data-wow-delay="<?php echo esc_attr($settings['pxl_animate_delay_sub']); ?>ms">
				<?php if ((($settings['sub_title_style'] == 'px-sub-title-5' && $settings['sub_title_style_icon'] == 'left') || ($settings['sub_title_style'] == 'px-sub-title-5' && $settings['sub_title_style_icon'] == 'center'))) : ?>
					<svg xmlns="http://www.w3.org/2000/svg" width="132" height="20" viewBox="0 0 132 20" fill="none">
						<g clip-path="url(#clip0_4_10420)">
							<path d="M0.1875 9.5H118.188V10.5H0.1875V9.5Z" fill="url(#paint0_linear_4_10420)" />
							<g filter="url(#filter0_f_4_10420)">
								<path d="M121.844 4.34315L116.188 10L121.844 15.6569L127.501 10L121.844 4.34315Z" fill="#F4F4FE" />
							</g>
							<path d="M121.844 4.34315L116.188 10L121.844 15.6569L127.501 10L121.844 4.34315Z" fill="#F4F4FE" />
						</g>
						<defs>
							<filter id="filter0_f_4_10420" x="112.188" y="0.34314" width="19.3145" height="19.3137" filterUnits="userSpaceOnUse" color-interpolation-filters="sRGB">
								<feFlood flood-opacity="0" result="BackgroundImageFix" />
								<feBlend mode="normal" in="SourceGraphic" in2="BackgroundImageFix" result="shape" />
								<feGaussianBlur stdDeviation="2" result="effect1_foregroundBlur_4_10420" />
							</filter>
							<linearGradient id="paint0_linear_4_10420" x1="118.188" y1="10" x2="0.1875" y2="10" gradientUnits="userSpaceOnUse">
								<stop stop-color="#F4F4FE" />
								<stop offset="1" stop-color="#F4F4FE" stop-opacity="0" />
							</linearGradient>
							<clipPath id="clip0_4_10420">
								<rect width="132" height="20" fill="white" />
							</clipPath>
						</defs>
					</svg>
				<?php endif; ?>
				<span class="pxl-item--subtext">
					<?php if (!empty($settings['sub_title_number']) && $settings['sub_title_style'] == 'px-sub-title-number') : ?>
						<i class="pxl-item--number pxl-mr-10 pxl-pr-60"><?php echo pxl_print_html($settings['sub_title_number']); ?></i>
					<?php endif; ?>
					<?php echo esc_attr($settings['sub_title']); ?>
				</span>
				<?php if (($settings['sub_title_style'] == 'px-sub-title-5' && $settings['sub_title_style_icon'] == 'right') || ($settings['sub_title_style'] == 'px-sub-title-5' && $settings['sub_title_style_icon'] == 'center')) : ?>
					<svg xmlns="http://www.w3.org/2000/svg" width="132" height="20" viewBox="0 0 132 20" fill="none">
						<g clip-path="url(#clip0_4_10425)">
							<path d="M131.812 9.5H13.8125V10.5H131.812V9.5Z" fill="url(#paint0_linear_4_10425)" />
							<g filter="url(#filter0_f_4_10425)">
								<path d="M10.1556 4.34315L15.8125 10L10.1556 15.6569L4.49879 10L10.1556 4.34315Z" fill="#F4F4FE" />
							</g>
							<path d="M10.1556 4.34315L15.8125 10L10.1556 15.6569L4.49879 10L10.1556 4.34315Z" fill="#F4F4FE" />
						</g>
						<defs>
							<filter id="filter0_f_4_10425" x="0.498047" y="0.34314" width="19.3145" height="19.3137" filterUnits="userSpaceOnUse" color-interpolation-filters="sRGB">
								<feFlood flood-opacity="0" result="BackgroundImageFix" />
								<feBlend mode="normal" in="SourceGraphic" in2="BackgroundImageFix" result="shape" />
								<feGaussianBlur stdDeviation="2" result="effect1_foregroundBlur_4_10425" />
							</filter>
							<linearGradient id="paint0_linear_4_10425" x1="13.8125" y1="10" x2="131.812" y2="10" gradientUnits="userSpaceOnUse">
								<stop stop-color="#F4F4FE" />
								<stop offset="1" stop-color="#F4F4FE" stop-opacity="0" />
							</linearGradient>
							<clipPath id="clip0_4_10425">
								<rect width="132" height="20" fill="white" transform="matrix(-1 0 0 1 132 0)" />
							</clipPath>
						</defs>
					</svg>
				<?php endif; ?>
			</div>
		<?php endif; ?>

		<<?php echo esc_attr($settings['title_tag']); ?> class="pxl-item--title <?php echo esc_attr($settings['style_outline_loader']); ?> <?php echo esc_attr($settings['h_title_style'] . ' ' . $settings['highlight_style']); ?> <?php if ($settings['pxl_animate'] !== 'wow letter') {
																																																										echo esc_attr($settings['pxl_animate']);
																																																									} ?>" data-wow-delay="<?php echo esc_attr($settings['pxl_animate_delay']); ?>ms">
			<?php if (is_singular('post') && $sg_post_title == 'custom_text' && !empty($sg_post_title_text) && $settings['source_type'] == 'title') { ?>
				<?php echo pxl_print_html($sg_post_title_text); ?>

			<?php } elseif (is_singular('portfolio') && $sg_portfolio_title == 'custom_text' && !empty($sg_portfolio_title_text) && $settings['source_type'] == 'title') { ?>
				<?php echo pxl_print_html($sg_portfolio_title_text); ?>

			<?php } elseif (is_singular('service') && $sg_service_title == 'custom_text' && !empty($sg_service_title_text) && $settings['source_type'] == 'title') { ?>
				<?php echo pxl_print_html($sg_service_title_text); ?>

			<?php } elseif (is_singular('product') && $sg_product_ptitle == 'custom_text' && !empty($sg_product_ptitle_text) && $settings['source_type'] == 'title') { ?>
				<?php echo pxl_print_html($sg_product_ptitle_text); ?>

			<?php } else { ?>
				<?php if ($settings['source_type'] == 'text' && !empty($editor_title)) {
					if ($settings['h_title_style'] == 'style-outline') { ?>
						<span class="pxl-text-line-backdrop">
							<span><?php echo wp_kses_post($editor_title); ?></span>
							<svg class="svg-text-line" aria-hidden="true" focusable="false">
								<defs>
									<linearGradient id="svg-text-line-gradient-<?php echo esc_attr($html_id); ?>" x1="0%" y1="0%" x2="100%" y2="0%">
										<stop offset="0%" stop-color="var(--gradient-color-to)" />
										<stop offset="50%" stop-color="var(--gradient-color-center, var(--gradient-color-from))" />
										<stop offset="100%" stop-color="var(--gradient-color-from)" />
									</linearGradient>
								</defs>
								<text stroke-width="1" dominant-baseline="middle" text-anchor="middle" x="50%" y="50%" fill="none" stroke="url(#svg-text-line-gradient-<?php echo esc_attr($html_id); ?>)"><?php echo wp_kses_post($editor_title); ?></text>
							</svg>
						</span>
				<?php } else {
						echo wp_kses_post($editor_title);
					}
				} elseif ($settings['source_type'] == 'title') {
					$titles = auregon()->page->get_title();
					if (!empty($_GET['blog_title'])) {
						$blog_title = $_GET['blog_title'];
						$custom_title = explode('_', $blog_title);
						foreach ($custom_title as $index => $value) {
							$arr_str_b[$index] = $value;
						}
						$str = implode(' ', $arr_str_b);
						echo wp_kses_post($str);
					} else {
						pxl_print_html($titles['title']);
					}
				} ?>
			<?php } ?>
		</<?php echo esc_attr($settings['title_tag']); ?>>

	</div>
</div>