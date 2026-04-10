<?php

//Custom products layout on archive page
add_filter('loop_shop_columns', 'auregon_loop_shop_columns', 20);
function auregon_loop_shop_columns()
{
	$columns = isset($_GET['product-column']) ? sanitize_text_field($_GET['product-column']) : auregon()->get_theme_opt('products_columns', 3);
	return $columns;
}

// Change number of products that are displayed per page (shop page)
add_filter('loop_shop_per_page', 'auregon_loop_shop_per_page', 20);
function auregon_loop_shop_per_page($limit)
{
	$limit = isset($_GET['product-limit']) ? sanitize_text_field($_GET['product-limit']) : auregon()->get_theme_opt('product_per_page', 9);
	return $limit;
}

if (!function_exists('auregon_woocommerce_catalog_result')) {
	// remove

	// add back
	add_action('woocommerce_before_shop_loop', 'auregon_woocommerce_catalog_result', 20);
	add_action('auregon_woocommerce_catalog_ordering', 'woocommerce_catalog_ordering');
	add_action('auregon_woocommerce_result_count', 'woocommerce_result_count');
	function auregon_woocommerce_catalog_result()
	{
		$columns = isset($_GET['col']) ? sanitize_text_field($_GET['col']) : auregon()->get_theme_opt('products_columns', '2');
		$display_type = isset($_GET['type']) ? sanitize_text_field($_GET['type']) : auregon()->get_theme_opt('shop_display_type', 'grid');
		$active_grid = 'active';
		$active_list = '';
		if ($display_type == 'list') {
			$active_list = $display_type == 'list' ? 'active' : '';
			$active_grid = '';
		}
?>
		<div class="pxl-shop-topbar-wrap ">
			<div class="text-heading number-result">
				<?php do_action('auregon_woocommerce_result_count'); ?>
			</div>
			<div class="pxl-view-layout-wrap ">
				<div class="woocommerce-topbar-ordering">
					<?php woocommerce_catalog_ordering(); ?>
				</div>
			</div>
		</div>
	<?php
	}
}

add_action('woocommerce_thankyou', 'add_custom_order_meta_to_thank_you', 20);
function add_custom_order_meta_to_thank_you($order_id)
{
	$order = wc_get_order($order_id);
	$custom_meta = $order->get_meta('_your_custom_meta_key');

	if ($custom_meta) {
		echo '<p>Custom Meta: ' . esc_html($custom_meta) . '</p>';
	}
}

add_action('woocommerce_thankyou', 'custom_thank_you_message', 20);
function custom_thank_you_message($order_id)
{
	$order = wc_get_order($order_id);
	echo '<p>Thank you for your order!</p>';
	echo '<p>Your order number is: ' . $order->get_order_number() . '</p>';
}

function utero_wc_cart_totals_shipping_method_label($method)
{
	$label     = $method->get_label();
	$has_cost  = 0 < $method->cost;
	$hide_cost = ! $has_cost && in_array($method->get_method_id(), array('free_shipping', 'local_pickup'), true);

	if ($has_cost && ! $hide_cost) {
		if (WC()->cart->display_prices_including_tax()) {
			$label .= ' (' . wc_price($method->cost + $method->get_shipping_tax()) . ')';
			if ($method->get_shipping_tax() > 0 && ! wc_prices_include_tax()) {
				$label .= ' <small class="tax_label">' . WC()->countries->inc_tax_or_vat() . '</small>';
			}
		} else {
			$label .= ' (' . wc_price($method->cost) . ')';
			if ($method->get_shipping_tax() > 0 && wc_prices_include_tax()) {
				$label .= ' <small class="tax_label">' . WC()->countries->ex_tax_or_vat() . '</small>';
			}
		}
	}

	return apply_filters('woocommerce_cart_shipping_method_full_label', $label, $method);
}

add_filter('wc_get_template', 'auregon_wc_update_get_template', 10, 5);
function auregon_wc_update_get_template($template, $template_name, $args, $template_path, $default_path)
{
	switch ($template_name) {
		case 'cart/cart-totals.php':
			$template = get_template_directory() . '/' . WC()->template_path() . 'cart/pxl-cart-totals.php';
			break;
		case 'cart/cart.php':
			$template = get_template_directory() . '/' . WC()->template_path() . 'cart/pxl-cart-content.php';
			break;
		case 'cart/cart-shipping.php':
			$template = get_template_directory() . '/' . WC()->template_path() . 'cart/pxl-cart-shipping.php';
			break;
		case 'checkout/thankyou.php':
			$template = get_template_directory() . '/' . WC()->template_path() . 'checkout/pxl-thankyou.php';
			break;
		case 'checkout/form-checkout.php':
			$template = get_template_directory() . '/' . WC()->template_path() . 'checkout/form-checkout.php';
			break;
		case 'checkout/form-shipping.php':
			$template = get_template_directory() . '/' . WC()->template_path() . 'checkout/form-shipping.php';
			break;
	}

	return $template;
}

add_action('woocommerce_cart_totals_after_order_total', 'add_terms_conditions_to_cart_page');

function add_terms_conditions_to_cart_page()
{
	?>
	<div class="woocommerce-terms-and-conditions">
		<label class="woocommerce-form__label woocommerce-form__label-for-checkbox checkbox">
			<input type="checkbox" class="woocommerce-form__input-checkbox" name="terms_conditions" id="terms_conditions" />
			<span><?php _e('I agree with term and conditions', 'auregon'); ?></span>
		</label>
		<p class="terms-error-message" style="color: red; display: none;"><?php _e('You must agree to the terms and conditions before proceeding.', 'auregon'); ?></p>
	</div>
	<script>
		jQuery(function($) {
			$('form.woocommerce-cart-form').on('submit', function(e) {
				if (!$('#terms_conditions').is(':checked')) {
					e.preventDefault();
					$('.terms-error-message').show();
				} else {
					$('.terms-error-message').hide();
				}
			});
		});
	</script>
<?php
}

/* Cart action */
add_filter('woocommerce_add_to_cart_fragments', 'auregon_woocommerce_add_to_cart_fragments', 10, 1);
function auregon_woocommerce_add_to_cart_fragments($fragments)
{

	ob_start();
?>
	<span class="header-count cart_total"><?php echo WC()->cart->cart_contents_count; ?></span>
<?php
	$fragments['.cart_total'] = ob_get_clean();
	$fragments['.mini-cart-count'] = '<span class="mini-cart-total mini-cart-count">' . WC()->cart->cart_contents_count . '</span>';

	ob_start();
	wc_get_template('cart/mini-cart-totals.php');
	$mini_cart_totals = ob_get_clean();
	$fragments['.pxl-hidden-template-canvas-cart .cart-footer-inner'] = $mini_cart_totals;
	$fragments['.pxl-cart-dropdown .cart-footer-inner'] = $mini_cart_totals;

	$fragments['.pxl-anchor-cart .anchor-cart-count'] = '<span class="anchor-cart-count">' . WC()->cart->cart_contents_count . '</span>';
	$fragments['.pxl-anchor-cart .anchor-cart-total'] = '<span class="anchor-cart-total">' . WC()->cart->get_cart_subtotal() . '</span>';

	ob_start();
	wc_get_template('cart/pxl-cart-content.php');
	$fragments['.cart-list-wrapper .cart-list-content'] = ob_get_clean();

	return $fragments;
}


