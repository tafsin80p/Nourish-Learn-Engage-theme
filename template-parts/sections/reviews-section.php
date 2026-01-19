<?php
/**
 * Reviews Section Template
 *
 * @package NourishLearnEngage
 */

$reviews = array(
    array(
        'quote' => 'Finally found a wellness platform that fits my busy schedule. Absolutely love it!',
        'author' => 'James L.',
        'location' => 'Miami, FL'
    ),
    array(
        'quote' => 'The variety of classes and instructors keeps me motivated every single day.',
        'author' => 'Emma R.',
        'location' => 'Chicago, IL'
    ),
    array(
        'quote' => 'Best investment I\'ve made for my health and wellness journey.',
        'author' => 'Sarah M.',
        'location' => 'New York, NY'
    ),
    array(
        'quote' => 'Love the flexibility and quality of content. Highly recommend!',
        'author' => 'Michael T.',
        'location' => 'Los Angeles, CA'
    ),
    array(
        'quote' => 'The instructors are amazing and the platform is so easy to use.',
        'author' => 'Jessica K.',
        'location' => 'Seattle, WA'
    ),
);

$current_review_index = 0;
$current_review = $reviews[$current_review_index];
?>

<section class="section-padding" style="background-color: #F6F6F4;">
    <div class="container-wellness">
        <div class="max-w-4xl mx-auto">
            <!-- Stats and Rating -->
            <div class="mb-16 text-center">
                <div class="inline-block">
                    <div class="text-8xl md:text-9xl font-bold mb-4" style="font-family: 'Inter', sans-serif; color: rgb(42, 37, 34);">
                        25K
                    </div>
                    <div class="flex items-center justify-center gap-1.5 mb-5">
                        <?php for ($i = 0; $i < 5; $i++) : ?>
                            <svg class="w-8 h-8 text-yellow-400 fill-current drop-shadow-lg" viewBox="0 0 24 24">
                                <path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/>
                            </svg>
                        <?php endfor; ?>
                    </div>
                    <p class="text-xl font-semibold tracking-wide" style="font-family: 'Inter', sans-serif; color: rgb(42, 37, 34);">5-Star Reviews</p>
                </div>
            </div>
            
            <!-- Testimonial Card -->
            <div class="bg-white rounded-2xl p-8 md:p-12 mb-10 border border-border/30 shadow-xl">
                <!-- Quote Icon -->
                <div class="flex justify-center mb-6">
                    <svg class="w-12 h-12 text-foreground/20" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M14.017 21v-7.391c0-5.704 3.731-9.57 8.983-10.609l.996 2.151c-2.432.917-3.995 3.638-3.995 5.849h4v10h-9.984zm-14.017 0v-7.391c0-5.704 3.748-9.57 9-10.609l.996 2.151c-2.433.917-3.996 3.638-3.996 5.849h3.983v10h-9.983z"/>
                    </svg>
                </div>
                
                <!-- Testimonial Quote -->
                <blockquote class="text-2xl md:text-3xl text-foreground mb-8 leading-relaxed font-light" style="font-family: 'Inter', sans-serif;" id="review-quote">
                    "<?php echo esc_html($current_review['quote']); ?>"
                </blockquote>
                
                <!-- Attribution (Right-aligned) -->
                <div class="text-right">
                    <p class="text-base text-foreground/80 font-medium" style="font-family: 'Inter', sans-serif;" id="review-author">
                        — <?php echo esc_html($current_review['author']); ?> • <?php echo esc_html($current_review['location']); ?>
                    </p>
                </div>
            </div>
            
            <!-- Pagination Dots -->
            <div class="flex justify-center gap-3 mb-8">
                <?php for ($i = 0; $i < 5; $i++) : ?>
                    <button 
                        class="review-dot w-3 h-3 rounded-full transition-all duration-300 hover:scale-125 <?php echo $i === $current_review_index ? 'bg-primary w-8' : 'bg-foreground/30 hover:bg-foreground/50'; ?>"
                        data-index="<?php echo $i; ?>"
                        aria-label="Go to review <?php echo $i + 1; ?>"
                        style="<?php echo $i === $current_review_index ? 'background-color: #909A78;' : ''; ?>"
                    ></button>
                <?php endfor; ?>
            </div>
            
            <!-- Navigation Arrows -->
            <div class="flex justify-center gap-6">
                <button id="prev-review" class="group w-12 h-12 rounded-full bg-white hover:bg-foreground/10 border border-foreground/20 transition-all duration-300 hover:scale-110 flex items-center justify-center shadow-lg" aria-label="Previous review">
                    <svg class="w-6 h-6 text-foreground group-hover:-translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                    </svg>
                </button>
                <button id="next-review" class="group w-12 h-12 rounded-full bg-white hover:bg-foreground/10 border border-foreground/20 transition-all duration-300 hover:scale-110 flex items-center justify-center shadow-lg" aria-label="Next review">
                    <svg class="w-6 h-6 text-foreground group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                    </svg>
                </button>
            </div>
        </div>
    </div>
    
    <!-- Reviews Data for JavaScript -->
    <script type="application/json" id="reviews-data">
        <?php echo json_encode($reviews); ?>
    </script>
