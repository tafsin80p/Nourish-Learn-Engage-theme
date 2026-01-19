<?php
/**
 * Movement Categories Section Template
 *
 * @package NourishLearnEngage
 */

// Video data for each category - Using Freepik video
// Freepik video: Young female does yoga with her dog
// URL: https://www.freepik.com/free-video/young-female-does-yoga-with-her-dog-her_167577
// Note: Download the video from Freepik and host it, then update the URL below
$freepik_video_url = 'https://videos.pexels.com/video-files/4535143/pexels-video-4535143.mp4'; // Replace with your hosted Freepik video URL

$category_videos = array(
    'Fitness' => array(
        'title' => 'Power Dynamic Core',
        'duration' => '30 min',
        'level' => 'Intermediate',
        'instructor' => 'Ashley B.',
        'video_url' => $freepik_video_url,
        'thumbnail' => 'https://images.unsplash.com/photo-1571019613454-1cb2f99b2d8b?w=800&h=600&fit=crop' // Fitness workout
    ),
    'Yoga' => array(
        'title' => 'Morning Flow Yoga',
        'duration' => '45 min',
        'level' => 'Beginner',
        'instructor' => 'Sarah Chen',
        'video_url' => $freepik_video_url,
        'thumbnail' => 'https://images.unsplash.com/photo-1506126613408-eca07ce68773?w=800&h=600&fit=crop' // Yoga pose
    ),
    'Barre/Pilates' => array(
        'title' => 'Barre Burn',
        'duration' => '40 min',
        'level' => 'Intermediate',
        'instructor' => 'Emily R.',
        'video_url' => $freepik_video_url,
        'thumbnail' => 'https://images.unsplash.com/photo-1518611012118-696072aa579a?w=800&h=600&fit=crop' // Pilates/Barre
    ),
    'Sculpt' => array(
        'title' => 'Full Body Sculpt',
        'duration' => '35 min',
        'level' => 'Advanced',
        'instructor' => 'Jake Smith',
        'video_url' => $freepik_video_url,
        'thumbnail' => 'https://images.unsplash.com/photo-1534438327276-14e5300c3a48?w=800&h=600&fit=crop' // Strength training
    ),
    'Skills' => array(
        'title' => 'Balance & Coordination',
        'duration' => '20 min',
        'level' => 'Beginner',
        'instructor' => 'Michael Brown',
        'video_url' => $freepik_video_url,
        'thumbnail' => 'https://images.unsplash.com/photo-1518611012118-696072aa579a?w=800&h=600&fit=crop' // Balance skills
    ),
    'Meditation' => array(
        'title' => 'Mindful Breathing',
        'duration' => '15 min',
        'level' => 'Beginner',
        'instructor' => 'Bianca Wise',
        'video_url' => $freepik_video_url,
        'thumbnail' => 'https://images.unsplash.com/photo-1506126613408-eca07ce68773?w=800&h=600&fit=crop' // Meditation
    ),
    'Wellness' => array(
        'title' => 'Wellness Recovery Flow',
        'duration' => '40 min',
        'level' => 'All Levels',
        'instructor' => 'Diana Wiler',
        'video_url' => $freepik_video_url,
        'thumbnail' => 'https://images.unsplash.com/photo-1544367567-0f2fcb009e0b?w=800&h=600&fit=crop' // Wellness
    ),
);

$categories = array('Yoga', 'Barre/Pilates', 'Fitness', 'Sculpt', 'Skills', 'Meditation', 'Wellness');
$default_category = 'Barre/Pilates';
$current_video = $category_videos[$default_category];
?>

