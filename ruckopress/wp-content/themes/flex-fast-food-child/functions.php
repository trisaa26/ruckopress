<?php
/**
 * flex-fast-food Child functions and definitions
 *
 * @link https://developer.wordpress.org/themes/basics/theme-functions/
 */


function flex_fast_food_child_styles() {

    wp_enqueue_style(
        'flex-fast-food-parent',
        get_template_directory_uri() . '/style.css'
    );

    wp_enqueue_style(
        'flex-fast-food-child',
        get_stylesheet_uri(),
        array('flex-fast-food-parent'),
        wp_get_theme()->get('Version')
    );

}
add_action('wp_enqueue_scripts', 'flex_fast_food_child_styles');