/* Remove result count & product ordering & item product category..... */
function auregon_cwoocommerce_remove_function()
{
	remove_action('woocommerce_after_shop_loop_item', 'woocommerce_template_loop_add_to_cart', 10, 0);
	remove_action('woocommerce_after_shop_loop_item_title', 'woocommerce_template_loop_rating', 5, 0);
	remove_action('woocommerce_after_shop_loop_item_title', 'woocommerce_template_loop_price', 10, 0);
	remove_action('woocommerce_shop_loop_item_title', 'woocommerce_template_loop_product_title', 10, 0);
	remove_action('woocommerce_before_shop_loop_item_title', 'woocommerce_template_loop_product_thumbnail', 10, 0);
	remove_action('woocommerce_before_shop_loop', 'woocommerce_catalog_ordering', 30);
	remove_action('woocommerce_before_shop_loop', 'woocommerce_result_count', 20);

	remove_action('woocommerce_single_product_summary', 'woocommerce_template_single_title', 5);
	remove_action('woocommerce_single_product_summary', 'woocommerce_template_single_rating', 10);
	remove_action('woocommerce_single_product_summary', 'woocommerce_template_single_price', 10);
	remove_action('woocommerce_single_product_summary', 'woocommerce_template_single_excerpt', 20);
	remove_action('woocommerce_single_product_summary', 'woocommerce_template_single_meta', 40);
	remove_action('woocommerce_single_product_summary', 'woocommerce_template_single_sharing', 50);
}
add_action('init', 'auregon_cwoocommerce_remove_function');

/* Product Category */
//add_action( 'woocommerce_before_shop_loop', 'auregon_woocommerce_nav_top', 2 );
function auregon_woocommerce_nav_top()
{ ?>
	<div class="woocommerce-topbar">
		<div class="woocommerce-result-count pxl-pr-20">
			<?php woocommerce_result_count(); ?>
		</div>
		<div class="woocommerce-topbar-ordering">
			<?php woocommerce_catalog_ordering(); ?>
		</div>
	</div>
<?php }

add_filter('woocommerce_after_shop_loop_item', 'auregon_woocommerce_product');
function auregon_woocommerce_product()
{
	global $product;
	$product_id = $product->get_id();
	$shop_featured_img_size = auregon()->get_theme_opt('shop_featured_img_size');
?>
	<div class="woocommerce-product-inner">
		<?php if (has_post_thumbnail()) {
			$img  = pxl_get_image_by_size(array(
				'attach_id'  => get_post_thumbnail_id($product_id),
				'thumb_size' => $shop_featured_img_size,
			));
			$thumbnail    = $img['thumbnail'];
			$thumbnail_url    = $img['url']; ?>
			<div class="woocommerce-product-header">
				<a class="woocommerce-product-details" href="<?php the_permalink(); ?>">
					<?php if (!empty($shop_featured_img_size)) {
						echo wp_kses_post($thumbnail);
					} else {
						woocommerce_template_loop_product_thumbnail();
					} ?>
				</a>
				<div class="woocommerce-product--buttons">
					<?php if (! $product->managing_stock() && ! $product->is_in_stock()) { ?>
					<?php } else { ?>
						<div class="woocommerce-add-to-cart">
							<div class="woocommerce-product-meta">
								<?php if (class_exists('WPCleverWoosw')) { ?>
									<div class="woocommerce-wishlist">
										<?php echo do_shortcode('[woosw id="' . esc_attr($product->get_id()) . '"]'); ?>
									</div>
								<?php } ?>
								<?php if (! $product->managing_stock() && ! $product->is_in_stock()) { ?>
								<?php } else { ?>
									<div class="woocommerce-add-to-cart">
										<?php woocommerce_template_loop_add_to_cart(); ?>
									</div>
								<?php } ?>
							</div>
						</div>
					<?php } ?>
				</div>
			</div>
			<div class="woocommerce-product-content">
				<div class="woocommerce-product-categories-wrapper">
					<div class="woocommerce-product-categories">
						<?php $product_categories = get_the_terms($product_id, 'product_cat'); ?>
						<?php if ($product_categories && !is_wp_error($product_categories)) { ?>
							<div class="woocommerce-product-categories-list">
								<?php foreach ($product_categories as $product_category) {
									$term_link = get_term_link($product_category->term_id, 'product_cat');
									if (!is_wp_error($term_link)) { ?>
										<a class="woocommerce-product-category" href="<?php echo esc_url($term_link); ?>"><?php echo pxl_print_html($product_category->name); ?></a>
								<?php }
								} ?>
							</div>
						<?php } ?>
					</div>
					<div class="woocommerce-product--rating">
						<?php woocommerce_template_loop_rating(); ?>
					</div>
				</div>
				<h4 class="woocommerce-product--title">
					<a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
				</h4>
				<?php woocommerce_template_loop_price(); ?>
				<div class="woocommerce-product--excerpt" style="display: none;">
					<?php woocommerce_template_single_excerpt(); ?>
				</div>
				<div class="woocommerce-add-to--cart list-v" style="display: none;">
					<?php woocommerce_template_loop_add_to_cart(); ?>
				</div>
				<?php if (class_exists('WPCleverWoosw')) { ?>
					<div class="woocommerce-wishlist" style="display: none;">
						<?php echo do_shortcode('[woosw id="' . esc_attr($product->get_id()) . '"]'); ?>
					</div>
				<?php } ?>
			</div>
		<?php } ?>
	</div>
<?php }

/* Replace text Onsale */
add_filter('woocommerce_sale_flash', 'auregon_custom_sale_text', 10, 3);
function auregon_custom_sale_text($text, $post, $_product)
{
	return '<span class="onsale">' . esc_html__('Sale!', 'auregon') . '</span>';
}
/* Removes the "shop" title on the main shop page */
function auregon_hide_page_title()
{
	return false;
}
add_filter('woocommerce_show_page_title', 'auregon_hide_page_title');

add_action('woocommerce_before_single_product_summary', 'auregon_woocommerce_single_summer_start', 0);
function auregon_woocommerce_single_summer_start()
{ ?>
	<?php echo '<div class="woocommerce-summary-wrap row">'; ?>
<?php }

add_action('woocommerce_before_add_to_cart_quantity', 'custom_before_quantity_input_field', 25);
function custom_before_quantity_input_field()
{ ?>
	<?php echo '<div class="quantity-label">' . esc_html__('Quantity', 'auregon') . '</div>'; ?>
<?php }

add_action('woocommerce_single_product_summary', 'custom_after_quantity_input_field', 30);
function custom_after_quantity_input_field()
{
	global $product;
?>
	<div class="wooc-product-meta">
		<?php if (class_exists('WPCleverWoosw')) { ?>
			<?php echo do_shortcode('[woosw id="' . esc_attr($product->get_id()) . '"]'); ?>
		<?php } ?>
	</div>
<?php
}