<section class="section-padding" style="background-color: #ECE7E8;" id="movement-categories-section">
    <div class="container-wellness">
        <!-- Title and Description -->
        <div class="text-center mb-8">
            <h2 class="heading-section text-foreground mb-4" style="font-family: 'Playfair Display', serif; font-size: 38px; line-height: 42px;">
                Movement and More
            </h2>
            <p class="text-sm md:text-base text-foreground/80 max-w-3xl mx-auto mb-8" style="font-family: 'Inter', sans-serif;">
                Core training to healthy recipes and meditation, find all your wellness needs here.
            </p>
        </div>

        <!-- Category Buttons -->
        <div class="flex flex-wrap justify-center gap-2 mb-8" id="category-buttons">
            <?php foreach ($categories as $index => $category) :
                $isActive = $category === $default_category;
            ?>
                <button 
                    class="category-btn px-5 py-2.5 text-xs font-medium uppercase tracking-wide rounded-full transition-all duration-200 <?php echo $isActive ? 'bg-primary text-white shadow-md' : 'bg-white text-foreground hover:bg-muted/50 border border-border/30'; ?>" 
                    data-category="<?php echo esc_attr($category); ?>"
                    style="<?php echo $isActive ? 'background-color: #909A78;' : ''; ?> font-family: 'Inter', sans-serif;">
                    <?php echo esc_html($category); ?>
                </button>
            <?php endforeach; ?>
        </div>

        <!-- Video Player Section -->
        <div class="max-w-5xl mx-auto" id="video-player-container">
            <div class="relative aspect-video rounded-lg overflow-hidden bg-foreground">
                <video 
                    id="movement-video" 
                    class="w-full h-full object-cover"
                    poster="<?php echo esc_url($current_video['thumbnail']); ?>"
                    preload="metadata"
                >
                    <source src="<?php echo esc_url($current_video['video_url']); ?>" type="video/mp4">
                    Your browser does not support the video tag.
                </video>
                
                <!-- Navigation Arrows -->
                <button id="prev-video-btn" class="absolute left-4 top-1/2 -translate-y-1/2 w-10 h-10 rounded-full bg-black/50 hover:bg-black/70 text-white flex items-center justify-center transition-all z-20" aria-label="Previous video">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                    </svg>
                </button>
                <button id="next-video-btn" class="absolute right-4 top-1/2 -translate-y-1/2 w-10 h-10 rounded-full bg-black/50 hover:bg-black/70 text-white flex items-center justify-center transition-all z-20" aria-label="Next video">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                    </svg>
                </button>
                
                <!-- Heart Icon (Favorite) -->
                <button id="favorite-btn" class="absolute top-4 right-4 w-10 h-10 rounded-full bg-black/30 hover:bg-black/50 backdrop-blur-sm text-white flex items-center justify-center transition-all z-20" aria-label="Add to favorites">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path>
                    </svg>
                </button>
                
                <!-- Play Button Overlay -->
                <div id="video-overlay" class="absolute inset-0 flex items-center justify-center bg-black/20 cursor-pointer hover:bg-black/10 transition-colors z-10">
                    <button id="play-video-btn" class="w-20 h-20 rounded-full bg-primary hover:bg-primary/90 text-white flex items-center justify-center transition-all shadow-lg" style="background-color: #909A78;">
                        <svg class="w-10 h-10 ml-1" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M8 5v14l11-7z"/>
                        </svg>
                    </button>
                </div>
                
                <!-- Video Info Overlay (Bottom Left) -->
                <div class="absolute bottom-0 left-0 right-0 bg-gradient-to-t from-black/80 via-black/50 to-transparent p-6 z-10">
                    <div class="flex items-start justify-between">
                        <div>
                            <p class="text-xs text-white/80 uppercase tracking-wide mb-1" id="video-category" style="font-family: 'Inter', sans-serif;">
                                <?php echo esc_html($default_category); ?>
                            </p>
                            <h3 class="text-2xl font-bold text-white mb-2" id="video-title" style="font-family: 'Inter', sans-serif;">
                                <?php echo esc_html($current_video['title']); ?>
                            </h3>
                            <div class="flex items-center gap-3 text-sm text-white/90" id="video-meta" style="font-family: 'Inter', sans-serif;">
                                <span id="video-duration"><?php echo esc_html($current_video['duration']); ?></span>
                                <span>•</span>
                                <span id="video-level"><?php echo esc_html($current_video['level']); ?></span>
                                <span>•</span>
                                <span id="video-instructor"><?php echo esc_html($current_video['instructor']); ?></span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Bottom Button -->
        <div class="text-center mt-12">
            <a href="<?php echo esc_url(get_post_type_archive_link('course')); ?>" 
               class="inline-flex items-center gap-2 px-8 py-3 bg-primary text-white font-semibold uppercase tracking-wide rounded-lg hover:opacity-90 transition-opacity" 
               style="background-color: #909A78; font-family: 'Inter', sans-serif;">
                <span>Explore All Classes</span>
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                </svg>
            </a>
        </div>
    </div>

    <!-- Video Data for JavaScript -->
    <script type="application/json" id="category-videos-data">
        <?php echo json_encode($category_videos); ?>
    </script>
</section>

