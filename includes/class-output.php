<?php
/**
 * File name: class-output.php
 * Location: aeo-schema-toolkit/includes/class-output.php
 * Version: 2.1.0
 * Last Updated: 20260124 (24 JAN 2026)
 * MODIFIED: Replaced complex schema generation with simple custom schema injection
 * 
 * This file handles all frontend output including meta tags and JSON-LD schema
 * 
 * What this file does:
 * 1. Outputs SEO meta tags (title, description, canonical, robots) in wp_head
 * 2. Generates Open Graph and Twitter Card meta tags
 * 3. Injects custom JSON-LD schema markup if provided
 * 4. Handles priority conflicts with other SEO plugins
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

class AEO_Output {
    
    /**
     * Priority for wp_head hook (lower = earlier)
     */
    private static $head_priority = 1;
    
    /**
     * Initialize output hooks
     */
    public static function init() {
        // Remove WordPress default canonical to prevent duplicates
        remove_action('wp_head', 'rel_canonical');
        
        // Hook into wp_head for all output
        add_action('wp_head', array(__CLASS__, 'output_meta_tags'), self::$head_priority);
        add_action('wp_head', array(__CLASS__, 'output_schema_markup'), 99); // Later for JSON-LD
        
        // Filter document title if we have custom title
        add_filter('document_title_parts', array(__CLASS__, 'filter_document_title'), 10, 1);
        add_filter('pre_get_document_title', array(__CLASS__, 'filter_pre_document_title'), 10, 1);
    }
    
    /**
     * Output all meta tags in wp_head
     */
    public static function output_meta_tags() {
        // Only output on singular posts/pages
        if (!is_singular()) {
            return;
        }
        
        global $post;
        if (!$post) {
            return;
        }
        
        // Get meta data
        $data = get_post_meta($post->ID, '_aeo_schema_toolkit_data', true);
        
        // If no data, return early
        if (empty($data) || !is_array($data)) {
            return;
        }
        
        echo "\n<!-- AEO Schema Toolkit Meta Tags -->\n";
        
        // Check environment
        $is_production = AEO_Settings::is_production_environment();
        
        // Add debug comment if not production
        if (!$is_production) {
            echo "<!-- AEO: Non-production environment detected -->\n";
        }
        
        // Meta Description
        if (!empty($data['meta_description'])) {
            echo '<meta name="description" content="' . esc_attr($data['meta_description']) . '">' . "\n";
        }
        
        // Canonical URL (with environment-aware rewriting and self-referencing fallback)
        $canonical_url = !empty($data['canonical_url']) 
            ? $data['canonical_url'] 
            : get_permalink($post->ID);
        
        $canonical_url = AEO_Settings::maybe_rewrite_url($canonical_url);
        echo '<link rel="canonical" href="' . esc_url($canonical_url) . '">' . "\n";
        
        // Robots Meta (with environment-aware forcing)
        $robots_content = array();
        
        // Force noindex on non-production if setting enabled
        if (!$is_production && AEO_Settings::should_force_noindex()) {
            $robots_content[] = 'noindex';
            $robots_content[] = 'nofollow';
            echo '<!-- AEO: Forced noindex/nofollow on non-production -->' . "\n";
        } else {
            // Use stored settings
            if (isset($data['robots_noindex']) && $data['robots_noindex']) {
                $robots_content[] = 'noindex';
            } else {
                $robots_content[] = 'index';
            }
            
            if (isset($data['robots_nofollow']) && $data['robots_nofollow']) {
                $robots_content[] = 'nofollow';
            } else {
                $robots_content[] = 'follow';
            }
        }
        
        if (!empty($robots_content)) {
            echo '<meta name="robots" content="' . esc_attr(implode(', ', $robots_content)) . '">' . "\n";
        }
        
        // Open Graph Tags
        self::output_open_graph_tags($data, $post);
        
        // Twitter Card Tags
        self::output_twitter_card_tags($data, $post);
        
        echo "<!-- /AEO Schema Toolkit Meta Tags -->\n\n";
    }
    
    /**
     * Output Open Graph meta tags
     *
     * @param array $data Meta data
     * @param object $post Post object
     */
    private static function output_open_graph_tags($data, $post) {
        echo "<!-- Open Graph Tags -->\n";
        
        // OG Type - always article for posts, website for pages
        $og_type = ($post->post_type === 'post') ? 'article' : 'website';
        echo '<meta property="og:type" content="' . esc_attr($og_type) . '">' . "\n";
        
        // OG Title
        if (!empty($data['og_title'])) {
            echo '<meta property="og:title" content="' . esc_attr($data['og_title']) . '">' . "\n";
        }
        
        // OG Description
        if (!empty($data['og_description'])) {
            echo '<meta property="og:description" content="' . esc_attr($data['og_description']) . '">' . "\n";
        }
        
        // OG URL (with environment-aware rewriting)
        $og_url = !empty($data['canonical_url']) ? $data['canonical_url'] : get_permalink($post->ID);
        $og_url = AEO_Settings::maybe_rewrite_url($og_url);
        echo '<meta property="og:url" content="' . esc_url($og_url) . '">' . "\n";
        
        // OG Site Name
        echo '<meta property="og:site_name" content="' . esc_attr(get_bloginfo('name')) . '">' . "\n";
        
        // OG Image
        if (!empty($data['og_image'])) {
            echo '<meta property="og:image" content="' . esc_url($data['og_image']) . '">' . "\n";
            
            // Get image dimensions if possible
            $image_id = attachment_url_to_postid($data['og_image']);
            if ($image_id) {
                $image_meta = wp_get_attachment_metadata($image_id);
                if (isset($image_meta['width']) && isset($image_meta['height'])) {
                    echo '<meta property="og:image:width" content="' . esc_attr($image_meta['width']) . '">' . "\n";
                    echo '<meta property="og:image:height" content="' . esc_attr($image_meta['height']) . '">' . "\n";
                }
                
                $image_alt = get_post_meta($image_id, '_wp_attachment_image_alt', true);
                if ($image_alt) {
                    echo '<meta property="og:image:alt" content="' . esc_attr($image_alt) . '">' . "\n";
                }
            }
        }
        
        // Additional OG tags for articles
        if ($og_type === 'article' && $post) {
            echo '<meta property="article:published_time" content="' . esc_attr(get_the_date('c', $post->ID)) . '">' . "\n";
            echo '<meta property="article:modified_time" content="' . esc_attr(get_the_modified_date('c', $post->ID)) . '">' . "\n";
            echo '<meta property="article:author" content="' . esc_attr(get_the_author_meta('display_name', $post->post_author)) . '">' . "\n";
            
            // Article tags
            $tags = get_the_tags($post->ID);
            if ($tags) {
                foreach ($tags as $tag) {
                    echo '<meta property="article:tag" content="' . esc_attr($tag->name) . '">' . "\n";
                }
            }
            
            // Article section (category)
            $categories = get_the_category($post->ID);
            if ($categories) {
                echo '<meta property="article:section" content="' . esc_attr($categories[0]->name) . '">' . "\n";
            }
        }
    }
    
    /**
     * Output Twitter Card meta tags
     *
     * @param array $data Meta data
     * @param object $post Post object
     */
    private static function output_twitter_card_tags($data, $post) {
        echo "<!-- Twitter Card Tags -->\n";
        
        // Twitter Card Type
        echo '<meta name="twitter:card" content="summary_large_image">' . "\n";
        
        // Twitter Title - use OG title if twitter title not set
        $twitter_title = !empty($data['og_title']) ? $data['og_title'] : get_the_title($post->ID);
        if ($twitter_title) {
            echo '<meta name="twitter:title" content="' . esc_attr($twitter_title) . '">' . "\n";
        }
        
        // Twitter Description - use OG description if twitter description not set
        $twitter_description = !empty($data['og_description']) ? $data['og_description'] : '';
        if ($twitter_description) {
            echo '<meta name="twitter:description" content="' . esc_attr($twitter_description) . '">' . "\n";
        }
        
        // Twitter Image - use OG image if twitter image not set
        $twitter_image = !empty($data['og_image']) ? $data['og_image'] : '';
        if ($twitter_image) {
            echo '<meta name="twitter:image" content="' . esc_url($twitter_image) . '">' . "\n";
            
            // Twitter image alt
            $image_id = attachment_url_to_postid($twitter_image);
            if ($image_id) {
                $image_alt = get_post_meta($image_id, '_wp_attachment_image_alt', true);
                if ($image_alt) {
                    echo '<meta name="twitter:image:alt" content="' . esc_attr($image_alt) . '">' . "\n";
                }
            }
        }
    }
    
    /**
     * Output schema markup
     * SIMPLIFIED VERSION - Just outputs custom schema if provided
     */
    public static function output_schema_markup() {
        // Only output on singular posts/pages
        if (!is_singular()) {
            return;
        }
        
        global $post;
        if (!$post) {
            return;
        }
        
        // Get meta data
        $data = get_post_meta($post->ID, '_aeo_schema_toolkit_data', true);
        
        // If no data, return early
        if (empty($data) || !is_array($data)) {
            return;
        }
        
        // Check if custom schema exists
        if (empty($data['custom_schema'])) {
            return;
        }
        
        // Get the custom schema
        $custom_schema = trim($data['custom_schema']);
        
        // If empty after trim, return
        if (empty($custom_schema)) {
            return;
        }
        
        // Validate that it looks like JSON (starts with { or [)
        $first_char = substr($custom_schema, 0, 1);
        if ($first_char !== '{' && $first_char !== '[') {
            // Not valid JSON format, skip output
            return;
        }
        
        // Output the schema
        echo "\n<!-- AEO Schema Toolkit - Custom Schema -->\n";
        echo '<script type="application/ld+json">' . "\n";
        echo $custom_schema . "\n";
        echo '</script>' . "\n";
        echo "<!-- /AEO Schema Toolkit - Custom Schema -->\n\n";
    }
    
    /**
     * Filter document title for custom SEO title
     */
    public static function filter_document_title($title_parts) {
        if (!is_singular()) {
            return $title_parts;
        }
        
        global $post;
        if (!$post) {
            return $title_parts;
        }
        
        $data = get_post_meta($post->ID, '_aeo_schema_toolkit_data', true);
        
        if (!empty($data['meta_title'])) {
            $title_parts['title'] = $data['meta_title'];
        }
        
        return $title_parts;
    }
    
    /**
     * Filter pre document title (WordPress 4.4+)
     */
    public static function filter_pre_document_title($title) {
        if (!is_singular()) {
            return $title;
        }
        
        global $post;
        if (!$post) {
            return $title;
        }
        
        $data = get_post_meta($post->ID, '_aeo_schema_toolkit_data', true);
        
        if (!empty($data['meta_title'])) {
            return $data['meta_title'];
        }
        
        return $title;
    }
}
