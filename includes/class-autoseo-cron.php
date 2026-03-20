<?php
defined('ABSPATH') || exit;

class AutoSEO_Cron {
    const HOOK = 'autoseo_daily_cleanup';

    public static function schedule_events() {
        if ( ! wp_next_scheduled(self::HOOK) ) {
            wp_schedule_event(time(), 'daily', self::HOOK);
        }
    }

    public static function clear_events() {
        $timestamp = wp_next_scheduled(self::HOOK);
        if ( $timestamp ) {
            wp_unschedule_event($timestamp, self::HOOK);
        }
    }

    public static function daily_cleanup() {
        AutoSEO_DB::purge_old_logs();
    }
}