<script>
(function() {
    'use strict';
    
    // Wait for DOM to be ready
    function initVideoPlayer() {
        const categoryButtons = document.querySelectorAll('.category-btn');
        const videoElement = document.getElementById('movement-video');
        const videoOverlay = document.getElementById('video-overlay');
        const playVideoBtn = document.getElementById('play-video-btn');
        const videoTitle = document.getElementById('video-title');
        const videoDuration = document.getElementById('video-duration');
        const videoLevel = document.getElementById('video-level');
        const videoInstructor = document.getElementById('video-instructor');
        const prevVideoBtn = document.getElementById('prev-video-btn');
        const nextVideoBtn = document.getElementById('next-video-btn');
        const favoriteBtn = document.getElementById('favorite-btn');
        
        if (!videoElement) {
            console.error('Video element not found');
            return;
        }
        
        // Get video data
        const videosDataElement = document.getElementById('category-videos-data');
        if (!videosDataElement) {
            console.error('Video data element not found');
            return;
        }
        
        const videosData = JSON.parse(videosDataElement.textContent);
        
        // Function to play video
        function playVideo() {
            if (videoElement) {
                const playPromise = videoElement.play();
                
                if (playPromise !== undefined) {
                    playPromise
                        .then(() => {
                            // Video started playing
                            if (videoOverlay) {
                                videoOverlay.style.display = 'none';
                            }
                        })
                        .catch(error => {
                            console.error('Error playing video:', error);
                            // Show overlay if play failed
                            if (videoOverlay) {
                                videoOverlay.style.display = 'flex';
                            }
                        });
                }
            }
        }
        
        // Category button click handler
        if (categoryButtons.length > 0) {
            categoryButtons.forEach(button => {
                button.addEventListener('click', function() {
                    const category = this.getAttribute('data-category');
                    
                    // Update active button
                    categoryButtons.forEach(btn => {
                        btn.classList.remove('bg-primary', 'text-white', 'shadow-md');
                        btn.classList.add('bg-white', 'text-foreground', 'border', 'border-border/30');
                        btn.style.backgroundColor = '';
                    });
                    this.classList.remove('bg-white', 'text-foreground', 'border', 'border-border/30');
                    this.classList.add('bg-primary', 'text-white', 'shadow-md');
                    this.style.backgroundColor = '#909A78';
                    
                    // Update video
                    if (videosData[category]) {
                        const video = videosData[category];
                        const wasPlaying = !videoElement.paused;
                        
                        videoElement.pause();
                        videoElement.src = video.video_url;
                        videoElement.poster = video.thumbnail;
                        videoElement.load();
                        
                        // Update video info
                        const videoCategory = document.getElementById('video-category');
                        if (videoCategory) videoCategory.textContent = category;
                        if (videoTitle) videoTitle.textContent = video.title;
                        if (videoDuration) videoDuration.textContent = video.duration;
                        if (videoLevel) videoLevel.textContent = video.level;
                        if (videoInstructor) videoInstructor.textContent = video.instructor;
                        
                        // Show overlay
                        if (videoOverlay) {
                            videoOverlay.style.display = 'flex';
                        }
                        
                        // Auto-play if was playing before
                        if (wasPlaying) {
                            setTimeout(() => {
                                playVideo();
                            }, 300);
                        }
                    }
                });
            });
        }
        
        // Play button click handler
        if (playVideoBtn) {
            playVideoBtn.addEventListener('click', function(e) {
                e.preventDefault();
                e.stopPropagation();
                playVideo();
            });
        }
        
        // Video overlay click handler
        if (videoOverlay) {
            videoOverlay.addEventListener('click', function(e) {
                e.preventDefault();
                e.stopPropagation();
                playVideo();
            });
        }
        
        // Hide overlay when video starts playing
        videoElement.addEventListener('play', function() {
            if (videoOverlay) {
                videoOverlay.style.display = 'none';
            }
        });
        
        // Show overlay when video pauses (but not on initial load)
        videoElement.addEventListener('pause', function() {
            if (videoOverlay && videoElement.currentTime > 0 && !videoElement.ended) {
                videoOverlay.style.display = 'flex';
            }
        });
        
        // Show overlay when video ends
        videoElement.addEventListener('ended', function() {
            if (videoOverlay) {
                videoOverlay.style.display = 'flex';
            }
        });
        
        // Hide overlay initially
        if (videoOverlay) {
            videoOverlay.style.display = 'flex';
        }
        
        // Navigation arrows functionality
        const categoriesArray = <?php echo json_encode($categories); ?>;
        let currentCategoryIndex = categoriesArray.indexOf('<?php echo $default_category; ?>');
        
        if (prevVideoBtn) {
            prevVideoBtn.addEventListener('click', function(e) {
                e.preventDefault();
                e.stopPropagation();
                currentCategoryIndex = (currentCategoryIndex - 1 + categoriesArray.length) % categoriesArray.length;
                const prevCategory = categoriesArray[currentCategoryIndex];
                const prevButton = Array.from(categoryButtons).find(btn => btn.getAttribute('data-category') === prevCategory);
                if (prevButton) prevButton.click();
            });
        }
        
        if (nextVideoBtn) {
            nextVideoBtn.addEventListener('click', function(e) {
                e.preventDefault();
                e.stopPropagation();
                currentCategoryIndex = (currentCategoryIndex + 1) % categoriesArray.length;
                const nextCategory = categoriesArray[currentCategoryIndex];
                const nextButton = Array.from(categoryButtons).find(btn => btn.getAttribute('data-category') === nextCategory);
                if (nextButton) nextButton.click();
            });
        }
        
        // Update category index when button is clicked
        categoryButtons.forEach((btn, index) => {
            const originalClick = btn.onclick;
            btn.addEventListener('click', function() {
                const category = this.getAttribute('data-category');
                currentCategoryIndex = categoriesArray.indexOf(category);
            });
        });
        
        // Favorite button functionality
        if (favoriteBtn) {
            let isFavorited = false;
            favoriteBtn.addEventListener('click', function(e) {
                e.preventDefault();
                e.stopPropagation();
                isFavorited = !isFavorited;
                const heartIcon = this.querySelector('svg');
                if (isFavorited) {
                    heartIcon.setAttribute('fill', 'currentColor');
                    this.classList.add('bg-red-500/50');
                } else {
                    heartIcon.setAttribute('fill', 'none');
                    this.classList.remove('bg-red-500/50');
                }
            });
        }
    }
    
    // Initialize when DOM is ready
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initVideoPlayer);
    } else {
        initVideoPlayer();
    }
})();
</script>
