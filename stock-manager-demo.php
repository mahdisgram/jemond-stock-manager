<?php
/**
 * Plugin Name: Stock Manager Demo
 * Description: Generic stock tracking example for WordPress.
 * Version: 0.1.0
 * Requires PHP: 7.4
 */
if (!defined('ABSPATH')) { exit; }

add_action('init', function () {
    register_post_type('demo_stock_item', [
        'labels' => ['name' => 'Stock Items', 'singular_name' => 'Stock Item'],
        'public' => false,
        'show_ui' => true,
        'show_in_menu' => true,
        'supports' => ['title'],
        'capability_type' => 'post',
    ]);
});

add_action('add_meta_boxes', function () {
    add_meta_box('demo_stock_qty', 'Stock quantity', function ($post) {
        wp_nonce_field('demo_stock_save', 'demo_stock_nonce');
        $qty = (int) get_post_meta($post->ID, '_demo_stock_qty', true);
        echo '<label for="demo_stock_qty_input">Quantity</label> ';
        echo '<input id="demo_stock_qty_input" type="number" min="0" name="demo_stock_qty" value="' . esc_attr((string) $qty) . '">';
    }, 'demo_stock_item', 'normal', 'default');
});

add_action('save_post_demo_stock_item', function ($post_id) {
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) { return; }
    if (!current_user_can('edit_post', $post_id)) { return; }
    if (!isset($_POST['demo_stock_nonce']) ||
        !wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['demo_stock_nonce'])), 'demo_stock_save')) {
        return;
    }
    if (!isset($_POST['demo_stock_qty'])) { return; }
    $qty = max(0, (int) wp_unslash($_POST['demo_stock_qty']));
    update_post_meta($post_id, '_demo_stock_qty', $qty);
});
