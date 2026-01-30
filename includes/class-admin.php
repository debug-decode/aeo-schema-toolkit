<?php
/**
 * File name: class-admin.php
 * Location: aeo-schema-toolkit/includes/class-admin.php
 * Last Updated: 20250129 (29 JAN 2025)
 * Version: 2.1.8
 * This file creates the admin interface (the forms you see when editing posts/pages)
 * 
 * What this file does:
 * 1. Adds a meta box to the bottom of post/page editors
 * 2. Creates tabs for SEO, Social Media, and Schema
 * 3. Handles saving data when you click "Update" or "Publish"
 * 4. Shows the data when you edit a post/page
 * 
 * CHANGES in 2.1.8:
 * - Replaced schema checkboxes with simple textarea for custom JSON-LD
 * - Added color-coded character counters (green = good, red = out of range)
 */

// Security: Don't allow this file to be accessed directly
if (!defined('WPINC')) {
    die;
}

/**
 * The main admin class - this handles everything you see in the WordPress admin
 */
class AEO_Schema_Toolkit_Admin {
    
    /**
     * Constructor - this runs when the class is created
     * It sets up all the "hooks" (WordPress events we want to listen for)
     */
    public function __construct() {
        // When WordPress loads the admin area, run our setup function
        add_action('admin_init', array($this, 'init'));
        
        // When someone saves a post, run our save function
        add_action('save_post', array($this, 'save_meta_box_data'));
        
        // Load our CSS and JavaScript files in admin
        add_action('admin_enqueue_scripts', array($this, 'enqueue_admin_assets'));
    }
    
    /**
     * Initialize the admin interface
     * This adds our meta box to posts and pages
     */
    public function init() {
        // Add our meta box to posts
        add_meta_box(
            'aeo-schema-toolkit-meta',           // ID (unique name for our box)
            'AEO Schema Toolkit',                // Title (what users see)
            array($this, 'render_meta_box'),     // Function to display the box
            'post',                              // Where to show it (posts)
            'normal',                            // Location (normal = below content)
            'low'                                // Priority (low = at the bottom)
        );
        
        // Add our meta box to pages too
        add_meta_box(
            'aeo-schema-toolkit-meta',           
            'AEO Schema Toolkit',                
            array($this, 'render_meta_box'),     
            'page',                              // Show on pages
            'normal',                            
            'low'                                
        );
    }
    
    /**
     * Load CSS and JavaScript files for our admin interface
     * This only loads on post/page edit screens (not everywhere in admin)
     */
    public function enqueue_admin_assets($hook) {
        // Only load on post edit screens
        if ($hook != 'post.php' && $hook != 'post-new.php') {
            return;
        }
        
        // We'll add CSS and JS files later if needed
    }
    
