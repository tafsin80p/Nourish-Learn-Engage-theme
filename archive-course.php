<?php
/**
 * Course Archive Template
 *
 * @package NourishLearnEngage
 */

get_header();
?>

<div class="min-h-screen bg-background" style="padding-top: 90px;">
    <!-- Dark Header Banner -->
    <section class="bg-foreground py-12 md:py-16">
        <div class="container mx-auto px-4 md:px-8 lg:px-16 text-center">
            <h1 class="text-3xl md:text-4xl lg:text-5xl font-serif font-medium text-background uppercase tracking-wider mb-4">
                All Courses
            </h1>
            <p class="text-background/70 text-sm md:text-base uppercase tracking-wide">
                Find the perfect workout or wellness class to match your mood.
            </p>
        </div>
    </section>

    <!-- Main Content -->
    <section class="py-8 md:py-12">
        <div class="container mx-auto px-4 md:px-8 lg:px-16">
            <div class="flex flex-col lg:flex-row gap-8">
                <!-- Filters Sidebar -->
                <div class="lg:w-56 flex-shrink-0">
                    <div class="flex items-center justify-between mb-4">
                        <span class="text-sm text-muted-foreground">Filters</span>
                        <button class="text-sm text-foreground underline hover:no-underline">Clear All</button>
                    </div>
                    <!-- Filter options would go here -->
                </div>

                <!-- Courses Grid -->
                <div class="flex-1">
                    <div class="flex items-center justify-between mb-6">
                        <span class="text-sm text-muted-foreground">
                            <?php
                            global $wp_query;
                            echo esc_html($wp_query->found_posts) . ' Classes';
                            ?>
                        </span>
                    </div>

                    <?php if (have_posts()) : ?>
                        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-x-6 gap-y-8">
                            <?php while (have_posts()) : the_post(); ?>
                                <a href="<?php the_permalink(); ?>" class="group">
                                    <!-- Thumbnail -->
                                    <div class="relative aspect-video rounded-lg overflow-hidden mb-3">
                                        <?php nle_post_thumbnail('medium_large', 'w-full h-full object-cover group-hover:scale-105 transition-transform duration-500'); ?>
                                        
                                        <!-- Duration Badge -->
                                        <?php
                                        $duration = nle_get_course_meta(get_the_ID(), 'duration', '');
                                        if ($duration) :
                                        ?>
                                            <div class="absolute bottom-3 left-3 bg-black/70 text-white text-xs px-2 py-1 rounded">
                                                <?php echo esc_html($duration); ?>
                                            </div>
                                        <?php endif; ?>
                                    </div>

                                    <!-- Class Info -->
                                    <h3 class="font-medium text-foreground group-hover:text-primary transition-colors mb-1">
                                        <?php the_title(); ?>
                                    </h3>
                                    <p class="text-sm text-muted-foreground mb-0.5">
                                        <?php echo esc_html(nle_get_course_meta(get_the_ID(), 'instructor', '')); ?>
                                    </p>
                                    <p class="text-sm text-muted-foreground mb-1.5">
                                        <?php echo esc_html(nle_get_course_level(get_the_ID())); ?>
                                    </p>
                                    
                                    <?php
                                    $categories = get_the_terms(get_the_ID(), 'course_category');
                                    if ($categories && !is_wp_error($categories)) :
                                        $category = $categories[0];
                                    ?>
                                        <span class="inline-block px-2 py-1 text-xs font-medium uppercase border border-border rounded">
                                            <?php echo esc_html($category->name); ?>
                                        </span>
                                    <?php endif; ?>
                                </a>
                            <?php endwhile; ?>
                        </div>

                        <?php nle_pagination(); ?>
                    <?php else : ?>
                        <p class="text-center py-12 text-muted-foreground">No courses found.</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </section>
</div>

<?php
get_footer();

