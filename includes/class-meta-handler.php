<?php
/**
 * File name: class-meta-handler.php
 * Location: aeo-schema-toolkit/includes/class-meta-handler.php
 * Last Updated: 20250728 (28 JUL 2025)
 * This file handles all database operations for storing and retrieving plugin data
 * 
 * What this file does:
 * 1. Saves form data as JSON in WordPress meta fields
 * 2. Retrieves and decodes saved data for display in forms
 * 3. Sanitizes all input data before saving to database
 * 4. Provides default values when no data exists
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

class AEO_Meta_Handler {
    
    /**
     * Meta key name for storing all plugin data as JSON
     */
    private static $meta_key = '_aeo_schema_toolkit_data';
    
    /**
     * Default values for all fields
     */
    private static $defaults = array(
        // SEO Fields
        'meta_title' => '',
        'meta_description' => '',
        'canonical_url' => '',
        'robots_noindex' => false,
        'robots_nofollow' => false,
        'custom_robots' => '',
        
        // Social Media Fields
        'og_title' => '',
        'og_description' => '',
        'og_image' => '',
        'twitter_title' => '',
        'twitter_description' => '',
        'twitter_image' => '',
        
        // Schema Fields
        'selected_schemas' => array(),
        'article_headline' => '',
        'article_description' => '',
        'article_author' => '',
        'article_date_published' => '',
        'article_image' => '',
        'faq_items' => array(),
        'business_name' => '',
        'business_type' => '',
        'business_address_street' => '',
        'business_address_city' => '',
        'business_address_state' => '',
        'business_address_zip' => '',
        'business_address_country' => '',
        'business_phone' => '',
        'business_email' => '',
        'business_website' => '',
        'business_hours' => '',
        'org_name' => '',
        'org_logo' => '',
        'org_url' => '',
        'org_social_facebook' => '',
        'org_social_twitter' => '',
        'org_social_linkedin' => '',
        'org_description' => '',
        // Service Schema Fields
        'service_name' => '',
        'service_description' => '',
        'service_type' => '',
        'service_area' => '',
        'service_price_range' => ''
    );
    
    /**
     * Save post meta data
     *
     * @param int $post_id Post ID
     * @param array $data Form data to save
     * @return bool Success status
     */
    public static function save_meta($post_id, $data) {
        // Verify post ID is valid
        if (!$post_id || !is_numeric($post_id)) {
            error_log('AEO Schema Toolkit: Invalid post ID provided to save_meta()');
            return false;
        }
        
        // Sanitize the data
        $sanitized_data = self::sanitize_data($data);
        
        // Merge with defaults to ensure all fields exist
        $final_data = array_merge(self::$defaults, $sanitized_data);
       
        // START of Commenting out JSON Storage for now on 25 JUL 2025
        /* // Convert to JSON for storage
        $json_data = json_encode($final_data, JSON_UNESCAPED_UNICODE);
        
        if (json_last_error() !== JSON_ERROR_NONE) {
            error_log('AEO Schema Toolkit: JSON encoding error: ' . json_last_error_msg());
            return false;
        }
        */
        // END JSON CODE


        // Save to database
        // $result = update_post_meta($post_id, self::$meta_key, $json_data);
        // Store as ARRAY not JSON for now
        $result = update_post_meta($post_id, self::$meta_key, $final_data);
        
        // Log success/failure
        if ($result !== false) {
            error_log('AEO Schema Toolkit: Successfully saved data for post ID ' . $post_id);
        } else {
            error_log('AEO Schema Toolkit: Failed to save data for post ID ' . $post_id);
        }
        
        return $result !== false;
    }
    
    /**
     * Get post meta data
     *
     * @param int $post_id Post ID
     * @return array Meta data with defaults applied
     */
    public static function get_meta($post_id) {
        // Verify post ID is valid
        if (!$post_id || !is_numeric($post_id)) {
            error_log('AEO Schema Toolkit: Invalid post ID provided to get_meta()');
            return self::$defaults;
        }

        /* OLD CODE BLOCK 25 JUL 2025 
        // Get raw data from database
        $raw_data = get_post_meta($post_id, self::$meta_key, true);
        
        // If no data exists, return defaults
        if (empty($raw_data)) {
            return self::get_defaults_with_auto_population($post_id);
        }
        
        // Decode JSON data
        $decoded_data = json_decode($raw_data, true);
        
        if (json_last_error() !== JSON_ERROR_NONE) {
            error_log('AEO Schema Toolkit: JSON decoding error for post ID ' . $post_id . ': ' . json_last_error_msg());
            return self::get_defaults_with_auto_population($post_id);
        }
        
        // Merge with defaults to handle any missing fields
        $final_data = array_merge(self::$defaults, $decoded_data);
        
        return $final_data;
    }
        */
        
        // Get raw data from database
        $raw_data = get_post_meta($post_id, self::$meta_key, true);

        // Migration: If $raw_data is a JSON string, decode it
        if (is_string($raw_data)) {
            $decoded = json_decode($raw_data, true);
            if (is_array($decoded)) {
                $raw_data = $decoded;
                // Optional: Save back as array for future loads
                update_post_meta($post_id, self::$meta_key, $raw_data);
    }
}

if (empty($raw_data) || !is_array($raw_data)) {
    return self::get_defaults_with_auto_population($post_id);
}

// Merge with defaults to handle any missing fields
$final_data = array_merge(self::$defaults, $raw_data);

return $final_data;


    }
    
    /**
     * Get default values with auto-population from WordPress data
     *
     * @param int $post_id Post ID
     * @return array Default data with auto-populated values
     */
    private static function get_defaults_with_auto_population($post_id) {
        $defaults = self::$defaults;
        
        // Get post object
        $post = get_post($post_id);
        if (!$post) {
            return $defaults;
        }
        
        // Auto-populate basic SEO fields
        $defaults['meta_title'] = get_the_title($post_id);
        $defaults['meta_description'] = wp_trim_words(strip_tags($post->post_content), 20, '...');
        $defaults['canonical_url'] = get_permalink($post_id);
        
        // Auto-populate Open Graph fields
        $defaults['og_title'] = get_the_title($post_id);
        $defaults['og_description'] = wp_trim_words(strip_tags($post->post_content), 20, '...');
        
        // Get featured image for OG
        $featured_image_id = get_post_thumbnail_id($post_id);
        if ($featured_image_id) {
            $defaults['og_image'] = wp_get_attachment_image_url($featured_image_id, 'large');
        }
        
        // Auto-populate Twitter fields (same as OG)
        $defaults['twitter_title'] = $defaults['og_title'];
        $defaults['twitter_description'] = $defaults['og_description'];
        $defaults['twitter_image'] = $defaults['og_image'];
        
        // Auto-populate Article schema fields
        $defaults['article_headline'] = get_the_title($post_id);
        $defaults['article_description'] = wp_trim_words(strip_tags($post->post_content), 30, '...');
        $defaults['article_author'] = get_the_author_meta('display_name', $post->post_author);
        $defaults['article_date_published'] = get_the_date('c', $post_id); // ISO 8601 format
        $defaults['article_image'] = $defaults['og_image'];
        
        return $defaults;
    }
    
    /**
     * Sanitize form data before saving
     *
     * @param array $data Raw form data
     * @return array Sanitized data
     */
    private static function sanitize_data($data) {
        $sanitized = array();
        
        // Text fields - sanitize as text
        $text_fields = array(
            'meta_title', 'meta_description', 'canonical_url', 'custom_robots',
            'og_title', 'og_description', 'twitter_title', 'twitter_description',
            'article_headline', 'article_description', 'article_author',
            'business_name', 'business_type', 'business_address_street',
            'business_address_city', 'business_address_state', 'business_address_zip',
            'business_address_country', 'business_hours', 'org_name', 'org_description'
        );
        
        foreach ($text_fields as $field) {
            $sanitized[$field] = isset($data[$field]) ? sanitize_text_field($data[$field]) : '';
        }
        
        // URL fields - sanitize as URLs
        $url_fields = array(
            'og_image', 'twitter_image', 'article_image', 'business_website', 'org_logo', 'org_url',
            'org_social_facebook', 'org_social_twitter', 'org_social_linkedin'
        );
        
        foreach ($url_fields as $field) {
            $sanitized[$field] = isset($data[$field]) ? esc_url_raw($data[$field]) : '';
        }
        
        // Email fields
        $sanitized['business_email'] = isset($data['business_email']) ? sanitize_email($data['business_email']) : '';
        
        // Phone field - basic sanitization (allow numbers, spaces, dashes, parentheses, plus)
        if (isset($data['business_phone'])) {
            $sanitized['business_phone'] = preg_replace('/[^0-9\s\-\(\)\+]/', '', $data['business_phone']);
        } else {
            $sanitized['business_phone'] = '';
        }
        
        // Date field - validate ISO format
        if (isset($data['article_date_published'])) {
            $date = $data['article_date_published'];
            if (preg_match('/^\d{4}-\d{2}-\d{2}T\d{2}:\d{2}:\d{2}/', $date)) {
                $sanitized['article_date_published'] = sanitize_text_field($date);
            } else {
                $sanitized['article_date_published'] = '';
            }
        } else {
            $sanitized['article_date_published'] = '';
        }
        
        // Boolean fields
        $sanitized['robots_noindex'] = isset($data['robots_noindex']) ? (bool) $data['robots_noindex'] : false;
        $sanitized['robots_nofollow'] = isset($data['robots_nofollow']) ? (bool) $data['robots_nofollow'] : false;
        
        // Array fields
        $sanitized['selected_schemas'] = isset($data['selected_schemas']) && is_array($data['selected_schemas']) 
            ? array_map('sanitize_text_field', $data['selected_schemas']) 
            : array();
        
        // Limit selected schemas to maximum of 3
        if (count($sanitized['selected_schemas']) > 3) {
            $sanitized['selected_schemas'] = array_slice($sanitized['selected_schemas'], 0, 3);
        }
        
        // FAQ items - handle array of question/answer pairs
        $sanitized['faq_items'] = array();
        if (isset($data['faq_items']) && is_array($data['faq_items'])) {
            foreach ($data['faq_items'] as $item) {
                if (isset($item['question']) && isset($item['answer']) && 
                    !empty(trim($item['question'])) && !empty(trim($item['answer']))) {
                    $sanitized['faq_items'][] = array(
                        'question' => sanitize_text_field($item['question']),
                        'answer' => sanitize_textarea_field($item['answer'])
                    );
                }
            }
        }
        
        return $sanitized;
    }
    
    /**
     * Delete post meta data
     *
     * @param int $post_id Post ID
     * @return bool Success status
     */
    public static function delete_meta($post_id) {
        if (!$post_id || !is_numeric($post_id)) {
            return false;
        }
        
        return delete_post_meta($post_id, self::$meta_key);
    }
    
    /**
     * Check if specific schema type is selected for a post
     *
     * @param int $post_id Post ID
     * @param string $schema_type Schema type to check
     * @return bool True if schema is selected
     */
    public static function has_schema($post_id, $schema_type) {
        $data = self::get_meta($post_id);
        return in_array($schema_type, $data['selected_schemas']);
    }
    
    /**
     * Get all selected schemas for a post
     *
     * @param int $post_id Post ID
     * @return array Array of selected schema types
     */
    public static function get_selected_schemas($post_id) {
        $data = self::get_meta($post_id);
        return $data['selected_schemas'];
    }
    
    /**
     * Validate required fields for specific schema types
     *
     * @param array $data Form data
     * @return array Array of validation errors
     */
    public static function validate_schema_data($data) {
        $errors = array();
        $selected_schemas = isset($data['selected_schemas']) ? $data['selected_schemas'] : array();
        
        foreach ($selected_schemas as $schema) {
            switch ($schema) {
                case 'article':
                    if (empty($data['article_headline'])) {
                        $errors[] = 'Article schema requires a headline';
                    }
                    if (empty($data['article_author'])) {
                        $errors[] = 'Article schema requires an author';
                    }
                    break;
                    
                case 'faq':
                    if (empty($data['faq_items']) || count($data['faq_items']) === 0) {
                        $errors[] = 'FAQ schema requires at least one question and answer';
                    }
                    break;
                    
                case 'localbusiness':
                    if (empty($data['business_name'])) {
                        $errors[] = 'LocalBusiness schema requires a business name';
                    }
                    if (empty($data['business_address_street'])) {
                        $errors[] = 'LocalBusiness schema requires a street address';
                    }
                    break;
                    
                case 'organization':
                    if (empty($data['org_name'])) {
                        $errors[] = 'Organization schema requires an organization name';
                    }
                    if (empty($data['org_url'])) {
                        $errors[] = 'Organization schema requires a website URL';
                    }
                    break;
            }
        }
        
        return $errors;
    }
}