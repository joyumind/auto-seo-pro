<?php
defined('ABSPATH') || exit;

if ( ! defined('WP_UNINSTALL_PLUGIN') ) {
    exit;
}

global $wpdb;

$wpdb->query('DROP TABLE IF EXISTS ' . $wpdb->prefix . 'autoseo_jobs');
$wpdb->query('DROP TABLE IF EXISTS ' . $wpdb->prefix . 'autoseo_logs');

delete_option('autoseo_pro_settings');
