<?php
/*
 * Plugin Name: Product variations as one product exclusions
 * Description: Allows creating per-product exceptions to the Tiered Pricing Table plugin "consider product variations as one product" option.
 * Version: 1.0
 * Author: Egidio Docile
 * Author URI: https://github.com/egdoc
 * License: GPLv2
 * Text Domain: tiered-pricing-table-product-variations-as-one-product-exclusion
 * Domain Path: /languages
 * Requires PHP: 7.4
 * Requires Plugins: tier-pricing-table
*/
namespace Egdoc\TierPricingTableProductVariationsAsOneProductExclusion;

use TierPricingTable\CalculationLogic;

defined( 'ABSPATH' ) || exit;


/**
 * @return void
 */
function load_text_domain(): void {
	load_plugin_textdomain(
		'tiered-pricing-table-product-variations-as-one-product-exclusion',
		false,
		basename( plugin_dir_path( __FILE__ ) ) . '/languages'
	);
}
add_action( 'init', __NAMESPACE__ . '\\load_text_domain' );


/**
 * @param int $variation_id
 * @return void
 */
function add_exception_checkbox_to_product_backend( int $variation_id ): void {
	woocommerce_wp_checkbox(
		array(
			'id' => '_tiered_pricing_table_product_variations_as_one_product_exclusion',
			'label' => __( "Don't consider product variations as one product for this product", "tiered-pricing-table-product-variations-as-one-product-exclusion" ),
			'desc_tip' => false,
			'value' => true,
			'cbvalue' => get_post_meta( $variation_id, '_tiered_pricing_table_product_variations_as_one_product_exclusion', true )
		)
	);
}
add_action( 'tiered_pricing_table/admin/after_minimum_order_quantity_field', __NAMESPACE__ . '\\add_exception_checkbox_to_product_backend' );


/**
 * @param int $product_id
 * @return void
 */
function save_checkbox_value( int $product_id ): void {
	update_post_meta(
		$product_id,
		'_tiered_pricing_table_product_variations_as_one_product_exclusion',
		isset( $_POST['_tiered_pricing_table_product_variations_as_one_product_exclusion'] )
	);
}
add_action( 'woocommerce_process_product_meta', __NAMESPACE__ . '\\save_checkbox_value' );


/**
 * @param int $count
 * @param array $cartItem
 * @return int
 */
function getTotalProductCount( int $count, array $cartItem ): int {
	if ( CalculationLogic::considerProductVariationAsOneProduct() ) {
		$skip_rule = (bool) get_post_meta(
			$cartItem['product_id'],
			'_tiered_pricing_table_product_variations_as_one_product_exclusion',
			true
		);

		if ( $skip_rule === true ) {
			return $cartItem['quantity'];
		}
	}

	return $count;
}
add_filter( 'tiered_pricing_table/cart/total_product_count', __NAMESPACE__ . '\\getTotalProductCount', 10, 2 );