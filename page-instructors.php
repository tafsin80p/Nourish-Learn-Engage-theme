<?php
/**
 * Template Name: Instructors Page
 * 
 * This template displays all instructors with search and filters
 *
 * @package NourishLearnEngage
 */

if (!defined('ABSPATH')) {
    exit; // Exit if accessed directly
}

get_header();
?>

<div class="min-h-screen bg-background" style="padding-top: 90px; background-color: #F6F6F1;">
    <!-- Header Section -->
    <section class="py-16 md:py-20" style="background-color: #F6F6F1;">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="max-w-3xl mx-auto text-center">
                <p class="text-sm font-medium uppercase tracking-wider mb-4" style="font-family: 'Inter', sans-serif; color: #909A78;">
                    World-Class Teachers
                </p>
                <h1 class="mb-6" style="font-family: 'Playfair Display', Georgia, serif; font-weight: 700; font-size: 48px; line-height: 56px; color: rgb(74, 56, 54);">
                    Meet Our Instructors
                </h1>
                <p class="text-lg leading-relaxed" style="font-family: 'Inter', sans-serif; color: rgb(74, 56, 54); opacity: 0.8;">
                    Learn from the best in the industry. Our instructors bring decades of experience and passion to help you achieve your wellness goals.
                </p>
            </div>
        </div>
    </section>

    <!-- Search and Filter Section -->
    <section class="py-8" style="background-color: #F6F6F1;">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Search, Filter Buttons, and Sort in One Line -->
            <div class="flex flex-wrap items-center gap-3 mb-6">
                <!-- Search Bar -->
                <div class="relative flex-shrink-0" style="min-width: 250px; max-width: 300px;">
                    <input 
                        type="text" 
                        id="instructor-search"
                        placeholder="Search instructors..." 
                        class="w-full pl-4 pr-10 py-2 border border-gray-200 bg-white focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent transition-all"
                        style="font-family: 'Inter', sans-serif; border-radius: 6px;"
                    >
                    <div class="absolute inset-y-0 right-0 pr-2 flex items-center pointer-events-none">
                        <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                        </svg>
                    </div>
                </div>

                <!-- Filter Buttons -->
                <button 
                    class="filter-btn px-4 py-2 text-sm font-medium transition-all duration-300 active-filter whitespace-nowrap"
                    data-category="all"
                    style="background-color: #909A78; color: white; font-family: 'Inter', sans-serif; border-radius: 6px;"
                >
                    All
                </button>
                <button 
                    class="filter-btn px-4 py-2 text-sm font-medium transition-all duration-300 whitespace-nowrap"
                    data-category="yoga"
                    style="background-color: white; color: rgb(74, 56, 54); border: 1px solid #E5E5E5; font-family: 'Inter', sans-serif; border-radius: 6px;"
                >
                    Yoga
                </button>
                <button 
                    class="filter-btn px-4 py-2 text-sm font-medium transition-all duration-300 whitespace-nowrap"
                    data-category="fitness"
                    style="background-color: white; color: rgb(74, 56, 54); border: 1px solid #E5E5E5; font-family: 'Inter', sans-serif; border-radius: 6px;"
                >
                    Fitness
                </button>
                <button 
                    class="filter-btn px-4 py-2 text-sm font-medium transition-all duration-300 whitespace-nowrap"
                    data-category="meditation"
                    style="background-color: white; color: rgb(74, 56, 54); border: 1px solid #E5E5E5; font-family: 'Inter', sans-serif; border-radius: 6px;"
                >
                    Meditation
                </button>
                <button 
                    class="filter-btn px-4 py-2 text-sm font-medium transition-all duration-300 whitespace-nowrap"
                    data-category="pilates"
                    style="background-color: white; color: rgb(74, 56, 54); border: 1px solid #E5E5E5; font-family: 'Inter', sans-serif; border-radius: 6px;"
                >
                    Pilates
                </button>
                <button 
                    class="filter-btn px-4 py-2 text-sm font-medium transition-all duration-300 whitespace-nowrap"
                    data-category="nutrition"
                    style="background-color: white; color: rgb(74, 56, 54); border: 1px solid #E5E5E5; font-family: 'Inter', sans-serif; border-radius: 6px;"
                >
                    Nutrition
                </button>
                <button 
                    class="filter-btn px-4 py-2 text-sm font-medium transition-all duration-300 whitespace-nowrap"
                    data-category="sleep"
                    style="background-color: white; color: rgb(74, 56, 54); border: 1px solid #E5E5E5; font-family: 'Inter', sans-serif; border-radius: 6px;"
                >
                    Sleep
                </button>
                <button 
                    class="filter-btn px-4 py-2 text-sm font-medium transition-all duration-300 whitespace-nowrap"
                    data-category="recovery"
                    style="background-color: white; color: rgb(74, 56, 54); border: 1px solid #E5E5E5; font-family: 'Inter', sans-serif; border-radius: 6px;"
                >
                    Recovery
                </button>
                
                <!-- Sort Dropdown -->
                <div class="ml-auto flex-shrink-0">
                    <select 
                        id="sort-instructors"
                        class="px-4 py-2 text-sm font-medium border border-gray-200 bg-white focus:outline-none focus:ring-2 focus:ring-primary cursor-pointer whitespace-nowrap"
                        style="font-family: 'Inter', sans-serif; color: rgb(74, 56, 54); border-radius: 6px;"
                    >
                        <option value="popular">Most Popular</option>
                        <option value="rating">Highest Rated</option>
                        <option value="students">Most Students</option>
                        <option value="classes">Most Classes</option>
                    </select>
                </div>
            </div>
        </div>
    </section>

    <!-- Instructors Grid -->
    <section class="py-8 pb-16" style="background-color: #F6F6F1;">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <?php
            // Dummy instructor data matching the reference design
            $instructors = [
                [
                    'name' => 'Sarah Mitchell',
                    'category' => 'yoga',
                    'category_label' => 'Vinyasa & Power Yoga',
                    'description' => 'Award-winning yoga educator with 15+ years of experience',
                    'rating' => 4.9,
                    'students' => 62000,
                    'classes' => 150,
                    'image' => 'https://images.unsplash.com/photo-1494790108377-be9c29b29330?w=400&h=400&fit=crop',
                ],
                [
                    'name' => 'Dr. Michael Brown',
                    'category' => 'sleep',
                    'category_label' => 'Sleep & Recovery',
                    'description' => 'Sleep science researcher',
                    'rating' => 4.9,
                    'students' => 52000,
                    'classes' => 45,
                    'image' => 'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?w=400&h=400&fit=crop',
                ],
                [
                    'name' => 'Bianca Wise',
                    'category' => 'yoga',
                    'category_label' => 'Yoga & Mindfulness',
                    'description' => '15+ years of teaching experience',
                    'rating' => 4.9,
                    'students' => 45000,
                    'classes' => 120,
                    'image' => 'https://images.unsplash.com/photo-1438761681033-6461ffad8d80?w=400&h=400&fit=crop',
                ],
                [
                    'name' => 'Emma Rodriguez',
                    'category' => 'meditation',
                    'category_label' => 'Meditation & Breathwork',
                    'description' => 'Mindfulness coach & author',
                    'rating' => 4.9,
                    'students' => 41000,
                    'classes' => 88,
                    'image' => 'https://images.unsplash.com/photo-1544005313-94ddf0286df2?w=400&h=400&fit=crop',
                ],
                [
                    'name' => 'Dr. James Chen',
                    'category' => 'nutrition',
                    'category_label' => 'Nutrition & Wellness',
                    'description' => 'Holistic health expert',
                    'rating' => 4.8,
                    'students' => 35000,
                    'classes' => 68,
                    'image' => 'https://images.unsplash.com/photo-1506794778202-cad84cf45f1d?w=400&h=400&fit=crop',
                ],
                [
                    'name' => 'Jake Smith',
                    'category' => 'fitness',
                    'category_label' => 'Strength & HIIT',
                    'description' => 'Certified personal trainer',
                    'rating' => 4.8,
                    'students' => 32000,
                    'classes' => 85,
                    'image' => 'https://images.unsplash.com/photo-1500648767791-00dcc994a43e?w=400&h=400&fit=crop',
                ],
                [
                    'name' => 'Laura Chen',
                    'category' => 'pilates',
                    'category_label' => 'Pilates & Barre',
                    'description' => 'Former professional dancer',
                    'rating' => 4.9,
                    'students' => 28000,
                    'classes' => 95,
                    'image' => 'https://images.unsplash.com/photo-1534528741775-53994a69daeb?w=400&h=400&fit=crop',
                ],
                [
                    'name' => 'Louis Chandler',
                    'category' => 'recovery',
                    'category_label' => 'Fitness & Mobility',
                    'description' => 'Sports medicine specialist',
                    'rating' => 4.7,
                    'students' => 18000,
                    'classes' => 72,
                    'image' => 'https://images.unsplash.com/photo-1551836022-d5d88e9218df?w=400&h=400&fit=crop',
                ],
            ];

            if (!empty($instructors)) : ?>
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6" id="instructors-grid">
                    <?php foreach ($instructors as $index => $instructor) : 
                        $instructor_slug = sanitize_title($instructor['name']);
                    ?>
                        <a 
                            href="<?php echo esc_url(home_url('/instructor/' . $instructor_slug . '/')); ?>" 
                            class="instructor-card group relative rounded-lg overflow-hidden shadow-md hover:shadow-xl transition-all duration-300 hover:-translate-y-1"
                            data-category="<?php echo esc_attr($instructor['category']); ?>"
                            data-instructor-name="<?php echo esc_attr($instructor['name']); ?>"
                        >
                            <div class="aspect-[3/4] bg-muted overflow-hidden relative">
                                <img 
                                    src="<?php echo esc_url($instructor['image']); ?>" 
                                    alt="<?php echo esc_attr($instructor['name']); ?>"
                                    class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500"
                                    loading="lazy"
                                />
                                <!-- Dark Overlay at Bottom -->
                                <div class="absolute bottom-0 left-0 right-0 bg-gradient-to-t from-black via-black/95 via-black/80 to-transparent p-5">
                                    <p class="text-xs font-semibold uppercase tracking-wider mb-2" style="font-family: 'Inter', sans-serif; color: #909A78;">
                                        <?php echo esc_html($instructor['category_label']); ?>
                                    </p>
                                    <h3 class="text-xl font-bold text-white mb-1" style="font-family: 'Inter', sans-serif;">
                                        <?php echo esc_html($instructor['name']); ?>
                                    </h3>
                                    <p class="text-sm text-white/90 mb-3" style="font-family: 'Inter', sans-serif;">
                                        <?php echo esc_html($instructor['description']); ?>
                                    </p>
                                </div>
                                <!-- Navigation Arrow (show on hover) -->
                                <button class="absolute top-4 right-4 w-8 h-8 rounded-full bg-white/20 backdrop-blur-sm hover:bg-white/30 text-white flex items-center justify-center transition-all z-10 opacity-0 group-hover:opacity-100" aria-label="View Details">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                                    </svg>
                                </button>
                            </div>
                            
                            <!-- Stats at Bottom -->
                            <div class="bg-white p-4 border-t border-gray-100">
                                <div class="flex items-center justify-center gap-1 flex-nowrap">
                                    <!-- Rating -->
                                    <div class="flex items-center gap-[2px] whitespace-nowrap flex-shrink-0">
                                        <div class="flex items-center justify-center">
                                            <svg class="w-5 h-5 text-yellow-500 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                                                <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path>
                                            </svg>
                                        </div>
                                        <span class="text-sm font-semibold whitespace-nowrap" style="font-family: 'Inter', sans-serif; color: rgb(74, 56, 54);">
                                            <?php echo esc_html($instructor['rating']); ?>
                                        </span>
                                    </div>
                                    
                                    <!-- Divider -->
                                    <div class="w-px h-4 bg-gray-200 flex-shrink-0"></div>
                                    
                                    <!-- Students -->
                                    <div class="flex items-center gap-[2px] whitespace-nowrap flex-shrink-0">
                                        <div class="flex items-center justify-center">
                                            <svg class="w-5 h-5 text-gray-600 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                                            </svg>
                                        </div>
                                        <span class="text-sm font-semibold whitespace-nowrap" style="font-family: 'Inter', sans-serif; color: rgb(74, 56, 54);">
                                            <?php echo number_format($instructor['students'] / 1000, 0); ?>k students
                                        </span>
                                    </div>
                                    
                                    <!-- Divider -->
                                    <div class="w-px h-4 bg-gray-200 flex-shrink-0"></div>
                                    
                                    <!-- Classes -->
                                    <div class="flex items-center gap-[2px] whitespace-nowrap flex-shrink-0">
                                        <div class="flex items-center justify-center">
                                            <svg class="w-5 h-5 text-gray-600 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z"></path>
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                            </svg>
                                        </div>
                                        <span class="text-sm font-semibold whitespace-nowrap" style="font-family: 'Inter', sans-serif; color: rgb(74, 56, 54);">
                                            <?php echo esc_html($instructor['classes']); ?> classes
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </a>
                    <?php endforeach; ?>
                </div>
            <?php else : ?>
                <div class="text-center py-12">
                    <p class="text-muted-foreground mb-6" style="font-family: 'Inter', sans-serif;">No instructors found.</p>
                </div>
            <?php endif; ?>
        </div>
    </section>

    <!-- Become an Instructor CTA -->
    <section class="relative min-h-[500px] md:min-h-[600px] flex items-center overflow-hidden">
        <!-- Background Image -->
        <div class="absolute inset-0 z-0">
            <img 
                src="https://images.unsplash.com/photo-1506126613408-eca07ce68773?w=1920&h=1080&fit=crop" 
                alt="Yoga class session with group" 
                class="w-full h-full object-cover"
            />
            <!-- Dark overlay for better text readability -->
            <div class="absolute inset-0 bg-black/40"></div>
        </div>
        
        <!-- Content -->
        <div class="relative z-10 w-full py-20 md:py-24">
            <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
                <h2 class="mb-6" style="font-family: 'Playfair Display', Georgia, serif; font-weight: 700; font-size: 38px; line-height: 42px; color: white;">
                    Become an Instructor
                </h2>
                <p class="text-lg md:text-xl mb-10 max-w-2xl mx-auto" style="font-family: 'Inter', sans-serif; color: white; opacity: 0.95;">
                    Share your expertise with our global community. Join our team of world-class instructors and inspire thousands of students on their wellness journey.
                </p>
                <a 
                    href="<?php echo esc_url(wp_registration_url()); ?>" 
                    class="inline-block px-8 py-4 rounded-xl font-semibold text-sm uppercase tracking-wide transition-all duration-300 hover:opacity-90 hover:shadow-lg"
                    style="background-color: #909A78; color: white; font-family: 'Inter', sans-serif; text-decoration: none;"
                >
                    Apply to Teach
                </a>
            </div>
        </div>
    </section>
