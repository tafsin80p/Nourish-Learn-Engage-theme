<?php
/**
 * Single Instructor Template
 *
 * @package NourishLearnEngage
 */

get_header();

// Get instructor slug from URL - try multiple methods
$instructor_slug = get_query_var('instructor_name');
if (!$instructor_slug) {
    // Fallback: parse from URL
    $request_uri = $_SERVER['REQUEST_URI'];
    if (preg_match('/\/instructor\/([^\/]+)/', $request_uri, $matches)) {
        $instructor_slug = $matches[1];
    } else {
        $instructor_slug = basename(parse_url($request_uri, PHP_URL_PATH));
    }
}

// Instructor data array (same as in page-instructors.php)
$all_instructors = [
    [
        'name' => 'Sarah Mitchell',
        'category' => 'yoga',
        'category_label' => 'Vinyasa & Power Yoga',
        'description' => 'Award-winning yoga educator with 15+ years of experience',
        'rating' => 4.9,
        'students' => 62000,
        'classes' => 150,
        'image' => 'https://images.unsplash.com/photo-1494790108377-be9c29b29330?w=400&h=400&fit=crop',
        'bio' => 'Sarah Mitchell is an award-winning yoga educator with over 15 years of experience teaching Vinyasa and Power Yoga. She has trained thousands of students worldwide and is known for her dynamic teaching style and deep understanding of alignment and anatomy.',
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
        'bio' => 'Dr. Michael Brown is a leading sleep science researcher with a Ph.D. in Sleep Medicine. He combines scientific research with practical techniques to help people achieve better sleep and recovery.',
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
        'bio' => 'Bianca Wise brings over 15 years of teaching experience to her yoga and mindfulness classes. Her approach combines traditional yoga practices with modern mindfulness techniques.',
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
        'bio' => 'Emma Rodriguez is a renowned mindfulness coach and published author. She specializes in meditation and breathwork techniques that help people find peace and clarity in their daily lives.',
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
        'bio' => 'Dr. James Chen is a holistic health expert with a background in both Western and Eastern medicine. He helps people achieve optimal health through nutrition and lifestyle changes.',
    ],
    [
        'name' => 'Jake Smith',
        'category' => 'fitness',
        'category_label' => 'Strength & HIIT',
        'description' => 'Certified personal trainer',
        'rating' => 4.8,
        'students' => 32000,
        'classes' => 105,
        'image' => 'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?w=400&h=400&fit=crop',
        'bio' => 'Jake Smith is a certified personal trainer with a passion for helping people build strength and achieve their fitness goals. His classes are energetic and motivating.',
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
        'bio' => 'Laura Chen is a certified strength coach and wellness instructor. As a former professional dancer, she brings grace and precision to her Pilates and Barre classes, helping students build core strength, improve flexibility, and find joy in movement. Her teaching style combines technical expertise with an encouraging, supportive approach that inspires students to push their boundaries while honoring their bodies.',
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
        'bio' => 'Louis Chandler is a sports medicine specialist who focuses on recovery, mobility, and injury prevention. His classes help athletes and active individuals maintain peak performance.',
    ],
];

// Find instructor by slug
$instructor = null;
foreach ($all_instructors as $inst) {
    if (sanitize_title($inst['name']) === $instructor_slug) {
        $instructor = $inst;
        break;
    }
}

// If instructor not found, redirect to instructors page
if (!$instructor) {
    wp_redirect(home_url('/instructors/'));
    exit;
}

$instructor_name = $instructor['name'];
$instructor_image = $instructor['image'];
$instructor_category_label = $instructor['category_label'];
$instructor_description = $instructor['description'];
$instructor_bio = $instructor['bio'] ?? '';
$instructor_first_name = explode(' ', $instructor_name)[0];

