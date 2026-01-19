<?php
/**
 * Template Tags
 *
 * @package NourishLearnEngage
 */

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Display post thumbnail
 */
function nle_post_thumbnail($size = 'post-thumbnail', $class = '') {
    if (has_post_thumbnail()) {
        echo '<div class="post-thumbnail ' . esc_attr($class) . '">';
        the_post_thumbnail($size, array('class' => 'w-full h-full object-cover'));
        echo '</div>';
    }
}

/**
 * Display post meta
 */
function nle_post_meta() {
    echo '<div class="post-meta text-sm text-muted-foreground">';
    echo '<span class="posted-on">' . get_the_date() . '</span>';
    if (get_the_category()) {
        echo ' <span class="sep">|</span> ';
        echo '<span class="cat-links">' . get_the_category_list(', ') . '</span>';
    }
    echo '</div>';
}

/**
 * Display pagination
 */
function nle_pagination() {
    the_posts_pagination(array(
        'mid_size' => 2,
        'prev_text' => __('Previous', 'nourish-learn-engage'),
        'next_text' => __('Next', 'nourish-learn-engage'),
    ));
}

