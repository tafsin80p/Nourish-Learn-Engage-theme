<?php
/**
 * Theme Customizer
 *
 * @package NourishLearnEngage
 */

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Add customizer settings
 */
function nle_customize_register($wp_customize) {
    // Add Supabase Settings Section
    $wp_customize->add_section('nle_supabase', array(
        'title' => __('Supabase Settings', 'nourish-learn-engage'),
        'priority' => 30,
    ));

    $wp_customize->add_setting('nle_supabase_enabled', array(
        'default' => false,
        'sanitize_callback' => 'rest_sanitize_boolean',
    ));

    $wp_customize->add_control('nle_supabase_enabled', array(
        'label' => __('Enable Supabase Integration', 'nourish-learn-engage'),
        'section' => 'nle_supabase',
        'type' => 'checkbox',
    ));

    $wp_customize->add_setting('nle_supabase_url', array(
        'default' => '',
        'sanitize_callback' => 'esc_url_raw',
    ));

    $wp_customize->add_control('nle_supabase_url', array(
        'label' => __('Supabase URL', 'nourish-learn-engage'),
        'section' => 'nle_supabase',
        'type' => 'url',
    ));

    $wp_customize->add_setting('nle_supabase_key', array(
        'default' => '',
        'sanitize_callback' => 'sanitize_text_field',
    ));

    $wp_customize->add_control('nle_supabase_key', array(
        'label' => __('Supabase Anon Key', 'nourish-learn-engage'),
        'section' => 'nle_supabase',
        'type' => 'text',
    ));
}
add_action('customize_register', 'nle_customize_register');