</section>

<script>
(function() {
    'use strict';
    
    const reviewsData = JSON.parse(document.getElementById('reviews-data').textContent);
    let currentIndex = 0;
    
    const reviewQuote = document.getElementById('review-quote');
    const reviewAuthor = document.getElementById('review-author');
    const reviewDots = document.querySelectorAll('.review-dot');
    const prevBtn = document.getElementById('prev-review');
    const nextBtn = document.getElementById('next-review');
    
    function updateReview(index) {
        currentIndex = index;
        const review = reviewsData[index];
        
        // Fade out
        reviewQuote.style.opacity = '0';
        reviewAuthor.style.opacity = '0';
        
        setTimeout(() => {
            // Update content
            reviewQuote.textContent = '"' + review.quote + '"';
            reviewAuthor.textContent = '— ' + review.author + ' • ' + review.location;
            
            // Fade in
            reviewQuote.style.transition = 'opacity 0.5s ease-in-out';
            reviewAuthor.style.transition = 'opacity 0.5s ease-in-out';
            reviewQuote.style.opacity = '1';
            reviewAuthor.style.opacity = '1';
        }, 200);
        
        // Update dots with animation
        reviewDots.forEach((dot, i) => {
            if (i === index) {
                dot.classList.remove('bg-foreground/30');
                dot.classList.add('bg-primary', 'w-8');
                dot.style.backgroundColor = '#909A78';
            } else {
                dot.classList.remove('bg-primary', 'w-8');
                dot.classList.add('bg-foreground/30');
                dot.style.backgroundColor = '';
            }
        });
    }
    
    // Navigation buttons
    if (prevBtn) {
        prevBtn.addEventListener('click', function() {
            currentIndex = (currentIndex - 1 + reviewsData.length) % reviewsData.length;
            updateReview(currentIndex);
        });
    }
    
    if (nextBtn) {
        nextBtn.addEventListener('click', function() {
            currentIndex = (currentIndex + 1) % reviewsData.length;
            updateReview(currentIndex);
        });
    }
    
    // Dot navigation
    reviewDots.forEach((dot, index) => {
        dot.addEventListener('click', function() {
            updateReview(index);
        });
    });
    
    // Auto-rotate reviews
    let autoRotateInterval = setInterval(() => {
        currentIndex = (currentIndex + 1) % reviewsData.length;
        updateReview(currentIndex);
    }, 6000);
    
    // Pause auto-rotate on hover
    const section = document.querySelector('section');
    if (section) {
        section.addEventListener('mouseenter', () => {
            clearInterval(autoRotateInterval);
        });
        section.addEventListener('mouseleave', () => {
            autoRotateInterval = setInterval(() => {
                currentIndex = (currentIndex + 1) % reviewsData.length;
                updateReview(currentIndex);
            }, 6000);
        });
    }
})();
</script>

