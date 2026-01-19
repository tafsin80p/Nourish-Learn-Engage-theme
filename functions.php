<?php
/**
 * Nourish Learn Engage Theme Functions
 *
 * @package NourishLearnEngage
 */

if (!defined('ABSPATH')) {
    exit; // Exit if accessed directly
}

// Theme version
define('NLE_VERSION', '1.0.0');
define('NLE_THEME_DIR', get_template_directory());
define('NLE_THEME_URI', get_template_directory_uri());

/**
 * Theme Setup
 */
function nle_setup() {
    // Add theme support
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('html5', array(
        'search-form',
        'comment-form',
        'comment-list',
        'gallery',
        'caption',
        'style',
        'script',
    ));
    add_theme_support('custom-logo');
    add_theme_support('responsive-embeds');
    add_theme_support('wp-block-styles');
    add_theme_support('align-wide');

    // Register navigation menus
    register_nav_menus(array(
        'primary' => __('Primary Menu', 'nourish-learn-engage'),
        'footer' => __('Footer Menu', 'nourish-learn-engage'),
    ));

    // Set content width
    $GLOBALS['content_width'] = 1280;
}
add_action('after_setup_theme', 'nle_setup');

/**
 * Flush rewrite rules on theme activation
 */
function nle_flush_rewrite_rules() {
    nle_add_instructor_rewrite_rules();
    flush_rewrite_rules();
}
add_action('after_switch_theme', 'nle_flush_rewrite_rules');

/**
 * Enqueue Scripts and Styles
 */
function nle_enqueue_assets() {
    // Enqueue Google Fonts - Matching exact design
    wp_enqueue_style(
        'nle-fonts',
        'https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=Playfair+Display:wght@400;500;600;700&display=swap',
        array(),
        null
    );

    // Enqueue Tailwind CSS (compiled) with fallback
    $css_file = NLE_THEME_DIR . '/assets/css/style.css';
    if (file_exists($css_file)) {
        wp_enqueue_style(
            'nle-style',
            NLE_THEME_URI . '/assets/css/style.css',
            array('nle-fonts'),
            NLE_VERSION
        );
    } else {
        // Fallback CSS if Tailwind not built yet
        wp_enqueue_style(
            'nle-style',
            NLE_THEME_URI . '/assets/css/style-fallback.css',
            array('nle-fonts'),
            NLE_VERSION
        );
    }

    // Enqueue main JavaScript
    wp_enqueue_script(
        'nle-main',
        NLE_THEME_URI . '/assets/js/main.js',
        array(),
        NLE_VERSION,
        true
    );

    // Localize script for AJAX
    wp_localize_script('nle-main', 'nleAjax', array(
        'ajaxurl' => admin_url('admin-ajax.php'),
        'nonce' => wp_create_nonce('nle_nonce'),
        'themeUri' => NLE_THEME_URI,
    ));

    // Enqueue Supabase client if needed
    if (get_theme_mod('nle_supabase_enabled', false)) {
        wp_enqueue_script(
            'supabase-js',
            'https://cdn.jsdelivr.net/npm/@supabase/supabase-js@2/dist/umd/supabase.min.js',
            array(),
            '2.90.1',
            true
        );
    }
}
add_action('wp_enqueue_scripts', 'nle_enqueue_assets');

/**
 * Register Custom Post Types
 */
