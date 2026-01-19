<?php
/**
 * Hero Section Template
 *
 * @package NourishLearnEngage
 */

// Hero video settings - Direct MP4 video
$use_video = get_theme_mod('nle_hero_use_video', true); // Default to true
$video_url = 'https://floara.wpsvaomega.com/wp-content/uploads/2026/01/0_Yoga_Woman_1920x1080-1.mp4'; // Direct MP4 video
$hero_image = get_theme_file_uri('/assets/images/hero-wellness.jpg');
?>

<section class="relative w-full min-h-screen flex items-center overflow-hidden" style="margin-top: 0; padding-top: 90px;">
    <!-- Full-width Background Video -->
    <div class="absolute inset-0 z-0">
        <?php if ($use_video && $video_url) : ?>
            <!-- HTML5 Video -->
            <video
                id="hero-video"
                autoplay
                loop
                muted
                playsinline
                preload="auto"
                class="absolute inset-0 w-full h-full object-cover"
                style="min-height: 100vh; width: 100%; height: 100%; object-fit: cover;"
                poster="<?php echo esc_url($hero_image); ?>"
            >
                <source src="<?php echo esc_url($video_url); ?>" type="video/mp4">
                Your browser does not support the video tag.
            </video>
        <?php endif; ?>
        <!-- Fallback image if video fails to load -->
        <img
            src="<?php echo esc_url($hero_image); ?>"
            alt="Woman practicing yoga"
            class="absolute inset-0 w-full h-full object-cover object-center"
            id="hero-fallback-image"
            style="display: <?php echo ($use_video && $video_url) ? 'none' : 'block'; ?>;"
        >
        <div class="absolute inset-0 bg-gradient-to-r from-black/80 via-black/60 to-black/40"></div>
    </div>

    <!-- Video Controls (for HTML5 video) -->
    <?php if ($use_video && $video_url) : ?>
        <div class="absolute bottom-8 right-8 z-20 flex gap-2">
            <button
                id="video-play-pause"
                class="p-3 rounded-full bg-white/10 backdrop-blur-sm hover:bg-white/20 transition-colors"
                aria-label="Pause video"
            >
                <svg class="w-5 h-5 text-white hidden" id="play-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z"></path>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
                <svg class="w-5 h-5 text-white" id="pause-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 9v6m4-6v6m7-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
            </button>
            <button
                id="video-mute-unmute"
                class="p-3 rounded-full bg-white/10 backdrop-blur-sm hover:bg-white/20 transition-colors"
                aria-label="Unmute video"
            >
                <svg class="w-5 h-5 text-white hidden" id="mute-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5.586 15H4a1 1 0 01-1-1v-4a1 1 0 011-1h1.586l4.707-4.707C10.923 3.663 12 4.109 12 5v14c0 .891-1.077 1.337-1.707.707L5.586 15z" clip-rule="evenodd"></path>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2"></path>
                </svg>
                <svg class="w-5 h-5 text-white" id="unmute-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.536 8.464a5 5 0 010 7.072m2.828-9.9a9 9 0 010 12.728M5.586 15H4a1 1 0 01-1-1v-4a1 1 0 011-1h1.586l4.707-4.707C10.923 3.663 12 4.109 12 5v14c0 .891-1.077 1.337-1.707.707L5.586 15z"></path>
                </svg>
            </button>
        </div>
        
        <script>
        document.addEventListener('DOMContentLoaded', function() {
            const video = document.getElementById('hero-video');
            const playPauseBtn = document.getElementById('video-play-pause');
            const muteUnmuteBtn = document.getElementById('video-mute-unmute');
            const playIcon = document.getElementById('play-icon');
            const pauseIcon = document.getElementById('pause-icon');
            const muteIcon = document.getElementById('mute-icon');
            const unmuteIcon = document.getElementById('unmute-icon');
            const fallbackImage = document.getElementById('hero-fallback-image');
            
            if (video && playPauseBtn) {
                // Play/Pause functionality
                playPauseBtn.addEventListener('click', function() {
                    if (video.paused) {
                        video.play();
                        playIcon.classList.add('hidden');
                        pauseIcon.classList.remove('hidden');
                    } else {
                        video.pause();
                        playIcon.classList.remove('hidden');
                        pauseIcon.classList.add('hidden');
                    }
                });
                
                // Mute/Unmute functionality
                if (muteUnmuteBtn) {
                    muteUnmuteBtn.addEventListener('click', function() {
                        if (video.muted) {
                            video.muted = false;
                            muteIcon.classList.add('hidden');
                            unmuteIcon.classList.remove('hidden');
                        } else {
                            video.muted = true;
                            muteIcon.classList.remove('hidden');
                            unmuteIcon.classList.add('hidden');
                        }
                    });
                }
                
                // Show fallback image if video fails to load
                video.addEventListener('error', function() {
                    if (fallbackImage) {
                        fallbackImage.style.display = 'block';
                    }
                });
                
                // Ensure video plays when loaded
                video.addEventListener('loadeddata', function() {
                    video.play().catch(function(error) {
                        console.log('Video autoplay prevented:', error);
                    });
                });
            }
        });
        </script>
    <?php endif; ?>

    <!-- Contained Content at 1280px -->
    <div class="relative z-10 w-full">
        <div class="max-w-[1280px] mx-auto px-4 sm:px-6 lg:px-8">
            <div class="max-w-xl relative">
                <h1 class="text-white mb-6 animate-fade-up" style="font-family: 'Playfair Display', serif; font-weight: 700; font-style: normal; color: rgb(255, 255, 255); font-size: 72px; line-height: 72px;">
                    Wellness
                    <br>
                    On The Go.
                </h1>
                
                <p class="text-white/90 text-base md:text-lg mb-6 max-w-md animate-fade-up stagger-1" style="font-family: 'Inter', sans-serif;">
                    FLOARA is here! Simply create your account for <strong>$35. For everyone.</strong> and get access to hundreds of programs and thousands of classes anytime, anywhere.
                </p>

                <div class="flex flex-col sm:flex-row gap-4 animate-fade-up stagger-2 mb-4">
                    <a href="<?php echo esc_url(wp_registration_url()); ?>" 
                       class="bg-primary text-white hover:bg-primary/90 px-8 py-4 text-sm font-semibold uppercase tracking-wide rounded transition-colors inline-block text-center" style="background-color: #909A78; font-family: 'Inter', sans-serif;">
                        Join Now
                    </a>
                    <a href="<?php echo esc_url(get_post_type_archive_link('course')); ?>" 
                       class="bg-white text-foreground hover:bg-white/90 px-8 py-4 text-sm font-semibold uppercase tracking-wide rounded transition-colors inline-block text-center" style="font-family: 'Inter', sans-serif;">
                        Learn More
                    </a>
                </div>
                
                <p class="text-white/70 text-xs mt-4 animate-fade-up stagger-3" style="font-family: 'Inter', sans-serif;">
                    Already a FLOARA member? 
                    <a href="<?php echo esc_url(wp_login_url()); ?>" class="underline hover:text-white transition-colors">
                        Link Your Account
                    </a>
                </p>
            </div>
        </div>
    </div>
</section>

