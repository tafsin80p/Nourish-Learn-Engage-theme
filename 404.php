<?php
/**
 * 404 Error Template
 *
 * @package NourishLearnEngage
 */

get_header();
?>

<div class="min-h-screen bg-background flex items-center justify-center" style="padding-top: 90px;">
    <div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h1 class="heading-display text-foreground mb-4">404</h1>
        <p class="text-body text-lg mb-8">
            <?php esc_html_e('Oops! The page you are looking for could not be found.', 'nourish-learn-engage'); ?>
        </p>
        <a href="<?php echo esc_url(home_url('/')); ?>" 
           class="inline-block bg-primary text-primary-foreground px-8 py-3 rounded-lg font-medium hover:opacity-90 transition-opacity">
            <?php esc_html_e('Go to Homepage', 'nourish-learn-engage'); ?>
        </a>
    </div>
</div>

<?php
get_footer();