    /**
     * This is the main function that creates our meta box interface
     * It's called when WordPress needs to display our meta box
     */
    public function render_meta_box($post) {
        // Security: Add a nonce field (prevents hackers from submitting fake data)
        wp_nonce_field('aeo_schema_toolkit_meta_box', 'aeo_schema_toolkit_nonce');
        
        // Get existing data for this post (if any)
        $meta_data = get_post_meta($post->ID, '_aeo_schema_toolkit_data', true);
        
        // If no data exists, create empty array
        if (empty($meta_data)) {
            $meta_data = array();
        }
        
        // Get individual values (with defaults if they don't exist)
        $meta_title = isset($meta_data['meta_title']) ? $meta_data['meta_title'] : '';
        $meta_description = isset($meta_data['meta_description']) ? $meta_data['meta_description'] : '';
        $canonical_url = isset($meta_data['canonical_url']) ? $meta_data['canonical_url'] : '';
        $robots_noindex = isset($meta_data['robots_noindex']) ? $meta_data['robots_noindex'] : false;
        $robots_nofollow = isset($meta_data['robots_nofollow']) ? $meta_data['robots_nofollow'] : false;
        
        // Social media fields
        $og_title = isset($meta_data['og_title']) ? $meta_data['og_title'] : '';
        $og_description = isset($meta_data['og_description']) ? $meta_data['og_description'] : '';
        $og_image = isset($meta_data['og_image']) ? $meta_data['og_image'] : '';
        
        // Schema field (new simplified version)
        $custom_schema = isset($meta_data['custom_schema']) ? $meta_data['custom_schema'] : '';
        
        ?>
        <div id="aeo-schema-toolkit-container">
            <!-- Create tabs using simple HTML -->
            <div class="aeo-tabs">
                <ul class="aeo-tab-list">
                    <li><a href="#aeo-tab-seo" class="aeo-tab-link active">SEO Basics</a></li>
                    <li><a href="#aeo-tab-social" class="aeo-tab-link">Social Media</a></li>
                    <li><a href="#aeo-tab-schema" class="aeo-tab-link">Schema Markup</a></li>
                </ul>
                
                <!-- Tab 1: SEO Basics -->
                <div id="aeo-tab-seo" class="aeo-tab-content active">
                    <h3>Basic SEO Settings</h3>
                    
                    <!-- Meta Title Field -->
                    <p>
                        <label for="aeo_meta_title"><strong>Meta Title:</strong></label><br>
                        <input type="text" 
                               id="aeo_meta_title" 
                               name="aeo_meta_title" 
                               value="<?php echo esc_attr($meta_title); ?>" 
                               style="width: 100%; max-width: 500px;" 
                               placeholder="Enter custom meta title...">
                        <br><small>Leave empty to use post title. Recommended: 30-60 characters. <span id="aeo_meta_title_count" style="font-size: 1.5em; font-weight: bold;">0</span></small>
                    </p>
                    
                    <!-- Meta Description Field -->
                    <p>
                        <label for="aeo_meta_description"><strong>Meta Description:</strong></label><br>
                        <textarea id="aeo_meta_description" 
                                  name="aeo_meta_description" 
                                  rows="3" 
                                  style="width: 100%; max-width: 500px;"
                                  placeholder="Enter meta description..."><?php echo esc_textarea($meta_description); ?></textarea>
                        <br><small>Recommended: 120-160 characters. <span id="aeo_meta_description_count" style="font-size: 1.5em; font-weight: bold;">0</span></small>
                    </p>
                    
                    <!-- Canonical URL Field -->
                    <p>
                        <label for="aeo_canonical_url"><strong>Canonical URL:</strong></label><br>
                        <input type="url" 
                               id="aeo_canonical_url" 
                               name="aeo_canonical_url" 
                               value="<?php echo esc_attr($canonical_url); ?>" 
                               style="width: 100%; max-width: 500px;" 
                               placeholder="https://example.com/canonical-url">
                        <br><small>Leave empty to use default URL.</small>
                    </p>
                    
                    <!-- Robots Settings -->
                    <p>
                        <strong>Search Engine Instructions:</strong><br>
                        <label>
                            <input type="checkbox" 
                                   name="aeo_robots_noindex" 
                                   value="1" 
                                   <?php checked($robots_noindex, true); ?>>
                            No Index (hide from search engines)
                        </label><br>
                        <label>
                            <input type="checkbox" 
                                   name="aeo_robots_nofollow" 
                                   value="1" 
                                   <?php checked($robots_nofollow, true); ?>>
                            No Follow (don't follow links on this page)
                        </label>
                    </p>
                </div>
                
                <!-- Tab 2: Social Media -->
                <div id="aeo-tab-social" class="aeo-tab-content">
                    <h3>Social Media Settings</h3>
                    
                    <!-- Open Graph Title -->
                    <p>
                        <label for="aeo_og_title"><strong>Facebook/Open Graph Title:</strong></label><br>
                        <input type="text" 
                               id="aeo_og_title" 
                               name="aeo_og_title" 
                               value="<?php echo esc_attr($og_title); ?>" 
                               style="width: 100%; max-width: 500px;" 
                               placeholder="Title for Facebook shares...">
                        <br><small>Leave empty to use meta title or post title.</small>
                    </p>
                    
                    <!-- Open Graph Description -->
                    <p>
                        <label for="aeo_og_description"><strong>Facebook/Open Graph Description:</strong></label><br>
                        <textarea id="aeo_og_description" 
                                  name="aeo_og_description" 
                                  rows="3" 
                                  style="width: 100%; max-width: 500px;"
                                  placeholder="Description for Facebook shares..."><?php echo esc_textarea($og_description); ?></textarea>
                        <br><small>Leave empty to use meta description.</small>
                    </p>
                    
                    <!-- Open Graph Image -->
                    <p>
                        <label for="aeo_og_image"><strong>Social Media Image URL:</strong></label><br>
                        <input type="url" 
                               id="aeo_og_image" 
                               name="aeo_og_image" 
                               value="<?php echo esc_attr($og_image); ?>" 
                               style="width: 100%; max-width: 500px;" 
                               placeholder="https://example.com/image.jpg">
                        <br><small>Leave empty to use featured image. Recommended size: 1200x630 pixels.</small>
                    </p>
                </div>
                
                <!-- Tab 3: Schema Markup -->
                <div id="aeo-tab-schema" class="aeo-tab-content">
                    <h3>Schema Markup (Structured Data)</h3>
                    <p><small>Paste your pre-generated JSON-LD schema markup below. The plugin will inject it into the page's &lt;head&gt; section.</small></p>
                    
                    <p>
                        <label for="aeo_custom_schema"><strong>Custom Schema (JSON-LD):</strong></label><br>
                        <textarea id="aeo_custom_schema" 
                                  name="aeo_custom_schema" 
                                  rows="15" 
                                  style="width: 100%; max-width: 800px; font-family: monospace; font-size: 12px;"
                                  placeholder='Paste your JSON-LD schema here, e.g.:
{
  "@context": "https://schema.org",
  "@type": "Article",
  "headline": "Your Article Title",
  "author": {
    "@type": "Person",
    "name": "Author Name"
  }
}'><?php echo esc_textarea($custom_schema); ?></textarea>
                        <br><small>Generate and validate your schema at <a href="https://validator.schema.org/" target="_blank">validator.schema.org</a> before pasting here.</small>
                    </p>
                    
                    <div style="background: #fff3cd; border: 1px solid #ffc107; border-radius: 4px; padding: 10px; margin-top: 10px;">
                        <strong>⚠️ Important:</strong>
                        <ul style="margin: 5px 0 0 20px;">
                            <li>Paste only valid JSON-LD format</li>
                            <li>Do NOT include &lt;script&gt; tags (plugin adds them automatically)</li>
                            <li>Validate your schema externally before publishing</li>
                            <li>You can paste multiple schema objects by wrapping them in an array</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Simple CSS for tabs (inline for now) -->
        <style>
            #aeo-schema-toolkit-container {
                background: #fff;
                padding: 15px;
                border: 1px solid #ccd0d4;
                border-radius: 4px;
            }
            
            .aeo-tab-list {
                list-style: none;
                margin: 0;
                padding: 0;
                border-bottom: 1px solid #ccd0d4;
                display: flex;
            }
            
            .aeo-tab-list li {
                margin: 0;
                padding: 0;
            }
            
            .aeo-tab-link {
                display: block;
                padding: 10px 20px;
                text-decoration: none;
                color: #2271b1;
                background: #f0f0f1;
                border: 1px solid #ccd0d4;
                border-bottom: none;
                margin-right: 5px;
                border-radius: 4px 4px 0 0;
            }
            
            .aeo-tab-link:hover {
                background: #fff;
            }
            
            .aeo-tab-link.active {
                background: #fff;
                color: #000;
                font-weight: 600;
            }
            
            .aeo-tab-content {
                display: none;
                padding: 20px 0;
            }
            
            .aeo-tab-content.active {
                display: block;
            }
            
            .aeo-tab-content h3 {
                margin-top: 0;
            }
            
            .aeo-tab-content p {
                margin: 15px 0;
            }
            
            .aeo-tab-content label {
                font-weight: normal;
            }
            
            .aeo-tab-content input[type="text"],
            .aeo-tab-content input[type="url"],
            .aeo-tab-content textarea {
                padding: 8px;
                border: 1px solid #8c8f94;
                border-radius: 4px;
            }
            
            .aeo-tab-content input[type="text"]:focus,
            .aeo-tab-content input[type="url"]:focus,
            .aeo-tab-content textarea:focus {
                border-color: #2271b1;
                outline: none;
                box-shadow: 0 0 0 1px #2271b1;
            }
        </style>
        
        <!-- Simple JavaScript for tabs and character counters -->
        <script>
        jQuery(document).ready(function($) {
            // Tab switching functionality
            $('.aeo-tab-link').on('click', function(e) {
                e.preventDefault();
                
                // Remove active class from all tabs and content
                $('.aeo-tab-link').removeClass('active');
                $('.aeo-tab-content').removeClass('active');
                
                // Add active class to clicked tab and its content
                $(this).addClass('active');
                var targetTab = $(this).attr('href');
                $(targetTab).addClass('active');
            });
            
            // Character counter functionality with color coding
            function updateCharCount(inputId, counterId, minChars, maxChars) {
                var input = $('#' + inputId);
                var counter = $('#' + counterId);
                
                function updateCount() {
                    var length = input.val().length;
                    counter.text(length);
                    
                    // Color coding: green if in range, red if out of range
                    if (length >= minChars && length <= maxChars) {
                        counter.css('color', '#00a32a'); // WordPress green
                    } else {
                        counter.css('color', '#d63638'); // WordPress red
                    }
                }
                
                // Update on page load
                updateCount();
                
                // Update on input
                input.on('input', updateCount);
            }
            
            // Initialize character counters
            // Meta Title: 30-60 characters (green), else red
            updateCharCount('aeo_meta_title', 'aeo_meta_title_count', 30, 60);
            
            // Meta Description: 120-160 characters (green), else red
            updateCharCount('aeo_meta_description', 'aeo_meta_description_count', 120, 160);
        });
        </script>
        <?php
    }
    