add_action('woocommerce_after_add_to_cart_button', 'auregon_render_buy_now_button');
function auregon_render_buy_now_button()
{
	// Support only purchasable products.
	global $product;

	if (! $product || ! $product->is_purchasable() || ! $product->is_in_stock()) {
		return;
	}

	$product_id = $product->get_id();

	echo '<input type="hidden" name="buy_it_now" value="0" class="buy-it-now-flag" />';
	echo '<button type="submit" name="add-to-cart" value="' . esc_attr($product_id) . '" class="single_buy_it_now_button alt" onclick="this.form.buy_it_now.value=1;"><span class="add-to-cart-content">' . esc_html__('Buy Now', 'auregon') . '</span></button>';
}

// Helper function to save cart backup
function auregon_save_cart_backup($exclude_item_key = null)
{
	if (!WC()->session) {
		return false;
	}

	// Only save backup if not already saved
	if (WC()->session->get('auregon_cart_backup')) {
		return true;
	}

	$current_cart = WC()->cart->get_cart();

	// Remove excluded item if provided
	if ($exclude_item_key && isset($current_cart[$exclude_item_key])) {
		unset($current_cart[$exclude_item_key]);
	}

	// Convert cart items to serializable format
	$cart_backup = array();
	if (!empty($current_cart)) {
		foreach ($current_cart as $item) {
			$cart_backup[] = array(
				'product_id' => $item['product_id'],
				'quantity' => $item['quantity'],
				'variation_id' => isset($item['variation_id']) ? $item['variation_id'] : 0,
				'variation' => isset($item['variation']) ? $item['variation'] : array(),
			);
		}
	}

	WC()->session->set('auregon_cart_backup', $cart_backup);
	WC()->session->save_data();

	return true;
}

// Helper function to check if item is Buy Now product
function auregon_is_buy_now_item($item, $buy_now_product_id, $buy_now_variation_id)
{
	$item_product_id = $item['product_id'];
	$item_variation_id = isset($item['variation_id']) ? $item['variation_id'] : 0;

	if ($buy_now_variation_id > 0) {
		return ($item_product_id == $buy_now_product_id && $item_variation_id == $buy_now_variation_id);
	} else {
		return ($item_product_id == $buy_now_product_id && $item_variation_id == 0);
	}
}

// Clear cart BEFORE adding Buy Now product - use filter to intercept early
add_filter('woocommerce_add_to_cart_validation', 'auregon_buy_now_clear_cart_before_add', 1, 5);
function auregon_buy_now_clear_cart_before_add($passed, $product_id, $quantity, $variation_id = 0, $variations = array())
{
	// Don't interfere if restoring cart
	if (WC()->session && WC()->session->get('auregon_restoring_cart')) {
		return $passed;
	}

	// Check if buy_it_now flag is set and we haven't processed yet
	if (isset($_POST['buy_it_now']) && $_POST['buy_it_now'] == '1' && !WC()->session->get('auregon_buy_now_processed')) {
		// Ensure session is initialized
		if (WC()->session && !WC()->session->has_session()) {
			WC()->session->set_customer_session_cookie(true);
		}

		if (WC()->session) {
			// Save cart backup
			auregon_save_cart_backup();

			// Clear entire cart BEFORE adding Buy Now product
			$all_cart_items = WC()->cart->get_cart();
			foreach ($all_cart_items as $key => $item) {
				WC()->cart->remove_cart_item($key);
			}
			WC()->cart->empty_cart(false);

			// Store Buy Now product info
			WC()->session->set('auregon_buy_now_product_id', $product_id);
			WC()->session->set('auregon_buy_now_variation_id', $variation_id);
			WC()->session->set('auregon_buy_now', true);
			WC()->session->save_data();
		}
	}

	return $passed;
}

// Handle Buy Now button - ensure only Buy Now product remains after add
add_action('woocommerce_add_to_cart', 'auregon_buy_now_clear_other_items', 99, 6);
function auregon_buy_now_clear_other_items($cart_item_key, $product_id, $quantity, $variation_id, $variation, $cart_item_data)
{
	// Don't interfere if restoring cart
	if (WC()->session && WC()->session->get('auregon_restoring_cart')) {
		return;
	}

	// Check if buy_it_now flag is set and we haven't processed yet
	if (isset($_POST['buy_it_now']) && $_POST['buy_it_now'] == '1' && !WC()->session->get('auregon_buy_now_processed')) {
		// Ensure session is initialized
		if (WC()->session && !WC()->session->has_session()) {
			WC()->session->set_customer_session_cookie(true);
		}

		$buy_now_product_id = WC()->session->get('auregon_buy_now_product_id') ?: $product_id;
		$buy_now_variation_id = WC()->session->get('auregon_buy_now_variation_id') ?: $variation_id;

		// Store if not already stored
		if (!WC()->session->get('auregon_buy_now_product_id')) {
			WC()->session->set('auregon_buy_now_product_id', $buy_now_product_id);
			WC()->session->set('auregon_buy_now_variation_id', $buy_now_variation_id);
		}

		// Remove any items that are NOT the Buy Now product
		$all_cart_items = WC()->cart->get_cart();
		foreach ($all_cart_items as $key => $item) {
			if (!auregon_is_buy_now_item($item, $buy_now_product_id, $buy_now_variation_id)) {
				WC()->cart->remove_cart_item($key);
			}
		}

		// Final verification: ensure cart only has Buy Now product
		$final_items = WC()->cart->get_cart();
		$has_buy_now = false;
		foreach ($final_items as $item) {
			if (auregon_is_buy_now_item($item, $buy_now_product_id, $buy_now_variation_id)) {
				$has_buy_now = true;
				break;
			}
		}

		// If cart is wrong, clear and re-add Buy Now product
		if (!$has_buy_now || count($final_items) !== 1) {
			WC()->cart->empty_cart(false);
			remove_action('woocommerce_add_to_cart', 'auregon_buy_now_clear_other_items', 99);
			WC()->cart->add_to_cart($buy_now_product_id, $quantity, $buy_now_variation_id, $variation, $cart_item_data);
			add_action('woocommerce_add_to_cart', 'auregon_buy_now_clear_other_items', 99, 6);
		}

		// Set flags
		WC()->session->set('auregon_buy_now', true);
		WC()->session->set('auregon_buy_now_processed', true);
		WC()->session->__unset('auregon_buy_now_redirected');
		WC()->session->save_data();
	}
}

// Redirect to checkout immediately after adding to cart with Buy Now
// This handles the redirect right after add to cart action
add_filter('woocommerce_add_to_cart_redirect', 'auregon_buy_now_redirect_filter', 10, 1);
function auregon_buy_now_redirect_filter($url)
{
	// Check if buy_it_now flag is set
	if (isset($_POST['buy_it_now']) && $_POST['buy_it_now'] == '1') {
		// Mark as redirected so template_redirect won't redirect again
		if (WC()->session) {
			WC()->session->set('auregon_buy_now_redirected', true);
		}
		return wc_get_checkout_url();
	}

	return $url;
}

