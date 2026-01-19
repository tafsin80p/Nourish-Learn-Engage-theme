<?php
/**
 * Pricing Page Template
 *
 * @package NourishLearnEngage
 */

get_header();
?>

<div class="min-h-screen bg-background" style="padding-top: 90px;">
    <?php
    // You can create a custom template part for pricing or use page content
    while (have_posts()) : the_post();
        get_template_part('template-parts/content', 'page');
    endwhile;
    ?>
</div>

<?php
get_footer();

