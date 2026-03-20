<?php
defined('ABSPATH') || exit;

class AutoSEO_Logger {
    public static function log($job_id, $message, $level = 'info') {
        AutoSEO_DB::log($job_id, $level, $message);
    }

    public static function error($job_id, $message) {
        self::log($job_id, $message, 'error');
    }

    public static function info($job_id, $message) {
        self::log($job_id, $message, 'info');
    }

    public static function warn($job_id, $message) {
        self::log($job_id, $message, 'warning');
    }
}