// Ensure cart only has Buy Now product when on checkout page
add_action('woocommerce_before_checkout_form', 'auregon_ensure_buy_now_cart_only', 5);
add_action('woocommerce_checkout_process', 'auregon_ensure_buy_now_cart_only', 1); // Also check during checkout process
function auregon_ensure_buy_now_cart_only()
{
	// Only check if Buy Now flag is set
	if (WC()->session && WC()->session->get('auregon_buy_now')) {
		$buy_now_product_id = WC()->session->get('auregon_buy_now_product_id');
		$buy_now_variation_id = WC()->session->get('auregon_buy_now_variation_id');
		$cart_items = WC()->cart->get_cart();

		// If no Buy Now product ID stored, something went wrong - clear flags
		if (!$buy_now_product_id) {
			WC()->session->__unset('auregon_buy_now');
			WC()->session->__unset('auregon_buy_now_processed');
			WC()->session->__unset('auregon_buy_now_product_id');
			WC()->session->__unset('auregon_buy_now_variation_id');
			return;
		}

		// Check if cart has wrong items
		$has_wrong_items = false;
		$buy_now_item = null;

		foreach ($cart_items as $key => $item) {
			if (auregon_is_buy_now_item($item, $buy_now_product_id, $buy_now_variation_id)) {
				$buy_now_item = $item;
			} else {
				$has_wrong_items = true;
			}
		}

		// If cart has wrong items or doesn't have Buy Now product, fix it
		if ($has_wrong_items || !$buy_now_item) {
			// Remove all items one by one
			$all_items = WC()->cart->get_cart();
			foreach ($all_items as $key => $item) {
				WC()->cart->remove_cart_item($key);
			}

			// Also call empty_cart
			WC()->cart->empty_cart(false);

			// Re-add only the Buy Now product
			if ($buy_now_item) {
				WC()->cart->add_to_cart(
					$buy_now_item['product_id'],
					$buy_now_item['quantity'],
					isset($buy_now_item['variation_id']) ? $buy_now_item['variation_id'] : 0,
					isset($buy_now_item['variation']) ? $buy_now_item['variation'] : array()
				);
			} else {
				// If we don't have the item info, clear flags
				WC()->session->__unset('auregon_buy_now');
				WC()->session->__unset('auregon_buy_now_processed');
				WC()->session->__unset('auregon_buy_now_product_id');
				WC()->session->__unset('auregon_buy_now_variation_id');
			}
		}
	}
}

// Fallback redirect (only if add_to_cart_redirect didn't work, and only once)
add_action('template_redirect', 'auregon_buy_now_redirect_to_checkout', 5);
function auregon_buy_now_redirect_to_checkout()
{
	// Only redirect if flag is set and hasn't been redirected yet
	if (WC()->session && WC()->session->get('auregon_buy_now') && !WC()->session->get('auregon_buy_now_redirected')) {
		// Don't redirect if already on checkout, shop, cart, or product pages
		// Let users navigate freely on these pages
		if (is_checkout() || is_cart() || is_shop() || is_product_category() || is_product_tag() || is_product()) {
			// Mark as redirected so we don't redirect again
			WC()->session->set('auregon_buy_now_redirected', true);
			return;
		}

		// Mark as redirected
		WC()->session->set('auregon_buy_now_redirected', true);

		// Redirect to checkout (only from other pages)
		wp_safe_redirect(wc_get_checkout_url());
		exit;
	}
}

// Function to restore cart from backup
function auregon_restore_cart_from_backup()
{
	if (!WC()->session) {
		return false;
	}

	$cart_backup = WC()->session->get('auregon_cart_backup');
	$buy_now_flag = WC()->session->get('auregon_buy_now');

	// Only restore if Buy Now flag exists
	if (!$buy_now_flag) {
		return false;
	}

	// Set flag to prevent Buy Now hooks from interfering
	WC()->session->set('auregon_restoring_cart', true);

	// Clear current cart completely (including Buy Now item)
	$all_cart_items = WC()->cart->get_cart();
	foreach ($all_cart_items as $key => $item) {
		WC()->cart->remove_cart_item($key);
	}
	WC()->cart->empty_cart(false);

	// Restore backup cart (check if backup exists and has items)
	$restored = false;
	if ($cart_backup !== null && is_array($cart_backup) && count($cart_backup) > 0) {
		// Temporarily disable Buy Now hooks to prevent interference
		remove_action('woocommerce_add_to_cart', 'auregon_buy_now_clear_other_items', 99);
		remove_action('woocommerce_add_to_cart', 'auregon_buy_now_save_cart_before_add_alt', 1);
		remove_filter('woocommerce_add_to_cart_validation', 'auregon_buy_now_clear_cart_before_add', 1);

		foreach ($cart_backup as $cart_item) {
			// Validate cart item data
			if (!isset($cart_item['product_id']) || empty($cart_item['product_id'])) {
				continue;
			}

			$product_id = $cart_item['product_id'];
			$quantity = isset($cart_item['quantity']) ? $cart_item['quantity'] : 1;
			$variation_id = isset($cart_item['variation_id']) && $cart_item['variation_id'] > 0 ? $cart_item['variation_id'] : 0;
			$variation = isset($cart_item['variation']) && is_array($cart_item['variation']) ? $cart_item['variation'] : array();

			$result = WC()->cart->add_to_cart($product_id, $quantity, $variation_id, $variation);

			if ($result) {
				$restored = true;
			}
		}

		// Re-enable hooks
		add_action('woocommerce_add_to_cart', 'auregon_buy_now_clear_other_items', 99, 6);
		add_action('woocommerce_add_to_cart', 'auregon_buy_now_save_cart_before_add_alt', 1, 6);
		add_filter('woocommerce_add_to_cart_validation', 'auregon_buy_now_clear_cart_before_add', 1, 5);
	}

	// Clear backup and flags only after successful restore attempt
	WC()->session->__unset('auregon_cart_backup');
	WC()->session->__unset('auregon_buy_now');
	WC()->session->__unset('auregon_buy_now_processed');
	WC()->session->__unset('auregon_buy_now_redirected');
	WC()->session->__unset('auregon_buy_now_product_id');
	WC()->session->__unset('auregon_buy_now_variation_id');
	WC()->session->__unset('auregon_restoring_cart'); // Clear restore flag

	return $restored || ($cart_backup !== null); // Return true if restored or if backup was empty (which is valid)
}

// Handle restore cart action via URL
add_action('init', 'auregon_handle_restore_cart_action');
function auregon_handle_restore_cart_action()
{
	// Check if restore action is triggered
	if (isset($_GET['restore_cart']) && $_GET['restore_cart'] == '1' && WC()->session) {
		// Verify nonce for security
		if (isset($_GET['_wpnonce']) && wp_verify_nonce($_GET['_wpnonce'], 'restore_cart')) {
			if (auregon_restore_cart_from_backup()) {
				// Redirect to shop page
				$shop_url = wc_get_page_permalink('shop') ? wc_get_page_permalink('shop') : home_url('/shop/');
				wp_safe_redirect($shop_url);
				exit;
			}
		}
	}
}

