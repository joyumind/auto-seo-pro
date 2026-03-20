<?php
defined('ABSPATH') || exit;

class AutoSEO_Scheduler {
    public function calculate_schedule( $count ) {
        $settings = get_option('autoseo_pro_settings', array());
        $per_day = max(1, intval($settings['articles_per_day'] ?? 1));

        $peak_hours = array(9, 11, 13, 15, 18, 20);
        $dates = array();
        $current_date = new DateTime('now', wp_timezone());
        $current_date->modify('+1 day');

        while (count($dates) < $count) {
            $weekday = intval($current_date->format('N'));
            if ($weekday === 6 || $weekday === 7) {
                $current_date->modify('+1 day');
                continue;
            }

            for ($i = 0; $i < $per_day && count($dates) < $count; $i++) {
                $hour_key = $i % count($peak_hours);
                $scheduled = clone $current_date;
                $scheduled->setTime($peak_hours[$hour_key], 0, 0);
                $dates[] = $scheduled->format('Y-m-d H:i:s');
            }

            $current_date->modify('+1 day');
        }

        return $dates;
    }
}
