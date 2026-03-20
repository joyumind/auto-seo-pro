<?php
defined('ABSPATH') || exit;

class AutoSEO_Image_Handler {
    public function fetch_and_attach($image_url, $post_id) {
        $image_url = esc_url_raw($image_url);
        if ( empty($image_url) || ! filter_var($image_url, FILTER_VALIDATE_URL) ) {
            return false;
        }

        $workers = get_option('autoseo_pro_settings', array());
        $endpoints_raw = $workers['cloudflare_workers'] ?? '';
        $endpoints = array_filter(array_map('trim', explode("\n", $endpoints_raw)));

        if ( empty($endpoints) ) {
            $endpoints = array('https://cf-worker-example.com/fetch');
        }

        $worker_url = $endpoints[array_rand($endpoints)];
        $fetch_url = add_query_arg('url', rawurlencode($image_url), $worker_url);

        $response = wp_remote_get($fetch_url, array('timeout' => 30));
        if ( is_wp_error($response) ) {
            return false;
        }

        $body = wp_remote_retrieve_body($response);
        if ( empty($body) ) {
            return false;
        }

        require_once ABSPATH . 'wp-admin/includes/file.php';
        require_once ABSPATH . 'wp-admin/includes/media.php';
        require_once ABSPATH . 'wp-admin/includes/image.php';

        $tmp = wp_tempnam($image_url);
        if ( ! $tmp ) {
            return false;
        }

        file_put_contents($tmp, $body);

        $file_array = array(
            'name' => basename($image_url),
            'tmp_name' => $tmp,
        );

        $file_array = array(
            'name' => basename($image_url),
            'tmp_name' => $tmp,
        );

        $attachment_id = media_handle_sideload($file_array, $post_id);
        if ( is_wp_error($attachment_id) ) {
            @unlink($tmp);
            return false;
        }

        set_post_thumbnail($post_id, $attachment_id);
        return $attachment_id;
    }
}