// Restore cart if user leaves checkout page without completing order
add_action('template_redirect', 'auregon_restore_cart_on_shop_page');
function auregon_restore_cart_on_shop_page()
{
	// Only restore on shop/product pages, not on checkout or cart
	if (is_checkout() || is_cart()) {
		return;
	}

	// Don't restore if user just clicked restore button (restore_cart action)
	if (isset($_GET['restore_cart']) && $_GET['restore_cart'] == '1') {
		return;
	}

	// Check if there's a cart backup and Buy Now was used
	if (WC()->session && WC()->session->get('auregon_cart_backup') !== null && WC()->session->get('auregon_buy_now')) {
		$cart_contents = WC()->cart->get_cart();
		$buy_now_product_id = WC()->session->get('auregon_buy_now_product_id');

		// Check if current cart only has Buy Now product
		$only_buy_now = false;
		if (count($cart_contents) == 1) {
			$item = reset($cart_contents);
			$buy_now_variation_id = WC()->session->get('auregon_buy_now_variation_id');
			$only_buy_now = auregon_is_buy_now_item($item, $buy_now_product_id, $buy_now_variation_id);
		}

		// If cart is empty or only has Buy Now item, restore backup
		if (count($cart_contents) == 0 || $only_buy_now) {
			auregon_restore_cart_from_backup();
		}
	}
}

// Add "Quay lại mua sắm" button on checkout page - multiple hooks to ensure it shows
add_action('woocommerce_before_checkout_form', 'auregon_add_restore_cart_button', 5);
add_action('woocommerce_checkout_before_order_review_heading', 'auregon_add_restore_cart_button', 5);
add_action('woocommerce_checkout_before_order_review', 'auregon_add_restore_cart_button', 5);
add_action('woocommerce_checkout_order_review', 'auregon_add_restore_cart_button', 1); // Before order review
add_action('wp_footer', 'auregon_add_restore_cart_button_footer'); // Fallback in footer
function auregon_add_restore_cart_button()
{
	// Only show on checkout page
	if (!is_checkout()) {
		return;
	}

	// Only output once (use static variable to prevent duplicate output)
	static $already_output = false;
	if ($already_output) {
		return;
	}

	// Check if session exists
	if (!WC()->session) {
		return;
	}

	$cart_backup = WC()->session->get('auregon_cart_backup');
	$buy_now_flag = WC()->session->get('auregon_buy_now');

	// Show if Buy Now flag exists (backup can be empty array if cart was empty)
	// cart_backup can be empty array (not null) if original cart was empty
	if (!$buy_now_flag) {
		return;
	}

	// Additional check: current cart should have only 1 item (the Buy Now product)
	$current_cart_count = count(WC()->cart->get_cart());
	if ($current_cart_count > 1) {
		// If cart has more than 1 item, it's not a Buy Now checkout
		// Clear the flags to prevent showing notice
		WC()->session->__unset('auregon_cart_backup');
		WC()->session->__unset('auregon_buy_now');
		WC()->session->__unset('auregon_buy_now_product_id');
		WC()->session->__unset('auregon_buy_now_variation_id');
		return;
	}

	$already_output = true;

	// Prepare URLs
	$shop_url = wc_get_page_permalink('shop') ? wc_get_page_permalink('shop') : home_url('/shop/');
	$restore_url = wp_nonce_url(add_query_arg('restore_cart', '1', $shop_url), 'restore_cart');

	// Check if there's actually a backup to restore
	$has_backup = !empty($cart_backup) && is_array($cart_backup) && count($cart_backup) > 0;

	// Prepare text strings
	$notice_title = esc_html__('You are checking out a "Buy Now" product', 'auregon');
	if ($has_backup) {
		$notice_message = esc_html__('Your previous cart has been saved. Click the button below to return to shopping and your cart will be automatically restored.', 'auregon');
	} else {
		$notice_message = esc_html__('You are checking out a "Buy Now" product. Click the button below to return to shopping.', 'auregon');
	}
	$button_text = esc_html__('← Return to Shopping', 'auregon');

	// Prepare styles
	$notice_style = 'margin-bottom: 20px; padding: 15px; background: #f5f5f5; border-left: 4px solid #5B57E7; border-radius: 4px; clear: both; z-index: 9999; position: relative;';
	$title_style = 'margin: 0 0 10px 0; font-weight: bold; color: #000;';
	$message_style = 'margin: 0 0 15px 0; color: #000;';
	$button_style = 'display: inline-block; cursor: pointer;';

	// Output notice
	echo '<div class="auregon-restore-cart-notice" style="' . esc_attr($notice_style) . '">';
	echo '<p style="' . esc_attr($title_style) . '">' . $notice_title . '</p>';
	echo '<p style="' . esc_attr($message_style) . '">' . $notice_message . '</p>';
	echo '<a href="' . esc_url($restore_url) . '" class="button" style="' . esc_attr($button_style) . '">' . $button_text . '</a>';
	echo '</div>';
}

// Fallback: Add button via JavaScript if not shown above
function auregon_add_restore_cart_button_footer()
{
	if (!is_checkout()) {
		return;
	}

	if (!WC()->session) {
		return;
	}

	$cart_backup = WC()->session->get('auregon_cart_backup');
	$buy_now_flag = WC()->session->get('auregon_buy_now');

	// Show if Buy Now flag exists (backup can be empty array if cart was empty)
	if (!$buy_now_flag) {
		return;
	}

	// Additional check: current cart should have only 1 item (the Buy Now product)
	$current_cart_count = count(WC()->cart->get_cart());
	if ($current_cart_count > 1) {
		// If cart has more than 1 item, it's not a Buy Now checkout
		// Clear the flags to prevent showing notice
		WC()->session->__unset('auregon_cart_backup');
		WC()->session->__unset('auregon_buy_now');
		WC()->session->__unset('auregon_buy_now_product_id');
		WC()->session->__unset('auregon_buy_now_variation_id');
		return;
	}

	// Check if there's actually a backup to restore
	$has_backup = !empty($cart_backup) && is_array($cart_backup) && count($cart_backup) > 0;

	// Prepare URLs and text
	$shop_url = wc_get_page_permalink('shop') ? wc_get_page_permalink('shop') : home_url('/shop/');
	$restore_url = wp_nonce_url(add_query_arg('restore_cart', '1', $shop_url), 'restore_cart');

	// Prepare text strings for JavaScript
	$js_notice_title = esc_js(__('You are checking out a "Buy Now" product', 'auregon'));
	if ($has_backup) {
		$js_notice_message = esc_js(__('Your previous cart has been saved. Click the button below to return to shopping and your cart will be automatically restored.', 'auregon'));
	} else {
		$js_notice_message = esc_js(__('You are checking out a "Buy Now" product. Click the button below to return to shopping.', 'auregon'));
	}
	$js_button_text = esc_js(__('← Return to Shopping', 'auregon'));

	// Prepare styles
	$js_notice_style = 'margin-bottom: 20px; padding: 15px; background: #fff3cd; border-left: 4px solid #5B57E7; border-radius: 4px; clear: both; z-index: 9999; position: relative;';
	$js_title_style = 'margin: 0 0 10px 0; font-weight: bold; color: #000;';
	$js_message_style = 'margin: 0 0 15px 0; color: #856404;';
?>
	<script>
		jQuery(document).ready(function($) {
			// Check if notice already exists
			if ($('.auregon-restore-cart-notice').length === 0) {
				var notice = '<div class="auregon-restore-cart-notice" style="<?php echo esc_js($js_notice_style); ?>">' +
					'<p style="<?php echo esc_js($js_title_style); ?>"><?php echo $js_notice_title; ?></p>' +
					'<p style="<?php echo esc_js($js_message_style); ?>"><?php echo $js_notice_message; ?></p>' +
					'<a href="<?php echo esc_js($restore_url); ?>" class="button" <?php echo $js_button_text; ?></a>' +
					'</div>';

				// Try to insert before order review
				if ($('.woocommerce-checkout-review-order').length > 0) {
					$('.woocommerce-checkout-review-order').before(notice);
				} else if ($('.woocommerce-checkout-review-order-table').length > 0) {
					$('.woocommerce-checkout-review-order-table').before(notice);
				} else if ($('form.checkout').length > 0) {
					$('form.checkout').prepend(notice);
				} else if ($('.woocommerce-checkout').length > 0) {
					$('.woocommerce-checkout').prepend(notice);
				} else {
					$('body').prepend(notice);
				}
			}
		});
	</script>
<?php
}