function nle_register_post_types() {
    // Courses Post Type
    register_post_type('course', array(
        'labels' => array(
            'name' => __('Courses', 'nourish-learn-engage'),
            'singular_name' => __('Course', 'nourish-learn-engage'),
            'add_new' => __('Add New Course', 'nourish-learn-engage'),
            'add_new_item' => __('Add New Course', 'nourish-learn-engage'),
            'edit_item' => __('Edit Course', 'nourish-learn-engage'),
            'new_item' => __('New Course', 'nourish-learn-engage'),
            'view_item' => __('View Course', 'nourish-learn-engage'),
            'search_items' => __('Search Courses', 'nourish-learn-engage'),
            'not_found' => __('No courses found', 'nourish-learn-engage'),
            'not_found_in_trash' => __('No courses found in Trash', 'nourish-learn-engage'),
        ),
        'public' => true,
        'show_ui' => false,
        'show_in_menu' => false,
        'has_archive' => true,
        'rewrite' => array('slug' => 'courses'),
        'supports' => array('title', 'editor', 'thumbnail', 'excerpt', 'custom-fields'),
        'show_in_rest' => true,
    ));

    // Instructors Post Type
    register_post_type('instructor', array(
        'labels' => array(
            'name' => __('Instructors', 'nourish-learn-engage'),
            'singular_name' => __('Instructor', 'nourish-learn-engage'),
            'add_new' => __('Add New Instructor', 'nourish-learn-engage'),
            'add_new_item' => __('Add New Instructor', 'nourish-learn-engage'),
            'edit_item' => __('Edit Instructor', 'nourish-learn-engage'),
            'new_item' => __('New Instructor', 'nourish-learn-engage'),
            'view_item' => __('View Instructor', 'nourish-learn-engage'),
            'search_items' => __('Search Instructors', 'nourish-learn-engage'),
            'not_found' => __('No instructors found', 'nourish-learn-engage'),
            'not_found_in_trash' => __('No instructors found in Trash', 'nourish-learn-engage'),
        ),
        'public' => true,
        'show_ui' => false,
        'show_in_menu' => false,
        'has_archive' => true,
        'rewrite' => array('slug' => 'instructors'),
        'supports' => array('title', 'editor', 'thumbnail', 'excerpt', 'custom-fields'),
        'show_in_rest' => true,
    ));
}
add_action('init', 'nle_register_post_types');

/**
 * Add rewrite rule for single instructor pages
 */
function nle_add_instructor_rewrite_rules() {
    add_rewrite_rule('^instructor/([^/]+)/?$', 'index.php?instructor_name=$matches[1]', 'top');
    add_rewrite_tag('%instructor_name%', '([^&]+)');
}
add_action('init', 'nle_add_instructor_rewrite_rules');

/**
 * Handle instructor page template
 */
function nle_template_redirect_instructor() {
    global $wp;
    
    // Check if we're on an instructor URL
    $request_uri = $_SERVER['REQUEST_URI'];
    if (preg_match('/\/instructor\/([^\/]+)/', $request_uri, $matches)) {
        $instructor_slug = $matches[1];
        
        // Set query var for template
        set_query_var('instructor_name', $instructor_slug);
        
        $template = locate_template('single-instructor.php');
        if ($template) {
            include($template);
            exit;
        }
    }
}
add_action('template_redirect', 'nle_template_redirect_instructor', 1);

/**
 * Add rewrite rule for single course pages
 */
function nle_add_course_rewrite_rules() {
    add_rewrite_rule('^course/([^/]+)/?$', 'index.php?course_name=$matches[1]', 'top');
    add_rewrite_tag('%course_name%', '([^&]+)');
}
add_action('init', 'nle_add_course_rewrite_rules');

/**
 * Handle course page template
 */
function nle_template_redirect_course() {
    global $wp;
    
    // Check if we're on a course URL
    $request_uri = $_SERVER['REQUEST_URI'];
    if (preg_match('/\/course\/([^\/]+)/', $request_uri, $matches)) {
        $course_slug = $matches[1];
        
        // Set query var for template
        set_query_var('course_name', $course_slug);
        
        $template = locate_template('single-course.php');
        if ($template) {
            include($template);
            exit;
        }
    }
}
add_action('template_redirect', 'nle_template_redirect_course', 1);

/**
 * Template redirect for login and register pages
 */
