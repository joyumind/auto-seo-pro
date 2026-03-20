<?php
/**
 * Plugin Name: AutoSEO Pro
 * Plugin URI:  https://example.com/autoseo-pro
 * Description: AI-driven content generation and scheduling plugin for WordPress.
 * Version:     1.0.0
 * Author:      AutoSEO Team
 * Text Domain: autoseo-pro
 */

defined('ABSPATH') || exit;

if ( ! class_exists('AutoSEO_Pro') ) {
    require_once plugin_dir_path(__FILE__) . 'includes/class-autoseo-main.php';

    register_activation_hook(__FILE__, array('AutoSEO_Pro', 'activate'));
    register_deactivation_hook(__FILE__, array('AutoSEO_Pro', 'deactivate'));

    AutoSEO_Pro::instance();
}
