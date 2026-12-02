<?php
/**
 * Plugin Name: Aleppo Clothing POC
 * Description: Arabic WooCommerce demonstration: wholesale prices, four-branch inventory, and sample products.
 * Version: 0.1.0
 * Requires Plugins: woocommerce
 * Text Domain: aleppo-clothing-poc
 */
defined('ABSPATH') || exit;

add_action('init', function () {
    if (!get_role('wholesale_customer')) {
        add_role('wholesale_customer', 'تاجر جملة', ['read' => true]);
    }
});

add_filter('woocommerce_product_get_price', 'acp_wholesale_price', 20, 2);
add_filter('woocommerce_product_variation_get_price', 'acp_wholesale_price', 20, 2);
function acp_wholesale_price($price, $product) {
    if (is_admin() && !wp_doing_ajax()) return $price;
    if (!is_user_logged_in() || !in_array('wholesale_customer', wp_get_current_user()->roles, true)) return $price;
    $custom = $product->get_meta('_acp_wholesale_price', true);
    return $custom !== '' && is_numeric($custom) ? $custom : $price;
}

add_action('woocommerce_product_options_pricing', function () {
    woocommerce_wp_text_input([
        'id' => '_acp_wholesale_price',
        'label' => 'سعر الجملة التجريبي',
        'type' => 'number',
        'custom_attributes' => ['min' => '0', 'step' => '0.01'],
        'desc_tip' => true,
        'description' => 'سعر خاص لحساب تاجر الجملة؛ للمنتجات البسيطة فقط في هذه النسخة.'
    ]);
});
add_action('woocommerce_admin_process_product_object', function ($product) {
    if (isset($_POST['_acp_wholesale_price'])) {
        $product->update_meta_data('_acp_wholesale_price', wc_format_decimal(wp_unslash($_POST['_acp_wholesale_price'])));
    }
});

add_action('add_meta_boxes_product', function () {
    add_meta_box('acp_branches', 'مخزون الفروع التجريبي', 'acp_branch_box', 'product', 'normal');
});
function acp_branch_box($post) {
    wp_nonce_field('acp_save_branches', 'acp_branches_nonce');
    $branches = ['aleppo_1' => 'فرع حلب ١', 'aleppo_2' => 'فرع حلب ٢', 'aleppo_3' => 'فرع حلب ٣', 'aleppo_4' => 'فرع حلب ٤'];
    foreach ($branches as $key => $label) {
        $value = get_post_meta($post->ID, '_acp_stock_' . $key, true);
        echo '<p><label>' . esc_html($label) . ' <input type="number" min="0" name="acp_stock[' . esc_attr($key) . ']" value="' . esc_attr($value === '' ? 0 : $value) . '"></label></p>';
    }
    echo '<p>بيانات عرض فقط. لا تُخصم الكميات تلقائياً عند الشراء.</p>';
}
add_action('save_post_product', function ($post_id) {
    if (!isset($_POST['acp_branches_nonce']) || !wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['acp_branches_nonce'])), 'acp_save_branches')) return;
    if (!current_user_can('edit_post', $post_id) || wp_is_post_revision($post_id)) return;
    foreach (['aleppo_1', 'aleppo_2', 'aleppo_3', 'aleppo_4'] as $key) {
        if (isset($_POST['acp_stock'][$key])) {
            update_post_meta($post_id, '_acp_stock_' . $key, absint(wp_unslash($_POST['acp_stock'][$key])));
        }
    }
});

add_action('woocommerce_single_product_summary', function () {
    global $product;
    if (!$product) return;
    echo '<section class="acp-branches" dir="rtl"><h3>التوفر في الفروع (تجريبي)</h3><ul>';
    foreach (['aleppo_1' => 'فرع حلب ١', 'aleppo_2' => 'فرع حلب ٢', 'aleppo_3' => 'فرع حلب ٣', 'aleppo_4' => 'فرع حلب ٤'] as $key => $label) {
        echo '<li>' . esc_html($label) . ': ' . esc_html((string) absint($product->get_meta('_acp_stock_' . $key, true))) . '</li>';
    }
    echo '</ul></section>';
}, 35);

add_action('wp_enqueue_scripts', function () {
    if (!class_exists('WooCommerce')) return;
    wp_register_style('acp-demo', false, [], '0.1.0');
    wp_enqueue_style('acp-demo');
    wp_add_inline_style('acp-demo', 'body{font-family:Tahoma,Arial,sans-serif}.site-header{border-bottom:1px solid #ddd}.button,.single_add_to_cart_button{background:#111!important;color:#fff!important;border-radius:0!important}.acp-branches{background:#f6f6f6;padding:16px;margin:20px 0}.acp-branches ul{padding-right:20px}');
});
