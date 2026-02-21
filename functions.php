<?php
/**
 * Theme Functions
 */

if (!defined('ABSPATH')) {
    exit; // Exit if accessed directly
}

define('VP_TRANSLATOR_PATH', get_stylesheet_directory() . '/');
define('VP_TRANSLATOR_URL', get_stylesheet_directory_uri() . '/');

// Includes Backend logic
require_once VP_TRANSLATOR_PATH . 'includes/ajax-handler.php';
require_once VP_TRANSLATOR_PATH . 'includes/pdf-generator.php';

function vp_translator_theme_scripts()
{
    wp_enqueue_style('vp-google-font', 'https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap', array(), null);
    wp_enqueue_style('vp-translator-theme-css', get_stylesheet_uri(), array(), '2.0.2');
    wp_enqueue_script('vp-translator-theme-js', VP_TRANSLATOR_URL . 'assets/app.js', array('jquery'), '2.0.1', true);

    wp_localize_script('vp-translator-theme-js', 'vpTranslatorArgs', array(
        'ajax_url' => admin_url('admin-ajax.php'),
        'nonce' => wp_create_nonce('vp_translator_nonce'),
        'theme_url' => VP_TRANSLATOR_URL
    ));
}
add_action('wp_enqueue_scripts', 'vp_translator_theme_scripts');

function vp_configure_theme_support()
{
    add_theme_support('title-tag');
}
add_action('after_setup_theme', 'vp_configure_theme_support');