function nle_template_redirect_auth_pages() {
    $request_uri = $_SERVER['REQUEST_URI'];
    
    // Check for login page
    if (preg_match('/\/login\/?$/', $request_uri)) {
        $login_page = get_page_by_path('login');
        if ($login_page) {
            $template = locate_template('page-login.php');
            if ($template) {
                include($template);
                exit;
            }
        }
    }
    
    // Check for register page
    if (preg_match('/\/register\/?$/', $request_uri)) {
        $register_page = get_page_by_path('register');
        if ($register_page) {
            $template = locate_template('page-register.php');
            if ($template) {
                include($template);
                exit;
            }
        }
    }
    
    // Check for instructor login page
    if (preg_match('/\/instructor-login\/?$/', $request_uri)) {
        $template = locate_template('page-instructor-login.php');
        if ($template) {
            include($template);
            exit;
        }
    }
    
    // Check for instructor register page
    if (preg_match('/\/instructor-register\/?$/', $request_uri)) {
        $template = locate_template('page-instructor-register.php');
        if ($template) {
            include($template);
            exit;
        }
    }
    
    // Check for instructor dashboard
    if (preg_match('/\/instructor-dashboard\/?$/', $request_uri)) {
        $template = locate_template('page-instructor-dashboard.php');
        if ($template) {
            include($template);
            exit;
        }
    }
    
    // Check for user dashboard
    if (preg_match('/\/dashboard\/?$/', $request_uri)) {
        $dashboard_page = get_page_by_path('dashboard');
        if ($dashboard_page) {
            $template = locate_template('page-dashboard.php');
            if ($template) {
                include($template);
                exit;
            }
        }
    }
}
add_action('template_redirect', 'nle_template_redirect_auth_pages', 1);

/**
 * Register Taxonomies
 */
function nle_register_taxonomies() {
    // Course Categories
    register_taxonomy('course_category', 'course', array(
        'labels' => array(
            'name' => __('Course Categories', 'nourish-learn-engage'),
            'singular_name' => __('Course Category', 'nourish-learn-engage'),
        ),
        'hierarchical' => true,
        'public' => true,
        'show_in_rest' => true,
        'rewrite' => array('slug' => 'course-category'),
    ));

    // Course Levels
    register_taxonomy('course_level', 'course', array(
        'labels' => array(
            'name' => __('Course Levels', 'nourish-learn-engage'),
            'singular_name' => __('Course Level', 'nourish-learn-engage'),
        ),
        'hierarchical' => true,
        'public' => true,
        'show_in_rest' => true,
    ));
}
add_action('init', 'nle_register_taxonomies');

/**
 * Register Widget Areas
 */
function nle_widgets_init() {
    register_sidebar(array(
        'name' => __('Footer Widget Area', 'nourish-learn-engage'),
        'id' => 'footer-1',
        'description' => __('Add widgets here to appear in your footer.', 'nourish-learn-engage'),
        'before_widget' => '<section id="%1$s" class="widget %2$s">',
        'after_widget' => '</section>',
        'before_title' => '<h2 class="widget-title">',
        'after_title' => '</h2>',
    ));
}
add_action('widgets_init', 'nle_widgets_init');

/**
 * Include template functions
 */
require_once NLE_THEME_DIR . '/inc/template-functions.php';
require_once NLE_THEME_DIR . '/inc/template-tags.php';
require_once NLE_THEME_DIR . '/inc/customizer.php';
require_once NLE_THEME_DIR . '/inc/admin-settings.php';
if (is_admin()) {
    require_once NLE_THEME_DIR . '/inc/admin-extended.php';
}

/**
 * AJAX Handlers
 */
require_once NLE_THEME_DIR . '/inc/ajax-handlers.php';

/**
 * Fallback menu for desktop navigation
 */
function nle_fallback_menu() {
    $nav_links = array(
        array('name' => 'Home', 'url' => home_url('/')),
        array('name' => 'Courses', 'url' => get_post_type_archive_link('course')),
        array('name' => 'Deals', 'url' => get_permalink(get_page_by_path('pricing'))),
        array('name' => 'Instructors', 'url' => get_post_type_archive_link('instructor')),
        array('name' => 'Community', 'url' => get_permalink(get_page_by_path('community'))),
    );
    
    foreach ($nav_links as $link) {
        echo '<a href="' . esc_url($link['url']) . '" class="nav-link text-sm font-medium uppercase tracking-wider text-foreground transition-colors duration-200 relative" style="font-family: \'Inter\', sans-serif; color: #2d2d2d;">' . esc_html($link['name']) . '</a>';
    }
}

/**
 * Fallback menu for mobile navigation
 */
