<?php
/**
 * File name: class-output.php
 * Location: aeo-schema-toolkit/includes/class-output.php
 * Version: 2.0.0
 * Last Updated: 20250728 (28 JUL 2025)
 * This file handles all frontend output including meta tags and JSON-LD schema
 * 
 * What this file does:
 * 1. Outputs SEO meta tags (title, description, canonical, robots) in wp_head
 * 2. Generates Open Graph and Twitter Card meta tags
 * 3. Creates JSON-LD schema markup for selected schema types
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
        $data = AEO_Meta_Handler::get_meta($post->ID);

        // **** DEBUG LINES ****
        // DEBUG: Show what data we're getting
        //echo "<!-- DEBUG: Post ID = " . $post->ID . " -->\n";
        //echo "<!-- DEBUG: Meta Title = " . (isset($data['meta_title']) ? $data['meta_title'] : 'NOT SET') . " -->\n";
        //echo "<!-- DEBUG: Raw data = " . json_encode($data) . " -->\n";
        // **** END DEBUG LINES ****


        
        echo "\n<!-- AEO Schema Toolkit Meta Tags -->\n";
        
        // Meta Description
        if (!empty($data['meta_description'])) {
            echo '<meta name="description" content="' . esc_attr($data['meta_description']) . '">' . "\n";
        }
        
        // Canonical URL
        if (!empty($data['canonical_url'])) {
            echo '<link rel="canonical" href="' . esc_url($data['canonical_url']) . '">' . "\n";
        }
        
        // Robots Meta
        $robots_content = array();
        
        if ($data['robots_noindex']) {
            $robots_content[] = 'noindex';
        } else {
            $robots_content[] = 'index';
        }
        
        if ($data['robots_nofollow']) {
            $robots_content[] = 'nofollow';
        } else {
            $robots_content[] = 'follow';
        }
        
        // Add custom robots directives
        if (!empty($data['custom_robots'])) {
            $custom_directives = array_map('trim', explode(',', $data['custom_robots']));
            $robots_content = array_merge($robots_content, $custom_directives);
        }
        
        if (!empty($robots_content)) {
            echo '<meta name="robots" content="' . esc_attr(implode(', ', $robots_content)) . '">' . "\n";
        }
        
        // Open Graph Tags
        self::output_open_graph_tags($data);
        
        // Twitter Card Tags
        self::output_twitter_card_tags($data);
        
        echo "<!-- /AEO Schema Toolkit Meta Tags -->\n\n";
    }
    
    /**
     * Output Open Graph meta tags
     *
     * @param array $data Meta data
     */
    private static function output_open_graph_tags($data) {
        echo "<!-- Open Graph Tags -->\n";
        
        // OG Type - always article for posts, website for pages
        global $post;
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
        
        // OG URL
        $og_url = !empty($data['canonical_url']) ? $data['canonical_url'] : get_permalink($post->ID);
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
     */
    private static function output_twitter_card_tags($data) {
        echo "<!-- Twitter Card Tags -->\n";
        
        // Twitter Card Type
        echo '<meta name="twitter:card" content="summary_large_image">' . "\n";
        
        // Twitter Title
        $twitter_title = !empty($data['twitter_title']) ? $data['twitter_title'] : $data['og_title'];
        if ($twitter_title) {
            echo '<meta name="twitter:title" content="' . esc_attr($twitter_title) . '">' . "\n";
        }
        
        // Twitter Description  
        $twitter_description = !empty($data['twitter_description']) ? $data['twitter_description'] : $data['og_description'];
        if ($twitter_description) {
            echo '<meta name="twitter:description" content="' . esc_attr($twitter_description) . '">' . "\n";
        }
        
        // Twitter Image
        $twitter_image = !empty($data['twitter_image']) ? $data['twitter_image'] : $data['og_image'];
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
        
        // Twitter Site (if set in WordPress customizer or options)
        $twitter_site = get_option('aeo_twitter_site', '');
        if ($twitter_site) {
            echo '<meta name="twitter:site" content="' . esc_attr($twitter_site) . '">' . "\n";
        }
    }
    
    /**
     * Output JSON-LD schema markup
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
        $data = AEO_Meta_Handler::get_meta($post->ID);
        
        // Get selected schemas
        $selected_schemas = $data['selected_schemas'];
        
        if (empty($selected_schemas)) {
            return;
        }
        
        echo "\n<!-- AEO Schema Toolkit JSON-LD -->\n";
        echo '<script type="application/ld+json">' . "\n";
        
        $schema_objects = array();
        
        // Generate schema objects in priority order: Article > FAQ > Organization > LocalBusiness
        $schema_priority = array('article', 'faq', 'organization', 'localbusiness', 'service');
        $ordered_schemas = array();
        
        // Order selected schemas by priority
        foreach ($schema_priority as $schema_type) {
            if (in_array($schema_type, $selected_schemas)) {
                $ordered_schemas[] = $schema_type;
            }
        }
        
        foreach ($ordered_schemas as $schema_type) {
            $schema_object = self::generate_schema_object($schema_type, $data, $post);
            if ($schema_object) {
                $schema_objects[] = $schema_object;
            }
        }
        
        // Output as single object or array
        if (count($schema_objects) === 1) {
            echo json_encode($schema_objects[0], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        } elseif (count($schema_objects) > 1) {
            echo json_encode($schema_objects, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        }
        
        echo "\n" . '</script>' . "\n";
        echo "<!-- /AEO Schema Toolkit JSON-LD -->\n\n";
    }
    
    /**
     * Generate individual schema object
     *
     * @param string $schema_type Schema type
     * @param array $data Meta data
     * @param WP_Post $post Post object
     * @return array|null Schema object or null
     */
    private static function generate_schema_object($schema_type, $data, $post) {
        switch ($schema_type) {
            case 'article':
                return self::generate_article_schema($data, $post);
            case 'faq':
                return self::generate_faq_schema($data, $post);
            case 'organization':
                return self::generate_organization_schema($data, $post);
            case 'localbusiness':
                return self::generate_localbusiness_schema($data, $post);
            case 'service':
                return self::generate_service_schema($data, $post);
            default:
                return null;
        }
    }
    
    /**
     * Generate Article schema
     */
    private static function generate_article_schema($data, $post) {
        $schema = array(
            '@context' => 'https://schema.org',
            '@type' => 'Article',
            'headline' => $data['article_headline'] ?: get_the_title($post->ID),
            'description' => $data['article_description'] ?: wp_trim_words(strip_tags($post->post_content), 30, '...'),
            'author' => array(
                '@type' => 'Person',
                'name' => $data['article_author'] ?: get_the_author_meta('display_name', $post->post_author)
            ),
            'publisher' => array(
                '@type' => 'Organization',
                'name' => get_bloginfo('name'),
                'url' => home_url()
            ),
            'url' => get_permalink($post->ID),
            'datePublished' => $data['article_date_published'] ?: get_the_date('c', $post->ID),
            'dateModified' => get_the_modified_date('c', $post->ID),
            'mainEntityOfPage' => array(
                '@type' => 'WebPage',
                '@id' => get_permalink($post->ID)
            )
        );
        
        // Add image if available
        if (!empty($data['article_image'])) {
            $schema['image'] = array(
                '@type' => 'ImageObject',
                'url' => $data['article_image']
            );
            
            // Get image dimensions
            $image_id = attachment_url_to_postid($data['article_image']);
            if ($image_id) {
                $image_meta = wp_get_attachment_metadata($image_id);
                if (isset($image_meta['width']) && isset($image_meta['height'])) {
                    $schema['image']['width'] = $image_meta['width'];
                    $schema['image']['height'] = $image_meta['height'];
                }
            }
        }
        
        // Add organization logo if available
        if (!empty($data['org_logo'])) {
            $schema['publisher']['logo'] = array(
                '@type' => 'ImageObject',
                'url' => $data['org_logo']
            );
        }
        
        return $schema;
    }
    
    /**
     * Generate FAQ schema
     */
    private static function generate_faq_schema($data, $post) {
        if (empty($data['faq_items']) || !is_array($data['faq_items'])) {
            return null;
        }
        
        $main_entity = array();
        
        foreach ($data['faq_items'] as $faq_item) {
            if (empty($faq_item['question']) || empty($faq_item['answer'])) {
                continue;
            }
            
            $main_entity[] = array(
                '@type' => 'Question',
                'name' => $faq_item['question'],
                'acceptedAnswer' => array(
                    '@type' => 'Answer',
                    'text' => $faq_item['answer']
                )
            );
        }
        
        if (empty($main_entity)) {
            return null;
        }
        
        return array(
            '@context' => 'https://schema.org',
            '@type' => 'FAQPage',
            'mainEntity' => $main_entity
        );
    }
    
    /**
     * Generate Organization schema
     */
    private static function generate_organization_schema($data, $post) {
        $schema = array(
            '@context' => 'https://schema.org',
            '@type' => 'Organization',
            'name' => $data['org_name'] ?: get_bloginfo('name'),
            'url' => $data['org_url'] ?: home_url()
        );
        
        // Add description
        if (!empty($data['org_description'])) {
            $schema['description'] = $data['org_description'];
        }
        
        // Add logo
        if (!empty($data['org_logo'])) {
            $schema['logo'] = array(
                '@type' => 'ImageObject',
                'url' => $data['org_logo']
            );
        }
        
        // Add social media profiles
        $social_urls = array();
        if (!empty($data['org_social_facebook'])) {
            $social_urls[] = $data['org_social_facebook'];
        }
        if (!empty($data['org_social_twitter'])) {
            $social_urls[] = $data['org_social_twitter'];
        }
        if (!empty($data['org_social_linkedin'])) {
            $social_urls[] = $data['org_social_linkedin'];
        }
        
        if (!empty($social_urls)) {
            $schema['sameAs'] = $social_urls;
        }
        
        return $schema;
    }
    
    /**
     * Generate LocalBusiness schema
     */
    private static function generate_localbusiness_schema($data, $post) {
        $schema = array(
            '@context' => 'https://schema.org',
            '@type' => !empty($data['business_type']) ? $data['business_type'] : 'LocalBusiness',
            'name' => $data['business_name'] ?: get_bloginfo('name')
        );
        
        // Add address
        $address_parts = array();
        if (!empty($data['business_address_street'])) $address_parts['streetAddress'] = $data['business_address_street'];
        if (!empty($data['business_address_city'])) $address_parts['addressLocality'] = $data['business_address_city'];
        if (!empty($data['business_address_state'])) $address_parts['addressRegion'] = $data['business_address_state'];
        if (!empty($data['business_address_zip'])) $address_parts['postalCode'] = $data['business_address_zip'];
        if (!empty($data['business_address_country'])) $address_parts['addressCountry'] = $data['business_address_country'];
        
        if (!empty($address_parts)) {
            $schema['address'] = array_merge(array('@type' => 'PostalAddress'), $address_parts);
        }
        
        // Add contact info
        if (!empty($data['business_phone'])) {
            $schema['telephone'] = $data['business_phone'];
        }
        
        if (!empty($data['business_email'])) {
            $schema['email'] = $data['business_email'];
        }
        
        if (!empty($data['business_website'])) {
            $schema['url'] = $data['business_website'];
        }
        
        // Add operating hours (basic format)
        if (!empty($data['business_hours'])) {
            $schema['openingHours'] = $data['business_hours'];
        }
        
        return $schema;
    }

    /**
     * Generate Service schema
     */
    private static function generate_service_schema($data, $post) {
        $schema = array(
            '@context' => 'https://schema.org',
            '@type' => 'Service',
            'name' => $data['service_name'] ?: get_the_title($post->ID),
            'description' => $data['service_description'] ?: wp_trim_words(strip_tags($post->post_content), 30, '...'),
            'provider' => array(
                '@type' => 'Organization',
                'name' => get_bloginfo('name'),
                'url' => home_url()
            ),
            'url' => get_permalink($post->ID)
        );
    
    // Add service type if specified
    if (!empty($data['service_type'])) {
        $schema['serviceType'] = $data['service_type'];
    }
    
    // Add area served
    if (!empty($data['service_area'])) {
        $schema['areaServed'] = $data['service_area'];
    }
    
    // Add price range
    if (!empty($data['service_price_range'])) {
        $schema['priceRange'] = $data['service_price_range'];
    }
    
    return $schema;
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
        
        $data = AEO_Meta_Handler::get_meta($post->ID);
        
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
        
        $data = AEO_Meta_Handler::get_meta($post->ID);
        
        if (!empty($data['meta_title'])) {
            return $data['meta_title'];
        }
        
        return $title;
    }
    
    /**
     * Get schema validation status for admin display
     *
     * @param int $post_id Post ID
     * @return array Validation results
     */
    public static function validate_schema_output($post_id) {
        $data = AEO_Meta_Handler::get_meta($post_id);
        $selected_schemas = $data['selected_schemas'];
        $validation_results = array();
        
        foreach ($selected_schemas as $schema_type) {
            $validation_results[$schema_type] = array(
                'valid' => true,
                'errors' => array(),
                'warnings' => array()
            );
            
            // Validate each schema type
            switch ($schema_type) {
                case 'article':
                    if (empty($data['article_headline'])) {
                        $validation_results[$schema_type]['errors'][] = 'Missing headline';
                        $validation_results[$schema_type]['valid'] = false;
                    }
                    if (empty($data['article_author'])) {
                        $validation_results[$schema_type]['warnings'][] = 'Missing author';
                    }
                    break;
                    
                case 'faq':
                    if (empty($data['faq_items'])) {
                        $validation_results[$schema_type]['errors'][] = 'No FAQ items defined';
                        $validation_results[$schema_type]['valid'] = false;
                    }
                    break;
                    
                case 'localbusiness':
                    if (empty($data['business_name'])) {
                        $validation_results[$schema_type]['errors'][] = 'Missing business name';
                        $validation_results[$schema_type]['valid'] = false;
                    }
                    if (empty($data['business_address_street'])) {
                        $validation_results[$schema_type]['warnings'][] = 'Missing street address';
                    }
                    break;
                    
                case 'organization':
                    if (empty($data['org_name'])) {
                        $validation_results[$schema_type]['errors'][] = 'Missing organization name';
                        $validation_results[$schema_type]['valid'] = false;
                    }
                    if (empty($data['org_url'])) {
                        $validation_results[$schema_type]['warnings'][] = 'Missing organization URL';
                    }
                    break;
            }
        }
        
        return $validation_results;
    }
}