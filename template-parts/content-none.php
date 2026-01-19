<?php
/**
 * No Content Template
 *
 * @package NourishLearnEngage
 */
?>

<section class="no-results not-found py-16">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h1 class="heading-section text-foreground mb-4">Nothing Found</h1>
        <p class="text-body mb-8">
            <?php
            if (is_home() && current_user_can('publish_posts')) {
                printf(
                    wp_kses(
                        __('Ready to publish your first post? <a href="%1$s">Get started here</a>.', 'nourish-learn-engage'),
                        array('a' => array('href' => array()))
                    ),
                    esc_url(admin_url('post-new.php'))
                );
            } elseif (is_search()) {
                esc_html_e('Sorry, but nothing matched your search terms. Please try again with some different keywords.', 'nourish-learn-engage');
            } else {
                esc_html_e('It seems we can&rsquo;t find what you&rsquo;re looking for. Perhaps searching can help.', 'nourish-learn-engage');
            }
            ?>
        </p>
        <?php if (is_search()) : ?>
            <?php get_search_form(); ?>
        <?php endif; ?>
    </div>
</section>