// Clear cart backup when order is completed successfully
add_action('woocommerce_thankyou', 'auregon_clear_cart_backup_on_order_complete', 10, 1);
function auregon_clear_cart_backup_on_order_complete($order_id)
{
	if (WC()->session) {
		WC()->session->__unset('auregon_cart_backup');
		WC()->session->__unset('auregon_buy_now');
		WC()->session->__unset('auregon_buy_now_processed');
		WC()->session->__unset('auregon_buy_now_redirected');
		WC()->session->__unset('auregon_buy_now_product_id');
		WC()->session->__unset('auregon_buy_now_variation_id');
	}
}


add_action('woocommerce_after_single_product_summary', 'auregon_woocommerce_single_summer_end', 5);
function auregon_woocommerce_single_summer_end()
{ ?>
	<?php echo '</div></div>'; ?>
<?php }

/* Checkout Page*/
add_action('woocommerce_checkout_before_order_review_heading', 'auregon_checkout_before_order_review_heading_start', 5);
function auregon_checkout_before_order_review_heading_start()
{ ?>
	<?php echo '<div class="pxl-order-review-right"><div class="pxl-order-review-inner">'; ?>
<?php }

add_action('woocommerce_checkout_after_order_review', 'auregon_checkout_after_order_review_end', 5);
function auregon_checkout_after_order_review_end()
{ ?>
	<?php echo '</div></div>'; ?>
	<?php }


add_action('woocommerce_single_product_summary', 'auregon_woocommerce_sg_product_title', 9);
function auregon_woocommerce_sg_product_title()
{
	global $product;
	$product_title = auregon()->get_theme_opt('product_title', false);
	if ($product_title) : ?>
		<div class="woocommerce-sg-product-title">
			<?php woocommerce_template_single_title(); ?>
		</div>
	<?php endif;
}

add_action('woocommerce_single_product_summary', 'auregon_woocommerce_sg_product_price', 11);
function auregon_woocommerce_sg_product_price()
{ ?>
	<div class="woocommerce-sg-product-price">
		<?php woocommerce_template_single_price(); ?>
	</div>
<?php }

add_action('woocommerce_single_product_summary', 'auregon_woocommerce_sg_product_rating', 10);
function auregon_woocommerce_sg_product_rating()
{
	global $product; ?>
	<div class="woocommerce-sg-product-rating">
		<?php woocommerce_template_single_rating();
		if ($rating_count = $product->get_rating_count()) {
			echo ' <span class="review-count">(' . $rating_count . ' ' . esc_html__('Customer review', 'auregon') . ')</span>';
		} ?>
	</div>
<?php }

add_action('woocommerce_single_product_summary', 'auregon_woocommerce_sg_product_meta', 30);
function auregon_woocommerce_sg_product_meta()
{ ?>
	<div class="woocommerce-sg-product-meta">
		<h5><?php echo esc_html__('Info Product', 'auregon'); ?></h5>
		<?php woocommerce_template_single_meta(); ?>
	</div>
<?php }

add_action('woocommerce_single_product_summary', 'auregon_woocommerce_sg_product_excerpt', 20);
function auregon_woocommerce_sg_product_excerpt()
{ ?>
	<div class="woocommerce-sg-product-excerpt">
		<?php woocommerce_template_single_excerpt(); ?>
	</div>
	<?php }

add_action('woocommerce_single_product_summary', 'auregon_woocommerce_sg_social_share', 34);
function auregon_woocommerce_sg_social_share()
{
	$product_social_share = auregon()->get_theme_opt('product_social_share', false);
	if ($product_social_share) : ?>
		<div class="woocommerce-social-share">
			<label class="pxl-mr-20"><span class="pxl-icon--share"><svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
						<path d="M6.9776 6.05828L9.08594 3.94995V12.75C9.08594 13.3 9.4526 13.6666 10.0026 13.6666C10.5526 13.6666 10.9193 13.3 10.9193 12.75V3.94995L13.0276 6.05828C13.3943 6.42495 13.9443 6.42495 14.3109 6.05828C14.6776 5.69162 14.6776 5.14162 14.3109 4.77495L10.6443 1.10828C10.5526 1.01662 10.4609 0.924951 10.3693 0.924951C10.1859 0.833285 9.91094 0.833285 9.63594 0.924951C9.54427 0.924951 9.4526 1.01662 9.36094 1.10828L5.69427 4.77495C5.3276 5.14162 5.3276 5.69162 5.69427 6.05828C6.06094 6.42495 6.61094 6.42495 6.9776 6.05828ZM18.2526 11.8333C17.7026 11.8333 17.3359 12.2 17.3359 12.75V16.4166C17.3359 16.9666 16.9693 17.3333 16.4193 17.3333H3.58594C3.03594 17.3333 2.66927 16.9666 2.66927 16.4166V12.75C2.66927 12.2 2.3026 11.8333 1.7526 11.8333C1.2026 11.8333 0.835938 12.2 0.835938 12.75V16.4166C0.835938 17.975 2.0276 19.1666 3.58594 19.1666H16.4193C17.9776 19.1666 19.1693 17.975 19.1693 16.4166V12.75C19.1693 12.2 18.8026 11.8333 18.2526 11.8333Z" fill="white" />
					</svg></span><?php echo esc_html__('Share:', 'auregon'); ?></label>
			<a class="fb-social pxl-mr-10" target="_blank" href="http://www.facebook.com/sharer/sharer.php?u=<?php the_permalink(); ?>"><i class="fab fa-facebook-f"></i></a>
			<a class="tw-social pxl-mr-10" target="_blank" href="https://twitter.com/intent/tweet?url=<?php the_permalink(); ?>&text=<?php the_title(); ?>%20"><i class="fab fa-x-twitter"></i></a>
			<a class="pin-social pxl-mr-10" target="_blank" href="http://pinterest.com/pin/create/button/?url=<?php the_permalink(); ?>&description=<?php the_title(); ?>%20"><i class="fab fa-pinterest-p"></i></a>
			<a class="lin-social pxl-mr-10" target="_blank" href="http://www.linkedin.com/shareArticle?mini=true&url=<?php the_permalink(); ?>&title=<?php the_title(); ?>%20"><i class="fab fa-linkedin"></i></a>
		</div>
	<?php endif;
}

