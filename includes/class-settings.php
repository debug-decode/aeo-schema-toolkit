<?php
/**
 * File name: class-settings.php
 * Location: aeo-schema-toolkit/includes/class-settings.php
 * Created: 20260124 (24 JAN 2026)
 *
 * This file handles plugin settings and environment detection
 *
 * What this file does:
 * 1. Creates settings page under Settings → AEO Schema
 * 2. Provides production domain override option
 * 3. Auto-detects environment (production vs staging/dev)
 * 4. Provides helper methods for environment-aware output
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

class AEO_Settings {

    /**
     * Option key for storing settings
     */
    private static $option_key = 'aeo_schema_toolkit_settings';

    /**
     * Initialize settings
     */
    public static function init() {
        // Add settings page to admin menu
        add_action('admin_menu', array(__CLASS__, 'add_settings_page'));

        // Register settings
        add_action('admin_init', array(__CLASS__, 'register_settings'));
    }

    /**
     * Add settings page to WordPress admin
     */
    public static function add_settings_page() {
        add_options_page(
            'AEO Schema Toolkit Settings',           // Page title
            'AEO Schema',                            // Menu title
            'manage_options',                        // Capability
            'aeo-schema-toolkit',                    // Menu slug
            array(__CLASS__, 'render_settings_page') // Callback
        );
    }

    /**
     * Register plugin settings
     */
    public static function register_settings() {
        register_setting(
            'aeo_schema_toolkit_settings_group',     // Option group
            self::$option_key,                       // Option name
            array(__CLASS__, 'sanitize_settings')    // Sanitize callback
        );

        // Add settings section
        add_settings_section(
            'aeo_environment_section',               // Section ID
            'Environment Settings',                  // Section title
            array(__CLASS__, 'render_section_info'), // Callback
            'aeo-schema-toolkit'                     // Page slug
        );

        // Add production domain field
        add_settings_field(
            'production_domain',                     // Field ID
            'Production Domain',                     // Field title
            array(__CLASS__, 'render_domain_field'), // Callback
            'aeo-schema-toolkit',                    // Page slug
            'aeo_environment_section'                // Section ID
        );

        // Add auto-rewrite canonicals field
        add_settings_field(
            'auto_rewrite_canonicals',
            'Auto-Rewrite Canonicals',
            array(__CLASS__, 'render_rewrite_field'),
            'aeo-schema-toolkit',
            'aeo_environment_section'
        );

        // Add force noindex field
        add_settings_field(
            'force_noindex_nonprod',
            'Force Noindex on Non-Production',
            array(__CLASS__, 'render_noindex_field'),
            'aeo-schema-toolkit',
            'aeo_environment_section'
        );

        // Add custom non-production hostname patterns field (v2.1.9)
        add_settings_field(
            'nonprod_patterns',
            'Additional Non-Production Hostname Patterns',
            array(__CLASS__, 'render_patterns_field'),
            'aeo-schema-toolkit',
            'aeo_environment_section'
        );
    }

    /**
     * Render settings page
     */
    public static function render_settings_page() {
        if (!current_user_can('manage_options')) {
            return;
        }

        // Get current environment info for display
        $current_url = site_url();
        $is_production = self::is_production_environment();
        $prod_domain = self::get_production_domain();

        ?>
        <div class="wrap">
            <h1><?php echo esc_html(get_admin_page_title()); ?></h1>

            <div class="notice notice-info">
                <p>
                    <strong>Current Site URL:</strong> <?php echo esc_html($current_url); ?><br>
                    <strong>Detected Environment:</strong>
                    <?php if ($is_production): ?>
                        <span style="color: green;">&#10003; Production</span>
                    <?php else: ?>
                        <span style="color: orange;">&#9888; Staging/Development</span>
                    <?php endif; ?>
                    <br>
                    <strong>Detection Reason:</strong> <?php echo esc_html(self::get_detection_reason()); ?><br>
                    <strong>Production Domain:</strong> <?php echo esc_html($prod_domain); ?>
                </p>
            </div>

            <form action="options.php" method="post">
                <?php
                settings_fields('aeo_schema_toolkit_settings_group');
                do_settings_sections('aeo-schema-toolkit');
                submit_button('Save Settings');
                ?>
            </form>

            <div class="card">
                <h2>How This Works</h2>
                <ul>
                    <li><strong>Hostname Detection (automatic):</strong> If this site's hostname starts with <code>dev.</code>, <code>staging.</code>, or <code>test.</code>, or is <code>localhost</code>/<code>127.0.0.1</code>, the plugin treats it as non-production and forces <code>noindex, nofollow</code> site-wide. This survives cloning with no manual steps.</li>
                    <li><strong>Additional Patterns:</strong> Add your own hostname patterns below. Patterns ending in a period (e.g., <code>sandbox.</code>) match any hostname starting with that prefix. Patterns without a trailing period (e.g., <code>demo.clientsite.com</code>) must match the hostname exactly.</li>
                    <li><strong>Production Domain (fallback):</strong> Only used when no hostname pattern matches. If set and it differs from this site's URL, the site is treated as non-production. Leave blank on production.</li>
                    <li><strong>Auto-Rewrite Canonicals:</strong> On staging/dev, rewrites canonical URLs to use the current domain instead of production.</li>
                    <li><strong>Force Noindex:</strong> Applies to the Production Domain fallback path only. Hostname-detected environments are always forced to noindex/nofollow.</li>
                </ul>

                <h3>Typical Workflow</h3>
                <p>
                    <strong>Production site:</strong> Leave all settings at defaults. Plugin uses stored canonicals and robots settings as-is.<br>
                    <strong>Staging/Dev sites:</strong> Nothing to configure. Hostname detection forces noindex/nofollow site-wide the moment the plugin is restored from a clone.
                </p>
            </div>
        </div>
        <?php
    }

    /**
     * Render section info
     */
    public static function render_section_info() {
        echo '<p>Configure how the plugin handles different environments (production, staging, development).</p>';
    }

    /**
     * Render production domain field
     */
    public static function render_domain_field() {
        $settings = self::get_settings();
        $value = isset($settings['production_domain']) ? $settings['production_domain'] : '';
        ?>
        <input type="text"
               name="<?php echo esc_attr(self::$option_key); ?>[production_domain]"
               value="<?php echo esc_attr($value); ?>"
               class="regular-text"
               placeholder="https://silentfreeway.com">
        <p class="description">
            Leave empty to auto-detect. Set this if your production domain differs from this site's URL.
            Include https:// (e.g., https://silentfreeway.com)
        </p>
        <?php
    }

    /**
     * Render auto-rewrite canonicals field
     */
    public static function render_rewrite_field() {
        $settings = self::get_settings();
        $checked = isset($settings['auto_rewrite_canonicals']) ? $settings['auto_rewrite_canonicals'] : true;
        ?>
        <label>
            <input type="checkbox"
                   name="<?php echo esc_attr(self::$option_key); ?>[auto_rewrite_canonicals]"
                   value="1"
                   <?php checked($checked, true); ?>>
            Automatically rewrite canonical URLs to current domain on non-production environments
        </label>
        <p class="description">
            Recommended: Enabled. Prevents staging/dev sites from having canonicals pointing to production.
        </p>
        <?php
    }

    /**
     * Render force noindex field
     */
    public static function render_noindex_field() {
        $settings = self::get_settings();
        $checked = isset($settings['force_noindex_nonprod']) ? $settings['force_noindex_nonprod'] : true;
        ?>
        <label>
            <input type="checkbox"
                   name="<?php echo esc_attr(self::$option_key); ?>[force_noindex_nonprod]"
                   value="1"
                   <?php checked($checked, true); ?>>
            Force noindex/nofollow on non-production environments
        </label>
        <p class="description">
            Recommended: Enabled. Prevents search engines from indexing staging/dev sites.
        </p>
        <?php
    }

    /**
     * Render additional non-production hostname patterns field (v2.1.9)
     */
    public static function render_patterns_field() {
        $settings = self::get_settings();
        $value = isset($settings['nonprod_patterns']) ? $settings['nonprod_patterns'] : '';
        ?>
        <textarea name="<?php echo esc_attr(self::$option_key); ?>[nonprod_patterns]"
                  rows="4"
                  class="regular-text"
                  placeholder="sandbox.&#10;demo.clientsite.com"><?php echo esc_textarea($value); ?></textarea>
        <p class="description">
            One per line. Always active in addition to the built-in patterns
            (<code>dev.</code>, <code>staging.</code>, <code>test.</code>, <code>localhost</code>, <code>127.0.0.1</code>).<br>
            End a pattern with a period (e.g., <code>sandbox.</code>) to match any hostname starting with it.
            Otherwise the hostname must match exactly (e.g., <code>demo.clientsite.com</code>).
        </p>
        <?php
    }

    /**
     * Sanitize settings before saving
     */
    public static function sanitize_settings($input) {
        $sanitized = array();

        // Sanitize production domain
        if (isset($input['production_domain'])) {
            $sanitized['production_domain'] = esc_url_raw(trim($input['production_domain']));
        }

        // Sanitize checkboxes
        $sanitized['auto_rewrite_canonicals'] = isset($input['auto_rewrite_canonicals']) ? true : false;
        $sanitized['force_noindex_nonprod'] = isset($input['force_noindex_nonprod']) ? true : false;

        // Sanitize custom non-production hostname patterns (v2.1.9)
        if (isset($input['nonprod_patterns'])) {
            $lines = preg_split('/[\r\n,]+/', (string) $input['nonprod_patterns']);
            $clean = array();
            foreach ($lines as $line) {
                $line = strtolower(trim(sanitize_text_field($line)));
                if ($line !== '') {
                    $clean[] = $line;
                }
            }
            $sanitized['nonprod_patterns'] = implode("\n", array_unique($clean));
        }

        return $sanitized;
    }

    /**
     * Get all settings
     *
     * @return array Settings with defaults
     */
    public static function get_settings() {
        $defaults = array(
            'production_domain' => '',
            'auto_rewrite_canonicals' => true,
            'force_noindex_nonprod' => true,
            'nonprod_patterns' => ''
        );

        $settings = get_option(self::$option_key, array());
        return wp_parse_args($settings, $defaults);
    }

    /**
     * Get production domain
     *
     * @return string Production domain URL
     */
    public static function get_production_domain() {
        $settings = self::get_settings();

        // If manually set, use that
        if (!empty($settings['production_domain'])) {
            return untrailingslashit($settings['production_domain']);
        }

        // Otherwise auto-detect from WordPress
        return untrailingslashit(site_url());
    }

    /**
     * Built-in non-production hostname patterns (v2.1.9)
     * Always active. Patterns ending in "." are prefix matches;
     * all others must match the hostname exactly.
     *
     * @return array
     */
    public static function get_default_nonprod_patterns() {
        return array('dev.', 'staging.', 'test.', 'localhost', '127.0.0.1');
    }

    /**
     * All active non-production patterns: built-in defaults + custom (v2.1.9)
     *
     * @return array
     */
    public static function get_nonprod_patterns() {
        $settings = self::get_settings();
        $custom = array();

        if (!empty($settings['nonprod_patterns'])) {
            $lines = preg_split('/[\r\n,]+/', (string) $settings['nonprod_patterns']);
            foreach ($lines as $line) {
                $line = strtolower(trim($line));
                if ($line !== '') {
                    $custom[] = $line;
                }
            }
        }

        return array_values(array_unique(array_merge(self::get_default_nonprod_patterns(), $custom)));
    }

    /**
     * Check whether this site's hostname matches a non-production pattern (v2.1.9)
     *
     * This is the primary environment check. It reads the live hostname at
     * runtime, so it survives clone/restore cycles: no database value or
     * wp-config constant is involved.
     *
     * @return bool True if hostname looks like a non-production site
     */
    public static function is_nonprod_hostname() {
        $host = wp_parse_url(site_url(), PHP_URL_HOST);

        if (empty($host)) {
            return false;
        }

        $host = strtolower($host);

        foreach (self::get_nonprod_patterns() as $pattern) {
            if (substr($pattern, -1) === '.') {
                // Prefix match: "dev." matches "dev.silentfreeway.com"
                if (strpos($host, $pattern) === 0) {
                    return true;
                }
            } else {
                // Exact match: "localhost", "demo.clientsite.com"
                if ($host === $pattern) {
                    return true;
                }
            }
        }

        return false;
    }

    /**
     * Check if current site is production environment
     *
     * Detection order (v2.1.9):
     * 1. Hostname patterns (automatic, survives cloning) - non-prod if matched
     * 2. WP_ENVIRONMENT_TYPE constant (optional manual override in wp-config.php)
     * 3. Production Domain setting (fallback, only when set) - non-prod if mismatch
     * 4. Otherwise: production
     *
     * Note: A blank Production Domain no longer means "this site is production
     * by definition." It simply means the fallback check is skipped.
     *
     * @return bool True if production, false if staging/dev
     */
    public static function is_production_environment() {
        // 1. Hostname pattern check (primary)
        if (self::is_nonprod_hostname()) {
            return false;
        }

        // 2. Optional wp-config.php override: define('WP_ENVIRONMENT_TYPE', 'staging');
        if (function_exists('wp_get_environment_type') && wp_get_environment_type() !== 'production') {
            return false;
        }

        // 3. Manual Production Domain comparison (only when explicitly set)
        $settings = self::get_settings();
        if (!empty($settings['production_domain'])) {
            $prod_url = untrailingslashit(trim($settings['production_domain']));
            $current_url = untrailingslashit(site_url());

            if (strcasecmp($prod_url, $current_url) !== 0) {
                return false;
            }
        }

        // 4. No non-production signals found
        return true;
    }

    /**
     * Human-readable explanation of the environment decision (v2.1.9)
     * Used on the settings page so the detection is never a mystery.
     *
     * @return string
     */
    public static function get_detection_reason() {
        $host = wp_parse_url(site_url(), PHP_URL_HOST);
        $host = $host ? strtolower($host) : '';

        foreach (self::get_nonprod_patterns() as $pattern) {
            $is_prefix = (substr($pattern, -1) === '.');
            if (($is_prefix && strpos($host, $pattern) === 0) || (!$is_prefix && $host === $pattern)) {
                return 'Hostname "' . $host . '" matched non-production pattern "' . $pattern . '"';
            }
        }

        if (function_exists('wp_get_environment_type') && wp_get_environment_type() !== 'production') {
            return 'WP_ENVIRONMENT_TYPE is set to "' . wp_get_environment_type() . '" in wp-config.php';
        }

        $settings = self::get_settings();
        if (!empty($settings['production_domain'])) {
            $prod_url = untrailingslashit(trim($settings['production_domain']));
            $current_url = untrailingslashit(site_url());
            if (strcasecmp($prod_url, $current_url) !== 0) {
                return 'Site URL does not match the Production Domain setting';
            }
            return 'Site URL matches the Production Domain setting';
        }

        return 'No non-production signals found (hostname patterns, WP_ENVIRONMENT_TYPE, Production Domain)';
    }

    /**
     * Check if auto-rewrite canonicals is enabled
     *
     * @return bool
     */
    public static function should_rewrite_canonicals() {
        $settings = self::get_settings();
        return (bool) $settings['auto_rewrite_canonicals'];
    }

    /**
     * Check if force noindex on non-production is enabled
     *
     * @return bool
     */
    public static function should_force_noindex() {
        $settings = self::get_settings();
        return (bool) $settings['force_noindex_nonprod'];
    }

    /**
     * Rewrite a URL from production domain to current domain
     *
     * @param string $url URL to potentially rewrite
     * @return string Rewritten URL or original if no rewrite needed
     */
    public static function maybe_rewrite_url($url) {
        // Only rewrite if we're not on production
        if (self::is_production_environment()) {
            return $url;
        }

        // Only rewrite if setting is enabled
        if (!self::should_rewrite_canonicals()) {
            return $url;
        }

        // Get domains
        $prod_domain = self::get_production_domain();
        $current_domain = untrailingslashit(site_url());

        // Rewrite URL
        return str_replace($prod_domain, $current_domain, $url);
    }
}
