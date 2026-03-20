<?php
defined('ABSPATH') || exit;

class AutoSEO_DB {
    public static function install() {
        global $wpdb;

        $charset_collate = $wpdb->get_charset_collate();
        $jobs_table = $wpdb->prefix . 'autoseo_jobs';
        $logs_table = $wpdb->prefix . 'autoseo_logs';

        require_once ABSPATH . 'wp-admin/includes/upgrade.php';

        $sql = "CREATE TABLE $jobs_table (
            id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
            topic VARCHAR(255) NOT NULL,
            status VARCHAR(32) NOT NULL DEFAULT 'pending',
            scheduled_at DATETIME NULL,
            provider VARCHAR(32) NULL,
            result LONGTEXT NULL,
            created_at DATETIME NOT NULL,
            updated_at DATETIME NOT NULL,
            PRIMARY KEY (id),
            KEY status_idx (status),
            KEY scheduled_at_idx (scheduled_at)
        ) $charset_collate;";

        dbDelta($sql);

        $sql = "CREATE TABLE $logs_table (
            id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
            job_id BIGINT UNSIGNED NULL,
            level VARCHAR(20) NOT NULL,
            message TEXT NOT NULL,
            created_at DATETIME NOT NULL,
            PRIMARY KEY (id),
            KEY job_id_idx (job_id),
            KEY created_at_idx (created_at)
        ) $charset_collate;";

        dbDelta($sql);
    }

    public static function get_pending_job() {
        global $wpdb;
        $table = $wpdb->prefix . 'autoseo_jobs';

        return $wpdb->get_row($wpdb->prepare(
            "SELECT * FROM $table WHERE status = %s ORDER BY id ASC LIMIT 1", 'pending'
        ));
    }

    public static function update_job($id, $data) {
        global $wpdb;
        $table = $wpdb->prefix . 'autoseo_jobs';

        $data['updated_at'] = current_time('mysql');

        $wpdb->update($table, $data, array('id' => $id));
    }

    public static function log($job_id, $level, $message) {
        global $wpdb;
        $table = $wpdb->prefix . 'autoseo_logs';

        $wpdb->insert($table, array(
            'job_id' => $job_id,
            'level' => sanitize_text_field($level),
            'message' => wp_kses_post($message),
            'created_at' => current_time('mysql'),
        ));
    }

    public static function purge_old_logs() {
        global $wpdb;
        $table = $wpdb->prefix . 'autoseo_logs';
        $threshold = date('Y-m-d H:i:s', strtotime('-30 days'));

        $wpdb->query($wpdb->prepare("DELETE FROM $table WHERE created_at < %s", $threshold));
    }

    public static function insert_job($topic, $scheduled_at = null) {
        global $wpdb;
        $table = $wpdb->prefix . 'autoseo_jobs';

        $wpdb->insert($table, array(
            'topic' => sanitize_text_field($topic),
            'status' => 'pending',
            'scheduled_at' => $scheduled_at,
            'created_at' => current_time('mysql'),
            'updated_at' => current_time('mysql'),
        ));

        return $wpdb->insert_id;
    }

    public static function delete_all() {
        global $wpdb;
        $wpdb->query('DROP TABLE IF EXISTS ' . $wpdb->prefix . 'autoseo_jobs');
        $wpdb->query('DROP TABLE IF EXISTS ' . $wpdb->prefix . 'autoseo_logs');
    }
}
