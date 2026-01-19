<?php
/**
 * Template Name: Instructor Dashboard Page
 *
 * @package NourishLearnEngage
 */

if (!is_user_logged_in()) {
    wp_redirect(home_url('/instructor-login/'));
    exit;
}

// Check if user is instructor
$user_id = get_current_user_id();
$is_instructor = get_user_meta($user_id, 'is_instructor', true);

if (!$is_instructor) {
    wp_redirect(home_url('/dashboard/'));
    exit;
}

get_header();

$current_user = wp_get_current_user();
$user_first_name = get_user_meta($user_id, 'first_name', true) ?: $current_user->display_name;
$instructor_specialty = get_user_meta($user_id, 'instructor_specialty', true);
$instructor_bio = get_user_meta($user_id, 'instructor_bio', true);
$instructor_experience = get_user_meta($user_id, 'instructor_experience', true);

// Mock instructor stats
$total_students = 1250;
$total_classes = 15;
$total_revenue = 12500;
$average_rating = 4.8;
?>

<div class="min-h-screen bg-background pb-16" style="padding-top: 90px; background-color: #F6F6F1;">
    <!-- Header -->
    <section class="bg-white border-b border-gray-200 py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-3xl font-bold mb-2" style="font-family: 'Playfair Display', Georgia, serif; color: rgb(74, 56, 54);">
                        Welcome back, <?php echo esc_html($user_first_name); ?>!
                    </h1>
                    <p class="text-sm" style="font-family: 'Inter', sans-serif; color: rgb(74, 56, 54); opacity: 0.7;">
                        <?php echo esc_html($instructor_specialty); ?> Instructor
                    </p>
                </div>
                <a href="<?php echo esc_url(home_url('/instructors/')); ?>" class="px-6 py-3 rounded-lg font-semibold text-sm transition-all duration-300 hover:opacity-90 border-2" style="border-color: #909A78; color: #909A78; font-family: 'Inter', sans-serif; text-decoration: none;">
                    View Profile
                </a>
            </div>
        </div>
    </section>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-8">
        <!-- Stats Grid -->
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 lg:gap-6">
            <!-- Total Students -->
            <div class="bg-white rounded-2xl p-6 border border-gray-200 shadow-sm">
                <div class="flex items-center gap-2 mb-3">
                    <svg class="w-5 h-5 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path>
                    </svg>
                    <span class="text-sm font-medium" style="font-family: 'Inter', sans-serif; color: rgb(74, 56, 54); opacity: 0.7;">
                        Total Students
                    </span>
                </div>
                <p class="text-4xl lg:text-5xl font-bold mb-1" style="font-family: 'Inter', sans-serif; color: rgb(74, 56, 54);">
                    <?php echo number_format($total_students); ?>
                </p>
            </div>

            <!-- Total Classes -->
            <div class="bg-white rounded-2xl p-6 border border-gray-200 shadow-sm">
                <div class="flex items-center gap-2 mb-3">
                    <svg class="w-5 h-5 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z"></path>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    <span class="text-sm font-medium" style="font-family: 'Inter', sans-serif; color: rgb(74, 56, 54); opacity: 0.7;">
                        Total Classes
                    </span>
                </div>
                <p class="text-4xl lg:text-5xl font-bold mb-1" style="font-family: 'Inter', sans-serif; color: rgb(74, 56, 54);">
                    <?php echo esc_html($total_classes); ?>
                </p>
            </div>

            <!-- Average Rating -->
            <div class="bg-white rounded-2xl p-6 border border-gray-200 shadow-sm">
                <div class="flex items-center gap-2 mb-3">
                    <svg class="w-5 h-5 text-yellow-500" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path>
                    </svg>
                    <span class="text-sm font-medium" style="font-family: 'Inter', sans-serif; color: rgb(74, 56, 54); opacity: 0.7;">
                        Average Rating
                    </span>
                </div>
                <p class="text-4xl lg:text-5xl font-bold mb-1" style="font-family: 'Inter', sans-serif; color: rgb(74, 56, 54);">
                    <?php echo esc_html($average_rating); ?>
                </p>
            </div>

            <!-- Total Revenue -->
            <div class="bg-white rounded-2xl p-6 border border-gray-200 shadow-sm">
                <div class="flex items-center gap-2 mb-3">
                    <svg class="w-5 h-5 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    <span class="text-sm font-medium" style="font-family: 'Inter', sans-serif; color: rgb(74, 56, 54); opacity: 0.7;">
                        Total Revenue
                    </span>
                </div>
                <p class="text-4xl lg:text-5xl font-bold mb-1" style="font-family: 'Inter', sans-serif; color: rgb(74, 56, 54);">
                    $<?php echo number_format($total_revenue); ?>
                </p>
            </div>
        </div>

        <!-- My Classes Section -->
        <div class="bg-white rounded-2xl border border-gray-200 p-8">
            <div class="flex items-center justify-between mb-6">
                <h2 class="text-2xl font-bold" style="font-family: 'Playfair Display', Georgia, serif; color: rgb(74, 56, 54);">
                    My Classes
                </h2>
                <button class="px-6 py-3 rounded-lg font-semibold text-sm transition-all duration-300 hover:opacity-90" style="background-color: #909A78; color: white; font-family: 'Inter', sans-serif;">
                    Create New Class
                </button>
            </div>
            
            <?php
            // Sample instructor classes
            $instructor_classes = [
                [
                    'title' => 'Full Body Light Weights',
                    'image' => 'https://images.unsplash.com/photo-1518611012118-696072aa579a?w=600&h=400&fit=crop',
                    'students' => 450,
                    'revenue' => 2250,
                    'rating' => 4.8,
                    'status' => 'Published',
                ],
                [
                    'title' => 'Banded Booty Work',
                    'image' => 'https://images.unsplash.com/photo-1571019613454-1cb2f99b2d8b?w=600&h=400&fit=crop',
                    'students' => 320,
                    'revenue' => 1600,
                    'rating' => 4.7,
                    'status' => 'Published',
                ],
                [
                    'title' => 'Quick Core Crunch',
                    'image' => 'https://images.unsplash.com/photo-1544367567-0f2fcb009e0b?w=600&h=400&fit=crop',
                    'students' => 280,
                    'revenue' => 1400,
                    'rating' => 4.9,
                    'status' => 'Published',
                ],
            ];
            ?>
            
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                <?php foreach ($instructor_classes as $class) : ?>
                    <div class="bg-white rounded-lg border border-gray-200 overflow-hidden shadow-sm hover:shadow-lg transition-all duration-300">
                        <div class="relative aspect-video overflow-hidden">
                            <img 
                                src="<?php echo esc_url($class['image']); ?>" 
                                alt="<?php echo esc_attr($class['title']); ?>"
                                class="w-full h-full object-cover"
                            >
                            <div class="absolute top-2 right-2 px-2 py-1 rounded bg-green-500 text-white text-xs font-semibold" style="font-family: 'Inter', sans-serif;">
                                <?php echo esc_html($class['status']); ?>
                            </div>
                        </div>
                        <div class="p-4">
                            <h3 class="font-semibold text-base mb-2" style="font-family: 'Inter', sans-serif; color: rgb(74, 56, 54);">
                                <?php echo esc_html($class['title']); ?>
                            </h3>
                            <div class="space-y-2">
                                <div class="flex items-center justify-between text-sm">
                                    <span style="font-family: 'Inter', sans-serif; color: rgb(74, 56, 54); opacity: 0.7;">Students:</span>
                                    <span class="font-semibold" style="font-family: 'Inter', sans-serif; color: rgb(74, 56, 54);">
                                        <?php echo number_format($class['students']); ?>
                                    </span>
                                </div>
                                <div class="flex items-center justify-between text-sm">
                                    <span style="font-family: 'Inter', sans-serif; color: rgb(74, 56, 54); opacity: 0.7;">Revenue:</span>
                                    <span class="font-semibold" style="font-family: 'Inter', sans-serif; color: rgb(74, 56, 54);">
                                        $<?php echo number_format($class['revenue']); ?>
                                    </span>
                                </div>
                                <div class="flex items-center justify-between text-sm">
                                    <span style="font-family: 'Inter', sans-serif; color: rgb(74, 56, 54); opacity: 0.7;">Rating:</span>
                                    <div class="flex items-center gap-1">
                                        <svg class="w-4 h-4 text-yellow-500" fill="currentColor" viewBox="0 0 20 20">
                                            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path>
                                        </svg>
                                        <span class="font-semibold" style="font-family: 'Inter', sans-serif; color: rgb(74, 56, 54);">
                                            <?php echo esc_html($class['rating']); ?>
                                        </span>
                                    </div>
                                </div>
                            </div>
                            <button class="w-full mt-4 px-4 py-2 rounded-lg border border-gray-200 font-medium text-sm hover:bg-gray-50 transition-colors" style="font-family: 'Inter', sans-serif; color: rgb(74, 56, 54);">
                                Manage Class
                            </button>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="bg-gradient-to-r from-primary/10 via-accent/10 to-primary/10 rounded-2xl p-8">
            <div class="text-center mb-6">
                <h2 class="text-2xl font-semibold mb-2" style="font-family: 'Playfair Display', Georgia, serif; color: rgb(74, 56, 54);">
                    Ready to create your next class?
                </h2>
                <p style="font-family: 'Inter', sans-serif; color: rgb(74, 56, 54); opacity: 0.7;">
                    Share your expertise with our community
                </p>
            </div>
            <div class="flex flex-wrap justify-center gap-4">
                <button class="px-6 py-3 rounded-lg font-semibold transition-all duration-300 hover:opacity-90" style="background-color: #909A78; color: white; font-family: 'Inter', sans-serif;">
                    Create New Class
                </button>
                <a href="<?php echo esc_url(home_url('/instructors/')); ?>" class="px-6 py-3 rounded-lg font-semibold border-2 transition-all duration-300 hover:opacity-90" style="border-color: #909A78; color: #909A78; font-family: 'Inter', sans-serif; text-decoration: none;">
                    View My Profile
                </a>
            </div>
        </div>
    </div>
</div>

<?php
get_footer();
?>

