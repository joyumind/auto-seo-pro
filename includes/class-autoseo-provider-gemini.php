<?php
defined('ABSPATH') || exit;

class AutoSEO_Gemini_Provider extends AutoSEO_AI_Provider_Base {
    public function generate($topic) {
        $api_key = sanitize_text_field($this->config['gemini_api_key'] ?? '');
        if ( empty($api_key) ) {
            return false;
        }

        $prompt_data = $this->build_system_prompt($topic);
        $body = json_encode(array(
            'model' => 'gpt-4o',
            'prompt' => $prompt_data['system'] . "\n" . $prompt_data['user'],
            'max_tokens' => 1800,
        ));

        $response = wp_remote_post('https://api.gemini.example.com/v1/generate', array(
            'headers' => array(
                'Authorization' => 'Bearer ' . $api_key,
                'Content-Type' => 'application/json',
            ),
            'body' => $body,
            'timeout' => 30,
        ));

        if ( is_wp_error($response) ) {
            return false;
        }

        $raw = wp_remote_retrieve_body($response);
        return $this->parse_response($raw);
    }
}
