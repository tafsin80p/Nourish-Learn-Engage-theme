<?php
/**
 * Template Functions
 *
 * @package NourishLearnEngage
 */

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Get theme asset URL
 */
function nle_get_asset_url($path) {
    return NLE_THEME_URI . '/assets/' . ltrim($path, '/');
}

/**
 * Get course meta
 */
function nle_get_course_meta($post_id, $key, $default = '') {
    $value = get_post_meta($post_id, $key, true);
    return $value ? $value : $default;
}

/**
 * Get instructor meta
 */
function nle_get_instructor_meta($post_id, $key, $default = '') {
    $value = get_post_meta($post_id, $key, true);
    return $value ? $value : $default;
}

/**
 * Check if user is logged in
 */
function nle_is_user_logged_in() {
    return is_user_logged_in();
}

/**
 * Get current user data
 */
function nle_get_current_user() {
    if (!is_user_logged_in()) {
        return null;
    }
    
    $user = wp_get_current_user();
    return array(
        'id' => $user->ID,
        'email' => $user->user_email,
        'display_name' => $user->display_name,
        'first_name' => get_user_meta($user->ID, 'first_name', true),
        'last_name' => get_user_meta($user->ID, 'last_name', true),
    );
}

/**
 * Get course categories
 */
function nle_get_course_categories() {
    return get_terms(array(
        'taxonomy' => 'course_category',
        'hide_empty' => false,
    ));
}

/**
 * Get course level
 */
function nle_get_course_level($post_id) {
    $terms = get_the_terms($post_id, 'course_level');
    if ($terms && !is_wp_error($terms)) {
        return $terms[0]->name;
    }
    return 'Beginner';
}

/**
 * Format course duration
 */
function nle_format_duration($minutes) {
    if ($minutes < 60) {
        return $minutes . ' min';
    }
    $hours = floor($minutes / 60);
    $mins = $minutes % 60;
    return $hours . 'h ' . ($mins > 0 ? $mins . 'm' : '');
}

