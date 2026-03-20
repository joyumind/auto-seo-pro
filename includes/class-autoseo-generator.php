<?php
defined('ABSPATH') || exit;

class AutoSEO_Generator {
    private $ai_manager;

    public function __construct() {
        $this->ai_manager = new AutoSEO_AI_Manager();
    }

    public function generate_for_topic($topic) {
        return $this->ai_manager->generate($topic);
    }
}
