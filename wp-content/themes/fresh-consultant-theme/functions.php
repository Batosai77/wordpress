<?php
/** Theme setup and assets. */
function fresh_consultant_setup() {
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('custom-logo');
    add_theme_support('html5', array('search-form', 'gallery', 'caption', 'style', 'script'));
}
add_action('after_setup_theme', 'fresh_consultant_setup');

function fresh_consultant_assets() {
    wp_enqueue_style('fresh-consultant-fonts', 'https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Poppins:wght@400;500;600;700&display=swap', array(), null);
    wp_enqueue_style('fresh-consultant-style', get_stylesheet_uri(), array('fresh-consultant-fonts'), '1.0.0');
    wp_enqueue_script('fresh-consultant-site', get_template_directory_uri() . '/assets/js/site.js', array(), '1.0.0', true);
}
add_action('wp_enqueue_scripts', 'fresh_consultant_assets');