function nle_fallback_menu_mobile() {
    $nav_links = array(
        array('name' => 'Home', 'url' => home_url('/')),
        array('name' => 'Courses', 'url' => get_post_type_archive_link('course')),
        array('name' => 'Deals', 'url' => get_permalink(get_page_by_path('pricing'))),
        array('name' => 'Instructors', 'url' => get_post_type_archive_link('instructor')),
        array('name' => 'Community', 'url' => get_permalink(get_page_by_path('community'))),
    );
    
    foreach ($nav_links as $link) {
        echo '<a href="' . esc_url($link['url']) . '" class="text-sm font-medium uppercase tracking-wide text-muted-foreground hover:text-foreground hover:bg-muted transition-colors py-3 px-2 rounded-lg">' . esc_html($link['name']) . '</a>';
    }
}

/**
 * Custom Navigation Walker for Desktop
 */
class NLE_Nav_Walker extends Walker_Nav_Menu {
    function start_lvl(&$output, $depth = 0, $args = null) {
        $indent = str_repeat("\t", $depth);
        $output .= "\n$indent<ul class=\"sub-menu\">\n";
    }

    function end_lvl(&$output, $depth = 0, $args = null) {
        $indent = str_repeat("\t", $depth);
        $output .= "$indent</ul>\n";
    }

    function start_el(&$output, $item, $depth = 0, $args = null, $id = 0) {
        $indent = ($depth) ? str_repeat("\t", $depth) : '';
        
        $classes = empty($item->classes) ? array() : (array) $item->classes;
        $classes[] = 'menu-item-' . $item->ID;
        
        // Add active/current classes
        if (in_array('current-menu-item', $classes) || in_array('current-page-ancestor', $classes) || in_array('current-menu-ancestor', $classes)) {
            $classes[] = 'active';
        }
        
        $class_names = join(' ', apply_filters('nav_menu_css_class', array_filter($classes), $item, $args));
        $class_names = $class_names ? ' class="' . esc_attr($class_names) . '"' : '';
        
        // Build link classes
        $link_classes = 'nav-link text-sm font-medium uppercase tracking-wider text-foreground transition-colors duration-200 relative';
        if (in_array('current-menu-item', $classes) || in_array('current-page-ancestor', $classes) || in_array('current-menu-ancestor', $classes)) {
            $link_classes .= ' active';
        }
        
        $attributes = !empty($item->attr_title) ? ' title="' . esc_attr($item->attr_title) . '"' : '';
        $attributes .= !empty($item->target) ? ' target="' . esc_attr($item->target) . '"' : '';
        $attributes .= !empty($item->xfn) ? ' rel="' . esc_attr($item->xfn) . '"' : '';
        $attributes .= !empty($item->url) ? ' href="' . esc_url($item->url) . '"' : '';
        
        $item_output = isset($args->before) ? $args->before : '';
        $item_output .= '<a' . $attributes . ' class="' . esc_attr($link_classes) . '" style="font-family: \'Inter\', sans-serif; color: #2d2d2d;">';
        $item_output .= (isset($args->link_before) ? $args->link_before : '') . esc_html($item->title) . (isset($args->link_after) ? $args->link_after : '');
        $item_output .= '</a>';
        $item_output .= isset($args->after) ? $args->after : '';
        
        $output .= $indent . apply_filters('walker_nav_menu_start_el', $item_output, $item, $depth, $args);
    }
    
    function end_el(&$output, $item, $depth = 0, $args = null) {
        $output .= "\n";
    }
}

/**
 * Custom Navigation Walker for Mobile
 */
class NLE_Nav_Walker_Mobile extends Walker_Nav_Menu {
    function start_lvl(&$output, $depth = 0, $args = null) {
        $indent = str_repeat("\t", $depth);
        $output .= "\n$indent<ul class=\"sub-menu pl-4\">\n";
    }

    function end_lvl(&$output, $depth = 0, $args = null) {
        $indent = str_repeat("\t", $depth);
        $output .= "$indent</ul>\n";
    }