</div>

<style>
    /* Ensure dropdown border-radius is properly applied */
    #sort-instructors {
        border-radius: 6px !important;
        -webkit-appearance: none;
        -moz-appearance: none;
        appearance: none;
        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 12 12'%3E%3Cpath fill='%23333' d='M6 9L1 4h10z'/%3E%3C/svg%3E");
        background-repeat: no-repeat;
        background-position: right 12px center;
        padding-right: 36px;
    }
    
    #sort-instructors::-ms-expand {
        display: none;
    }
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const searchInput = document.getElementById('instructor-search');
    const filterButtons = document.querySelectorAll('.filter-btn');
    const instructorCards = document.querySelectorAll('.instructor-card');
    const sortSelect = document.getElementById('sort-instructors');
    let currentCategory = 'all';
    let currentSearch = '';

    // Filter button click handler
    filterButtons.forEach(btn => {
        btn.addEventListener('click', function() {
            // Remove active class from all buttons
            filterButtons.forEach(b => {
                b.classList.remove('active-filter');
                b.style.backgroundColor = 'white';
                b.style.color = 'rgb(74, 56, 54)';
                b.style.border = '1px solid #E5E5E5';
            });
            
            // Add active class to clicked button
            this.classList.add('active-filter');
            this.style.backgroundColor = '#909A78';
            this.style.color = 'white';
            this.style.border = 'none';
            
            currentCategory = this.dataset.category;
            filterInstructors();
        });
    });

    // Search input handler
    searchInput.addEventListener('input', function() {
        currentSearch = this.value.toLowerCase();
        filterInstructors();
    });

    // Sort handler
    sortSelect.addEventListener('change', function() {
        sortInstructors(this.value);
    });

    function filterInstructors() {
        let visibleCount = 0;
        
        instructorCards.forEach(card => {
            const category = card.dataset.category;
            const name = card.querySelector('h3').textContent.toLowerCase();
            const description = card.querySelector('p').textContent.toLowerCase();
            
            const matchesCategory = currentCategory === 'all' || category === currentCategory;
            const matchesSearch = currentSearch === '' || 
                name.includes(currentSearch) || 
                description.includes(currentSearch);
            
            if (matchesCategory && matchesSearch) {
                card.style.display = 'block';
                visibleCount++;
            } else {
                card.style.display = 'none';
            }
        });
    }

    function sortInstructors(sortBy) {
        const grid = document.getElementById('instructors-grid');
        const cards = Array.from(instructorCards);
        
        cards.sort((a, b) => {
            if (sortBy === 'rating') {
                const ratingA = parseFloat(a.querySelector('.text-sm.font-medium').textContent);
                const ratingB = parseFloat(b.querySelector('.text-sm.font-medium').textContent);
                return ratingB - ratingA;
            } else if (sortBy === 'students') {
                const studentsA = parseInt(a.querySelectorAll('.text-sm')[1].textContent);
                const studentsB = parseInt(b.querySelectorAll('.text-sm')[1].textContent);
                return studentsB - studentsA;
            } else if (sortBy === 'classes') {
                const classesA = parseInt(a.querySelectorAll('.text-sm')[2].textContent);
                const classesB = parseInt(b.querySelectorAll('.text-sm')[2].textContent);
                return classesB - classesA;
            }
            return 0;
        });
        
        cards.forEach(card => grid.appendChild(card));
    }
});
</script>

<?php
get_footer();
?>
