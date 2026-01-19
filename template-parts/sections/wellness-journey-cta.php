<?php
/**
 * Wellness Journey CTA Section Template
 *
 * @package NourishLearnEngage
 */

// Background image - wellness journey scene
$bg_image = 'https://nourish-learn-engage.lovable.app/assets/wellness-journey-CPWHkyYP.jpg';
?>

<section class="relative min-h-[600px] md:min-h-[700px] flex items-center overflow-hidden">
    <!-- Background Image -->
    <div class="absolute inset-0 z-0">
        <img 
            src="<?php echo esc_url($bg_image); ?>" 
            alt="Woman meditating on cliff overlooking ocean at sunset" 
            class="w-full h-full object-cover"
        />
    </div>
    
    <!-- Content -->
    <div class="relative z-10 w-full py-20">
        <div class="max-w-[1280px] mx-auto px-4 sm:px-6 lg:px-8">
            <div class="max-w-md bg-white rounded-lg p-8 md:p-12 shadow-2xl">
                <h2 class="mb-6" style="font-family: 'Playfair Display', serif; font-weight: 700; color: rgb(74, 56, 54); font-size: 36px; line-height: 40px;">
                    START YOUR<br>
                    WELLNESS<br>
                    JOURNEY
                </h2>
                <p class="text-base md:text-lg text-foreground/80 mb-8 leading-relaxed" style="font-family: 'Inter', sans-serif;">
                    Get after your goals and explore our complete library of content.
                </p>
                <div class="flex flex-col gap-4">
                    <a href="<?php echo esc_url(wp_registration_url()); ?>" 
                       class="inline-block px-8 py-4 bg-foreground text-white font-semibold uppercase tracking-wide rounded-lg hover:opacity-90 transition-opacity text-center" 
                       style="background-color: rgb(42, 37, 34); font-family: 'Inter', sans-serif;">
                        JOIN NOW
                    </a>
                    <p class="text-sm text-foreground/70 text-center" style="font-family: 'Inter', sans-serif;">
                        Already a FLOARA member? 
                        <a href="<?php echo esc_url(wp_login_url()); ?>" class="underline hover:text-foreground transition-colors">
                            Link Your Account
                        </a>
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>

