<?php
defined('ABSPATH') || exit;

class AutoSEO_Admin {
    public static function init() {
        add_action('admin_menu', array(__CLASS__, 'add_menu'));
        add_action('admin_init', array(__CLASS__, 'register_settings'));
        add_action('admin_enqueue_scripts', array(__CLASS__, 'enqueue_assets'));
    }

    public static function add_menu() {
        add_menu_page(
            __('AutoSEO Pro', 'autoseo-pro'),
            __('AutoSEO Pro', 'autoseo-pro'),
            'manage_options',
            'autoseo-pro',
            array(__CLASS__, 'render_settings_page'),
            'dashicons-performance',
            58
        );
    }

    public static function register_settings() {
        register_setting('autoseo_pro_settings_group', 'autoseo_pro_settings', array(__CLASS__, 'sanitize_settings'));
    }

    public static function sanitize_settings($input) {
        $output = array();
        $output['primary_provider'] = sanitize_text_field($input['primary_provider'] ?? 'gemini');
        $output['fallback_provider'] = sanitize_text_field($input['fallback_provider'] ?? 'cohere');
        $output['gemini_api_key'] = sanitize_text_field($input['gemini_api_key'] ?? '');
        $output['cohere_api_key'] = sanitize_text_field($input['cohere_api_key'] ?? '');
        $output['articles_per_day'] = max(1, intval($input['articles_per_day'] ?? 1));
        $output['cloudflare_workers'] = sanitize_text_field($input['cloudflare_workers'] ?? '');
        return $output;
    }

    public static function enqueue_assets($hook) {
        if ($hook !== 'toplevel_page_autoseo-pro') {
            return;
        }

        wp_enqueue_style('autoseo-pro-admin', plugin_dir_url(dirname(__FILE__)) . 'admin/css/autoseo-admin.css');
        wp_enqueue_script('autoseo-pro-admin', plugin_dir_url(dirname(__FILE__)) . 'admin/js/autoseo-admin.js', array('jquery'), '1.0.0', true);
        wp_localize_script('autoseo-pro-admin', 'AutoSEOPro', array(
            'ajax_url' => admin_url('admin-ajax.php'),
            'nonce' => wp_create_nonce('autoseo_pro_nonce'),
        ));
    }

    public static function render_settings_page() {
        $settings = get_option('autoseo_pro_settings', array());
        $tab = isset($_GET['tab']) ? sanitize_text_field($_GET['tab']) : 'general';
        include plugin_dir_path(dirname(__FILE__)) . 'admin/templates/settings.php';
    }

    public static function ajax_start_bulk_generation() {
        check_admin_referer('autoseo_pro_nonce', 'nonce');
        if (!current_user_can('manage_options')) {
            wp_send_json_error('permission_denied');
        }

        $topic = sanitize_text_field(wp_unslash($_POST['topic'] ?? ''));
        $count = max(1, intval($_POST['count'] ?? 1));

        $scheduler = new AutoSEO_Scheduler();
        $dates = $scheduler->calculate_schedule($count);

        $job_ids = array();
        foreach ($dates as $date) {
            $job_ids[] = AutoSEO_DB::insert_job($topic, $date);
        }

        wp_send_json_success(array('total' => count($job_ids), 'job_ids' => $job_ids));
    }

    public static function ajax_process_job() {
        check_admin_referer('autoseo_pro_nonce', 'nonce');
        if (!current_user_can('manage_options')) {
            wp_send_json_error('permission_denied');
        }

        $job = AutoSEO_DB::get_pending_job();
        if (!$job) {
            wp_send_json_success(array('done' => true));
        }

        AutoSEO_DB::update_job($job->id, array('status' => 'processing'));
        do_action('autoseo_process_job', $job->id);

        wp_send_json_success(array('done' => false, 'processed_id' => $job->id));
    }
}
