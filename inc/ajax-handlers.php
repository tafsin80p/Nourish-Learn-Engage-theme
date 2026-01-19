<?php
/**
 * AJAX Handlers
 *
 * @package NourishLearnEngage
 */

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Newsletter subscription handler
 */
function nle_newsletter_subscribe() {
    check_ajax_referer('nle_nonce', 'nonce');

    $email = sanitize_email($_POST['email'] ?? '');

    if (!is_email($email)) {
        wp_send_json_error(array('message' => __('Invalid email address.', 'nourish-learn-engage')));
    }

    // Here you would integrate with your email service
    // For now, just save to options or send email
    $subscribers = get_option('nle_newsletter_subscribers', array());
    if (!in_array($email, $subscribers)) {
        $subscribers[] = $email;
        update_option('nle_newsletter_subscribers', $subscribers);
    }

    wp_send_json_success(array('message' => __('Successfully subscribed!', 'nourish-learn-engage')));
}
add_action('wp_ajax_nle_newsletter_subscribe', 'nle_newsletter_subscribe');
add_action('wp_ajax_nopriv_nle_newsletter_subscribe', 'nle_newsletter_subscribe');

