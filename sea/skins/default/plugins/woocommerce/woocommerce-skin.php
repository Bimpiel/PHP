<?php
/* WooCommerce skin-specific functions
------------------------------------------------------------------------------- */

// Theme init priorities:
// 3 - add/remove Theme Options elements

if ( ! function_exists( 'sea_woocommerce_skin_theme_setup3' ) ) {
	add_action( 'after_setup_theme', 'sea_woocommerce_skin_theme_setup3', 3 );
	function sea_woocommerce_skin_theme_setup3() {
		if ( sea_exists_woocommerce() ) {
			// Panel 'Shop' with skin-specific options
			sea_storage_set_array_after( 'options', 'shop_single', sea_options_get_list_cpt_options_body( 'shop', esc_html__( 'Product', 'sea' ), 'single' ) );
			// Hide 'shop_mode'
			sea_storage_set_array2( 'options', 'shop_mode', 'type', 'hidden' );
			// Hide 'single_product_gallery_thumbs'
			sea_storage_set_array2( 'options', 'single_product_gallery_thumbs', 'type', 'hidden' );
			// Hide 'shop_buttons'
			sea_storage_set_array2( 'options', 'shop_hover', 'std', 'none' );
			sea_storage_set_array2( 'options', 'shop_hover', 'type', 'hidden' );
			// Number of related products by default
			sea_storage_set_array2( 'options', 'related_posts_shop', 'std', 4);
			sea_storage_set_array2( 'options', 'related_columns_shop', 'std', 4);
		}
	}
}


// Remove\Register Action\filters
if ( ! function_exists( 'sea_woocommerce_skin_woocommerce_remove_action' ) ) {
	add_action( 'init', 'sea_woocommerce_skin_woocommerce_remove_action', 11 );
	function sea_woocommerce_skin_woocommerce_remove_action() {
		if ( sea_exists_woocommerce() ) {
			add_filter( 'sea_filter_woocommerce_sale_flash', 'sea_change_woocommerce_sale_flash', 10, 3 );
		}
	}
}


// Show/Hide product's tags before the title
if ( ! function_exists( 'sea_woocommerce_skin_show_title' ) ) {
	add_filter( 'sea_filter_show_woocommerce_title', 'sea_woocommerce_skin_show_title' );
	function sea_woocommerce_skin_show_title() {
		return false;
	}
}


// Add label "UP TO"
if ( ! function_exists( 'sea_change_woocommerce_sale_flash' ) ) {
	function sea_change_woocommerce_sale_flash($new_sale, $percent, $product) {
		if( 'variable' === $product->get_type() ){
			$new_sale = '<span class="onsale"><span class="onsale_up">'. esc_html__('Up to', 'sea') .'</span> - '. esc_html( $percent ) . '%</span>';
		}
		return $new_sale;
	}
}

// Image width for thumbnails gallery
if ( ! function_exists( 'sea_filter_woocommerce_skin_theme_support' ) ) {
	add_filter( 'sea_filter_woocommerce_theme_support', 'sea_filter_woocommerce_skin_theme_support' );
	function sea_filter_woocommerce_skin_theme_support( $arr ) {
		$arr['gallery_thumbnail_image_width'] = 300;
		return $arr;
	}
}