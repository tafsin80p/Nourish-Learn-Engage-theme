<?php
/**
 * Wellness Routine Section Template
 *
 * @package NourishLearnEngage
 */
?>

<section class="section-padding bg-background">
    <div class="container-wellness">
        <div class="text-center mb-16">
            <h2 class="heading-section text-foreground mb-4" style="font-family: 'Playfair Display', serif;">
                Your Wellness Routine, Upgraded
            </h2>
            <p class="text-body max-w-2xl mx-auto" style="font-family: 'Inter', sans-serif;">
                Finally a no premier wellness experience right at your fingertips. Access your practice
                anytime, anywhere and stream classes on desktop, mobile and more.
            </p>
        </div>

        <div class="grid lg:grid-cols-2 gap-12 items-center">
            <!-- Phone Mockup -->
            <div class="relative flex justify-center order-2 lg:order-1">
                <div class="relative w-64 md:w-80">
                    <div class="bg-muted rounded-[3rem] p-3 shadow-xl">
                        <div class="bg-foreground rounded-[2.5rem] aspect-[9/19] flex flex-col items-center justify-center overflow-hidden relative">
                            <!-- Background Image -->
                            <?php 
                            $phone_bg_image = get_theme_file_uri('/assets/images/hero-wellness.jpg');
                            // You can also use a different image if you have one for the phone
                            ?>
                            <div class="absolute inset-0 z-0">
                                <img 
                                    src="<?php echo esc_url($phone_bg_image); ?>" 
                                    alt="Wellness background" 
                                    class="w-full h-full object-cover"
                                />
                                <div class="absolute inset-0 bg-gradient-to-b from-black/60 via-black/40 to-black/60"></div>
                            </div>
                            
                            <!-- Content Overlay -->
                            <div class="relative z-10 w-full h-full flex flex-col items-center justify-center p-6 text-center">
                                <div class="mb-6">
                                    <p class="text-sm font-semibold mb-1 text-white" style="font-family: 'Inter', sans-serif;">FLOARA</p>
                                    <p class="text-xs opacity-80 text-white" style="font-family: 'Inter', sans-serif;">Wellness On The Go</p>
                                </div>
                                <div class="space-y-3 w-full px-4">
                                    <button class="w-full bg-white/20 backdrop-blur-sm text-white border border-white/30 rounded-lg py-3 text-xs font-medium hover:bg-white/30 transition-colors" style="font-family: 'Inter', sans-serif;">
                                        Yoga Flow
                                    </button>
                                    <button class="w-full bg-white/20 backdrop-blur-sm text-white border border-white/30 rounded-lg py-3 text-xs font-medium hover:bg-white/30 transition-colors" style="font-family: 'Inter', sans-serif;">
                                        HIIT
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Features List -->
            <div class="space-y-6 order-1 lg:order-2">
                <?php
                $features = array(
                    array(
                        'title' => 'Unlimited On-Demand Access',
                        'description' => 'More than 3,400 classes and 130 programs for every fitness level',
                    ),
                    array(
                        'title' => 'Guided by Experts',
                        'description' => 'World-class instructors including yogis, fitness trainers and wellness experts',
                    ),
                    array(
                        'title' => 'Pro Wellness',
                        'description' => 'Fitness, yoga, meditation, sleep, nutrition, and movement to one place',
                    ),
                    array(
                        'title' => 'Personalized Content',
                        'description' => 'Workouts tailored to your fitness level, goals and preferences',
                    ),
                    array(
                        'title' => 'Stream Free',
                        'description' => 'All you need is internet. No subscriptions, no credit card required',
                    ),
                );
                foreach ($features as $feature) :
                ?>
                    <div class="flex gap-4">
                        <div class="flex-shrink-0 w-6 h-6 rounded-full bg-primary text-primary-foreground flex items-center justify-center mt-1">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                            </svg>
                        </div>
                        <div>
                            <h3 class="font-semibold text-foreground mb-1" style="font-family: 'Inter', sans-serif;"><?php echo esc_html($feature['title']); ?></h3>
                            <p class="text-sm text-muted-foreground" style="font-family: 'Inter', sans-serif;"><?php echo esc_html($feature['description']); ?></p>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</section>

