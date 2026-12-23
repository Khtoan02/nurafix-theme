<?php
/**
 * Dawn Bridge® NURA-FIX Theme Functions & Definitions
 *
 * @package Nurafix
 * @version 1.0.0
 */

if (!defined('ABSPATH')) {
    exit;
}

define('NURAFIX_VERSION', '1.0.0');
define('NURAFIX_DIR', get_template_directory());
define('NURAFIX_URI', get_template_directory_uri());

/**
 * Theme setup and supports.
 */
function nurafix_setup()
{
    load_theme_textdomain('nurafix', NURAFIX_DIR . '/languages');

    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('automatic-feed-links');
    add_theme_support('responsive-embeds');
    add_theme_support('align-wide');

    add_theme_support('html5', array(
        'search-form',
        'comment-form',
        'comment-list',
        'gallery',
        'caption',
        'style',
        'script',
    ));

    add_theme_support('custom-logo', array(
        'height'      => 60,
        'width'       => 220,
        'flex-width'  => true,
        'flex-height' => true,
    ));
}
add_action('after_setup_theme', 'nurafix_setup');

/**
 * Clean up unnecessary WordPress head bloat for faster LCP.
 */
function nurafix_clean_wp_head()
{
    remove_action('wp_head', 'print_emoji_detection_script', 7);
    remove_action('admin_print_scripts', 'print_emoji_detection_script');
    remove_action('wp_print_styles', 'print_emoji_styles');
    remove_action('admin_print_styles', 'print_emoji_styles');
    remove_filter('the_content_feed', 'wp_staticize_emoji');
    remove_filter('comment_text_rss', 'wp_staticize_emoji');
    remove_filter('wp_mail', 'wp_staticize_emoji_for_email');

    remove_action('wp_head', 'rsd_link');
    remove_action('wp_head', 'wlwmanifest_link');
    remove_action('wp_head', 'wp_generator');
    remove_action('wp_head', 'feed_links_extra', 3);

    if (!is_admin()) {
        wp_deregister_script('wp-embed');
    }
}
add_action('init', 'nurafix_clean_wp_head');

/**
 * Add preconnect resource hints for Google Fonts.
 */
function nurafix_resource_hints($urls, $relation_type)
{
    if ('preconnect' === $relation_type) {
        $urls[] = array(
            'href' => 'https://fonts.googleapis.com',
        );
        $urls[] = array(
            'href'        => 'https://fonts.gstatic.com',
            'crossorigin' => true,
        );
    }

    return $urls;
}
add_filter('wp_resource_hints', 'nurafix_resource_hints', 10, 2);

/**
 * Enqueue theme stylesheets and scripts.
 */
function nurafix_enqueue_assets()
{
    $fonts_url = 'https://fonts.googleapis.com/css2?family=Baloo+2:wght@600;700;800&family=Nunito:ital,wght@0,500;0,600;0,700;0,800;1,600&display=swap';
    wp_enqueue_style('nurafix-google-fonts', $fonts_url, array(), null);

    $css_file = NURAFIX_DIR . '/assets/css/styles.css';
    $css_ver  = file_exists($css_file) ? (string) filemtime($css_file) : NURAFIX_VERSION;

    wp_enqueue_style(
        'nurafix-theme-style',
        get_stylesheet_uri(),
        array(),
        NURAFIX_VERSION
    );

    wp_enqueue_style(
        'nurafix-landing-style',
        NURAFIX_URI . '/assets/css/styles.css',
        array('nurafix-google-fonts', 'nurafix-theme-style'),
        $css_ver
    );

    $js_file = NURAFIX_DIR . '/assets/js/app.js';
    $js_ver  = file_exists($js_file) ? (string) filemtime($js_file) : NURAFIX_VERSION;

    wp_enqueue_script(
        'nurafix-app',
        NURAFIX_URI . '/assets/js/app.js',
        array(),
        $js_ver,
        true
    );

    wp_localize_script('nurafix-app', 'nurafixTheme', array(
        'themeUri'  => NURAFIX_URI,
        'assetsUri' => NURAFIX_URI . '/assets',
        'homeUrl'   => home_url('/'),
    ));
}
add_action('wp_enqueue_scripts', 'nurafix_enqueue_assets');

/**
 * Default document title for the NURA-FIX landing page.
 */
function nurafix_document_title($title)
{
    if (is_front_page() || is_home()) {
        return 'Dawn Bridge® NURA-FIX – Con Tập Trung Hơn, Học Hỏi Nhanh Hơn';
    }

    return $title;
}
add_filter('pre_get_document_title', 'nurafix_document_title');