// Mock classes data for this instructor
$instructor_classes = [
    [
        'title' => 'Full Body Light Weights',
        'image' => 'https://images.unsplash.com/photo-1518611012118-696072aa579a?w=600&h=400&fit=crop',
        'duration' => '22:15',
        'difficulty' => 'Moderate',
        'category' => 'STRENGTH',
        'series' => '',
        'is_premium' => true,
    ],
    [
        'title' => 'Banded Booty Work',
        'image' => 'https://images.unsplash.com/photo-1571019613454-1cb2f99b2d8b?w=600&h=400&fit=crop',
        'duration' => '11:06',
        'difficulty' => 'Moderate',
        'category' => 'STRENGTH',
        'series' => '',
        'is_premium' => true,
    ],
    [
        'title' => 'Quick Core Crunch',
        'image' => 'https://images.unsplash.com/photo-1544367567-0f2fcb009e0b?w=600&h=400&fit=crop',
        'duration' => '14:53',
        'difficulty' => 'Beginner',
        'category' => 'STRENGTH',
        'series' => 'Glow & Go',
        'is_premium' => true,
    ],
    [
        'title' => 'Rapid Booty Burnout',
        'image' => 'https://images.unsplash.com/photo-1506126613408-eca07ce68773?w=600&h=400&fit=crop',
        'duration' => '17:11',
        'difficulty' => 'Beginner',
        'category' => 'STRENGTH',
        'series' => 'Glow & Go',
        'is_premium' => true,
    ],
    [
        'title' => 'Upper Body On the Go',
        'image' => 'https://images.unsplash.com/photo-1571019613454-1cb2f99b2d8b?w=600&h=400&fit=crop',
        'duration' => '18:24',
        'difficulty' => 'Beginner',
        'category' => 'STRENGTH',
        'series' => 'Glow & Go',
        'is_premium' => true,
    ],
    [
        'title' => 'Full Body Express',
        'image' => 'https://images.unsplash.com/photo-1544367567-0f2fcb009e0b?w=600&h=400&fit=crop',
        'duration' => '17:55',
        'difficulty' => 'Beginner',
        'category' => 'STRENGTH',
        'series' => 'Glow & Go',
        'is_premium' => true,
    ],
];

// Get other instructors (exclude current)
$other_instructors = array_filter($all_instructors, function($inst) use ($instructor_name) {
    return $inst['name'] !== $instructor_name;
});
$other_instructors = array_slice(array_values($other_instructors), 0, 4);
?>

