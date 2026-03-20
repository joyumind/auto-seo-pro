<?php
defined('ABSPATH') || exit;

class AutoSEO_Job_Processor {
    public static function handle_job($job_id) {
        global $wpdb;

        $table = $wpdb->prefix . 'autoseo_jobs';
        $job = $wpdb->get_row($wpdb->prepare("SELECT * FROM $table WHERE id = %d", $job_id));
        if ( ! $job ) {
            return;
        }

        AutoSEO_DB::update_job($job_id, array('status' => 'processing'));
        AutoSEO_Logger::info($job_id, 'Starting job.');

        $generator = new AutoSEO_Generator();
        $output = $generator->generate_for_topic($job->topic);

        if ( ! $output ) {
            AutoSEO_DB::update_job($job_id, array('status' => 'failed'));
            AutoSEO_Logger::error($job_id, 'AI provider failed to generate content.');
            return;
        }

        $publisher = new AutoSEO_Publisher();
        $post_id = $publisher->publish($output, $job->scheduled_at ?? current_time('mysql'), $job->topic);

        if ( is_wp_error($post_id) ) {
            AutoSEO_DB::update_job($job_id, array('status' => 'failed'));
            AutoSEO_Logger::error($job_id, 'Post creation failed: ' . $post_id->get_error_message());
            return;
        }

        $img_url = 'https://source.unsplash.com/1600x900/?' . rawurlencode($job->topic);
        $image_handler = new AutoSEO_Image_Handler();
        $image_handler->fetch_and_attach($img_url, $post_id);

        AutoSEO_DB::update_job($job_id, array(
            'status' => 'completed',
            'provider' => sanitize_text_field($job->provider ?? ''),
            'result' => wp_json_encode($output),
        ));
        AutoSEO_Logger::info($job_id, 'Job completed successfully.');
    }
}
