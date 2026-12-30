<?php
/**
 * Chức năng: nạp CSS/JS và thêm tính năng, hook cho theme.
 * File này chạy trước functions.php của theme cha, không ghi đè nó.
 */

function hello_elementor_child_enqueue_styles() {

    wp_enqueue_style(
        'parent-style',
        get_template_directory_uri() . '/style.css'
    );

    wp_enqueue_style(
        'child-style',
        get_stylesheet_uri(),
        array('parent-style'),
        wp_get_theme()->get('Version')
    );
}

add_action('wp_enqueue_scripts', 'hello_elementor_child_enqueue_styles', 20);

// Bài 3: hiển thị lời chào ở cuối trang
function my_training_message() {
    echo '<p class="training-message" style="text-align:center;">Xin chào, đây là bài tập thực hành WordPress.</p>';
}
add_action('wp_footer', 'my_training_message');
// Bài 4: nạp custom.css
function child_enqueue_custom_css() {
    wp_enqueue_style(
        'child-custom',
        get_stylesheet_directory_uri() . '/custom.css',
        array('child-style'),
        '1.0.0'
    );
}
add_action('wp_enqueue_scripts', 'child_enqueue_custom_css', 30);