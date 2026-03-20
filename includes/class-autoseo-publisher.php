<?php
defined('ABSPATH') || exit;

class AutoSEO_Publisher {
    public function publish($content_model, $scheduled_at, $topic) {
        $post_data = array(
            'post_title'   => $content_model['title'],
            'post_name'    => $content_model['slug'],
            'post_content' => $content_model['content'] . '\n' . $content_model['faq_schema'],
            'post_status'  => 'future',
            'post_type'    => 'post',
            'post_date'    => $scheduled_at,
        );

        $post_id = wp_insert_post($post_data, true);
        if ( is_wp_error($post_id) ) {
            return $post_id;
        }

        update_post_meta($post_id, '_yoast_wpseo_metadesc', $content_model['meta_desc']);

        if ( function_exists('is_plugin_active') && is_plugin_active('wordpress-seo/wp-seo.php') ) {
            update_post_meta($post_id, '_yoast_wpseo_focuskw', sanitize_text_field($topic));
        }

        return $post_id;
    }
}
