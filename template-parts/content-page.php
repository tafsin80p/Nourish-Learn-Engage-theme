<?php
/**
 * Page Content Template
 *
 * @package NourishLearnEngage
 */
?>

<article id="post-<?php the_ID(); ?>" <?php post_class('py-12'); ?>>
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <header class="mb-8">
            <h1 class="heading-section text-foreground mb-4"><?php the_title(); ?></h1>
        </header>

        <div class="prose max-w-none">
            <?php the_content(); ?>
        </div>
    </div>
</article>