add_action('woocommerce_single_product_summary', 'auregon_woocommerce_sg_payment_methods', 35);

function auregon_woocommerce_sg_payment_methods()
{
	$text = auregon()->get_theme_opt('cart_payment_methods_text', '');
	$logo = auregon()->get_theme_opt('cart_payment_methods_logo', []);
	if (!empty($text) && !empty($logo['url'])) {
		echo '<div class="payment_method_container">';
		if (!empty($text)) {
			echo '<svg xmlns="http://www.w3.org/2000/svg" width="26" height="26" viewBox="0 0 26 26" fill="none">
					<path d="M12.7804 1.35845C12.9262 1.3159 13.081 1.3159 13.2268 1.35845L22.7731 4.14695C22.9381 4.19539 23.0831 4.29598 23.1862 4.43365C23.2893 4.57133 23.345 4.73869 23.3451 4.9107V10.6307C23.345 13.7286 22.3702 16.748 20.5586 19.261C18.7471 21.7741 16.1907 23.6534 13.2517 24.6328C13.0882 24.6873 12.9114 24.6873 12.7479 24.6328C9.80813 23.6533 7.2511 21.7736 5.43914 19.2599C3.62719 16.7463 2.65221 13.7261 2.65234 10.6275V4.9107C2.65234 4.55753 2.88634 4.24662 3.22651 4.14695L12.7804 1.35845ZM4.24376 5.50762V10.6275C4.24376 16.2088 7.75918 21.1726 13.0003 23.0359C15.5614 22.1246 17.7776 20.443 19.3449 18.2219C20.9121 16.0008 21.7536 13.3491 21.7537 10.6307V5.50762L13.0025 2.95095L4.24376 5.50762Z" fill="black"/>
					<path d="M18.8664 8.98834C19.0155 9.13765 19.0993 9.34008 19.0993 9.55114C19.0993 9.7622 19.0155 9.96462 18.8664 10.1139L12.4985 16.4807C12.3492 16.6299 12.1468 16.7137 11.9357 16.7137C11.7247 16.7137 11.5223 16.6299 11.3729 16.4807L7.65928 12.767C7.5853 12.6931 7.52661 12.6054 7.48654 12.5088C7.44648 12.4122 7.42583 12.3086 7.42578 12.2041C7.42573 12.0995 7.44628 11.9959 7.48625 11.8993C7.52622 11.8027 7.58483 11.7149 7.65874 11.6409C7.73265 11.5669 7.8204 11.5082 7.91699 11.4681C8.01358 11.4281 8.11712 11.4074 8.22169 11.4074C8.32626 11.4073 8.42982 11.4279 8.52645 11.4679C8.62308 11.5078 8.71089 11.5664 8.78486 11.6403L11.9363 14.7928L17.7408 8.98834C17.8901 8.83917 18.0925 8.75537 18.3036 8.75537C18.5146 8.75537 18.7171 8.83917 18.8664 8.98834Z" fill="black"/>
					</svg><div class="payment_method_text">' . wp_kses_post($text) . '</div>';
		}

		if (!empty($logo['url'])) {
			echo '<div class="payment_method_logo"><img src="' . esc_url($logo['url']) . '" alt="Payment Method"/></div>';
		}
		echo '</div>';
	}
}


add_filter('woocommerce_product_thumbnails_columns', 'bbloomer_change_gallery_columns');

function bbloomer_change_gallery_columns()
{
	return 1;
}

/* Product Single: Gallery */
add_action('woocommerce_before_single_product_summary', 'nexros_woocommerce_single_gallery_start', 0);
function nexros_woocommerce_single_gallery_start()
{ ?>
	<?php echo '<div class="woocommerce-gallery col-xl-5 col-lg-6 col-md-6"><div class="woocommerce-gallery-inner">'; ?>
<?php }
add_action('woocommerce_before_single_product_summary', 'nexros_woocommerce_single_gallery_end', 30);
function nexros_woocommerce_single_gallery_end()
{ ?>
	<?php echo '</div></div><div class="woocommerce-summary-inner col-xl-7 col-lg-6 col-md-6">'; ?>
<?php }

/* Ajax update cart item */
add_filter('woocommerce_add_to_cart_fragments', 'auregon_woo_mini_cart_item_fragment');
function auregon_woo_mini_cart_item_fragment($fragments)
{
	global $woocommerce;
	ob_start();
?>
	<div class="widget_shopping_cart">
		<div class="widget_shopping_head">
			<div class="pxl-item--close pxl-close pxl-cursor--cta"></div>
			<div class="widget_shopping_title">
				<?php echo esc_html__('Cart', 'auregon'); ?> <span class="widget_cart_counter">(<?php echo sprintf(_n('%d item', '%d items', WC()->cart->cart_contents_count, 'auregon'), WC()->cart->cart_contents_count); ?>)</span>
			</div>
		</div>
		<div class="widget_shopping_cart_content">
			<?php
			$cart_is_empty = sizeof($woocommerce->cart->get_cart()) <= 0;
			?>
			<ul class="cart_list product_list_widget">

				<?php if (! WC()->cart->is_empty()) : ?>

					<?php foreach (WC()->cart->get_cart() as $cart_item_key => $cart_item) {
						$_product     = apply_filters('woocommerce_cart_item_product', $cart_item['data'], $cart_item, $cart_item_key);
						$product_id   = apply_filters('woocommerce_cart_item_product_id', $cart_item['product_id'], $cart_item, $cart_item_key);

						if ($_product && $_product->exists() && $cart_item['quantity'] > 0 && apply_filters('woocommerce_widget_cart_item_visible', true, $cart_item, $cart_item_key)) {

							$product_name  = apply_filters('woocommerce_cart_item_name', $_product->get_title(), $cart_item, $cart_item_key);
							$thumbnail     = apply_filters('woocommerce_cart_item_thumbnail', $_product->get_image(), $cart_item, $cart_item_key);
							$product_price = apply_filters('woocommerce_cart_item_price', WC()->cart->get_product_price($_product), $cart_item, $cart_item_key);
					?>
							<li>
								<?php if (!empty($thumbnail)) : ?>
									<div class="cart-product-image">
										<a href="<?php echo esc_url($_product->get_permalink($cart_item)); ?>">
											<?php echo str_replace(array('http:', 'https:'), '', $thumbnail); ?>
										</a>
									</div>
								<?php endif; ?>
								<div class="cart-product-meta">
									<h3><a href="<?php echo esc_url($_product->get_permalink($cart_item)); ?>"><?php echo esc_html($product_name); ?></a></h3>
									<?php echo apply_filters('woocommerce_widget_cart_item_quantity', '<span class="quantity">' . sprintf('%s &times; %s', $cart_item['quantity'], $product_price) . '</span>', $cart_item, $cart_item_key); ?>
									<?php
									echo apply_filters('woocommerce_cart_item_remove_link', sprintf(
										'<a href="%s" class="remove_from_cart_button pxl-close" aria-label="%s" data-product_id="%s" data-cart_item_key="%s" data-product_sku="%s"></a>',
										esc_url(wc_get_cart_remove_url($cart_item_key)),
										esc_attr__('Remove this item', 'auregon'),
										esc_attr($product_id),
										esc_attr($cart_item_key),
										esc_attr($_product->get_sku())
									), $cart_item_key);
									?>
								</div>
							</li>
					<?php
						}
					}
					?>

				<?php else : ?>

					<li class="empty">
						<i class="bootstrap-icons bi-cart3"></i>
						<span><?php esc_html_e('Your cart is empty', 'auregon'); ?></span>
						<a class="btn btn-shop" href="<?php echo get_permalink(wc_get_page_id('shop')); ?>"><?php echo esc_html__('Browse Shop', 'auregon'); ?></a>
					</li>

				<?php endif; ?>

			</ul><!-- end product list -->
		</div>
		<?php if (! WC()->cart->is_empty()) : ?>
			<div class="widget_shopping_cart_footer">
				<p class="total"><strong><?php esc_html_e('Subtotal', 'auregon'); ?>:</strong> <?php echo WC()->cart->get_cart_subtotal(); ?></p>

				<?php do_action('woocommerce_widget_shopping_cart_before_buttons'); ?>

				<p class="buttons">
					<a href="<?php echo esc_url(wc_get_cart_url()); ?>" class="btn btn-shop wc-forward"><?php esc_html_e('View Cart', 'auregon'); ?></a>
					<a href="<?php echo esc_url(wc_get_checkout_url()); ?>" class="btn checkout wc-forward"><?php esc_html_e('Checkout', 'auregon'); ?></a>
				</p>
			</div>
		<?php endif; ?>
	</div>
<?php
	$fragments['div.widget_shopping_cart'] = ob_get_clean();
	return $fragments;
}

