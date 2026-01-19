<?php
/**
 * Template Name: Home Page
 * 
 * This template is used for the home page with all sections
 *
 * @package NourishLearnEngage
 */

get_header();
?>

<main id="main" class="site-main">
<div class="min-h-screen bg-background" style="padding-top: 0;">
    <?php 
    get_template_part('template-parts/sections/hero'); 
    get_template_part('template-parts/sections/wellness-routine'); 
    get_template_part('template-parts/sections/movement-categories'); 
    get_template_part('template-parts/sections/meet-experts'); 
    get_template_part('template-parts/sections/benefits'); 
    get_template_part('template-parts/sections/reviews-section'); 
    get_template_part('template-parts/sections/press-logos'); 
    get_template_part('template-parts/sections/wellness-journey-cta'); 
    get_template_part('template-parts/sections/faq'); 
    ?>
</div>
</main>

<?php
get_footer();