<div class="min-h-screen bg-background" style="padding-top: 90px; background-color: #F6F6F1;">
    <!-- Hero Section with Full-Width Image -->
    <section class="relative -mt-10">
        <!-- Full-Width Hero Image -->
        <div class="relative w-full overflow-hidden" style="height: 600px; max-height: 600px;">
            <img 
                src="<?php echo esc_url($instructor_image); ?>" 
                alt="<?php echo esc_attr($instructor_name); ?>"
                class="w-full h-full object-cover"
                style="height: 600px; max-height: 600px; object-fit: cover;"
            >
            <!-- Dark Overlay for better text readability -->
            <div class="absolute inset-0 bg-black/30"></div>
            
            <!-- Name and Social Icons Overlay -->
            <div class="absolute inset-0 flex flex-col items-center justify-center z-10">
                <h1 class="mb-4 text-white" style="font-family: 'Playfair Display', Georgia, serif; font-weight: 700; font-size: 64px; line-height: 72px; letter-spacing: 2px;">
                    <?php echo strtoupper($instructor_name); ?>
                </h1>
                
                <!-- Social Icons -->
                <div class="flex items-center gap-4">
                    <a href="#" class="w-6 h-6 flex items-center justify-center" aria-label="Instagram">
                        <svg class="w-6 h-6 text-white" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/>
                        </svg>
                    </a>
                    <a href="#" class="w-6 h-6 flex items-center justify-center" aria-label="Website">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.657 0 3-4.03 3-9s-1.343-9-3-9m0 18c-1.657 0-3-4.03-3-9s1.343-9 3-9m-9 9a9 9 0 019-9"></path>
                        </svg>
                    </a>
                </div>
            </div>
        </div>
        
        <!-- Profile Picture and Bio Section -->
        <div class="bg-white py-12 md:py-16">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex flex-col md:flex-row items-start gap-8 md:gap-12">
                    <!-- Circular Profile Picture -->
                    <div class="flex-shrink-0" style="margin-top: -100px; z-index: 20; position: relative;">
                        <div class="w-32 h-32 md:w-40 md:h-40 rounded-full overflow-hidden" style="border: 3px solid white;">
                            <img 
                                src="<?php echo esc_url($instructor_image); ?>" 
                                alt="<?php echo esc_attr($instructor_name); ?>"
                                class="w-full h-full object-cover"
                            >
                        </div>
                    </div>
                    
                    <!-- Biography -->
                    <div class="flex-1">
                        <p class="text-base md:text-lg leading-relaxed" style="font-family: 'Inter', sans-serif; color: rgb(74, 56, 54);">
                            <?php echo esc_html($instructor_bio); ?>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Classes & Series Section -->
    <section class="py-12 md:py-16" style="background-color: #F6F6F1;">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Title -->
            <h2 class="mb-8 text-center md:text-left" style="font-family: 'Playfair Display', Georgia, serif; font-weight: 700; font-size: 38px; line-height: 44px; color: rgb(74, 56, 54);">
                <?php echo strtoupper($instructor_first_name); ?>'S CLASSES & SERIES
            </h2>
            
            <!-- Tabs -->
            <div class="flex items-center gap-8 mb-8 border-b border-gray-200">
                <button class="pb-4 px-2 border-b-2 border-gray-800 font-medium text-sm uppercase tracking-wide" style="font-family: 'Inter', sans-serif; color: rgb(74, 56, 54);">
                    Classes
                </button>
                <button class="pb-4 px-2 font-medium text-sm uppercase tracking-wide hover:border-b-2 hover:border-gray-800 transition-colors" style="font-family: 'Inter', sans-serif; color: rgb(74, 56, 54); opacity: 0.6;">
                    Series
                </button>
            </div>
            
            <div class="flex flex-col lg:flex-row gap-8">
                <!-- Filters Sidebar -->
                <aside class="lg:w-64 flex-shrink-0">
                    <div class="bg-white rounded-lg p-6 shadow-sm sticky top-24">
                        <div class="flex items-center justify-between mb-6">
                            <h3 class="font-semibold text-sm uppercase tracking-wide" style="font-family: 'Inter', sans-serif; color: rgb(74, 56, 54);">
                                Filters (0)
                            </h3>
                            <button class="text-sm hover:underline" style="font-family: 'Inter', sans-serif; color: rgb(74, 56, 54); opacity: 0.7;">
                                Clear All
                            </button>
                        </div>
                        
                        <div class="space-y-4">
                            <?php 
                            $filter_categories = ['YOGA', 'FITNESS', 'DURATION', 'FOCUS AREA', 'EQUIPMENT', 'DIFFICULTY', 'INTENSITY'];
                            foreach ($filter_categories as $filter) : 
                            ?>
                                <div class="border-b border-gray-200 pb-3">
                                    <button class="w-full flex items-center justify-between text-left text-sm font-medium uppercase tracking-wide hover:opacity-70 transition-opacity" style="font-family: 'Inter', sans-serif; color: rgb(74, 56, 54);">
                                        <span><?php echo esc_html($filter); ?></span>
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                                        </svg>
                                    </button>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </aside>
                
                <!-- Classes Content -->
                <div class="flex-1">
                    <!-- Header with Count and Sort -->
                    <div class="flex items-center justify-between mb-6">
                        <p class="text-sm font-medium" style="font-family: 'Inter', sans-serif; color: rgb(74, 56, 54);">
                            <?php echo count($instructor_classes); ?> Classes
                        </p>
                        <select class="px-4 py-2 rounded-lg border border-gray-200 bg-white text-sm focus:outline-none focus:ring-2 focus:ring-primary" style="font-family: 'Inter', sans-serif; color: rgb(74, 56, 54); border-radius: 6px;">
                            <option>Newest</option>
                            <option>Oldest</option>
                            <option>Duration</option>
                            <option>Popular</option>
                        </select>
                    </div>
                    
                    <!-- Classes Grid -->
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-8">
                        <?php foreach ($instructor_classes as $class) : 
                            $course_slug = sanitize_title($class['title']);
                            $course_url = home_url('/course/' . $course_slug . '/');
                        ?>
                            <a href="<?php echo esc_url($course_url); ?>" class="group bg-white rounded-lg overflow-hidden shadow-md hover:shadow-xl transition-all duration-300 hover:-translate-y-1">
                                <div class="relative aspect-video overflow-hidden">
                                    <img 
                                        src="<?php echo esc_url($class['image']); ?>" 
                                        alt="<?php echo esc_attr($class['title']); ?>"
                                        class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500"
                                    >
                                    <!-- Duration Badge -->
                                    <div class="absolute top-2 left-2 px-2 py-1 rounded bg-black/60 text-white text-xs font-medium" style="font-family: 'Inter', sans-serif;">
                                        <?php echo esc_html($class['duration']); ?>
                                    </div>
                                    <!-- Premium Badge -->
                                    <?php if ($class['is_premium']) : ?>
                                        <div class="absolute top-2 right-2 px-2 py-1 rounded bg-white/90 text-xs font-semibold uppercase tracking-wide" style="font-family: 'Inter', sans-serif; color: rgb(74, 56, 54);">
                                            Premium
                                        </div>
                                    <?php endif; ?>
                                </div>
                                <div class="p-4">
                                    <h3 class="font-semibold text-lg mb-1" style="font-family: 'Inter', sans-serif; color: rgb(74, 56, 54);">
                                        <?php echo esc_html($class['title']); ?>
                                    </h3>
                                    <p class="text-sm mb-2" style="font-family: 'Inter', sans-serif; color: rgb(74, 56, 54); opacity: 0.7;">
                                        <?php echo esc_html($instructor_name); ?>
                                    </p>
                                    <div class="flex items-center gap-3 flex-wrap">
                                        <span class="text-xs px-2 py-1 rounded bg-gray-100" style="font-family: 'Inter', sans-serif; color: rgb(74, 56, 54);">
                                            <?php echo esc_html($class['difficulty']); ?>
                                        </span>
                                        <?php if ($class['series']) : ?>
                                            <span class="text-xs px-2 py-1 rounded bg-gray-100" style="font-family: 'Inter', sans-serif; color: rgb(74, 56, 54);">
                                                <?php echo esc_html($class['series']); ?>
                                            </span>
                                        <?php endif; ?>
                                        <span class="text-xs px-2 py-1 rounded uppercase tracking-wide" style="font-family: 'Inter', sans-serif; color: #909A78; background-color: #F6F6F1;">
                                            <?php echo esc_html($class['category']); ?>
                                        </span>
                                    </div>
                                </div>
                            </a>
                        <?php endforeach; ?>
                    </div>
                    
                    <!-- See More Link -->
                    <div class="text-center">
                        <a href="#" class="inline-block text-sm font-medium uppercase tracking-wide hover:underline" style="font-family: 'Inter', sans-serif; color: rgb(74, 56, 54);">
                            SEE MORE OF <?php echo strtoupper($instructor_first_name); ?>'S CLASSES
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Other Instructors Section -->
    <section class="py-12 md:py-16" style="background-color: white;">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <h2 class="mb-8 text-center md:text-left" style="font-family: 'Playfair Display', Georgia, serif; font-weight: 700; font-size: 38px; line-height: 44px; color: rgb(74, 56, 54);">
                OTHER INSTRUCTORS YOU MAY LIKE
            </h2>
            
            <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
                <?php foreach ($other_instructors as $other) : 
                    $other_slug = sanitize_title($other['name']);
                ?>
                    <a 
                        href="<?php echo esc_url(home_url('/instructor/' . $other_slug . '/')); ?>"
                        class="group text-center"
                    >
                        <div class="w-32 h-32 md:w-40 md:h-40 mx-auto mb-4 rounded-full overflow-hidden border-2 border-gray-200 group-hover:border-gray-400 transition-colors">
                            <img 
                                src="<?php echo esc_url($other['image']); ?>" 
                                alt="<?php echo esc_attr($other['name']); ?>"
                                class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300"
                            >
                        </div>
                        <h3 class="font-semibold mb-1" style="font-family: 'Inter', sans-serif; color: rgb(74, 56, 54);">
                            <?php echo esc_html($other['name']); ?>
                        </h3>
                        <p class="text-sm" style="font-family: 'Inter', sans-serif; color: rgb(74, 56, 54); opacity: 0.7;">
                            <?php echo esc_html($other['category_label']); ?>
                        </p>
                    </a>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
</div>

<?php
get_footer();
?>
