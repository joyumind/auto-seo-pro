<?php
defined('ABSPATH') || exit;

abstract class AutoSEO_AI_Provider_Base {
    protected $config = array();

    public function __construct($config = array()) {
        $this->config = $config;
    }

    abstract public function generate($topic);

    protected function build_system_prompt($topic) {
        $instruction = "Role: SEO Expert. Output: JSON format containing (Title, Slug, Content in HTML, Meta Description, FAQ Schema).";
        $instruction .= "\nUse English for code and Arabic for explanations.";
        $prompt = array(
            'system' => $instruction,
            'user' => "Create highly optimized SEO article for the topic: " . sanitize_text_field($topic),
        );

        return $prompt;
    }

    protected function parse_response($raw) {
        $json = json_decode($raw, true);
        if (json_last_error() !== JSON_ERROR_NONE) {
            return false;
        }

        if (empty($json['Title']) || empty($json['Content in HTML'])) {
            return false;
        }

        return array(
            'title' => sanitize_text_field($json['Title']),
            'slug' => sanitize_title($json['Slug'] ?? $json['Title']),
            'content' => wp_kses_post($json['Content in HTML']),
            'meta_desc' => sanitize_text_field($json['Meta Description'] ?? ''),
            'faq_schema' => wp_kses_post($json['FAQ Schema'] ?? ''),
        );
    }
}
