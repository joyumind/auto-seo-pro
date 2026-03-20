<?php
defined('ABSPATH') || exit;

final class AutoSEO_Pro {
    private static $instance = null;

    public static function instance() {
        if ( null === self::$instance ) {
            self::$instance = new self();
            self::$instance->init();
        }

        return self::$instance;
    }

    private function __construct() {
        // private to enforce singleton
    }

    public static function activate() {
        require_once plugin_dir_path( dirname(__FILE__) ) . 'includes/class-autoseo-db.php';
        AutoSEO_DB::install();
        AutoSEO_Cron::schedule_events();
    }

    public static function deactivate() {
        AutoSEO_Cron::clear_events();
    }

    private function init() {
        $this->includes();
        $this->setup_hooks();
    }

    private function includes() {
        require_once plugin_dir_path(__FILE__) . 'class-autoseo-db.php';
        require_once plugin_dir_path(__FILE__) . 'class-autoseo-logger.php';
        require_once plugin_dir_path(__FILE__) . 'class-autoseo-ai-provider-base.php';
        require_once plugin_dir_path(__FILE__) . 'class-autoseo-provider-gemini.php';
        require_once plugin_dir_path(__FILE__) . 'class-autoseo-provider-cohere.php';
        require_once plugin_dir_path(__FILE__) . 'class-autoseo-ai-manager.php';
        require_once plugin_dir_path(__FILE__) . 'class-autoseo-generator.php';
        require_once plugin_dir_path(__FILE__) . 'class-autoseo-publisher.php';
        require_once plugin_dir_path(__FILE__) . 'class-autoseo-image-handler.php';
        require_once plugin_dir_path(__FILE__) . 'class-autoseo-scheduler.php';
        require_once plugin_dir_path(__FILE__) . 'class-autoseo-job-processor.php';
        require_once plugin_dir_path(__FILE__) . 'class-autoseo-admin.php';
        require_once plugin_dir_path(__FILE__) . 'class-autoseo-cron.php';
    }

    private function setup_hooks() {
        add_action('init', array( 'AutoSEO_Admin', 'init' ));
        add_action('wp_ajax_autoseo_start_bulk', array( 'AutoSEO_Admin', 'ajax_start_bulk_generation' ));
        add_action('wp_ajax_autoseo_process_job', array( 'AutoSEO_Admin', 'ajax_process_job' ));
        add_action('autoseo_process_job', array( 'AutoSEO_Job_Processor', 'handle_job' ));
        add_action('autoseo_daily_cleanup', array( 'AutoSEO_Cron', 'daily_cleanup' ));
    }
}