/* Ajax update cart total number */

// function custom_related_products_on_shop_archive()
// {
// 	if (is_shop() || is_product_category() || is_product_tag()) {
// 		global $post;

// 		$product = wc_get_product($post->ID);
// 		if ($product) {
// 			$related_products = wc_get_related_products($product->get_id(), 4);

// 			if (!empty($related_products)) {
// 				echo '<h2 class="pxl-related--title">' . esc_html__('Recently Products', 'auregon') . '</h2>';
// 				echo '<section class="related products"><ul class="products columns-4">';

// 				foreach ($related_products as $related_id) {
// 					$related_product = wc_get_product($related_id);

// 					if ($related_product) {
// 						echo '<li class="product">';
// 						echo '<div class="woocommerce-product-inner">';
// 						echo '<div class="woocommerce-product-header">';
// 						echo '<a href="' . esc_url(get_permalink($related_product->get_id())) . '">';
// 						echo wp_kses_post($related_product->get_image());
// 						echo '</a>';
// 						echo '<div class="woocommerce-product--buttons">';
// 						echo '<div class="woocommerce-add-to-cart">';
// 						echo '<div class="woocommerce-product-meta">';
// 						echo '<div class="woocommerce-add-to-cart list-v">';
// 						woocommerce_template_loop_add_to_cart(['product' => $related_product]);
// 						echo '</div>';

// 						if (class_exists('WPCleverWoosw')) {
// 							echo '<div class="woocommerce-wishlist">';
// 							echo do_shortcode('[woosw id="' . esc_attr($related_product->get_id()) . '"]');
// 							echo '</div>';
// 						}
// 						echo '</div>';
// 						echo '</div>';
// 						echo '</div>';
// 						echo '</div>';

// 						echo '<div class="woocommerce-product-content">';
// 						echo wc_get_rating_html($related_product->get_average_rating());

// 						echo '<h2 class="woocommerce-loop-product__title">' . esc_html($related_product->get_name()) . '</h2>';

// 						echo '<span class="price">' . $related_product->get_price_html() . '</span>';

// 						echo '</div>';
// 						echo '</div>';
// 						echo '</li>';
// 					}
// 				}

// 				echo '</ul></section>';
// 			}
// 		}
// 	}
// }


add_filter('woocommerce_add_to_cart_fragments', 'auregon_woocommerce_sidebar_cart_count_number');
function auregon_woocommerce_sidebar_cart_count_number($fragments)
{
	ob_start();
?>
	<span class="widget_cart_counter">(<?php echo sprintf(_n('%d', '%d', WC()->cart->cart_contents_count, 'auregon'), WC()->cart->cart_contents_count); ?>)</span>
<?php

	$fragments['span.widget_cart_counter'] = ob_get_clean();

	return $fragments;
}

// add_filter('woocommerce_output_related_products_args', 'auregon_related_products_args', 20);
// function auregon_related_products_args($args)
// {
// 	$args['posts_per_page'] = 4;
// 	$args['columns'] = 4;
// 	return $args;
// }

/* Pagination Args */
function auregon_filter_woocommerce_pagination_args($array)
{
	$array['end_size'] = 1;
	$array['mid_size'] = 1;
	return $array;
};
add_filter('woocommerce_pagination_args', 'auregon_filter_woocommerce_pagination_args', 10, 1);

/* Flex Slider Arrow */
add_filter('woocommerce_single_product_carousel_options', 'auregon_update_woo_flexslider_options');
function auregon_update_woo_flexslider_options($options)
{
	$options['directionNav'] = true;
	return $options;
}

/* Single Thumbnail Size */
$single_img_size = auregon()->get_theme_opt('single_img_size');
if (!empty($single_img_size['width']) && !empty($single_img_size['height'])) {
	add_filter('woocommerce_get_image_size_single', function ($size) {
		$single_img_size = auregon()->get_theme_opt('single_img_size');
		$single_img_size_width = preg_replace('/[^0-9]/', '', $single_img_size['width']);
		$single_img_size_height = preg_replace('/[^0-9]/', '', $single_img_size['height']);
		$size['width'] = $single_img_size_width;
		$size['height'] = $single_img_size_height;
		$size['crop'] = 0;
		return $size;
	});
}
add_filter('woocommerce_get_image_size_gallery_thumbnail', function ($size) {
	$size['width'] = 600;
	$size['height'] = 600;
	$size['crop'] = 0;
	return $size;
});

add_filter('woocommerce_get_image_size_thumbnail', function ($size) {
	$size['width'] = 767;
	$size['height'] = 778;
	$size['crop'] = 0;
	return $size;
});

/* Custom Text Add to cart - Single product */
add_filter('woocommerce_product_single_add_to_cart_text', 'auregon_add_to_cart_button_text_single');
function auregon_add_to_cart_button_text_single()
{
	echo '<span class="add-to-cart-content">' . esc_html__('Add to Cart', 'auregon') . '</span>';
}
