<?php
/**
 * File name: class-admin.php
 * Location: aeo-schema-toolkit/includes/class-admin.php
 * Last Updated: 20250728 (28 JUL 2025)
 * This file creates the admin interface (the forms you see when editing posts/pages)
 * 
 * What this file does:
 * 1. Adds a meta box to the bottom of post/page editors
 * 2. Creates tabs for SEO, Social Media, and Schema
 * 3. Handles saving data when you click "Update" or "Publish"
 * 4. Shows the data when you edit a post/page
 */


//error_reporting(E_ALL);
//ini_set('display_errors', 1);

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
        
        // We'll add CSS and JS files later - for now just placeholder
        // wp_enqueue_style('aeo-schema-toolkit-admin', AEO_SCHEMA_TOOLKIT_PLUGIN_URL . 'assets/css/admin.css');
        // wp_enqueue_script('aeo-schema-toolkit-admin', AEO_SCHEMA_TOOLKIT_PLUGIN_URL . 'assets/js/admin.js');
    }
    
    /**
     * This is the main function that creates our meta box interface
     * It's called when WordPress needs to display our meta box
     */
    public function render_meta_box($post) {
        // Security: Add a nonce field (prevents hackers from submitting fake data)
        wp_nonce_field('aeo_schema_toolkit_meta_box', 'aeo_schema_toolkit_nonce');

        //Admin GUI debug lines added 20250725
        //echo "<h1>Don't forget - Save Early, Save Often!</h1>";
    //return; // Stop here for testing
        // END Admin GUI debug lines added 20250725

        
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
        
        // Schema fields
        $selected_schemas = isset($meta_data['selected_schemas']) ? $meta_data['selected_schemas'] : array();
        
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
                        <br><small>Leave empty to use post title. Recommended: 50-60 characters. <span id="aeo_meta_title_count" style="color: #d63638; font-weight: bold;">[[current_count]]</span></small>
                    </p>
                    
                    <!-- Meta Description Field -->
                    <p>
                        <label for="aeo_meta_description"><strong>Meta Description:</strong></label><br>
                        <textarea id="aeo_meta_description" 
                                  name="aeo_meta_description" 
                                  rows="3" 
                                  style="width: 100%; max-width: 500px;"
                                  placeholder="Enter meta description..."><?php echo esc_textarea($meta_description); ?></textarea>
                        <br><small>Recommended: 150-160 characters. <span id="aeo_meta_description_count" style="color: #d63638; font-weight: bold;">[[current_count]]</span></small>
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
                    <p><small>Select up to 3 schema types for this page. Schema helps search engines understand your content better.</small></p>
                    <p id="schema-limit-message" style="color: #d63638; font-weight: bold; display: none;">Maximum 3 schemas allowed. Uncheck one to select another.</p>
                    
                    <!-- Schema Selection Checkboxes -->
                    <div style="display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 15px; margin: 20px 0;">
                        <label>
                            <input type="checkbox" 
                                   name="aeo_selected_schemas[]" 
                                   value="article" 
                                   <?php echo in_array('article', $selected_schemas) ? 'checked' : ''; ?>>
                            <strong>Article</strong><br>
                            <small>For blog posts, news articles</small>
                        </label>
                        
                        <label>
                            <input type="checkbox" 
                                   name="aeo_selected_schemas[]" 
                                   value="faq" 
                                   <?php echo in_array('faq', $selected_schemas) ? 'checked' : ''; ?>>
                            <strong>FAQ</strong><br>
                            <small>For frequently asked questions</small>
                        </label>
                        
                        <label>
                            <input type="checkbox" 
                                   name="aeo_selected_schemas[]" 
                                   value="organization" 
                                   <?php echo in_array('organization', $selected_schemas) ? 'checked' : ''; ?>>
                            <strong>Organization</strong><br>
                            <small>For company/organization pages</small>
                        </label>
                        
                        <label>
                            <input type="checkbox" 
                                   name="aeo_selected_schemas[]" 
                                   value="localbusiness" 
                                   <?php echo in_array('localbusiness', $selected_schemas) ? 'checked' : ''; ?>>
                            <strong>Local Business</strong><br>
                            <small>For local business pages</small>
                        </label>
                        
                        <label>
                            <input type="checkbox" 
                                   name="aeo_selected_schemas[]" 
                                   value="service" 
                                   <?php echo in_array('service', $selected_schemas) ? 'checked' : ''; ?>>
                            <strong>Service</strong><br>
                            <small>For service-based businesses</small>
                        </label>
                        
                        <label>
                            <input type="checkbox" 
                                   name="aeo_selected_schemas[]" 
                                   value="product" 
                                   <?php echo in_array('product', $selected_schemas) ? 'checked' : ''; ?>>
                            <strong>Product</strong><br>
                            <small>For product pages</small>
                        </label>
                    </div>
                    
                    <p><strong>Note:</strong> Additional schema fields will appear here based on your selections in future versions.</p>
                </div>
            </div>
        </div>
        
        <!-- Simple CSS for tabs (inline for now) -->
        <style>
        #aeo-schema-toolkit-container {
            margin-top: 20px;
        }
        
        .aeo-tab-list {
            list-style: none;
            margin: 0;
            padding: 0;
            border-bottom: 1px solid #ccc;
        }
        
        .aeo-tab-list li {
            display: inline-block;
            margin: 0;
        }
        
        .aeo-tab-link {
            display: block;
            padding: 10px 15px;
            text-decoration: none;
            background: #f1f1f1;
            border: 1px solid #ccc;
            border-bottom: none;
            margin-right: 5px;
        }
        
        .aeo-tab-link.active {
            background: #fff;
            border-bottom: 1px solid #fff;
            margin-bottom: -1px;
        }
        
        .aeo-tab-content {
            display: none;
            padding: 20px;
            border: 1px solid #ccc;
            border-top: none;
            background: #fff;
        }
        
        .aeo-tab-content.active {
            display: block;
        }
        
        .aeo-tab-content h3 {
            margin-top: 0;
        }
        
        .aeo-tab-content p {
            margin-bottom: 15px;
        }
        
        .aeo-tab-content input[type="text"],
        .aeo-tab-content input[type="url"],
        .aeo-tab-content textarea {
            font-size: 14px;
            padding: 5px;
        }
        
        /* Disabled checkbox styling */
        input[type="checkbox"]:disabled {
            opacity: 0.5;
            cursor: not-allowed;
        }
        
        input[type="checkbox"]:disabled + strong {
            opacity: 0.5;
        }
        </style>
        
        <!-- Simple JavaScript for tabs (inline for now) -->
        <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Get all tab links
            var tabLinks = document.querySelectorAll('.aeo-tab-link');
            
            // Add click event to each tab link
            tabLinks.forEach(function(link) {
                link.addEventListener('click', function(e) {
                    e.preventDefault();
                    
                    // Remove active class from all tabs and content
                    document.querySelectorAll('.aeo-tab-link').forEach(function(l) {
                        l.classList.remove('active');
                    });
                    document.querySelectorAll('.aeo-tab-content').forEach(function(c) {
                        c.classList.remove('active');
                    });
                    
                    // Add active class to clicked tab
                    this.classList.add('active');
                    
                    // Show corresponding content
                    var targetId = this.getAttribute('href');
                    var targetContent = document.querySelector(targetId);
                    if (targetContent) {
                        targetContent.classList.add('active');
                    }
                });
            });
            
            // Schema selection limit functionality
            var schemaCheckboxes = document.querySelectorAll('input[name="aeo_selected_schemas[]"]');
            var limitMessage = document.getElementById('schema-limit-message');
            
            function updateSchemaCheckboxes() {
                var checkedCount = document.querySelectorAll('input[name="aeo_selected_schemas[]"]:checked').length;
                
                if (checkedCount >= 3) {
                    // Show limit message
                    limitMessage.style.display = 'block';
                    
                    // Disable all unchecked boxes
                    schemaCheckboxes.forEach(function(cb) {
                        if (!cb.checked) {
                            cb.disabled = true;
                            // Add visual indicator to parent label
                            cb.parentElement.style.opacity = '0.5';
                            cb.parentElement.style.cursor = 'not-allowed';
                        }
                    });
                } else {
                    // Hide limit message
                    limitMessage.style.display = 'none';
                    
                    // Enable all boxes
                    schemaCheckboxes.forEach(function(cb) {
                        cb.disabled = false;
                        // Remove visual indicator from parent label
                        cb.parentElement.style.opacity = '1';
                        cb.parentElement.style.cursor = 'pointer';
                    });
                }
            }
            
            // Add change event to each schema checkbox
            schemaCheckboxes.forEach(function(checkbox) {
                checkbox.addEventListener('change', updateSchemaCheckboxes);
            });
            
            // Check on page load too
            updateSchemaCheckboxes();
            
            // Character counter for Meta Title
            var metaTitleField = document.getElementById('aeo_meta_title');
            var metaTitleCount = document.getElementById('aeo_meta_title_count');
            
            if (metaTitleField && metaTitleCount) {
                function updateMetaTitleCount() {
                    var count = metaTitleField.value.length;
                    metaTitleCount.textContent = count;
                }
                
                updateMetaTitleCount();
                metaTitleField.addEventListener('input', updateMetaTitleCount);
            }
            
            // Character counter for Meta Description
            var metaDescField = document.getElementById('aeo_meta_description');
            var metaDescCount = document.getElementById('aeo_meta_description_count');
            
            if (metaDescField && metaDescCount) {
                function updateMetaDescCount() {
                    var count = metaDescField.value.length;
                    metaDescCount.textContent = count;
                }
                
                updateMetaDescCount();
                metaDescField.addEventListener('input', updateMetaDescCount);
            }
        });
        </script>
        <?php
    }
    
    /**
     * This function runs when someone saves a post/page
     * It saves all our form data to the database
     */
    public function save_meta_box_data($post_id) {
        // Security checks
        
        // Check if nonce is valid (prevents fake submissions)
        if (!isset($_POST['aeo_schema_toolkit_nonce']) || 
            !wp_verify_nonce($_POST['aeo_schema_toolkit_nonce'], 'aeo_schema_toolkit_meta_box')) {
            return;
        }
        
        // Don't save on autosave
        if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
            return;
        }
        
        // Check if user has permission to edit this post
        if (!current_user_can('edit_post', $post_id)) {
            return;
        }
        
        // Collect all form data into one array
        $meta_data = array();
        
        // SEO Basic fields
        $meta_data['meta_title'] = isset($_POST['aeo_meta_title']) ? sanitize_text_field($_POST['aeo_meta_title']) : '';
        $meta_data['meta_description'] = isset($_POST['aeo_meta_description']) ? sanitize_textarea_field($_POST['aeo_meta_description']) : '';
        $meta_data['canonical_url'] = isset($_POST['aeo_canonical_url']) ? esc_url_raw($_POST['aeo_canonical_url']) : '';
        $meta_data['robots_noindex'] = isset($_POST['aeo_robots_noindex']) ? true : false;
        $meta_data['robots_nofollow'] = isset($_POST['aeo_robots_nofollow']) ? true : false;
        
        // Social Media fields
        $meta_data['og_title'] = isset($_POST['aeo_og_title']) ? sanitize_text_field($_POST['aeo_og_title']) : '';
        $meta_data['og_description'] = isset($_POST['aeo_og_description']) ? sanitize_textarea_field($_POST['aeo_og_description']) : '';
        $meta_data['og_image'] = isset($_POST['aeo_og_image']) ? esc_url_raw($_POST['aeo_og_image']) : '';
        
        // Schema fields
        $selected_schemas = isset($_POST['aeo_selected_schemas']) ? $_POST['aeo_selected_schemas'] : array();
        // Limit to 3 schemas maximum
        if (count($selected_schemas) > 3) {
            $selected_schemas = array_slice($selected_schemas, 0, 3);
        }
        // Clean the schema values
        $meta_data['selected_schemas'] = array_map('sanitize_key', $selected_schemas);
        
        // Save all data as one JSON field in the database
        // update_post_meta($post_id, '_aeo_schema_toolkit_data', $meta_data);
        // Above line is commented out to avoid saving in the database for now
        // Save the data as a JSON string **** NEXT 2 lines are commented out for testing purposes
        //$meta_data_json = json_encode($meta_data);
        //update_post_meta($post_id, '_aeo_schema_toolkit_data', $meta_data_json);
        // Optional: Also save individual fields for easier querying (we can add this later)
        // update_post_meta($post_id, '_aeo_meta_title', $meta_data['meta_title']);
        // update_post_meta($post_id, '_aeo_meta_description', $meta_data['meta_description']);

        // Save all data as an array (WordPress will serialize automatically)
    update_post_meta($post_id, '_aeo_schema_toolkit_data', $meta_data);

        //
    }
}