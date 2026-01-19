<?php
/**
 * Meet Experts Section Template
 *
 * @package NourishLearnEngage
 */
?>

<section class="section-padding bg-background">
    <div class="container-wellness">
        <!-- Header Section -->
        <div class="mb-12">
            <div class="flex flex-col md:flex-row md:items-start md:justify-between gap-6">
                <div class="flex-1">
                    <p class="text-sm font-medium uppercase tracking-wider text-primary mb-2" style="font-family: 'Inter', sans-serif; color: #909A78;">
                        WORLD-CLASS INSTRUCTORS
                    </p>
                    <h2 class="mb-4" style="font-family: 'Playfair Display', serif; font-weight: 500; color: rgb(42, 37, 34); font-size: 38px; line-height: 42px;">
                        Meet Our Experts
                    </h2>
                </div>
                <div class="flex-1 max-w-md">
                    <p class="text-base text-foreground/80 leading-relaxed" style="font-family: 'Inter', sans-serif;">
                        Learn from award-winning, industry-acclaimed instructors who are the best in their field.
                    </p>
                </div>
            </div>
        </div>
        
        <!-- Instructors grid -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-12">
            <?php
            $instructors_data = array(
                array(
                    'name' => 'Bianca Wise',
                    'category' => 'YOGA & MINDFULNESS',
                    'desc' => '15+ years of teaching experience',
                    'classes' => '120 classes',
                    'image' => 'https://images.unsplash.com/photo-1494790108377-be9c29b29330?w=400&h=600&fit=crop&crop=face'
                ),
                array(
                    'name' => 'Jake Smith',
                    'category' => 'STRENGTH & HIIT',
                    'desc' => 'Certified personal trainer',
                    'classes' => '85 classes',
                    'image' => 'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?w=400&h=600&fit=crop&crop=face'
                ),
                array(
                    'name' => 'Laura Chen',
                    'category' => 'PILATES & BARRE',
                    'desc' => 'Former professional dancer',
                    'classes' => '95 classes',
                    'image' => 'https://images.unsplash.com/photo-1438761681033-6461ffad8d80?w=400&h=600&fit=crop&crop=face'
                ),
                array(
                    'name' => 'Louis Chandler',
                    'category' => 'FITNESS & MOBILITY',
                    'desc' => 'Sports medicine specialist',
                    'classes' => '72 classes',
                    'image' => 'https://images.unsplash.com/photo-1472099645785-5658abf4ff4e?w=400&h=600&fit=crop&crop=face'
                ),
            );
            
            foreach ($instructors_data as $index => $instructor) :
            ?>
                <div class="group relative rounded-lg overflow-hidden shadow-md hover:shadow-xl transition-all duration-300 hover:-translate-y-1">
                    <div class="aspect-[3/4] bg-muted overflow-hidden relative">
                        <img 
                            src="<?php echo esc_url($instructor['image']); ?>" 
                            alt="<?php echo esc_attr($instructor['name']); ?>"
                            class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500"
                            loading="lazy"
                        />
                        <!-- Dark Overlay at Bottom -->
                        <div class="absolute bottom-0 left-0 right-0 bg-gradient-to-t from-black via-black/95 via-black/80 to-transparent p-5">
                            <p class="text-xs font-semibold uppercase tracking-wider text-primary mb-2" style="font-family: 'Inter', sans-serif; color: #909A78;">
                                <?php echo esc_html($instructor['category']); ?>
                            </p>
                            <h3 class="text-xl font-bold text-white mb-1" style="font-family: 'Inter', sans-serif;">
                                <?php echo esc_html($instructor['name']); ?>
                            </h3>
                            <p class="text-sm text-white/90 mb-3" style="font-family: 'Inter', sans-serif;">
                                <?php echo esc_html($instructor['desc']); ?>
                            </p>
                            <div class="flex items-center gap-2">
                                <span class="text-sm text-white" style="font-family: 'Inter', sans-serif;">
                                    <?php echo esc_html($instructor['classes']); ?>
                                </span>
                                <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16.5 8.25V6a2.25 2.25 0 00-2.25-2.25H6A2.25 2.25 0 003.75 6v8.25m4.5 0V18a2.25 2.25 0 002.25 2.25h2.25m-4.5 0H9m1.5-12v.75a3 3 0 003 3h3a3 3 0 003-3V6M9 19.5v-1.5a3 3 0 013-3h3a3 3 0 013 3v1.5m-6 0h.008v.008H15v-.008z"></path>
                                </svg>
                            </div>
                        </div>
                        <!-- Navigation Arrow (show on hover) -->
                        <button class="absolute top-4 right-4 w-8 h-8 rounded-full bg-white/20 backdrop-blur-sm hover:bg-white/30 text-white flex items-center justify-center transition-all z-10 opacity-0 group-hover:opacity-100" aria-label="View Details">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                            </svg>
                        </button>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
        
        <!-- Call to Action Button -->
        <div class="text-center">
            <a href="<?php echo esc_url(get_post_type_archive_link('instructor')); ?>" 
               class="inline-flex items-center gap-2 px-8 py-3 bg-primary text-white font-semibold uppercase tracking-wide rounded-lg hover:opacity-90 transition-opacity" 
               style="background-color: #909A78; font-family: 'Inter', sans-serif;">
                <span>Browse All Instructors</span>
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                </svg>
            </a>
        </div>
    </div>
</section>

