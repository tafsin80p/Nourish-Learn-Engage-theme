<?php
/**
 * Benefits Section Template
 *
 * @package NourishLearnEngage
 */

$bg_image = get_theme_file_uri('/assets/images/hero-wellness.jpg');
?>

<section class="relative section-padding overflow-hidden">
    <!-- Background Image with Overlay -->
    <div class="absolute inset-0 z-0">
        <img 
            src="<?php echo esc_url($bg_image); ?>" 
            alt="Wellness background" 
            class="w-full h-full object-cover"
        />
        <div class="absolute inset-0 bg-gradient-to-r from-black/80 via-black/60 to-black/40"></div>
    </div>
    
    <div class="relative z-10 container-wellness">
        <div class="grid lg:grid-cols-2 gap-12 items-center">
            <!-- Left Content -->
            <div class="text-white">
                <h2 class="text-4xl md:text-5xl font-bold mb-6" style="font-family: 'Playfair Display', serif;">
                    One Account,<br>
                    Maximum Benefits
                </h2>
                <p class="text-lg text-white/90 mb-8 max-w-md leading-relaxed" style="font-family: 'Inter', sans-serif;">
                    Join FLOARA to start your wellness journey and earn points with every purchase online for rewards and unlock even more exclusive benefits.
                </p>
                <div class="flex flex-col gap-4">
                    <a href="<?php echo esc_url(wp_registration_url()); ?>" 
                       class="inline-block px-8 py-4 bg-primary text-white font-semibold uppercase tracking-wide rounded-lg hover:opacity-90 transition-opacity text-center w-fit" 
                       style="background-color: #909A78; font-family: 'Inter', sans-serif;">
                        Join Now
                    </a>
                    <p class="text-sm text-white/80" style="font-family: 'Inter', sans-serif;">
                        Already a FLOARA member? 
                        <a href="<?php echo esc_url(wp_login_url()); ?>" class="underline hover:text-white transition-colors">
                            Link Your Account
                        </a>
                    </p>
                </div>
            </div>
            
            <!-- Right Content - Tiers -->
            <div class="text-white">
                <p class="text-sm uppercase tracking-wider text-white/70 mb-8 text-center" style="font-family: 'Inter', sans-serif;">
                    Three Levels of Benefits
                </p>
                <div class="flex justify-center gap-6 md:gap-8">
                    <?php
                    $tiers = array(
                        array('icon' => '💎', 'level' => 'Level 1', 'name' => 'VIP'),
                        array('icon' => '⭐', 'level' => 'Level 2', 'name' => 'Access'),
                        array('icon' => '👑', 'level' => 'Level 3', 'name' => 'ALO Access'),
                    );
                    
                    foreach ($tiers as $tier) :
                    ?>
                        <div class="text-center group">
                            <div class="w-20 h-20 md:w-24 md:h-24 bg-white/10 backdrop-blur-sm rounded-full flex items-center justify-center mb-4 mx-auto transition-all duration-300 group-hover:bg-white/20 group-hover:scale-110 border border-white/20">
                                <span class="text-3xl md:text-4xl"><?php echo esc_html($tier['icon']); ?></span>
                            </div>
                            <p class="text-xs text-white/70 mb-1 uppercase tracking-wide" style="font-family: 'Inter', sans-serif;">
                                <?php echo esc_html($tier['level']); ?>
                            </p>
                            <p class="text-sm font-semibold text-white" style="font-family: 'Inter', sans-serif;">
                                <?php echo esc_html($tier['name']); ?>
                            </p>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>
</section>

