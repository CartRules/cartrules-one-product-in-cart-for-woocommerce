<?php

defined( 'ABSPATH' ) || exit;

/**
 * Adds this module's "One Product in Cart" section to the shared "CartRules" tab.
 */

add_filter( 'woocommerce_get_sections_cartrules', 'cartrules_opic_add_settings_section' );
add_filter( 'woocommerce_get_settings_cartrules', 'cartrules_opic_settings_fields', 10, 2 );

function cartrules_opic_add_settings_section( $sections ) {
	$sections['opic'] = __( 'One Product in Cart', 'cartrules-one-product-in-cart-for-woocommerce' );

	return $sections;
}

function cartrules_opic_settings_fields( $settings, $section_id ) {
	if ( 'opic' !== $section_id ) {
		return $settings;
	}

	$fields = array(
		array(
			'title' => __( 'One Product in Cart', 'cartrules-one-product-in-cart-for-woocommerce' ),
			'type'  => 'title',
			'desc'  => __( 'Prevent customers from mixing different products in the same cart.', 'cartrules-one-product-in-cart-for-woocommerce' ),
			'id'    => 'cartrules_opic_settings_title',
		),
		array(
			'title'   => __( 'Enable restriction', 'cartrules-one-product-in-cart-for-woocommerce' ),
			'desc'    => __( 'Only allow one product in the cart at a time', 'cartrules-one-product-in-cart-for-woocommerce' ),
			'id'      => 'cartrules_opic_enabled',
			'default' => 'no',
			'type'    => 'checkbox',
		),
		array(
			'title'   => __( 'When a different product is added', 'cartrules-one-product-in-cart-for-woocommerce' ),
			'desc'    => __( 'Choose what happens when a customer tries to add a different product', 'cartrules-one-product-in-cart-for-woocommerce' ),
			'id'      => 'cartrules_opic_mode',
			'default' => 'deny',
			'type'    => 'select',
			'class'   => 'wc-enhanced-select',
			'options' => array(
				'deny'    => __( 'Block the new product and show an error', 'cartrules-one-product-in-cart-for-woocommerce' ),
				'replace' => __( 'Empty the cart first, then add the new product', 'cartrules-one-product-in-cart-for-woocommerce' ),
			),
		),
		array(
			'title'    => __( 'Blocked message', 'cartrules-one-product-in-cart-for-woocommerce' ),
			'desc_tip' => __( 'Shown when a product is blocked. Use {product} for the product already in the cart.', 'cartrules-one-product-in-cart-for-woocommerce' ),
			'id'       => 'cartrules_opic_deny_message',
			'default'  => __( 'You already have "{product}" in your cart. Please remove it first, or complete that order separately.', 'cartrules-one-product-in-cart-for-woocommerce' ),
			'type'     => 'textarea',
			'css'      => 'width:100%; height: 75px;',
		),
		array(
			'title'    => __( 'Replaced message', 'cartrules-one-product-in-cart-for-woocommerce' ),
			'desc_tip' => __( 'Shown when the cart is emptied and replaced. Use {product} for the product that was removed.', 'cartrules-one-product-in-cart-for-woocommerce' ),
			'id'       => 'cartrules_opic_replace_message',
			'default'  => __( 'Your cart contained "{product}", so we replaced it with your new selection.', 'cartrules-one-product-in-cart-for-woocommerce' ),
			'type'     => 'textarea',
			'css'      => 'width:100%; height: 75px;',
		),
		array(
			'type' => 'sectionend',
			'id'   => 'cartrules_opic_settings_end',
		),
	);

	return array_merge(
		$fields,
		CartRules_Pro_Suggestions::fields(
			'opic',
			array(
				array(
					'title' => __( 'Only selected products', 'cartrules-one-product-in-cart-for-woocommerce' ),
					'text'  => __( 'Keep only the products you pick separate, and let all the others mix freely.', 'cartrules-one-product-in-cart-for-woocommerce' ),
				),
				array(
					'title' => __( 'Several rules at once', 'cartrules-one-product-in-cart-for-woocommerce' ),
					'text'  => __( 'Combine category, tag, brand, shipping class and product type rules, each with its own action and message.', 'cartrules-one-product-in-cart-for-woocommerce' ),
				),
				array(
					'title' => __( 'Conflict check', 'cartrules-one-product-in-cart-for-woocommerce' ),
					'text'  => __( 'Spot other cart restrictions already running on your store, from another CartRules plugin or custom code.', 'cartrules-one-product-in-cart-for-woocommerce' ),
				),
			)
		)
	);
}
