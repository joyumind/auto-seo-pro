<?php defined('ABSPATH') || exit; ?>
<div class="wrap">
    <h1><?php esc_html_e('AutoSEO Pro Settings', 'autoseo-pro'); ?></h1>

    <h2 class="nav-tab-wrapper">
        <a class="nav-tab <?php echo $tab === 'general' ? 'nav-tab-active' : ''; ?>" href="?page=autoseo-pro&tab=general"><?php esc_html_e('General', 'autoseo-pro'); ?></a>
        <a class="nav-tab <?php echo $tab === 'bulk' ? 'nav-tab-active' : ''; ?>" href="?page=autoseo-pro&tab=bulk"><?php esc_html_e('Bulk Generation', 'autoseo-pro'); ?></a>
        <a class="nav-tab <?php echo $tab === 'logs' ? 'nav-tab-active' : ''; ?>" href="?page=autoseo-pro&tab=logs"><?php esc_html_e('Logs', 'autoseo-pro'); ?></a>
    </h2>

    <?php if ($tab === 'general') : ?>
        <form method="post" action="options.php">
            <?php settings_fields('autoseo_pro_settings_group'); ?>
            <?php do_settings_sections('autoseo_pro_settings_group'); ?>

            <table class="form-table">
                <tr>
                    <th><label for="autoseo_primary_provider"><?php esc_html_e('Primary Provider', 'autoseo-pro'); ?></label></th>
                    <td>
                        <select name="autoseo_pro_settings[primary_provider]" id="autoseo_primary_provider">
                            <option value="gemini" <?php selected('gemini', $settings['primary_provider'] ?? 'gemini'); ?>>Gemini</option>
                            <option value="cohere" <?php selected('cohere', $settings['primary_provider'] ?? 'gemini'); ?>>Cohere</option>
                        </select>
                    </td>
                </tr>
                <tr>
                    <th><label for="autoseo_fallback_provider"><?php esc_html_e('Fallback Provider', 'autoseo-pro'); ?></label></th>
                    <td>
                        <select name="autoseo_pro_settings[fallback_provider]" id="autoseo_fallback_provider">
                            <option value="cohere" <?php selected('cohere', $settings['fallback_provider'] ?? 'cohere'); ?>>Cohere</option>
                            <option value="gemini" <?php selected('gemini', $settings['fallback_provider'] ?? 'cohere'); ?>>Gemini</option>
                        </select>
                    </td>
                </tr>
                <tr>
                    <th><label for="autoseo_gemini_api_key"><?php esc_html_e('Gemini API Key', 'autoseo-pro'); ?></label></th>
                    <td><input type="text" id="autoseo_gemini_api_key" name="autoseo_pro_settings[gemini_api_key]" value="<?php echo esc_attr($settings['gemini_api_key'] ?? ''); ?>" class="regular-text"></td>
                </tr>
                <tr>
                    <th><label for="autoseo_cohere_api_key"><?php esc_html_e('Cohere API Key', 'autoseo-pro'); ?></label></th>
                    <td><input type="text" id="autoseo_cohere_api_key" name="autoseo_pro_settings[cohere_api_key]" value="<?php echo esc_attr($settings['cohere_api_key'] ?? ''); ?>" class="regular-text"></td>
                </tr>
                <tr>
                    <th><label for="autoseo_articles_per_day"><?php esc_html_e('Articles Per Day', 'autoseo-pro'); ?></label></th>
                    <td><input type="number" id="autoseo_articles_per_day" name="autoseo_pro_settings[articles_per_day]" min="1" value="<?php echo esc_attr($settings['articles_per_day'] ?? 1); ?>" class="small-text"></td>
                </tr>
                <tr>
                    <th><label for="autoseo_cloudflare_workers"><?php esc_html_e('Cloudflare Worker Pool (one per line)', 'autoseo-pro'); ?></label></th>
                    <td><textarea id="autoseo_cloudflare_workers" name="autoseo_pro_settings[cloudflare_workers]" rows="4" cols="50"><?php echo esc_textarea($settings['cloudflare_workers'] ?? 'https://cf-worker-example.com/fetch'); ?></textarea></td>
                </tr>
            </table>

            <?php submit_button(); ?>
        </form>
    <?php elseif ($tab === 'bulk') : ?>
        <h2><?php esc_html_e('Bulk Generation', 'autoseo-pro'); ?></h2>
        <p><?php esc_html_e('Create multiple SEO jobs and process them asynchronously.', 'autoseo-pro'); ?></p>

        <p>
            <label for="autoseo_topic"><?php esc_html_e('Topic', 'autoseo-pro'); ?></label><br>
            <input type="text" id="autoseo_topic" class="regular-text" placeholder="e.g. Keto recipes" />
        </p>

        <p>
            <label for="autoseo_count"><?php esc_html_e('Number of Articles', 'autoseo-pro'); ?></label><br>
            <input type="number" id="autoseo_count" class="small-text" min="1" value="1" />
        </p>

        <button id="autoseo_start_bulk" class="button button-primary"><?php esc_html_e('Start Bulk Generation', 'autoseo-pro'); ?></button>

        <div id="autoseo_progress" style="margin-top:15px; display:none;">
            <div id="autoseo_progress_bar" style="width:0%; height:20px; background:#00a0d2;"></div>
            <p id="autoseo_progress_text"></p>
        </div>

    <?php elseif ($tab === 'logs') : ?>
        <h2><?php esc_html_e('Recent Logs', 'autoseo-pro'); ?></h2>
        <?php
            global $wpdb;
            $logs = $wpdb->get_results("SELECT * FROM {$wpdb->prefix}autoseo_logs ORDER BY created_at DESC LIMIT 100");
        ?>
        <table class="widefat fixed striped">
            <thead><tr><th>ID</th><th>Job ID</th><th>Level</th><th>Message</th><th>Date</th></tr></thead>
            <tbody>
                <?php foreach ($logs as $log): ?>
                <tr>
                    <td><?php echo esc_html($log->id); ?></td>
                    <td><?php echo esc_html($log->job_id); ?></td>
                    <td><?php echo esc_html($log->level); ?></td>
                    <td><?php echo esc_html($log->message); ?></td>
                    <td><?php echo esc_html($log->created_at); ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</div>
