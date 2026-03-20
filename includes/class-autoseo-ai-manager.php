<?php
defined('ABSPATH') || exit;

class AutoSEO_AI_Manager {
    private $config = array();

    public function __construct() {
        $this->config = get_option('autoseo_pro_settings', array());
    }

    public function generate($topic) {
        $provider_name = sanitize_text_field($this->config['primary_provider'] ?? 'gemini');
        $fallback_name = sanitize_text_field($this->config['fallback_provider'] ?? 'cohere');

        $provider = $this->get_provider_instance($provider_name);
        $result = $provider ? $provider->generate($topic) : false;

        if ( ! $result ) {
            $provider = $this->get_provider_instance($fallback_name);
            $result = $provider ? $provider->generate($topic) : false;
        }

        return $result;
    }

    private function get_provider_instance($name) {
        if ( 'cohere' === $name ) {
            return new AutoSEO_Cohere_Provider($this->config);
        }

        return new AutoSEO_Gemini_Provider($this->config);
    }
}