    function start_el(&$output, $item, $depth = 0, $args = null, $id = 0) {
        $indent = ($depth) ? str_repeat("\t", $depth) : '';
        
        $classes = empty($item->classes) ? array() : (array) $item->classes;
        $classes[] = 'menu-item-' . $item->ID;
        
        // Add active/current classes
        if (in_array('current-menu-item', $classes) || in_array('current-page-ancestor', $classes) || in_array('current-menu-ancestor', $classes)) {
            $classes[] = 'active';
        }
        
        $class_names = join(' ', apply_filters('nav_menu_css_class', array_filter($classes), $item, $args));
        $class_names = $class_names ? ' class="' . esc_attr($class_names) . '"' : '';
        
        // Build link classes
        $link_classes = 'text-sm font-medium uppercase tracking-wide text-muted-foreground hover:text-foreground hover:bg-muted transition-colors py-3 px-2 rounded-lg';
        if (in_array('current-menu-item', $classes) || in_array('current-page-ancestor', $classes) || in_array('current-menu-ancestor', $classes)) {
            $link_classes = 'text-sm font-medium uppercase tracking-wide text-foreground bg-muted transition-colors py-3 px-2 rounded-lg';
        }
        
        $attributes = !empty($item->attr_title) ? ' title="' . esc_attr($item->attr_title) . '"' : '';
        $attributes .= !empty($item->target) ? ' target="' . esc_attr($item->target) . '"' : '';
        $attributes .= !empty($item->xfn) ? ' rel="' . esc_attr($item->xfn) . '"' : '';
        $attributes .= !empty($item->url) ? ' href="' . esc_url($item->url) . '"' : '';
        
        $item_output = isset($args->before) ? $args->before : '';
        $item_output .= '<a' . $attributes . ' class="' . esc_attr($link_classes) . '">';
        $item_output .= (isset($args->link_before) ? $args->link_before : '') . esc_html($item->title) . (isset($args->link_after) ? $args->link_after : '');
        $item_output .= '</a>';
        $item_output .= isset($args->after) ? $args->after : '';
        
        $output .= $indent . apply_filters('walker_nav_menu_start_el', $item_output, $item, $depth, $args);
    }
    
    function end_el(&$output, $item, $depth = 0, $args = null) {
        $output .= "\n";
    }
}

/**
 * Fix template hierarchy for instructors page
 * Prioritize page template over custom post type archive when page exists
 */
function nle_template_redirect_instructors() {
    // Check if we're on the /instructors/ URL
    if (is_post_type_archive('instructor')) {
        // Check if a page with slug 'instructors' exists
        $instructors_page = get_page_by_path('instructors');
        if ($instructors_page) {
            // Use the page template instead
            $template = locate_template(array('page-instructors.php', 'page.php', 'singular.php', 'index.php'));
            if ($template) {
                // Set up global post data
                global $wp_query;
                $wp_query->is_post_type_archive = false;
                $wp_query->is_page = true;
                $wp_query->is_singular = true;
                $wp_query->queried_object = $instructors_page;
                $wp_query->queried_object_id = $instructors_page->ID;
                $wp_query->posts = array($instructors_page);
                $wp_query->post_count = 1;
                $wp_query->found_posts = 1;
                $wp_query->max_num_pages = 1;
                
                // Set up post data
                $GLOBALS['post'] = $instructors_page;
                setup_postdata($instructors_page);
                
                // Load the template
                include($template);
                exit;
            }
        }
    }
}
add_action('template_redirect', 'nle_template_redirect_instructors', 1);

/**
 * Fix template hierarchy for courses page
 * Prioritize page template over custom post type archive when page exists
 */
function nle_template_redirect_courses() {
    // Check if we're on the /courses/ URL
    if (is_post_type_archive('course')) {
        // Check if a page with slug 'courses' exists
        $courses_page = get_page_by_path('courses');
        if ($courses_page) {
            // Use the page template instead
            $template = locate_template(array('page-courses.php', 'page.php', 'singular.php', 'index.php'));
            if ($template) {
                // Set up global post data
                global $wp_query;
                $wp_query->is_post_type_archive = false;
                $wp_query->is_page = true;
                $wp_query->is_singular = true;
                $wp_query->queried_object = $courses_page;
                $wp_query->queried_object_id = $courses_page->ID;
                $wp_query->posts = array($courses_page);
                $wp_query->post_count = 1;
                $wp_query->found_posts = 1;
                $wp_query->max_num_pages = 1;
                
                // Set up post data
                $GLOBALS['post'] = $courses_page;
                setup_postdata($courses_page);
                
                // Load the template
                include($template);
                exit;
            }
        }
    }
}
add_action('template_redirect', 'nle_template_redirect_courses', 1);

