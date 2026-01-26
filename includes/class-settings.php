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
                        <span style="color: green;">✓ Production</span>
                    <?php else: ?>
                        <span style="color: orange;">⚠ Staging/Development</span>
                    <?php endif; ?>
                    <br>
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
                    <li><strong>Production Domain:</strong> Leave blank to auto-detect from WordPress. Set manually if your production domain differs from the current site URL.</li>
                    <li><strong>Auto-Rewrite Canonicals:</strong> On staging/dev, rewrites canonical URLs to use the current domain instead of production.</li>
                    <li><strong>Force Noindex:</strong> On staging/dev, forces noindex/nofollow regardless of per-post settings (prevents accidental indexing).</li>
                </ul>
                
                <h3>Typical Workflow</h3>
                <p>
                    <strong>Production site:</strong> Leave all settings at defaults. Plugin uses stored canonicals and robots settings as-is.<br>
                    <strong>Staging/Dev sites:</strong> After cloning from production, canonical URLs and robots tags automatically adjust to prevent indexing and URL conflicts.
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
            'force_noindex_nonprod' => true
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
     * Check if current site is production environment
     *
     * @return bool True if production, false if staging/dev
     */
    public static function is_production_environment() {
        $current_url = untrailingslashit(site_url());
        $prod_url = self::get_production_domain();
        
        return ($current_url === $prod_url);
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
