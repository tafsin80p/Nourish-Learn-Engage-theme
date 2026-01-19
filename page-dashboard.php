<?php
/**
 * Template Name: Dashboard Page
 *
 * @package NourishLearnEngage
 */

if (!is_user_logged_in()) {
    wp_redirect(home_url('/login/'));
    exit;
}

// Check if user is instructor and redirect to instructor dashboard
$user_id = get_current_user_id();
$is_instructor = get_user_meta($user_id, 'is_instructor', true);

if ($is_instructor) {
    wp_redirect(home_url('/instructor-dashboard/'));
    exit;
}

get_header();

$current_user = wp_get_current_user();
$user_id = $current_user->ID;
$user_progress = get_user_meta($user_id, 'user_progress', true) ?: [];
$user_enrolled_courses = get_user_meta($user_id, 'enrolled_courses', true) ?: [];
$user_first_name = get_user_meta($user_id, 'first_name', true) ?: $current_user->display_name;
?>

<div class="min-h-screen bg-background pb-16" style="padding-top: 90px;">
    <!-- Header -->
    <section class="bg-gradient-to-b from-muted/50 to-background py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <h1 class="heading-section text-foreground mb-2">
                <?php
                $greeting = 'Welcome back!';
                if ($user_first_name) {
                    $greeting = 'Welcome back, ' . esc_html($user_first_name) . '!';
                }
                echo esc_html($greeting);
                ?>
            </h1>
            <p class="text-lg text-muted-foreground">
                <?php
                $streak = isset($user_progress['current_streak']) ? (int)$user_progress['current_streak'] : 0;
                if ($streak > 0) {
                    echo esc_html("You're on a {$streak}-day streak! Keep it up! 🔥");
                } else {
                    echo "Ready to start your wellness journey today?";
                }
                ?>
            </p>
        </div>
    </section>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-10">
        <!-- Stats Grid -->
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 lg:gap-6">
            <!-- Current Streak -->
            <div class="bg-gradient-to-br from-primary to-accent rounded-2xl p-6 text-primary-foreground relative overflow-hidden">
                <div class="absolute top-0 right-0 opacity-20">
                    <svg class="w-24 h-24 -mt-4 -mr-4" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M12 2L2 7l10 5 10-5-10-5zM2 17l10 5 10-5M2 12l10 5 10-5"/>
                    </svg>
                </div>
                <div class="relative z-10">
                    <div class="flex items-center gap-2 mb-3">
                        <span class="text-sm font-medium text-primary-foreground/80">Current Streak</span>
                    </div>
                    <p class="text-4xl lg:text-5xl font-bold mb-1">
                        <?php echo esc_html($streak); ?>
                    </p>
                    <p class="text-sm text-primary-foreground/70">days in a row</p>
                </div>
            </div>

            <!-- Total Practice Time -->
            <div class="bg-card rounded-2xl p-6 border border-border/50">
                <div class="flex items-center gap-2 mb-3">
                    <span class="text-sm font-medium text-muted-foreground">Total Practice</span>
                </div>
                <?php
                $total_minutes = isset($user_progress['total_minutes']) ? (int)$user_progress['total_minutes'] : 0;
                $hours = floor($total_minutes / 60);
                $minutes = $total_minutes % 60;
                ?>
                <p class="text-4xl lg:text-5xl font-bold text-foreground mb-1">
                    <?php echo esc_html($hours); ?>h
                </p>
                <p class="text-sm text-muted-foreground"><?php echo esc_html($minutes); ?>m total</p>
            </div>

            <!-- Classes Completed -->
            <div class="bg-card rounded-2xl p-6 border border-border/50">
                <div class="flex items-center gap-2 mb-3">
                    <span class="text-sm font-medium text-muted-foreground">Classes Done</span>
                </div>
                <p class="text-4xl lg:text-5xl font-bold text-foreground mb-1">
                    <?php echo esc_html(isset($user_progress['classes_completed']) ? (int)$user_progress['classes_completed'] : 0); ?>
                </p>
                <p class="text-sm text-muted-foreground">completed sessions</p>
            </div>

            <!-- Longest Streak -->
            <div class="bg-card rounded-2xl p-6 border border-border/50">
                <div class="flex items-center gap-2 mb-3">
                    <span class="text-sm font-medium text-muted-foreground">Best Streak</span>
                </div>
                <p class="text-4xl lg:text-5xl font-bold text-foreground mb-1">
                    <?php echo esc_html(isset($user_progress['longest_streak']) ? (int)$user_progress['longest_streak'] : 0); ?>
                </p>
                <p class="text-sm text-muted-foreground">days record</p>
            </div>
        </div>

        <!-- My Courses Section -->
        <div class="bg-white rounded-2xl border border-gray-200 p-8">
            <div class="flex items-center justify-between mb-6">
                <h2 class="text-2xl font-bold" style="font-family: 'Playfair Display', Georgia, serif; color: rgb(74, 56, 54);">
                    My Courses
                </h2>
                <a href="<?php echo esc_url(home_url('/courses/')); ?>" class="text-sm font-semibold hover:underline" style="font-family: 'Inter', sans-serif; color: #909A78;">
                    Browse All Courses
                </a>
            </div>
            
            <?php
            // Get all available courses (same as in page-courses.php)
            $all_available_courses = [
                ['title' => 'Morning Elixir', 'instructor' => 'Diana Wiler', 'image' => 'https://images.unsplash.com/photo-1512621776951-a57141f2eefd?w=600', 'lessons' => 20],
                ['title' => 'Glow & Radiate', 'instructor' => 'Diana Wiler', 'image' => 'https://images.unsplash.com/photo-1506126613408-eca07ce68773?w=600', 'lessons' => 15],
                ['title' => 'Complete Yoga Foundations', 'instructor' => 'Sarah Mitchell', 'image' => 'https://images.unsplash.com/photo-1506126613408-eca07ce68773?w=600', 'lessons' => 20],
                ['title' => 'Power Flow Vinyasa', 'instructor' => 'Michael Brown', 'image' => 'https://images.unsplash.com/photo-1506126613408-eca07ce68773?w=600', 'lessons' => 18],
                ['title' => 'Restorative Yoga', 'instructor' => 'Emily Chen', 'image' => 'https://images.unsplash.com/photo-1506126613408-eca07ce68773?w=600', 'lessons' => 12],
                ['title' => 'HIIT Strength Training', 'instructor' => 'James Wilson', 'image' => 'https://images.unsplash.com/photo-1506126613408-eca07ce68773?w=600', 'lessons' => 25],
                ['title' => 'Meditation Basics', 'instructor' => 'Laura Martinez', 'image' => 'https://images.unsplash.com/photo-1506126613408-eca07ce68773?w=600', 'lessons' => 10],
                ['title' => 'Pilates Core', 'instructor' => 'Jessica Taylor', 'image' => 'https://images.unsplash.com/photo-1506126613408-eca07ce68773?w=600', 'lessons' => 16],
                ['title' => 'Nutrition Fundamentals', 'instructor' => 'Diana Wiler', 'image' => 'https://images.unsplash.com/photo-1512621776951-a57141f2eefd?w=600', 'lessons' => 14],
                ['title' => 'Sleep Well', 'instructor' => 'David Lee', 'image' => 'https://images.unsplash.com/photo-1506126613408-eca07ce68773?w=600', 'lessons' => 8],
                ['title' => 'Stress Relief', 'instructor' => 'Emily Chen', 'image' => 'https://images.unsplash.com/photo-1506126613408-eca07ce68773?w=600', 'lessons' => 12],
                ['title' => 'Flexibility Flow', 'instructor' => 'Sarah Mitchell', 'image' => 'https://images.unsplash.com/photo-1506126613408-eca07ce68773?w=600', 'lessons' => 15],
            ];
            
            // Get enrolled courses from user meta (array of course slugs)
            $enrolled_slugs = is_array($user_enrolled_courses) ? $user_enrolled_courses : [];
            
            // Match enrolled slugs with actual course data
            $enrolled_courses = [];
            foreach ($enrolled_slugs as $slug) {
                foreach ($all_available_courses as $course) {
                    if (sanitize_title($course['title']) === $slug) {
                        // Get course progress from user meta
                        $course_progress_key = 'course_progress_' . $slug;
                        $course_progress = get_user_meta($user_id, $course_progress_key, true) ?: [];
                        
                        $completed_lessons = isset($course_progress['completed_lessons']) ? (int)$course_progress['completed_lessons'] : 0;
                        $total_lessons = isset($course['lessons']) ? (int)$course['lessons'] : 20;
                        $progress_percentage = $total_lessons > 0 ? round(($completed_lessons / $total_lessons) * 100) : 0;
                        $last_accessed = isset($course_progress['last_accessed']) ? $course_progress['last_accessed'] : 'Never';
                        
                        $enrolled_courses[] = [
                            'title' => $course['title'],
                            'instructor' => $course['instructor'],
                            'image' => $course['image'],
                            'progress' => $progress_percentage,
                            'completed_lessons' => $completed_lessons,
                            'total_lessons' => $total_lessons,
                            'last_accessed' => $last_accessed,
                        ];
                        break;
                    }
                }
            }
            
            // If no enrolled courses, show sample data for demo
            if (empty($enrolled_courses) && empty($enrolled_slugs)) {
                $enrolled_courses = [
                    [
                        'title' => 'Morning Elixir',
                        'instructor' => 'Diana Wiler',
                        'image' => 'https://images.unsplash.com/photo-1512621776951-a57141f2eefd?w=600',
                        'progress' => 10,
                        'completed_lessons' => 2,
                        'total_lessons' => 20,
                        'last_accessed' => '2 days ago',
                    ],
                ];
            }
            
            if (empty($enrolled_courses)) : ?>
                <div class="text-center py-12">
                    <p class="text-muted-foreground mb-4">You haven't enrolled in any courses yet.</p>
                    <a href="<?php echo esc_url(home_url('/courses/')); ?>" class="inline-block px-6 py-3 rounded-lg font-semibold transition-all duration-300 hover:opacity-90" style="background-color: #909A78; color: white; font-family: 'Inter', sans-serif; text-decoration: none;">
                        Browse Courses
                    </a>
                </div>
            <?php else : ?>
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    <?php foreach ($enrolled_courses as $course) : 
                        $course_slug = sanitize_title($course['title']);
                        $course_url = home_url('/course/' . $course_slug . '/');
                    ?>
                        <a href="<?php echo esc_url($course_url); ?>" class="group bg-white rounded-lg border border-gray-200 overflow-hidden shadow-sm hover:shadow-lg transition-all duration-300">
                            <div class="relative aspect-video overflow-hidden">
                                <img 
                                    src="<?php echo esc_url($course['image']); ?>" 
                                    alt="<?php echo esc_attr($course['title']); ?>"
                                    class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500"
                                >
                            </div>
                            <div class="p-4">
                                <h3 class="font-semibold text-base mb-1" style="font-family: 'Inter', sans-serif; color: rgb(74, 56, 54);">
                                    <?php echo esc_html($course['title']); ?>
                                </h3>
                                <p class="text-sm mb-3" style="font-family: 'Inter', sans-serif; color: rgb(74, 56, 54); opacity: 0.7;">
                                    <?php echo esc_html($course['instructor']); ?>
                                </p>
                                
                                <!-- Progress Bar -->
                                <div class="mb-2">
                                    <div class="flex items-center justify-between mb-1">
                                        <span class="text-xs font-medium" style="font-family: 'Inter', sans-serif; color: rgb(74, 56, 54); opacity: 0.7;">
                                            Progress
                                        </span>
                                        <span class="text-xs font-medium" style="font-family: 'Inter', sans-serif; color: rgb(74, 56, 54);">
                                            <?php echo esc_html($course['completed_lessons']); ?>/<?php echo esc_html($course['total_lessons']); ?>
                                        </span>
                                    </div>
                                    <div class="w-full h-2 rounded-full overflow-hidden" style="background-color: #e5e7eb;">
                                        <div class="h-full rounded-full transition-all duration-500" style="width: <?php echo esc_attr($course['progress']); ?>%; background-color: #22c55e;"></div>
                                    </div>
                                </div>
                                
                                <p class="text-xs" style="font-family: 'Inter', sans-serif; color: rgb(74, 56, 54); opacity: 0.6;">
                                    Last accessed: <?php echo esc_html($course['last_accessed']); ?>
                                </p>
                            </div>
                        </a>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>

        <!-- Quick Actions -->
        <div class="bg-gradient-to-r from-primary/10 via-accent/10 to-primary/10 rounded-2xl p-8">
            <div class="text-center mb-6">
                <h2 class="text-2xl font-semibold text-foreground mb-2">Ready for your next session?</h2>
                <p class="text-muted-foreground">Continue building your wellness practice</p>
            </div>
            <div class="flex flex-wrap justify-center gap-4">
                <a href="<?php echo esc_url(home_url('/courses/')); ?>" 
                   class="px-6 py-3 rounded-lg font-semibold transition-all duration-300 hover:opacity-90" style="background-color: #909A78; color: white; font-family: 'Inter', sans-serif; text-decoration: none;">
                    Browse Courses
                </a>
            </div>
        </div>
    </div>
</div>

<?php
get_footer();

