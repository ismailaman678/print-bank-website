
<?php

function print_bank_theme_setup() {
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');

    register_nav_menus(array(
        'primary' => 'Primary Menu'
    ));
}

add_action('after_setup_theme', 'print_bank_theme_setup');

function print_bank_enqueue_styles() {
    wp_enqueue_style(
        'print-bank-style',
        get_stylesheet_uri(),
        array(),
        '1.0'
    );
}

add_action('wp_enqueue_scripts', 'print_bank_enqueue_styles');