    /**
     * Save the meta box data when post is saved
     * This runs when someone clicks "Update" or "Publish"
     */
    public function save_meta_box_data($post_id) {
        // Security checks
        
        // 1. Check if nonce is set (prevents fake submissions)
        if (!isset($_POST['aeo_schema_toolkit_nonce'])) {
            return;
        }
        
        // 2. Verify the nonce is valid
        if (!wp_verify_nonce($_POST['aeo_schema_toolkit_nonce'], 'aeo_schema_toolkit_meta_box')) {
            return;
        }
        
        // 3. Don't save during autosave
        if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
            return;
        }
        
        // 4. Check user has permission to edit this post
        if (!current_user_can('edit_post', $post_id)) {
            return;
        }
        
        // Collect all form data into an array
        $data = array(
            // SEO fields
            'meta_title' => isset($_POST['aeo_meta_title']) ? sanitize_text_field($_POST['aeo_meta_title']) : '',
            'meta_description' => isset($_POST['aeo_meta_description']) ? sanitize_textarea_field($_POST['aeo_meta_description']) : '',
            'canonical_url' => isset($_POST['aeo_canonical_url']) ? esc_url_raw($_POST['aeo_canonical_url']) : '',
            'robots_noindex' => isset($_POST['aeo_robots_noindex']) ? true : false,
            'robots_nofollow' => isset($_POST['aeo_robots_nofollow']) ? true : false,
            
            // Social media fields
            'og_title' => isset($_POST['aeo_og_title']) ? sanitize_text_field($_POST['aeo_og_title']) : '',
            'og_description' => isset($_POST['aeo_og_description']) ? sanitize_textarea_field($_POST['aeo_og_description']) : '',
            'og_image' => isset($_POST['aeo_og_image']) ? esc_url_raw($_POST['aeo_og_image']) : '',
            
            // Schema field (new simplified version)
            'custom_schema' => isset($_POST['aeo_custom_schema']) ? wp_kses_post($_POST['aeo_custom_schema']) : '',
        );
        
        // Use our meta handler to save the data
        AEO_Meta_Handler::save_meta($post_id, $data);
    }
}
