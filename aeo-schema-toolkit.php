<?php
/**
 * Plugin Name: AEO Schema Toolkit
 * Plugin URI: https://silentfreeway.com/aeo-schema-toolkit
 * Description: Swiss army knife for on-site AEO/SEO tasks with advanced schema markup capabilities.
 * Version: 2.1.0
 * Author: Silent Freeway
 * Author URI: https://silentfreeway.com
 * License: GPL v2 or later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain: aeo-schema-toolkit
 * Domain Path: /languages
 * Requires at least: 5.0
 * Tested up to: 6.6
 * Requires PHP: 7.4
 * Network: false
 */

// If this file is called directly, abort (security measure)
if (!defined('WPINC')) {
    die;
}

// Define plugin constants (these make it easy to reference files and folders)
define('AEO_SCHEMA_TOOLKIT_VERSION', '2.1.0');
define('AEO_SCHEMA_TOOLKIT_PLUGIN_DIR', plugin_dir_path(__FILE__));
define('AEO_SCHEMA_TOOLKIT_PLUGIN_URL', plugin_dir_url(__FILE__));
define('AEO_SCHEMA_TOOLKIT_PLUGIN_FILE', __FILE__);

// Initialize Plugin Update Checker
require_once AEO_SCHEMA_TOOLKIT_PLUGIN_DIR . 'plugin-update-checker/plugin-update-checker.php';
use YahnisElsts\PluginUpdateChecker\v5\PucFactory;

$myUpdateChecker = PucFactory::buildUpdateChecker(
    'https://github.com/debug-decode/aeo-schema-toolkit/',
    __FILE__,
    'aeo-schema-toolkit'
);

// Optional: Set the branch that contains the stable release (default is 'main')
$myUpdateChecker->setBranch('main');

// Optional: If your GitHub repo is private, set authentication token
// $myUpdateChecker->setAuthentication('your-token-here');

/**
 * The main plugin class that starts everything
 */
class AEO_Schema_Toolkit {
    
    /**
     * Single instance of this class (singleton pattern)
     */
    private static $instance = null;
    
    /**
     * Get the single instance of this class
     */
    public static function get_instance() {
        if (null === self::$instance) {
            self::$instance = new self();
        }
        return self::$instance;
    }
    
    /**
     * Constructor - this runs when the plugin is loaded
     */
    private function __construct() {
        // Hook into WordPress to start our plugin when WordPress is ready
        add_action('plugins_loaded', array($this, 'init'));
        
        // Hook for when plugin is activated
        register_activation_hook(__FILE__, array($this, 'activate'));
        
        // Hook for when plugin is deactivated  
        register_deactivation_hook(__FILE__, array($this, 'deactivate'));
    }
    
    /**
     * Initialize the plugin
     */
    public function init() {
        // Load our plugin files
        $this->load_dependencies();
        
        // Set up hooks for admin area
        if (is_admin()) {
            $this->init_admin();
        }
        
        // Set up hooks for front-end (where visitors see your site)
        $this->init_frontend();
    }
    
    /**
     * Load all the files our plugin needs
     */
    private function load_dependencies() {
        // Include our settings class (handles environment detection and settings page)
        require_once AEO_SCHEMA_TOOLKIT_PLUGIN_DIR . 'includes/class-settings.php';
        
        // Include our admin class (handles the meta boxes and admin interface)
        require_once AEO_SCHEMA_TOOLKIT_PLUGIN_DIR . 'includes/class-admin.php';
        
        // Include our meta handler class (saves and retrieves data from database)
        require_once AEO_SCHEMA_TOOLKIT_PLUGIN_DIR . 'includes/class-meta-handler.php';
        
        // Include our output class (puts SEO tags and schema in website head)
        require_once AEO_SCHEMA_TOOLKIT_PLUGIN_DIR . 'includes/class-output.php';
    }
    
    /**
     * Initialize admin-specific functionality
     */
    private function init_admin() {
        // Initialize settings page
        AEO_Settings::init();
        
        // Create our admin interface
        new AEO_Schema_Toolkit_Admin();
    }
    
    /**
     * Initialize front-end functionality
     */
    private function init_frontend() {
        // Initialize output handler (this puts meta tags in your website's <head>)
        AEO_Output::init();
    }
    
    /**
     * What happens when someone activates the plugin
     */
    public function activate() {
        // For now, just ensure WordPress knows about our plugin
        flush_rewrite_rules();
        
        // You could add default settings here if needed
        // add_option('aeo_schema_toolkit_options', array());
    }
    
    /**
     * What happens when someone deactivates the plugin
     */
    public function deactivate() {
        // Clean up rewrite rules
        flush_rewrite_rules();
        
        // Note: We don't delete user data on deactivation
        // Only on uninstall (which we'll handle separately)
    }
}

/**
 * Start the plugin
 * This is the only line that actually "does" something - it starts our plugin
 */
AEO_Schema_Toolkit::get_instance();
