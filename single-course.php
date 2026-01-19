<?php
/**
 * Single Course Template
 *
 * @package NourishLearnEngage
 */

get_header();

// Get course slug from URL - try multiple methods
$course_slug = get_query_var('course_name');
if (!$course_slug) {
    // Fallback: parse from URL
    $request_uri = $_SERVER['REQUEST_URI'];
    if (preg_match('/\/course\/([^\/]+)/', $request_uri, $matches)) {
        $course_slug = $matches[1];
    } else {
        $course_slug = basename(parse_url($request_uri, PHP_URL_PATH));
    }
}

// Course data array (same as in page-courses.php)
$all_courses = [
    [
        'title' => 'Morning Elixir',
        'instructor' => 'Diana Wiler',
        'category' => 'NUTRITION',
        'image' => 'https://images.unsplash.com/photo-1512621776951-a57141f2eefd?w=600',
        'duration' => '5:14',
        'difficulty' => 'Beginner',
        'series' => '3 Day Reset Ritual',
        'premium' => true,
        'description' => 'Start your day with this energizing morning routine that combines nutrition and mindfulness.',
        'full_description' => 'Master the fundamentals of morning wellness and build a sustainable practice that energizes your entire day. This comprehensive course covers everything from nutrition basics to mindful eating practices.',
        'rating' => 4.9,
        'reviews' => 456,
        'students' => 2345,
        'total_hours' => '8 hours',
        'language' => 'English',
        'instructor_title' => 'Certified Nutrition Coach',
        'instructor_image' => 'https://images.unsplash.com/photo-1494790108377-be9c29b29330?w=100&h=100&fit=crop',
        'price' => 49,
        'original_price' => 99,
        'lessons' => 20,
        'sections' => 4,
        'curriculum' => [
            [
                'title' => 'Getting Started with Nutrition',
                'lessons' => 5,
                'duration' => '45 min',
                'completed' => 2,
                'items' => [
                    ['title' => 'Welcome to Your Nutrition Journey', 'duration' => '5:30', 'type' => 'video'],
                    ['title' => 'Essential Equipment Guide', 'duration' => '6:45', 'type' => 'video'],
                    ['title' => 'Setting Your Goals', 'duration' => '8:20', 'type' => 'video'],
                    ['title' => 'Nutrition Basics', 'duration' => '12:15', 'type' => 'video'],
                    ['title' => 'Meal Planning Fundamentals', 'duration' => '12:10', 'type' => 'video'],
                    ['title' => 'Module Quiz', 'questions' => 10, 'type' => 'quiz'],
                ]
            ],
            [
                'title' => 'Meal Planning Fundamentals',
                'lessons' => 5,
                'duration' => '1 hr 15 min',
                'completed' => 0,
                'items' => [
                    ['title' => 'Understanding Macronutrients', 'duration' => '15:30', 'type' => 'video'],
                    ['title' => 'Meal Prep Strategies', 'duration' => '18:45', 'type' => 'video'],
                    ['title' => 'Budget-Friendly Options', 'duration' => '12:20', 'type' => 'video'],
                    ['title' => 'Quick & Healthy Recipes', 'duration' => '20:15', 'type' => 'video'],
                    ['title' => 'Module Quiz', 'questions' => 10, 'type' => 'quiz'],
                ]
            ],
            [
                'title' => 'Advanced Nutrition Strategies',
                'lessons' => 5,
                'duration' => '2 hr 30 min',
                'completed' => 0,
                'items' => [
                    ['title' => 'Superfoods & Supplements', 'duration' => '25:30', 'type' => 'video'],
                    ['title' => 'Hormonal Health', 'duration' => '30:45', 'type' => 'video'],
                    ['title' => 'Gut Health Optimization', 'duration' => '28:20', 'type' => 'video'],
                    ['title' => 'Sustainable Eating Habits', 'duration' => '25:25', 'type' => 'video'],
                    ['title' => 'Module Quiz', 'questions' => 10, 'type' => 'quiz'],
                ]
            ],
            [
                'title' => 'Long-term Wellness',
                'lessons' => 5,
                'duration' => '2 hr',
                'completed' => 0,
                'items' => [
                    ['title' => 'Maintaining Your Progress', 'duration' => '20:30', 'type' => 'video'],
                    ['title' => 'Building Healthy Habits', 'duration' => '25:45', 'type' => 'video'],
                    ['title' => 'Overcoming Challenges', 'duration' => '18:20', 'type' => 'video'],
                    ['title' => 'Creating Your Plan', 'duration' => '15:25', 'type' => 'video'],
                    ['title' => 'Final Assessment', 'questions' => 15, 'type' => 'quiz'],
                ]
            ],
        ]
    ],
    [
        'title' => 'Glow & Radiate',
        'instructor' => 'Diana Wiler',
        'category' => 'SELF-CARE',
        'image' => 'https://images.unsplash.com/photo-1506126613408-eca07ce68773?w=600',
        'duration' => '7:18',
        'difficulty' => 'Beginner',
        'series' => '3 Day Reset Ritual',
        'premium' => true,
        'description' => 'A self-care class focused on inner and outer radiance.',
        'full_description' => 'Master the fundamentals of self-care and build a sustainable practice that enhances your natural radiance.',
        'rating' => 4.8,
        'reviews' => 342,
        'students' => 1890,
        'total_hours' => '6 hours',
        'language' => 'English',
        'instructor_title' => 'Certified Wellness Coach',
        'instructor_image' => 'https://images.unsplash.com/photo-1494790108377-be9c29b29330?w=100&h=100&fit=crop',
        'price' => 39,
        'original_price' => 79,
        'lessons' => 18,
        'sections' => 3,
        'curriculum' => [
            [
                'title' => 'Introduction to Self-Care',
                'lessons' => 6,
                'duration' => '2 hr',
                'completed' => 0,
                'items' => [
                    ['title' => 'Understanding Self-Care', 'duration' => '15:30', 'type' => 'video'],
                    ['title' => 'Inner Radiance Basics', 'duration' => '18:45', 'type' => 'video'],
                    ['title' => 'Outer Glow Techniques', 'duration' => '20:20', 'type' => 'video'],
                    ['title' => 'Skincare Fundamentals', 'duration' => '25:15', 'type' => 'video'],
                    ['title' => 'Mindfulness Practices', 'duration' => '22:10', 'type' => 'video'],
                    ['title' => 'Module Quiz', 'questions' => 10, 'type' => 'quiz'],
                ]
            ],
            [
                'title' => 'Advanced Radiance Techniques',
                'lessons' => 6,
                'duration' => '2 hr 15 min',
                'completed' => 0,
                'items' => [
                    ['title' => 'Facial Massage Techniques', 'duration' => '18:30', 'type' => 'video'],
                    ['title' => 'Natural Skincare Recipes', 'duration' => '22:45', 'type' => 'video'],
                    ['title' => 'Energy Balancing', 'duration' => '20:20', 'type' => 'video'],
                    ['title' => 'Confidence Building', 'duration' => '19:15', 'type' => 'video'],
                    ['title' => 'Daily Rituals', 'duration' => '24:10', 'type' => 'video'],
                    ['title' => 'Module Quiz', 'questions' => 10, 'type' => 'quiz'],
                ]
            ],
            [
                'title' => 'Maintaining Your Glow',
                'lessons' => 6,
                'duration' => '1 hr 45 min',
                'completed' => 0,
                'items' => [
                    ['title' => 'Long-term Self-Care Plan', 'duration' => '16:30', 'type' => 'video'],
                    ['title' => 'Sustainable Practices', 'duration' => '18:45', 'type' => 'video'],
                    ['title' => 'Overcoming Challenges', 'duration' => '15:20', 'type' => 'video'],
                    ['title' => 'Building Consistency', 'duration' => '17:15', 'type' => 'video'],
                    ['title' => 'Final Assessment', 'questions' => 15, 'type' => 'quiz'],
                ]
            ],
        ]
    ],
    [
        'title' => 'Complete Yoga Foundations',
        'instructor' => 'Sarah Mitchell',
        'category' => 'YOGA',
        'image' => 'https://images.unsplash.com/photo-1506126613408-eca07ce68773?w=600',
        'duration' => '22:15',
        'difficulty' => 'Beginner',
        'series' => '',
        'premium' => true,
        'description' => 'Master the fundamentals of yoga and build a sustainable practice.',
        'full_description' => 'Master the fundamentals of yoga and build a sustainable practice that transforms your mind and body.',
        'rating' => 4.9,
        'reviews' => 456,
        'students' => 2345,
        'total_hours' => '8 hours',
        'language' => 'English',
        'instructor_title' => 'Certified Yoga Instructor',
        'instructor_image' => 'https://images.unsplash.com/photo-1494790108377-be9c29b29330?w=100&h=100&fit=crop',
        'price' => 49,
        'original_price' => 99,
        'lessons' => 20,
        'sections' => 4,
        'curriculum' => [
            [
                'title' => 'Getting Started with Yoga',
                'lessons' => 5,
                'duration' => '45 min',
                'completed' => 2,
                'items' => [
                    ['title' => 'Welcome to Your Yoga Journey', 'duration' => '5:30', 'type' => 'video'],
                    ['title' => 'Essential Equipment Guide', 'duration' => '6:45', 'type' => 'video'],
                    ['title' => 'Setting Your Intentions', 'duration' => '8:20', 'type' => 'video'],
                    ['title' => 'Yoga Basics', 'duration' => '12:15', 'type' => 'video'],
                    ['title' => 'Safety & Alignment', 'duration' => '12:10', 'type' => 'video'],
                    ['title' => 'Module Quiz', 'questions' => 10, 'type' => 'quiz'],
                ]
            ],
            [
                'title' => 'Breathing Fundamentals',
                'lessons' => 5,
                'duration' => '1 hr 15 min',
                'completed' => 0,
                'items' => [
                    ['title' => 'Introduction to Pranayama', 'duration' => '15:30', 'type' => 'video'],
                    ['title' => 'Basic Breathing Techniques', 'duration' => '18:45', 'type' => 'video'],
                    ['title' => 'Breath & Movement', 'duration' => '12:20', 'type' => 'video'],
                    ['title' => 'Advanced Breathing', 'duration' => '20:15', 'type' => 'video'],
                    ['title' => 'Module Quiz', 'questions' => 10, 'type' => 'quiz'],
                ]
            ],
            [
                'title' => 'Standing Poses',
                'lessons' => 5,
                'duration' => '2 hr 30 min',
                'completed' => 0,
                'items' => [
                    ['title' => 'Mountain Pose & Variations', 'duration' => '25:30', 'type' => 'video'],
                    ['title' => 'Warrior Poses', 'duration' => '30:45', 'type' => 'video'],
                    ['title' => 'Balance Poses', 'duration' => '28:20', 'type' => 'video'],
                    ['title' => 'Standing Flow', 'duration' => '25:25', 'type' => 'video'],
                    ['title' => 'Module Quiz', 'questions' => 10, 'type' => 'quiz'],
                ]
            ],
            [
                'title' => 'Floor Poses & Relaxation',
                'lessons' => 5,
                'duration' => '2 hr',
                'completed' => 0,
                'items' => [
                    ['title' => 'Seated Poses', 'duration' => '20:30', 'type' => 'video'],
                    ['title' => 'Backbends & Twists', 'duration' => '25:45', 'type' => 'video'],
                    ['title' => 'Restorative Poses', 'duration' => '18:20', 'type' => 'video'],
                    ['title' => 'Savasana & Meditation', 'duration' => '15:25', 'type' => 'video'],
                    ['title' => 'Final Assessment', 'questions' => 15, 'type' => 'quiz'],
                ]
            ],
        ]
    ],
    [
        'title' => 'Breath of Presence',
        'instructor' => 'Diana Wiler',
        'category' => 'SELF-CARE',
        'image' => 'https://images.unsplash.com/photo-1544367567-0f2fcb009e0b?w=600',
        'duration' => '10:05',
        'difficulty' => 'Beginner',
        'series' => '3 Day Reset Ritual',
        'premium' => true,
        'description' => 'A mindfulness and breathing practice to help you find presence and calm.',
        'full_description' => 'A mindfulness and breathing practice to help you find presence and calm in your daily life. Learn techniques to center yourself and reduce stress.',
        'rating' => 4.7,
        'reviews' => 289,
        'students' => 1650,
        'total_hours' => '5 hours',
        'language' => 'English',
        'instructor_title' => 'Certified Wellness Coach',
        'instructor_image' => 'https://images.unsplash.com/photo-1494790108377-be9c29b29330?w=100&h=100&fit=crop',
        'price' => 35,
        'original_price' => 69,
        'lessons' => 15,
        'sections' => 3,
        'curriculum' => [
            [
                'title' => 'Breathing Fundamentals',
                'lessons' => 5,
                'duration' => '1 hr 30 min',
                'completed' => 0,
                'items' => [
                    ['title' => 'Introduction to Breathwork', 'duration' => '12:30', 'type' => 'video'],
                    ['title' => 'Basic Breathing Techniques', 'duration' => '18:45', 'type' => 'video'],
                    ['title' => 'Finding Presence', 'duration' => '15:20', 'type' => 'video'],
                    ['title' => 'Calm & Clarity', 'duration' => '20:15', 'type' => 'video'],
                    ['title' => 'Module Quiz', 'questions' => 10, 'type' => 'quiz'],
                ]
            ],
            [
                'title' => 'Mindfulness Practices',
                'lessons' => 5,
                'duration' => '1 hr 45 min',
                'completed' => 0,
                'items' => [
                    ['title' => 'Mindfulness Basics', 'duration' => '16:30', 'type' => 'video'],
                    ['title' => 'Daily Mindfulness', 'duration' => '22:45', 'type' => 'video'],
                    ['title' => 'Stress Reduction', 'duration' => '18:20', 'type' => 'video'],
                    ['title' => 'Present Moment Awareness', 'duration' => '20:15', 'type' => 'video'],
                    ['title' => 'Module Quiz', 'questions' => 10, 'type' => 'quiz'],
                ]
            ],
            [
                'title' => 'Integration & Practice',
                'lessons' => 5,
                'duration' => '1 hr 45 min',
                'completed' => 0,
                'items' => [
                    ['title' => 'Creating Your Practice', 'duration' => '17:30', 'type' => 'video'],
                    ['title' => 'Building Consistency', 'duration' => '19:45', 'type' => 'video'],
                    ['title' => 'Overcoming Obstacles', 'duration' => '16:20', 'type' => 'video'],
                    ['title' => 'Final Assessment', 'questions' => 15, 'type' => 'quiz'],
                ]
            ],
        ]
    ],
    [
        'title' => 'Fire Within',
        'instructor' => 'Diana Wiler',
        'category' => 'SELF-CARE',
        'image' => 'https://images.unsplash.com/photo-1544367567-0f2fcb009e0b?w=600',
        'duration' => '8:16',
        'difficulty' => 'Beginner',
        'series' => '3 Day Reset Ritual',
        'premium' => true,
        'description' => 'Ignite your inner fire with this energizing practice.',
        'full_description' => 'Ignite your inner fire with this energizing practice that combines movement, breathwork, and intention setting.',
        'rating' => 4.8,
        'reviews' => 312,
        'students' => 1780,
        'total_hours' => '6 hours',
        'language' => 'English',
        'instructor_title' => 'Certified Wellness Coach',
        'instructor_image' => 'https://images.unsplash.com/photo-1494790108377-be9c29b29330?w=100&h=100&fit=crop',
        'price' => 37,
        'original_price' => 74,
        'lessons' => 16,
        'sections' => 3,
        'curriculum' => [
            [
                'title' => 'Igniting Your Inner Fire',
                'lessons' => 5,
                'duration' => '2 hr',
                'completed' => 0,
                'items' => [
                    ['title' => 'Introduction to Inner Fire', 'duration' => '15:30', 'type' => 'video'],
                    ['title' => 'Movement Basics', 'duration' => '22:45', 'type' => 'video'],
                    ['title' => 'Breathwork for Energy', 'duration' => '18:20', 'type' => 'video'],
                    ['title' => 'Intention Setting', 'duration' => '20:15', 'type' => 'video'],
                    ['title' => 'Module Quiz', 'questions' => 10, 'type' => 'quiz'],
                ]
            ],
            [
                'title' => 'Building Energy',
                'lessons' => 6,
                'duration' => '2 hr 15 min',
                'completed' => 0,
                'items' => [
                    ['title' => 'Energy Building Techniques', 'duration' => '19:30', 'type' => 'video'],
                    ['title' => 'Dynamic Movement', 'duration' => '24:45', 'type' => 'video'],
                    ['title' => 'Advanced Breathwork', 'duration' => '20:20', 'type' => 'video'],
                    ['title' => 'Sustaining Energy', 'duration' => '22:15', 'type' => 'video'],
                    ['title' => 'Module Quiz', 'questions' => 10, 'type' => 'quiz'],
                ]
            ],
            [
                'title' => 'Maintaining Your Fire',
                'lessons' => 5,
                'duration' => '2 hr',
                'completed' => 0,
                'items' => [
                    ['title' => 'Long-term Energy Management', 'duration' => '18:30', 'type' => 'video'],
                    ['title' => 'Daily Practices', 'duration' => '20:45', 'type' => 'video'],
                    ['title' => 'Overcoming Energy Blocks', 'duration' => '17:20', 'type' => 'video'],
                    ['title' => 'Final Assessment', 'questions' => 15, 'type' => 'quiz'],
                ]
            ],
        ]
    ],
    [
        'title' => 'Circulation & Renewal',
        'instructor' => 'Diana Wiler',
        'category' => 'SELF-CARE',
        'image' => 'https://images.unsplash.com/photo-1506126613408-eca07ce68773?w=600',
        'duration' => '2:03',
        'difficulty' => 'Beginner',
        'series' => '3 Day Reset Ritual',
        'premium' => true,
        'description' => 'A quick practice to boost circulation and promote renewal.',
        'full_description' => 'A quick practice to boost circulation and promote renewal throughout your body. Perfect for a midday energy boost.',
        'rating' => 4.6,
        'reviews' => 198,
        'students' => 1200,
        'total_hours' => '3 hours',
        'language' => 'English',
        'instructor_title' => 'Certified Wellness Coach',
        'instructor_image' => 'https://images.unsplash.com/photo-1494790108377-be9c29b29330?w=100&h=100&fit=crop',
        'price' => 29,
        'original_price' => 59,
        'lessons' => 12,
        'sections' => 2,
        'curriculum' => [
            [
                'title' => 'Circulation Basics',
                'lessons' => 6,
                'duration' => '1 hr 30 min',
                'completed' => 0,
                'items' => [
                    ['title' => 'Understanding Circulation', 'duration' => '10:30', 'type' => 'video'],
                    ['title' => 'Movement for Circulation', 'duration' => '15:45', 'type' => 'video'],
                    ['title' => 'Renewal Techniques', 'duration' => '12:20', 'type' => 'video'],
                    ['title' => 'Quick Practices', 'duration' => '8:15', 'type' => 'video'],
                    ['title' => 'Module Quiz', 'questions' => 10, 'type' => 'quiz'],
                ]
            ],
            [
                'title' => 'Advanced Renewal',
                'lessons' => 6,
                'duration' => '1 hr 30 min',
                'completed' => 0,
                'items' => [
                    ['title' => 'Deep Renewal Practices', 'duration' => '14:30', 'type' => 'video'],
                    ['title' => 'Body Renewal', 'duration' => '16:45', 'type' => 'video'],
                    ['title' => 'Energy Renewal', 'duration' => '13:20', 'type' => 'video'],
                    ['title' => 'Final Assessment', 'questions' => 15, 'type' => 'quiz'],
                ]
            ],
        ]
    ],
    [
        'title' => 'Essence of Hydration',
        'instructor' => 'Diana Wiler',
        'category' => 'SELF-CARE',
        'image' => 'https://images.unsplash.com/photo-1544367567-0f2fcb009e0b?w=600',
        'duration' => '3:37',
        'difficulty' => 'Beginner',
        'series' => '3 Day Reset Ritual',
        'premium' => true,
        'description' => 'Learn the importance of hydration and how to maintain optimal hydration levels.',
        'full_description' => 'Learn the importance of hydration and how to maintain optimal hydration levels for your wellness journey.',
        'rating' => 4.5,
        'reviews' => 167,
        'students' => 980,
        'total_hours' => '4 hours',
        'language' => 'English',
        'instructor_title' => 'Certified Wellness Coach',
        'instructor_image' => 'https://images.unsplash.com/photo-1494790108377-be9c29b29330?w=100&h=100&fit=crop',
        'price' => 32,
        'original_price' => 64,
        'lessons' => 14,
        'sections' => 2,
        'curriculum' => [
            [
                'title' => 'Hydration Fundamentals',
                'lessons' => 7,
                'duration' => '2 hr',
                'completed' => 0,
                'items' => [
                    ['title' => 'Why Hydration Matters', 'duration' => '12:30', 'type' => 'video'],
                    ['title' => 'Optimal Hydration Levels', 'duration' => '18:45', 'type' => 'video'],
                    ['title' => 'Signs of Dehydration', 'duration' => '15:20', 'type' => 'video'],
                    ['title' => 'Hydration Strategies', 'duration' => '20:15', 'type' => 'video'],
                    ['title' => 'Module Quiz', 'questions' => 10, 'type' => 'quiz'],
                ]
            ],
            [
                'title' => 'Maintaining Hydration',
                'lessons' => 7,
                'duration' => '2 hr',
                'completed' => 0,
                'items' => [
                    ['title' => 'Daily Hydration Plan', 'duration' => '16:30', 'type' => 'video'],
                    ['title' => 'Hydration & Wellness', 'duration' => '19:45', 'type' => 'video'],
                    ['title' => 'Advanced Techniques', 'duration' => '17:20', 'type' => 'video'],
                    ['title' => 'Final Assessment', 'questions' => 15, 'type' => 'quiz'],
                ]
            ],
        ]
    ],
    [
        'title' => 'The Art of Renewal',
        'instructor' => 'Diana Wiler',
        'category' => 'SELF-CARE',
        'image' => 'https://images.unsplash.com/photo-1506126613408-eca07ce68773?w=600',
        'duration' => '3:25',
        'difficulty' => 'Beginner',
        'series' => '7 Day Reset Ritual',
        'premium' => true,
        'description' => 'Discover the art of renewal through mindful practices.',
        'full_description' => 'Discover the art of renewal through mindful practices and self-care rituals that restore your energy and vitality.',
        'rating' => 4.7,
        'reviews' => 245,
        'students' => 1420,
        'total_hours' => '5 hours',
        'language' => 'English',
        'instructor_title' => 'Certified Wellness Coach',
        'instructor_image' => 'https://images.unsplash.com/photo-1494790108377-be9c29b29330?w=100&h=100&fit=crop',
        'price' => 36,
        'original_price' => 72,
        'lessons' => 15,
        'sections' => 3,
        'curriculum' => [
            [
                'title' => 'Understanding Renewal',
                'lessons' => 5,
                'duration' => '1 hr 45 min',
                'completed' => 0,
                'items' => [
                    ['title' => 'Introduction to Renewal', 'duration' => '14:30', 'type' => 'video'],
                    ['title' => 'Mindful Practices', 'duration' => '20:45', 'type' => 'video'],
                    ['title' => 'Self-Care Rituals', 'duration' => '18:20', 'type' => 'video'],
                    ['title' => 'Restoring Energy', 'duration' => '22:15', 'type' => 'video'],
                    ['title' => 'Module Quiz', 'questions' => 10, 'type' => 'quiz'],
                ]
            ],
            [
                'title' => 'Renewal Techniques',
                'lessons' => 5,
                'duration' => '1 hr 45 min',
                'completed' => 0,
                'items' => [
                    ['title' => 'Advanced Renewal Methods', 'duration' => '19:30', 'type' => 'video'],
                    ['title' => 'Daily Renewal Practices', 'duration' => '21:45', 'type' => 'video'],
                    ['title' => 'Vitality Restoration', 'duration' => '17:20', 'type' => 'video'],
                    ['title' => 'Module Quiz', 'questions' => 10, 'type' => 'quiz'],
                ]
            ],
            [
                'title' => 'Sustaining Renewal',
                'lessons' => 5,
                'duration' => '1 hr 30 min',
                'completed' => 0,
                'items' => [
                    ['title' => 'Long-term Renewal Plan', 'duration' => '16:30', 'type' => 'video'],
                    ['title' => 'Building Consistency', 'duration' => '18:45', 'type' => 'video'],
                    ['title' => 'Final Assessment', 'questions' => 15, 'type' => 'quiz'],
                ]
            ],
        ]
    ],
    [
        'title' => 'Stress Relief Protocol',
        'instructor' => 'Emily Stone',
        'category' => 'SELF-CARE',
        'image' => 'https://images.unsplash.com/photo-1544367567-0f2fcb009e0b?w=600',
        'duration' => '6:21',
        'difficulty' => 'Beginner',
        'series' => 'Embodied Recovery',
        'premium' => true,
        'description' => 'A comprehensive protocol for managing stress.',
        'full_description' => 'A comprehensive protocol for managing stress through body-based practices and relaxation techniques.',
        'rating' => 4.8,
        'reviews' => 378,
        'students' => 2100,
        'total_hours' => '7 hours',
        'language' => 'English',
        'instructor_title' => 'Certified Stress Management Coach',
        'instructor_image' => 'https://images.unsplash.com/photo-1438761681033-6461ffad8d80?w=100&h=100&fit=crop',
        'price' => 42,
        'original_price' => 84,
        'lessons' => 18,
        'sections' => 4,
        'curriculum' => [
            [
                'title' => 'Understanding Stress',
                'lessons' => 5,
                'duration' => '1 hr 45 min',
                'completed' => 0,
                'items' => [
                    ['title' => 'Introduction to Stress', 'duration' => '15:30', 'type' => 'video'],
                    ['title' => 'Body-Based Practices', 'duration' => '22:45', 'type' => 'video'],
                    ['title' => 'Relaxation Techniques', 'duration' => '18:20', 'type' => 'video'],
                    ['title' => 'Stress Management Basics', 'duration' => '20:15', 'type' => 'video'],
                    ['title' => 'Module Quiz', 'questions' => 10, 'type' => 'quiz'],
                ]
            ],
            [
                'title' => 'Stress Relief Practices',
                'lessons' => 5,
                'duration' => '1 hr 45 min',
                'completed' => 0,
                'items' => [
                    ['title' => 'Advanced Techniques', 'duration' => '19:30', 'type' => 'video'],
                    ['title' => 'Protocol Implementation', 'duration' => '24:45', 'type' => 'video'],
                    ['title' => 'Daily Practices', 'duration' => '20:20', 'type' => 'video'],
                    ['title' => 'Module Quiz', 'questions' => 10, 'type' => 'quiz'],
                ]
            ],
            [
                'title' => 'Advanced Protocol',
                'lessons' => 4,
                'duration' => '1 hr 45 min',
                'completed' => 0,
                'items' => [
                    ['title' => 'Deep Relaxation', 'duration' => '18:30', 'type' => 'video'],
                    ['title' => 'Stress Prevention', 'duration' => '20:45', 'type' => 'video'],
                    ['title' => 'Module Quiz', 'questions' => 10, 'type' => 'quiz'],
                ]
            ],
            [
                'title' => 'Integration & Mastery',
                'lessons' => 4,
                'duration' => '1 hr 45 min',
                'completed' => 0,
                'items' => [
                    ['title' => 'Creating Your Protocol', 'duration' => '17:30', 'type' => 'video'],
                    ['title' => 'Long-term Management', 'duration' => '19:45', 'type' => 'video'],
                    ['title' => 'Final Assessment', 'questions' => 15, 'type' => 'quiz'],
                ]
            ],
        ]
    ],
    [
        'title' => 'Acupressure Wind Down',
        'instructor' => 'Emily Stone',
        'category' => 'SELF-CARE',
        'image' => 'https://images.unsplash.com/photo-1506126613408-eca07ce68773?w=600',
        'duration' => '5:17',
        'difficulty' => 'Beginner',
        'series' => 'Embodied Recovery',
        'premium' => true,
        'description' => 'Learn acupressure techniques to help you wind down.',
        'full_description' => 'Learn acupressure techniques to help you wind down and prepare for restful sleep.',
        'rating' => 4.6,
        'reviews' => 223,
        'students' => 1350,
        'total_hours' => '4 hours',
        'language' => 'English',
        'instructor_title' => 'Certified Stress Management Coach',
        'instructor_image' => 'https://images.unsplash.com/photo-1438761681033-6461ffad8d80?w=100&h=100&fit=crop',
        'price' => 33,
        'original_price' => 66,
        'lessons' => 13,
        'sections' => 2,
        'curriculum' => [
            [
                'title' => 'Acupressure Basics',
                'lessons' => 7,
                'duration' => '2 hr',
                'completed' => 0,
                'items' => [
                    ['title' => 'Introduction to Acupressure', 'duration' => '14:30', 'type' => 'video'],
                    ['title' => 'Key Pressure Points', 'duration' => '20:45', 'type' => 'video'],
                    ['title' => 'Wind Down Techniques', 'duration' => '18:20', 'type' => 'video'],
                    ['title' => 'Sleep Preparation', 'duration' => '22:15', 'type' => 'video'],
                    ['title' => 'Module Quiz', 'questions' => 10, 'type' => 'quiz'],
                ]
            ],
            [
                'title' => 'Advanced Acupressure',
                'lessons' => 6,
                'duration' => '2 hr',
                'completed' => 0,
                'items' => [
                    ['title' => 'Advanced Points', 'duration' => '16:30', 'type' => 'video'],
                    ['title' => 'Restful Sleep Practices', 'duration' => '19:45', 'type' => 'video'],
                    ['title' => 'Creating Your Routine', 'duration' => '17:20', 'type' => 'video'],
                    ['title' => 'Final Assessment', 'questions' => 15, 'type' => 'quiz'],
                ]
            ],
        ]
    ],
    [
        'title' => 'Energy & Immunity Tea',
        'instructor' => 'Emily Stone',
        'category' => 'NUTRITION',
        'image' => 'https://images.unsplash.com/photo-1512621776951-a57141f2eefd?w=600',
        'duration' => '2:09',
        'difficulty' => 'Beginner',
        'series' => 'Embodied Recovery',
        'premium' => true,
        'description' => 'Discover how to make teas that boost energy and support your immune system.',
        'full_description' => 'Discover how to make teas that boost energy and support your immune system naturally.',
        'rating' => 4.7,
        'reviews' => 267,
        'students' => 1580,
        'total_hours' => '3 hours',
        'language' => 'English',
        'instructor_title' => 'Certified Nutrition Specialist',
        'instructor_image' => 'https://images.unsplash.com/photo-1438761681033-6461ffad8d80?w=100&h=100&fit=crop',
        'price' => 31,
        'original_price' => 62,
        'lessons' => 11,
        'sections' => 2,
        'curriculum' => [
            [
                'title' => 'Tea Fundamentals',
                'lessons' => 6,
                'duration' => '1 hr 30 min',
                'completed' => 0,
                'items' => [
                    ['title' => 'Introduction to Tea Making', 'duration' => '10:30', 'type' => 'video'],
                    ['title' => 'Energy-Boosting Teas', 'duration' => '15:45', 'type' => 'video'],
                    ['title' => 'Immunity Support Teas', 'duration' => '12:20', 'type' => 'video'],
                    ['title' => 'Tea Recipes', 'duration' => '18:15', 'type' => 'video'],
                    ['title' => 'Module Quiz', 'questions' => 10, 'type' => 'quiz'],
                ]
            ],
            [
                'title' => 'Advanced Tea Practices',
                'lessons' => 5,
                'duration' => '1 hr 30 min',
                'completed' => 0,
                'items' => [
                    ['title' => 'Herbal Blends', 'duration' => '14:30', 'type' => 'video'],
                    ['title' => 'Natural Support', 'duration' => '16:45', 'type' => 'video'],
                    ['title' => 'Final Assessment', 'questions' => 15, 'type' => 'quiz'],
                ]
            ],
        ]
    ],
    [
        'title' => 'Gua Sha Tension Release',
        'instructor' => 'Emily Stone',
        'category' => 'SELF-CARE',
        'image' => 'https://images.unsplash.com/photo-1544367567-0f2fcb009e0b?w=600',
        'duration' => '7:45',
        'difficulty' => 'Beginner',
        'series' => 'Embodied Recovery',
        'premium' => true,
        'description' => 'Learn the ancient practice of Gua Sha for releasing tension.',
        'full_description' => 'Learn the ancient practice of Gua Sha for releasing tension and promoting circulation.',
        'rating' => 4.8,
        'reviews' => 334,
        'students' => 1920,
        'total_hours' => '6 hours',
        'language' => 'English',
        'instructor_title' => 'Certified Stress Management Coach',
        'instructor_image' => 'https://images.unsplash.com/photo-1438761681033-6461ffad8d80?w=100&h=100&fit=crop',
        'price' => 38,
        'original_price' => 76,
        'lessons' => 17,
        'sections' => 3,
        'curriculum' => [
            [
                'title' => 'Gua Sha Introduction',
                'lessons' => 6,
                'duration' => '2 hr',
                'completed' => 0,
                'items' => [
                    ['title' => 'Introduction to Gua Sha', 'duration' => '15:30', 'type' => 'video'],
                    ['title' => 'Ancient Practice Basics', 'duration' => '20:45', 'type' => 'video'],
                    ['title' => 'Tension Release Techniques', 'duration' => '18:20', 'type' => 'video'],
                    ['title' => 'Promoting Circulation', 'duration' => '22:15', 'type' => 'video'],
                    ['title' => 'Module Quiz', 'questions' => 10, 'type' => 'quiz'],
                ]
            ],
            [
                'title' => 'Advanced Gua Sha',
                'lessons' => 6,
                'duration' => '2 hr',
                'completed' => 0,
                'items' => [
                    ['title' => 'Advanced Techniques', 'duration' => '19:30', 'type' => 'video'],
                    ['title' => 'Full Body Practice', 'duration' => '24:45', 'type' => 'video'],
                    ['title' => 'Tension Management', 'duration' => '20:20', 'type' => 'video'],
                    ['title' => 'Module Quiz', 'questions' => 10, 'type' => 'quiz'],
                ]
            ],
            [
                'title' => 'Mastery & Integration',
                'lessons' => 5,
                'duration' => '2 hr',
                'completed' => 0,
                'items' => [
                    ['title' => 'Creating Your Routine', 'duration' => '18:30', 'type' => 'video'],
                    ['title' => 'Long-term Practice', 'duration' => '20:45', 'type' => 'video'],
                    ['title' => 'Final Assessment', 'questions' => 15, 'type' => 'quiz'],
                ]
            ],
        ]
    ],
    [
        'title' => 'How To Nourish Your Microbiome',
        'instructor' => 'Dr. Amy Shah',
        'category' => 'NUTRITION',
        'image' => 'https://images.unsplash.com/photo-1512621776951-a57141f2eefd?w=600',
        'duration' => '3:18',
        'difficulty' => 'Beginner',
        'series' => '7 Days to Gut Health',
        'premium' => true,
        'description' => 'Learn how to nourish your gut microbiome for optimal health.',
        'full_description' => 'Learn how to nourish your gut microbiome for optimal health and wellness with expert guidance.',
        'rating' => 4.9,
        'reviews' => 512,
        'students' => 2890,
        'total_hours' => '9 hours',
        'language' => 'English',
        'instructor_title' => 'MD, Integrative Medicine',
        'instructor_image' => 'https://images.unsplash.com/photo-1559839734-2b71ea197ec2?w=100&h=100&fit=crop',
        'price' => 55,
        'original_price' => 110,
        'lessons' => 22,
        'sections' => 5,
        'curriculum' => [
            [
                'title' => 'Understanding Your Microbiome',
                'lessons' => 5,
                'duration' => '2 hr',
                'completed' => 0,
                'items' => [
                    ['title' => 'Introduction to Microbiome', 'duration' => '18:30', 'type' => 'video'],
                    ['title' => 'Gut Health Basics', 'duration' => '22:45', 'type' => 'video'],
                    ['title' => 'Microbiome & Health', 'duration' => '20:20', 'type' => 'video'],
                    ['title' => 'Nourishing Fundamentals', 'duration' => '24:15', 'type' => 'video'],
                    ['title' => 'Module Quiz', 'questions' => 10, 'type' => 'quiz'],
                ]
            ],
            [
                'title' => 'Nutrition for Microbiome',
                'lessons' => 5,
                'duration' => '2 hr 15 min',
                'completed' => 0,
                'items' => [
                    ['title' => 'Probiotic Foods', 'duration' => '19:30', 'type' => 'video'],
                    ['title' => 'Prebiotic Foods', 'duration' => '24:45', 'type' => 'video'],
                    ['title' => 'Fiber & Microbiome', 'duration' => '22:20', 'type' => 'video'],
                    ['title' => 'Fermented Foods', 'duration' => '25:15', 'type' => 'video'],
                    ['title' => 'Module Quiz', 'questions' => 10, 'type' => 'quiz'],
                ]
            ],
            [
                'title' => 'Advanced Nourishment',
                'lessons' => 4,
                'duration' => '1 hr 45 min',
                'completed' => 0,
                'items' => [
                    ['title' => 'Optimal Health Strategies', 'duration' => '18:30', 'type' => 'video'],
                    ['title' => 'Expert Guidance', 'duration' => '20:45', 'type' => 'video'],
                    ['title' => 'Wellness Integration', 'duration' => '17:20', 'type' => 'video'],
                    ['title' => 'Module Quiz', 'questions' => 10, 'type' => 'quiz'],
                ]
            ],
            [
                'title' => 'Creating Your Plan',
                'lessons' => 4,
                'duration' => '1 hr 45 min',
                'completed' => 0,
                'items' => [
                    ['title' => 'Personalized Nutrition Plan', 'duration' => '19:30', 'type' => 'video'],
                    ['title' => 'Long-term Maintenance', 'duration' => '21:45', 'type' => 'video'],
                    ['title' => 'Module Quiz', 'questions' => 10, 'type' => 'quiz'],
                ]
            ],
            [
                'title' => 'Mastery & Integration',
                'lessons' => 4,
                'duration' => '1 hr 45 min',
                'completed' => 0,
                'items' => [
                    ['title' => 'Advanced Techniques', 'duration' => '18:30', 'type' => 'video'],
                    ['title' => 'Sustaining Health', 'duration' => '20:45', 'type' => 'video'],
                    ['title' => 'Final Assessment', 'questions' => 15, 'type' => 'quiz'],
                ]
            ],
        ]
    ],
    [
        'title' => 'Full Body Light Weights',
        'instructor' => 'Laura Chen',
        'category' => 'STRENGTH',
        'image' => 'https://images.unsplash.com/photo-1518611012118-696072aa579a?w=600&h=400&fit=crop',
        'duration' => '22:15',
        'difficulty' => 'Moderate',
        'series' => '',
        'premium' => true,
        'description' => 'A comprehensive full-body workout using light weights.',
        'full_description' => 'A comprehensive full-body workout using light weights to build strength and endurance. Perfect for all fitness levels looking to tone and strengthen.',
        'rating' => 4.8,
        'reviews' => 298,
        'students' => 1750,
        'total_hours' => '7 hours',
        'language' => 'English',
        'instructor_title' => 'Certified Fitness Instructor',
        'instructor_image' => 'https://images.unsplash.com/photo-1494790108377-be9c29b29330?w=100&h=100&fit=crop',
        'price' => 45,
        'original_price' => 90,
        'lessons' => 18,
        'sections' => 4,
        'curriculum' => [
            [
                'title' => 'Introduction to Light Weights',
                'lessons' => 5,
                'duration' => '1 hr 45 min',
                'completed' => 0,
                'items' => [
                    ['title' => 'Welcome to Full Body Training', 'duration' => '10:30', 'type' => 'video'],
                    ['title' => 'Equipment Guide', 'duration' => '15:45', 'type' => 'video'],
                    ['title' => 'Form & Technique', 'duration' => '20:20', 'type' => 'video'],
                    ['title' => 'Safety Basics', 'duration' => '18:15', 'type' => 'video'],
                    ['title' => 'Module Quiz', 'questions' => 10, 'type' => 'quiz'],
                ]
            ],
            [
                'title' => 'Upper Body Training',
                'lessons' => 4,
                'duration' => '1 hr 30 min',
                'completed' => 0,
                'items' => [
                    ['title' => 'Arm Exercises', 'duration' => '18:30', 'type' => 'video'],
                    ['title' => 'Shoulder Workouts', 'duration' => '22:45', 'type' => 'video'],
                    ['title' => 'Back Strengthening', 'duration' => '20:20', 'type' => 'video'],
                    ['title' => 'Module Quiz', 'questions' => 10, 'type' => 'quiz'],
                ]
            ],
            [
                'title' => 'Lower Body Training',
                'lessons' => 5,
                'duration' => '2 hr',
                'completed' => 0,
                'items' => [
                    ['title' => 'Leg Exercises', 'duration' => '19:30', 'type' => 'video'],
                    ['title' => 'Glute Workouts', 'duration' => '24:45', 'type' => 'video'],
                    ['title' => 'Core Strengthening', 'duration' => '22:20', 'type' => 'video'],
                    ['title' => 'Module Quiz', 'questions' => 10, 'type' => 'quiz'],
                ]
            ],
            [
                'title' => 'Full Body Integration',
                'lessons' => 4,
                'duration' => '1 hr 45 min',
                'completed' => 0,
                'items' => [
                    ['title' => 'Combined Workouts', 'duration' => '18:30', 'type' => 'video'],
                    ['title' => 'Progressive Training', 'duration' => '20:45', 'type' => 'video'],
                    ['title' => 'Final Assessment', 'questions' => 15, 'type' => 'quiz'],
                ]
            ],
        ]
    ],
    [
        'title' => 'Banded Booty Work',
        'instructor' => 'Laura Chen',
        'category' => 'STRENGTH',
        'image' => 'https://images.unsplash.com/photo-1571019613454-1cb2f99b2d8b?w=600&h=400&fit=crop',
        'duration' => '11:06',
        'difficulty' => 'Moderate',
        'series' => '',
        'premium' => true,
        'description' => 'Target your glutes with resistance bands.',
        'full_description' => 'Target your glutes with resistance bands in this focused workout. Build strength and shape in your lower body with effective band exercises.',
        'rating' => 4.7,
        'reviews' => 245,
        'students' => 1420,
        'total_hours' => '5 hours',
        'language' => 'English',
        'instructor_title' => 'Certified Fitness Instructor',
        'instructor_image' => 'https://images.unsplash.com/photo-1494790108377-be9c29b29330?w=100&h=100&fit=crop',
        'price' => 38,
        'original_price' => 76,
        'lessons' => 15,
        'sections' => 3,
        'curriculum' => [
            [
                'title' => 'Resistance Band Basics',
                'lessons' => 5,
                'duration' => '1 hr 30 min',
                'completed' => 0,
                'items' => [
                    ['title' => 'Introduction to Resistance Bands', 'duration' => '12:30', 'type' => 'video'],
                    ['title' => 'Band Selection & Setup', 'duration' => '15:45', 'type' => 'video'],
                    ['title' => 'Basic Glute Exercises', 'duration' => '18:20', 'type' => 'video'],
                    ['title' => 'Form & Technique', 'duration' => '20:15', 'type' => 'video'],
                    ['title' => 'Module Quiz', 'questions' => 10, 'type' => 'quiz'],
                ]
            ],
            [
                'title' => 'Advanced Booty Work',
                'lessons' => 5,
                'duration' => '1 hr 45 min',
                'completed' => 0,
                'items' => [
                    ['title' => 'Advanced Glute Exercises', 'duration' => '19:30', 'type' => 'video'],
                    ['title' => 'Targeted Workouts', 'duration' => '22:45', 'type' => 'video'],
                    ['title' => 'Strength Building', 'duration' => '20:20', 'type' => 'video'],
                    ['title' => 'Module Quiz', 'questions' => 10, 'type' => 'quiz'],
                ]
            ],
            [
                'title' => 'Shape & Tone',
                'lessons' => 5,
                'duration' => '1 hr 45 min',
                'completed' => 0,
                'items' => [
                    ['title' => 'Shaping Techniques', 'duration' => '18:30', 'type' => 'video'],
                    ['title' => 'Toning Workouts', 'duration' => '20:45', 'type' => 'video'],
                    ['title' => 'Final Assessment', 'questions' => 15, 'type' => 'quiz'],
                ]
            ],
        ]
    ],
    [
        'title' => 'Quick Core Crunch',
        'instructor' => 'Laura Chen',
        'category' => 'STRENGTH',
        'image' => 'https://images.unsplash.com/photo-1544367567-0f2fcb009e0b?w=600&h=400&fit=crop',
        'duration' => '14:53',
        'difficulty' => 'Beginner',
        'series' => 'Glow & Go',
        'premium' => true,
        'description' => 'A quick and effective core workout.',
        'full_description' => 'A quick and effective core workout that targets your abs and strengthens your entire midsection. Perfect for a quick energy boost.',
        'rating' => 4.6,
        'reviews' => 198,
        'students' => 1150,
        'total_hours' => '4 hours',
        'language' => 'English',
        'instructor_title' => 'Certified Fitness Instructor',
        'instructor_image' => 'https://images.unsplash.com/photo-1494790108377-be9c29b29330?w=100&h=100&fit=crop',
        'price' => 32,
        'original_price' => 64,
        'lessons' => 12,
        'sections' => 2,
        'curriculum' => [
            [
                'title' => 'Core Fundamentals',
                'lessons' => 6,
                'duration' => '2 hr',
                'completed' => 0,
                'items' => [
                    ['title' => 'Introduction to Core Training', 'duration' => '12:30', 'type' => 'video'],
                    ['title' => 'Basic Crunches', 'duration' => '15:45', 'type' => 'video'],
                    ['title' => 'Core Strengthening', 'duration' => '18:20', 'type' => 'video'],
                    ['title' => 'Abdominal Exercises', 'duration' => '20:15', 'type' => 'video'],
                    ['title' => 'Module Quiz', 'questions' => 10, 'type' => 'quiz'],
                ]
            ],
            [
                'title' => 'Advanced Core Work',
                'lessons' => 6,
                'duration' => '2 hr',
                'completed' => 0,
                'items' => [
                    ['title' => 'Advanced Techniques', 'duration' => '18:30', 'type' => 'video'],
                    ['title' => 'Quick Workouts', 'duration' => '20:45', 'type' => 'video'],
                    ['title' => 'Final Assessment', 'questions' => 15, 'type' => 'quiz'],
                ]
            ],
        ]
    ],
    [
        'title' => 'Rapid Booty Burnout',
        'instructor' => 'Laura Chen',
        'category' => 'STRENGTH',
        'image' => 'https://images.unsplash.com/photo-1506126613408-eca07ce68773?w=600&h=400&fit=crop',
        'duration' => '17:11',
        'difficulty' => 'Beginner',
        'series' => 'Glow & Go',
        'premium' => true,
        'description' => 'An intense glute-focused workout.',
        'full_description' => 'An intense glute-focused workout designed to burn and build. Challenge yourself with this high-energy lower body session.',
        'rating' => 4.7,
        'reviews' => 267,
        'students' => 1580,
        'total_hours' => '5 hours',
        'language' => 'English',
        'instructor_title' => 'Certified Fitness Instructor',
        'instructor_image' => 'https://images.unsplash.com/photo-1494790108377-be9c29b29330?w=100&h=100&fit=crop',
        'price' => 36,
        'original_price' => 72,
        'lessons' => 14,
        'sections' => 3,
        'curriculum' => [
            [
                'title' => 'Booty Burn Basics',
                'lessons' => 5,
                'duration' => '1 hr 45 min',
                'completed' => 0,
                'items' => [
                    ['title' => 'Introduction to Booty Training', 'duration' => '12:30', 'type' => 'video'],
                    ['title' => 'Basic Glute Exercises', 'duration' => '18:45', 'type' => 'video'],
                    ['title' => 'Burn Techniques', 'duration' => '15:20', 'type' => 'video'],
                    ['title' => 'Module Quiz', 'questions' => 10, 'type' => 'quiz'],
                ]
            ],
            [
                'title' => 'Intense Workouts',
                'lessons' => 5,
                'duration' => '1 hr 45 min',
                'completed' => 0,
                'items' => [
                    ['title' => 'High-Energy Sessions', 'duration' => '19:30', 'type' => 'video'],
                    ['title' => 'Building Strength', 'duration' => '22:45', 'type' => 'video'],
                    ['title' => 'Module Quiz', 'questions' => 10, 'type' => 'quiz'],
                ]
            ],
            [
                'title' => 'Lower Body Mastery',
                'lessons' => 4,
                'duration' => '1 hr 30 min',
                'completed' => 0,
                'items' => [
                    ['title' => 'Advanced Techniques', 'duration' => '18:30', 'type' => 'video'],
                    ['title' => 'Final Assessment', 'questions' => 15, 'type' => 'quiz'],
                ]
            ],
        ]
    ],
    [
        'title' => 'Upper Body On the Go',
        'instructor' => 'Laura Chen',
        'category' => 'STRENGTH',
        'image' => 'https://images.unsplash.com/photo-1571019613454-1cb2f99b2d8b?w=600&h=400&fit=crop',
        'duration' => '18:24',
        'difficulty' => 'Beginner',
        'series' => 'Glow & Go',
        'premium' => true,
        'description' => 'A portable upper body workout you can do anywhere.',
        'full_description' => 'A portable upper body workout you can do anywhere. Build strength in your arms, shoulders, and back with bodyweight exercises.',
        'rating' => 4.6,
        'reviews' => 223,
        'students' => 1320,
        'total_hours' => '4 hours',
        'language' => 'English',
        'instructor_title' => 'Certified Fitness Instructor',
        'instructor_image' => 'https://images.unsplash.com/photo-1494790108377-be9c29b29330?w=100&h=100&fit=crop',
        'price' => 33,
        'original_price' => 66,
        'lessons' => 13,
        'sections' => 2,
        'curriculum' => [
            [
                'title' => 'Portable Workout Basics',
                'lessons' => 7,
                'duration' => '2 hr',
                'completed' => 0,
                'items' => [
                    ['title' => 'Introduction to Portable Workouts', 'duration' => '12:30', 'type' => 'video'],
                    ['title' => 'Bodyweight Exercises', 'duration' => '18:45', 'type' => 'video'],
                    ['title' => 'Arm Strengthening', 'duration' => '15:20', 'type' => 'video'],
                    ['title' => 'Shoulder Workouts', 'duration' => '20:15', 'type' => 'video'],
                    ['title' => 'Module Quiz', 'questions' => 10, 'type' => 'quiz'],
                ]
            ],
            [
                'title' => 'On the Go Training',
                'lessons' => 6,
                'duration' => '2 hr',
                'completed' => 0,
                'items' => [
                    ['title' => 'Anywhere Workouts', 'duration' => '18:30', 'type' => 'video'],
                    ['title' => 'Back Strengthening', 'duration' => '20:45', 'type' => 'video'],
                    ['title' => 'Final Assessment', 'questions' => 15, 'type' => 'quiz'],
                ]
            ],
        ]
    ],
    [
        'title' => 'Full Body Express',
        'instructor' => 'Laura Chen',
        'category' => 'STRENGTH',
        'image' => 'https://images.unsplash.com/photo-1544367567-0f2fcb009e0b?w=600&h=400&fit=crop',
        'duration' => '17:55',
        'difficulty' => 'Beginner',
        'series' => 'Glow & Go',
        'premium' => true,
        'description' => 'A complete full-body workout in under 20 minutes.',
        'full_description' => 'A complete full-body workout in under 20 minutes. Maximize your time with this efficient and effective express session.',
        'rating' => 4.7,
        'reviews' => 289,
        'students' => 1680,
        'total_hours' => '5 hours',
        'language' => 'English',
        'instructor_title' => 'Certified Fitness Instructor',
        'instructor_image' => 'https://images.unsplash.com/photo-1494790108377-be9c29b29330?w=100&h=100&fit=crop',
        'price' => 37,
        'original_price' => 74,
        'lessons' => 15,
        'sections' => 3,
        'curriculum' => [
            [
                'title' => 'Express Workout Basics',
                'lessons' => 5,
                'duration' => '1 hr 45 min',
                'completed' => 0,
                'items' => [
                    ['title' => 'Introduction to Express Workouts', 'duration' => '12:30', 'type' => 'video'],
                    ['title' => 'Time-Efficient Training', 'duration' => '18:45', 'type' => 'video'],
                    ['title' => 'Full Body Basics', 'duration' => '15:20', 'type' => 'video'],
                    ['title' => 'Module Quiz', 'questions' => 10, 'type' => 'quiz'],
                ]
            ],
            [
                'title' => 'Efficient Sessions',
                'lessons' => 5,
                'duration' => '1 hr 45 min',
                'completed' => 0,
                'items' => [
                    ['title' => 'Maximizing Your Time', 'duration' => '19:30', 'type' => 'video'],
                    ['title' => 'Effective Exercises', 'duration' => '22:45', 'type' => 'video'],
                    ['title' => 'Module Quiz', 'questions' => 10, 'type' => 'quiz'],
                ]
            ],
            [
                'title' => 'Complete Training',
                'lessons' => 5,
                'duration' => '1 hr 30 min',
                'completed' => 0,
                'items' => [
                    ['title' => 'Full Body Integration', 'duration' => '18:30', 'type' => 'video'],
                    ['title' => 'Final Assessment', 'questions' => 15, 'type' => 'quiz'],
                ]
            ],
        ]
    ],
];

// Find course by slug
$course = null;
foreach ($all_courses as $c) {
    $course_title_slug = sanitize_title($c['title']);
    if ($course_title_slug === $course_slug) {
        $course = $c;
        break;
    }
}

// If course not found, redirect to courses page
if (!$course) {
    wp_redirect(home_url('/courses/'));
    exit;
}

$course_title = $course['title'];
$course_image = $course['image'];
$course_instructor = $course['instructor'];
$course_category = $course['category'];
$course_duration = $course['duration'];
$course_difficulty = $course['difficulty'];
$course_description = $course['full_description'] ?? $course['description'] ?? '';
$course_rating = $course['rating'] ?? 4.9;
$course_reviews = $course['reviews'] ?? 0;
$course_students = $course['students'] ?? 0;
$course_total_hours = $course['total_hours'] ?? '8 hours';
$course_language = $course['language'] ?? 'English';
$instructor_title = $course['instructor_title'] ?? 'Certified Instructor';
$instructor_image = $course['instructor_image'] ?? 'https://images.unsplash.com/photo-1494790108377-be9c29b29330?w=100&h=100&fit=crop';
$course_price = $course['price'] ?? 49;
$course_original_price = $course['original_price'] ?? 99;
$course_lessons = $course['lessons'] ?? 20;
$course_sections = $course['sections'] ?? 4;
$course_curriculum = $course['curriculum'] ?? [];
$total_completed = array_sum(array_column($course_curriculum, 'completed'));
$progress_percentage = $course_lessons > 0 ? round(($total_completed / $course_lessons) * 100) : 0;
$progress_width = $course_lessons > 0 ? ($total_completed / $course_lessons) * 100 : 0;
?>

<div class="min-h-screen bg-background" style="padding-top: 90px; background-color: #F6F6F1;">
    <!-- Main Content -->
    <section class="py-8 md:py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid lg:grid-cols-3 gap-8 lg:gap-12">
                <!-- Left Column - Main Content -->
                <div class="lg:col-span-2">
                    <!-- Back Link -->
                    <a href="<?php echo esc_url(home_url('/courses/')); ?>" class="inline-flex items-center gap-2 text-sm font-medium mb-8 hover:gap-3 transition-all group" style="font-family: 'Inter', sans-serif; color: rgb(74, 56, 54); text-decoration: none;">
                        <svg class="w-4 h-4 transition-transform group-hover:-translate-x-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                        </svg>
                        <span>Back to Courses</span>
                    </a>

                    <!-- Category & Difficulty Badges -->
                    <div class="flex items-center gap-3 mb-4">
                        <span class="px-3 py-1 rounded-full text-xs font-semibold uppercase tracking-wide" style="font-family: 'Inter', sans-serif; background-color: #909A78; color: white;">
                            <?php echo esc_html($course_category); ?>
                        </span>
                        <span class="px-3 py-1 rounded-full text-xs font-semibold uppercase tracking-wide bg-gray-200" style="font-family: 'Inter', sans-serif; color: rgb(74, 56, 54);">
                            <?php echo esc_html($course_difficulty); ?>
                        </span>
                    </div>

                    <!-- Course Title -->
                    <h1 class="mb-3" style="font-family: 'Playfair Display', Georgia, serif; font-weight: 700; font-size: 42px; line-height: 50px; color: rgb(74, 56, 54);">
                        <?php echo esc_html($course_title); ?>
                    </h1>

                    <!-- Course Description -->
                    <p class="text-lg mb-6" style="font-family: 'Inter', sans-serif; color: rgb(74, 56, 54); opacity: 0.8;">
                        <?php echo esc_html($course_description); ?>
                    </p>

                    <!-- Course Stats -->
                    <div class="flex items-center gap-6 mb-6 flex-wrap">
                        <div class="flex items-center gap-2">
                            <svg class="w-5 h-5 text-yellow-500" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path>
                            </svg>
                            <span class="text-sm font-medium" style="font-family: 'Inter', sans-serif; color: rgb(74, 56, 54);">
                                <?php echo esc_html($course_rating); ?> (<?php echo esc_html($course_reviews); ?> reviews)
                            </span>
                        </div>
                        <div class="flex items-center gap-2">
                            <svg class="w-5 h-5 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path>
                            </svg>
                            <span class="text-sm font-medium" style="font-family: 'Inter', sans-serif; color: rgb(74, 56, 54);">
                                <?php echo number_format($course_students); ?> students
                            </span>
                        </div>
                        <div class="flex items-center gap-2">
                            <svg class="w-5 h-5 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                            <span class="text-sm font-medium" style="font-family: 'Inter', sans-serif; color: rgb(74, 56, 54);">
                                <?php echo esc_html($course_total_hours); ?>
                            </span>
                        </div>
                        <div class="flex items-center gap-2">
                            <svg class="w-5 h-5 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                            <span class="text-sm font-medium" style="font-family: 'Inter', sans-serif; color: rgb(74, 56, 54);">
                                <?php echo esc_html($course_language); ?>
                            </span>
                        </div>
                    </div>

                    <!-- Instructor Info -->
                    <div class="flex items-center gap-3 mb-8">
                        <div class="w-12 h-12 rounded-full overflow-hidden bg-gray-200 flex items-center justify-center flex-shrink-0" style="background-color: #909A78;">
                            <?php 
                            $initials = '';
                            $name_parts = explode(' ', $course_instructor);
                            foreach ($name_parts as $part) {
                                $initials .= strtoupper(substr($part, 0, 1));
                            }
                            ?>
                            <span class="text-white font-semibold text-sm" style="font-family: 'Inter', sans-serif;">
                                <?php echo esc_html($initials); ?>
                            </span>
                        </div>
                        <div>
                            <p class="font-semibold text-base" style="font-family: 'Inter', sans-serif; color: rgb(74, 56, 54);">
                                <?php echo esc_html($course_instructor); ?>
                            </p>
                            <p class="text-sm" style="font-family: 'Inter', sans-serif; color: rgb(74, 56, 54); opacity: 0.7;">
                                <?php echo esc_html($instructor_title); ?>
                            </p>
                        </div>
                    </div>

                    <!-- Intro Video Player (Free Preview) -->
                    <div class="mb-8">
                        <div class="relative aspect-video bg-black rounded-lg overflow-hidden group cursor-pointer" id="intro-video-container">
                            <video id="intro-video" class="w-full h-full object-cover" poster="<?php echo esc_url($course_image); ?>" controls>
                                <source src="https://commondatastorage.googleapis.com/gtv-videos-bucket/sample/BigBuckBunny.mp4" type="video/mp4">
                                Your browser does not support the video tag.
                            </video>
                            <div id="intro-video-overlay" class="absolute inset-0 flex items-center justify-center bg-black/20 group-hover:bg-black/30 transition-colors cursor-pointer">
                                <div class="w-20 h-20 rounded-full bg-white flex items-center justify-center group-hover:scale-105 transition-transform">
                                    <svg class="w-10 h-10 ml-1" fill="currentColor" viewBox="0 0 24 24" style="color: rgb(74, 56, 54);">
                                        <path d="M8 5v14l11-7z"></path>
                                    </svg>
                                </div>
                            </div>
                            <div class="absolute top-4 left-4 px-3 py-1 rounded bg-green-500 text-white text-xs font-semibold uppercase" style="font-family: 'Inter', sans-serif;">
                                Free Preview
                            </div>
                            <button class="absolute bottom-4 left-4 px-4 py-2 rounded bg-white text-sm font-medium hover:bg-gray-50 transition-colors" style="font-family: 'Inter', sans-serif; color: rgb(74, 56, 54);" id="play-intro-video">
                                Click to Play Preview
                            </button>
                        </div>
                        <?php if (!is_user_logged_in()) : ?>
                            <div class="mt-4 p-4 bg-yellow-50 border border-yellow-200 rounded-lg">
                                <p class="text-sm" style="font-family: 'Inter', sans-serif; color: rgb(74, 56, 54);">
                                    <strong>Want to access all course content?</strong> 
                                    <a href="<?php echo esc_url(home_url('/register/')); ?>" class="text-primary underline font-semibold" style="color: #909A78;">Sign up</a> or 
                                    <a href="<?php echo esc_url(home_url('/login/')); ?>" class="text-primary underline font-semibold" style="color: #909A78;">log in</a> to unlock all videos and track your progress.
                                </p>
                            </div>
                        <?php endif; ?>
                    </div>

                    <!-- Tabs -->
                    <div class="border-b border-gray-200 mb-6">
                        <nav class="-mb-px flex gap-8 overflow-x-auto" aria-label="Tabs">
                            <a href="#" class="tab-button active-tab whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm cursor-pointer" data-tab="curriculum" style="font-family: 'Inter', sans-serif; border-color: rgb(74, 56, 54); color: rgb(74, 56, 54); background-color: rgba(74, 56, 54, 0.05); text-decoration: none;">
                                Curriculum
                            </a>
                            <a href="#" class="tab-button whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm hover:bg-gray-50 transition-colors cursor-pointer" data-tab="overview" style="font-family: 'Inter', sans-serif; border-color: transparent; color: rgb(74, 56, 54); opacity: 0.7; text-decoration: none;">
                                Overview
                            </a>
                            <a href="#" class="tab-button whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm hover:bg-gray-50 transition-colors cursor-pointer" data-tab="instructor" style="font-family: 'Inter', sans-serif; border-color: transparent; color: rgb(74, 56, 54); opacity: 0.7; text-decoration: none;">
                                Instructor
                            </a>
                            <a href="#" class="tab-button whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm hover:bg-gray-50 transition-colors cursor-pointer" data-tab="reviews" style="font-family: 'Inter', sans-serif; border-color: transparent; color: rgb(74, 56, 54); opacity: 0.7; text-decoration: none;">
                                Reviews
                            </a>
                        </nav>
                    </div>

                    <!-- Tab Content -->
                    <div id="tab-content-curriculum" class="tab-content active-content">
                        <div class="mb-6 flex items-center justify-between">
                            <div>
                                <h3 class="text-lg font-semibold mb-1" style="font-family: 'Inter', sans-serif; color: rgb(74, 56, 54);">
                                    Course Curriculum
                                </h3>
                                <p class="text-sm" style="font-family: 'Inter', sans-serif; color: rgb(74, 56, 54); opacity: 0.7;">
                                    <?php echo esc_html($course_sections); ?> sections • <?php echo esc_html($course_lessons); ?> lessons • <?php echo esc_html($course_total_hours); ?> total
                                </p>
                            </div>
                            <button id="expand-all-curriculum" class="text-sm font-medium hover:underline" style="font-family: 'Inter', sans-serif; color: rgb(74, 56, 54);">
                                Expand All
                            </button>
                        </div>

                        <div class="space-y-4">
                            <?php foreach ($course_curriculum as $index => $section) : 
                                $is_expanded = ($index === 0); // First section expanded by default
                            ?>
                                <div class="border border-gray-200 rounded-lg overflow-hidden bg-white">
                                    <button class="w-full flex items-center justify-between p-4 bg-white hover:bg-gray-50 transition-colors curriculum-section-toggle" data-section="<?php echo $index; ?>">
                                        <div class="flex-1 text-left">
                                            <h4 class="font-semibold text-sm mb-1" style="font-family: 'Inter', sans-serif; color: rgb(74, 56, 54);">
                                                <?php echo esc_html($section['title']); ?>
                                            </h4>
                                            <p class="text-xs" style="font-family: 'Inter', sans-serif; color: rgb(74, 56, 54); opacity: 0.7;">
                                                <?php echo esc_html($section['lessons']); ?> lessons • <?php echo esc_html($section['duration']); ?>
                                            </p>
                                        </div>
                                        <div class="flex items-center gap-4">
                                            <span class="text-sm font-medium" style="font-family: 'Inter', sans-serif; color: rgb(74, 56, 54);">
                                                <?php echo esc_html($section['completed']); ?>/<?php echo esc_html($section['lessons']); ?>
                                            </span>
                                            <svg class="w-5 h-5 transition-transform duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24" style="color: rgb(74, 56, 54); <?php echo $is_expanded ? 'transform: rotate(180deg);' : ''; ?>">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                                            </svg>
                                        </div>
                                    </button>
                                    <div class="curriculum-section-content <?php echo $is_expanded ? '' : 'hidden'; ?> border-t border-gray-200 bg-white">
                                        <div class="p-4 space-y-3">
                                            <?php foreach ($section['items'] as $itemIndex => $item) : 
                                                $is_completed = $itemIndex < $section['completed'];
                                                $is_locked = !is_user_logged_in() && !$is_completed;
                                            ?>
                                                <div class="flex items-center gap-3 <?php echo $is_locked ? 'opacity-60' : ''; ?>">
                                                    <?php if ($item['type'] === 'video') : ?>
                                                        <?php if ($is_completed) : ?>
                                                            <svg class="w-5 h-5 text-green-600 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                                            </svg>
                                                        <?php elseif ($is_locked) : ?>
                                                            <svg class="w-5 h-5 text-gray-400 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path>
                                                            </svg>
                                                        <?php else : ?>
                                                            <svg class="w-5 h-5 text-gray-400 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z"></path>
                                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                                            </svg>
                                                        <?php endif; ?>
                                                        <span class="flex-1 text-sm <?php echo $is_locked ? 'cursor-not-allowed' : 'cursor-pointer hover:text-primary'; ?>" style="font-family: 'Inter', sans-serif; color: rgb(74, 56, 54);" <?php echo $is_locked ? 'onclick="alert(\'Please login to access this video\'); window.location.href=\'' . esc_url(home_url('/login/?redirect_to=' . urlencode(get_permalink()))) . '\';"' : ''; ?>>
                                                            <?php echo esc_html($item['title']); ?>
                                                            <?php if ($is_locked) : ?>
                                                                <span class="ml-2 text-xs text-gray-500">(Locked)</span>
                                                            <?php endif; ?>
                                                        </span>
                                                        <span class="text-sm" style="font-family: 'Inter', sans-serif; color: rgb(74, 56, 54); opacity: 0.7;">
                                                            <?php echo esc_html($item['duration']); ?>
                                                        </span>
                                                    <?php else : ?>
                                                        <svg class="w-5 h-5 text-gray-400 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
                                                        </svg>
                                                        <span class="flex-1 text-sm" style="font-family: 'Inter', sans-serif; color: rgb(74, 56, 54);">
                                                            <?php echo esc_html($item['title']); ?>
                                                        </span>
                                                        <span class="text-sm" style="font-family: 'Inter', sans-serif; color: rgb(74, 56, 54); opacity: 0.7;">
                                                            <?php echo esc_html($item['questions']); ?> questions
                                                        </span>
                                                    <?php endif; ?>
                                                </div>
                                            <?php endforeach; ?>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>

                    <div id="tab-content-overview" class="tab-content hidden">
                        <div class="prose max-w-none" style="font-family: 'Inter', sans-serif; color: rgb(74, 56, 54);">
                            <p class="text-lg leading-relaxed">
                                <?php echo esc_html($course_description); ?>
                            </p>
                        </div>
                    </div>

                    <div id="tab-content-instructor" class="tab-content hidden">
                        <div class="flex items-start gap-6">
                            <div class="w-24 h-24 rounded-full overflow-hidden bg-gray-200 flex-shrink-0">
                                <img src="<?php echo esc_url($instructor_image); ?>" alt="<?php echo esc_attr($course_instructor); ?>" class="w-full h-full object-cover">
                            </div>
                            <div>
                                <h3 class="text-xl font-semibold mb-2" style="font-family: 'Inter', sans-serif; color: rgb(74, 56, 54);">
                                    <?php echo esc_html($course_instructor); ?>
                                </h3>
                                <p class="text-sm mb-4" style="font-family: 'Inter', sans-serif; color: rgb(74, 56, 54); opacity: 0.7;">
                                    <?php echo esc_html($instructor_title); ?>
                                </p>
                                <p class="text-base leading-relaxed" style="font-family: 'Inter', sans-serif; color: rgb(74, 56, 54);">
                                    Learn from an experienced instructor dedicated to helping you achieve your wellness goals.
                                </p>
                            </div>
                        </div>
                    </div>

                    <div id="tab-content-reviews" class="tab-content hidden">
                        <!-- Reviews Summary -->
                        <div class="mb-6 p-5 bg-gradient-to-br from-gray-50 via-white to-gray-50 rounded-xl border border-gray-200 shadow-sm">
                            <div class="flex flex-col md:flex-row items-start md:items-center justify-between gap-5">
                                <div class="flex items-center gap-4">
                                    <div class="text-center">
                                        <span class="text-5xl font-bold block" style="font-family: 'Playfair Display', Georgia, serif; color: rgb(74, 56, 54);">
                                            <?php echo esc_html($course_rating); ?>
                                        </span>
                                        <div class="flex items-center gap-0.5 mt-1 justify-center">
                                            <?php for ($i = 0; $i < 5; $i++) : ?>
                                                <svg class="w-4 h-4 <?php echo $i < floor($course_rating) ? 'text-yellow-500' : 'text-gray-300'; ?>" fill="currentColor" viewBox="0 0 20 20">
                                                    <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path>
                                                </svg>
                                            <?php endfor; ?>
                                        </div>
                                    </div>
                                    <div class="border-l border-gray-200 pl-4">
                                        <p class="text-base font-semibold mb-1" style="font-family: 'Inter', sans-serif; color: rgb(74, 56, 54);">
                                            Course Rating
                                        </p>
                                        <p class="text-sm" style="font-family: 'Inter', sans-serif; color: rgb(74, 56, 54); opacity: 0.7;">
                                            Based on <?php echo esc_html($course_reviews); ?> student reviews
                                        </p>
                                    </div>
                                </div>
                                <button id="write-review-btn" class="px-6 py-3 rounded-xl font-semibold text-sm transition-all duration-300 hover:opacity-90 hover:shadow-lg hover:-translate-y-0.5" style="background-color: #909A78; color: white; font-family: 'Inter', sans-serif;">
                                    Write a Review
                                </button>
                            </div>
                        </div>

                        <!-- Review Form (Hidden by default) -->
                        <div id="review-form" class="hidden mb-6 p-6 bg-white rounded-xl border border-gray-200 shadow-sm">
                            <h3 class="text-lg font-bold mb-4" style="font-family: 'Inter', sans-serif; color: rgb(74, 56, 54);">
                                Write Your Review
                            </h3>
                            <form id="submit-review-form" class="space-y-4">
                                <div>
                                    <label class="block text-sm font-semibold mb-2" style="font-family: 'Inter', sans-serif; color: rgb(74, 56, 54);">
                                        Rating
                                    </label>
                                    <div class="flex items-center gap-2" id="rating-stars">
                                        <?php for ($i = 1; $i <= 5; $i++) : ?>
                                            <button type="button" class="rating-star w-8 h-8 text-gray-300 hover:text-yellow-400 transition-colors" data-rating="<?php echo $i; ?>">
                                                <svg class="w-full h-full" fill="currentColor" viewBox="0 0 20 20">
                                                    <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path>
                                                </svg>
                                            </button>
                                        <?php endfor; ?>
                                    </div>
                                    <input type="hidden" id="selected-rating" value="0">
                                </div>
                                <div>
                                    <label class="block text-sm font-semibold mb-2" style="font-family: 'Inter', sans-serif; color: rgb(74, 56, 54);">
                                        Your Review
                                    </label>
                                    <textarea id="review-comment" rows="4" class="w-full px-4 py-3 border border-gray-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent transition-all" style="font-family: 'Inter', sans-serif; color: rgb(74, 56, 54);" placeholder="Share your experience with this course..."></textarea>
                                </div>
                                <div class="flex gap-3">
                                    <button type="submit" class="px-6 py-3 rounded-xl font-semibold text-sm transition-all duration-300 hover:opacity-90 hover:shadow-lg" style="background-color: #909A78; color: white; font-family: 'Inter', sans-serif;">
                                        Submit Review
                                    </button>
                                    <button type="button" id="cancel-review" class="px-6 py-3 rounded-xl font-semibold text-sm border border-gray-200 hover:bg-gray-50 transition-colors" style="font-family: 'Inter', sans-serif; color: rgb(74, 56, 54);">
                                        Cancel
                                    </button>
                                </div>
                            </form>
                        </div>

                        <!-- Reviews List -->
                        <div id="reviews-list" class="space-y-4">
                            <?php
                            // Mock reviews data
                            $reviews = [
                                [
                                    'name' => 'Emily Johnson',
                                    'rating' => 5,
                                    'date' => '2 weeks ago',
                                    'comment' => 'This course exceeded my expectations! The instructor explains everything so clearly and the content is well-structured. I\'ve learned so much and can already see improvements in my practice.',
                                    'verified' => true,
                                    'avatar' => 'https://images.unsplash.com/photo-1494790108377-be9c29b29330?w=100&h=100&fit=crop',
                                    'helpful' => 12,
                                ],
                                [
                                    'name' => 'Michael Chen',
                                    'rating' => 5,
                                    'date' => '1 month ago',
                                    'comment' => 'Excellent course! The step-by-step approach made it easy to follow along. The downloadable resources are a great bonus. Highly recommend to anyone starting their journey.',
                                    'verified' => true,
                                    'avatar' => 'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?w=100&h=100&fit=crop',
                                    'helpful' => 8,
                                ],
                                [
                                    'name' => 'Sarah Williams',
                                    'rating' => 4,
                                    'date' => '1 month ago',
                                    'comment' => 'Great course overall! The instructor is knowledgeable and engaging. Some sections could use more examples, but the content is solid and well-presented.',
                                    'verified' => false,
                                    'avatar' => 'https://images.unsplash.com/photo-1438761681033-6461ffad8d80?w=100&h=100&fit=crop',
                                    'helpful' => 5,
                                ],
                                [
                                    'name' => 'David Martinez',
                                    'rating' => 5,
                                    'date' => '2 months ago',
                                    'comment' => 'Absolutely fantastic! This course has transformed my understanding. The practical exercises are incredibly helpful and the community support is amazing.',
                                    'verified' => true,
                                    'avatar' => 'https://images.unsplash.com/photo-1506794778202-cad84cf45f1d?w=100&h=100&fit=crop',
                                    'helpful' => 15,
                                ],
                                [
                                    'name' => 'Lisa Anderson',
                                    'rating' => 4,
                                    'date' => '2 months ago',
                                    'comment' => 'Very comprehensive course with excellent content. The instructor explains complex concepts in an easy-to-understand way. Would love to see more advanced topics covered.',
                                    'verified' => true,
                                    'avatar' => 'https://images.unsplash.com/photo-1544005313-94ddf0286df2?w=100&h=100&fit=crop',
                                    'helpful' => 7,
                                ],
                            ];

                            foreach ($reviews as $reviewIndex => $review) :
                            ?>
                                <div class="bg-white rounded-lg border border-gray-200 p-4 hover:shadow-sm transition-shadow">
                                    <div class="flex items-start gap-3">
                                        <!-- Avatar -->
                                        <div class="w-10 h-10 rounded-full overflow-hidden bg-gray-200 flex-shrink-0 ring-2 ring-gray-100">
                                            <img src="<?php echo esc_url($review['avatar']); ?>" alt="<?php echo esc_attr($review['name']); ?>" class="w-full h-full object-cover">
                                        </div>
                                        
                                        <!-- Review Content -->
                                        <div class="flex-1 min-w-0">
                                            <div class="flex items-start justify-between gap-2 mb-2">
                                                <div class="flex-1 min-w-0">
                                                    <div class="flex items-center gap-2 mb-1 flex-wrap">
                                                        <h4 class="font-semibold text-sm" style="font-family: 'Inter', sans-serif; color: rgb(74, 56, 54);">
                                                            <?php echo esc_html($review['name']); ?>
                                                        </h4>
                                                        <?php if ($review['verified']) : ?>
                                                            <span class="px-1.5 py-0.5 rounded text-xs font-medium bg-green-50 text-green-700" style="font-family: 'Inter', sans-serif;">
                                                                ✓ Verified
                                                            </span>
                                                        <?php endif; ?>
                                                    </div>
                                                    <div class="flex items-center gap-2 flex-wrap">
                                                        <div class="flex items-center gap-0.5">
                                                            <?php for ($i = 0; $i < 5; $i++) : ?>
                                                                <svg class="w-3.5 h-3.5 <?php echo $i < $review['rating'] ? 'text-yellow-500' : 'text-gray-300'; ?>" fill="currentColor" viewBox="0 0 20 20">
                                                                    <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path>
                                                                </svg>
                                                            <?php endfor; ?>
                                                        </div>
                                                        <span class="text-xs" style="font-family: 'Inter', sans-serif; color: rgb(74, 56, 54); opacity: 0.6;">
                                                            <?php echo esc_html($review['date']); ?>
                                                        </span>
                                                    </div>
                                                </div>
                                            </div>
                                            <p class="text-sm leading-relaxed mt-2 mb-3" style="font-family: 'Inter', sans-serif; color: rgb(74, 56, 54);">
                                                <?php echo esc_html($review['comment']); ?>
                                            </p>
                                            <div class="flex items-center gap-4">
                                                <button class="helpful-btn text-xs font-medium px-3 py-1 rounded-md hover:bg-gray-100 transition-colors flex items-center gap-1.5" data-review="<?php echo $reviewIndex; ?>" style="font-family: 'Inter', sans-serif; color: rgb(74, 56, 54); opacity: 0.7;">
                                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 10h4.764a2 2 0 011.789 2.894l-3.5 7A2 2 0 0115.263 21h-4.017c-.163 0-.326-.02-.485-.06L7 20m7-10V5a2 2 0 00-2-2h-.095c-.5 0-.905.405-.905.905 0 .714-.211 1.412-.608 2.006L7 11v9m7-10h-2M7 20H5a2 2 0 01-2-2v-6a2 2 0 012-2h2.5"></path>
                                                    </svg>
                                                    <span>Helpful (<span class="helpful-count"><?php echo esc_html($review['helpful']); ?></span>)</span>
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>

                        <!-- Load More Reviews -->
                        <div class="text-center mt-6">
                            <button id="load-more-reviews" class="px-5 py-2.5 rounded-lg border border-gray-200 font-semibold text-sm hover:bg-gray-50 transition-colors" style="font-family: 'Inter', sans-serif; color: rgb(74, 56, 54);">
                                Load More Reviews
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Right Sidebar -->
                <div class="lg:col-span-1">
                    <div class="bg-white rounded-lg border border-gray-200 p-6 sticky top-24">
                        <!-- Pricing -->
                        <div class="mb-6">
                            <div class="flex items-baseline gap-3 mb-2">
                                <span class="text-3xl font-bold" style="font-family: 'Inter', sans-serif; color: rgb(74, 56, 54);">
                                    $<?php echo esc_html($course_price); ?>
                                </span>
                                <span class="text-lg line-through opacity-50" style="font-family: 'Inter', sans-serif; color: rgb(74, 56, 54);">
                                    $<?php echo esc_html($course_original_price); ?>
                                </span>
                                <span class="px-2 py-1 rounded text-xs font-semibold uppercase" style="font-family: 'Inter', sans-serif; background-color: #909A78; color: white;">
                                    <?php echo round((($course_original_price - $course_price) / $course_original_price) * 100); ?>% OFF
                                </span>
                            </div>
                        </div>

                        <!-- Progress -->
                        <div class="mb-6">
                            <div class="flex items-center justify-between mb-3">
                                <span class="text-sm font-semibold" style="font-family: 'Inter', sans-serif; color: rgb(74, 56, 54);">
                                    Your Progress
                                </span>
                                <span class="text-sm font-medium" style="font-family: 'Inter', sans-serif; color: rgb(74, 56, 54); opacity: 0.7;">
                                    <?php echo esc_html($total_completed); ?>/<?php echo esc_html($course_lessons); ?> lessons
                                </span>
                            </div>
                            <div class="w-full h-2.5 rounded-full overflow-hidden" style="background-color: #e5e7eb;">
                                <div class="h-full rounded-full transition-all duration-500" style="width: <?php echo esc_attr(max($progress_width, 0)); ?>%; background-color: #22c55e; min-width: 0;"></div>
                            </div>
                            <p class="text-xs mt-2 text-center font-medium" style="font-family: 'Inter', sans-serif; color: rgb(74, 56, 54); opacity: 0.7;">
                                <?php echo esc_html($progress_percentage); ?>% Complete
                            </p>
                        </div>

                        <!-- Action Buttons -->
                        <div class="space-y-3 mb-6">
                            <?php if (is_user_logged_in()) : ?>
                                <button class="w-full px-6 py-3 rounded-lg font-semibold text-sm transition-all duration-300 hover:opacity-90" style="background-color: #909A78; color: white; font-family: 'Inter', sans-serif;">
                                    Continue Learning
                                </button>
                            <?php else : ?>
                                <a href="<?php echo esc_url(home_url('/register/')); ?>" class="block w-full px-6 py-3 rounded-lg font-semibold text-sm transition-all duration-300 hover:opacity-90 text-center" style="background-color: #909A78; color: white; font-family: 'Inter', sans-serif; text-decoration: none;">
                                    Sign Up to Start
                                </a>
                                <a href="<?php echo esc_url(home_url('/login/?redirect_to=' . urlencode(get_permalink()))); ?>" class="block w-full px-6 py-3 rounded-lg font-semibold text-sm transition-all duration-300 hover:opacity-90 border-2 text-center" style="border-color: #909A78; color: #909A78; font-family: 'Inter', sans-serif; text-decoration: none;">
                                    Login
                                </a>
                            <?php endif; ?>
                            <div class="flex gap-3">
                                <button class="flex-1 px-4 py-2.5 rounded-lg border border-gray-200 font-medium text-sm hover:bg-gray-50 transition-colors" style="font-family: 'Inter', sans-serif; color: rgb(74, 56, 54);">
                                    <svg class="w-5 h-5 mx-auto mb-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path>
                                    </svg>
                                    <span class="text-xs">Wishlist</span>
                                </button>
                                <button class="flex-1 px-4 py-2.5 rounded-lg border border-gray-200 font-medium text-sm hover:bg-gray-50 transition-colors" style="font-family: 'Inter', sans-serif; color: rgb(74, 56, 54);">
                                    <svg class="w-5 h-5 mx-auto mb-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.684 13.342C8.886 12.938 9 12.482 9 12c0-.482-.114-.938-.316-1.342m0 2.684a3 3 0 110-2.684m0 2.684l6.632 3.316m-6.632-6l6.632-3.316m0 0a3 3 0 105.367-2.684 3 3 0 00-5.367 2.684zm0 9.316a3 3 0 105.368 2.684 3 3 0 00-5.368-2.684z"></path>
                                    </svg>
                                    <span class="text-xs">Share</span>
                                </button>
                            </div>
                        </div>

                        <!-- Course Inclusions -->
                        <div class="space-y-3 pt-6 border-t border-gray-200">
                            <div class="flex items-center gap-3">
                                <svg class="w-5 h-5 text-gray-600 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                                <span class="text-sm" style="font-family: 'Inter', sans-serif; color: rgb(74, 56, 54);">
                                    <?php echo esc_html($course_total_hours); ?> of content
                                </span>
                            </div>
                            <div class="flex items-center gap-3">
                                <svg class="w-5 h-5 text-gray-600 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                </svg>
                                <span class="text-sm" style="font-family: 'Inter', sans-serif; color: rgb(74, 56, 54);">
                                    <?php echo esc_html($course_lessons); ?> lessons
                                </span>
                            </div>
                            <div class="flex items-center gap-3">
                                <svg class="w-5 h-5 text-gray-600 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path>
                                </svg>
                                <span class="text-sm" style="font-family: 'Inter', sans-serif; color: rgb(74, 56, 54);">
                                    Downloadable resources
                                </span>
                            </div>
                            <div class="flex items-center gap-3">
                                <svg class="w-5 h-5 text-gray-600 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z"></path>
                                </svg>
                                <span class="text-sm" style="font-family: 'Inter', sans-serif; color: rgb(74, 56, 54);">
                                    Certificate of completion
                                </span>
                            </div>
                            <div class="flex items-center gap-3">
                                <svg class="w-5 h-5 text-gray-600 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                                </svg>
                                <span class="text-sm" style="font-family: 'Inter', sans-serif; color: rgb(74, 56, 54);">
                                    Community access
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Tab functionality
    const tabButtons = document.querySelectorAll('.tab-button');
    const tabContents = document.querySelectorAll('.tab-content');

    tabButtons.forEach(button => {
        button.addEventListener('click', function(e) {
            e.preventDefault();
            
            // Remove active styles from all buttons
            tabButtons.forEach(btn => {
                btn.classList.remove('active-tab');
                btn.style.borderColor = 'transparent';
                btn.style.color = 'rgb(74, 56, 54)';
                btn.style.opacity = '0.7';
                btn.style.backgroundColor = 'transparent';
            });

            // Add active styles to clicked button
            this.classList.add('active-tab');
            this.style.borderColor = 'rgb(74, 56, 54)';
            this.style.color = 'rgb(74, 56, 54)';
            this.style.opacity = '1';
            this.style.backgroundColor = 'rgba(74, 56, 54, 0.05)';

            // Hide all tab contents
            tabContents.forEach(content => {
                content.classList.add('hidden');
                content.classList.remove('active-content');
            });

            // Show corresponding tab content
            const targetTab = this.dataset.tab;
            const targetContent = document.getElementById(`tab-content-${targetTab}`);
            if (targetContent) {
                targetContent.classList.remove('hidden');
                targetContent.classList.add('active-content');
            }
        });
    });

    // Curriculum section toggle
    const curriculumToggles = document.querySelectorAll('.curriculum-section-toggle');
    curriculumToggles.forEach(toggle => {
        toggle.addEventListener('click', function() {
            const content = this.nextElementSibling;
            const icon = this.querySelector('svg');
            
            if (content.classList.contains('hidden')) {
                content.classList.remove('hidden');
                icon.style.transform = 'rotate(180deg)';
            } else {
                content.classList.add('hidden');
                icon.style.transform = 'rotate(0deg)';
            }
        });
    });

    // Expand All Curriculum
    const expandAllBtn = document.getElementById('expand-all-curriculum');
    let allExpanded = false;
    if (expandAllBtn) {
        expandAllBtn.addEventListener('click', function() {
            const contents = document.querySelectorAll('.curriculum-section-content');
            const icons = document.querySelectorAll('.curriculum-section-toggle svg');
            
            if (!allExpanded) {
                contents.forEach(content => content.classList.remove('hidden'));
                icons.forEach(icon => icon.style.transform = 'rotate(180deg)');
                this.textContent = 'Collapse All';
                allExpanded = true;
            } else {
                contents.forEach(content => content.classList.add('hidden'));
                icons.forEach(icon => icon.style.transform = 'rotate(0deg)');
                this.textContent = 'Expand All';
                allExpanded = false;
            }
        });
    }

    // Review Form Functionality
    const writeReviewBtn = document.getElementById('write-review-btn');
    const reviewForm = document.getElementById('review-form');
    const cancelReviewBtn = document.getElementById('cancel-review');
    const ratingStars = document.querySelectorAll('.rating-star');
    const selectedRatingInput = document.getElementById('selected-rating');
    const submitReviewForm = document.getElementById('submit-review-form');

    if (writeReviewBtn && reviewForm) {
        writeReviewBtn.addEventListener('click', function() {
            reviewForm.classList.remove('hidden');
            reviewForm.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
        });
    }

    if (cancelReviewBtn && reviewForm) {
        cancelReviewBtn.addEventListener('click', function() {
            reviewForm.classList.add('hidden');
            selectedRatingInput.value = '0';
            ratingStars.forEach(star => {
                star.classList.remove('text-yellow-500');
                star.classList.add('text-gray-300');
            });
            document.getElementById('review-comment').value = '';
        });
    }

    // Rating Stars Interaction
    if (ratingStars.length > 0) {
        ratingStars.forEach((star, index) => {
            star.addEventListener('click', function() {
                const rating = parseInt(this.dataset.rating);
                selectedRatingInput.value = rating;
                
                ratingStars.forEach((s, i) => {
                    if (i < rating) {
                        s.classList.remove('text-gray-300');
                        s.classList.add('text-yellow-500');
                    } else {
                        s.classList.remove('text-yellow-500');
                        s.classList.add('text-gray-300');
                    }
                });
            });

            star.addEventListener('mouseenter', function() {
                const rating = parseInt(this.dataset.rating);
                ratingStars.forEach((s, i) => {
                    if (i < rating) {
                        s.classList.add('text-yellow-400');
                    }
                });
            });

            star.addEventListener('mouseleave', function() {
                const currentRating = parseInt(selectedRatingInput.value);
                ratingStars.forEach((s, i) => {
                    s.classList.remove('text-yellow-400');
                    if (i < currentRating) {
                        s.classList.add('text-yellow-500');
                    } else {
                        s.classList.add('text-gray-300');
                    }
                });
            });
        });
    }

    // Submit Review
    if (submitReviewForm) {
        submitReviewForm.addEventListener('submit', function(e) {
            e.preventDefault();
            const rating = selectedRatingInput.value;
            const comment = document.getElementById('review-comment').value;

            if (rating === '0') {
                alert('Please select a rating');
                return;
            }

            if (!comment.trim()) {
                alert('Please write a review');
                return;
            }

            // Here you would normally send to server
            alert('Thank you for your review!');
            reviewForm.classList.add('hidden');
            selectedRatingInput.value = '0';
            ratingStars.forEach(star => {
                star.classList.remove('text-yellow-500');
                star.classList.add('text-gray-300');
            });
            document.getElementById('review-comment').value = '';
        });
    }

    // Helpful Button
    const helpfulBtns = document.querySelectorAll('.helpful-btn');
    helpfulBtns.forEach(btn => {
        btn.addEventListener('click', function() {
            const countSpan = this.querySelector('.helpful-count');
            if (countSpan) {
                let count = parseInt(countSpan.textContent);
                count++;
                countSpan.textContent = count;
                this.style.opacity = '1';
                this.style.color = '#909A78';
                this.disabled = true;
            }
        });
    });

    // Load More Reviews
    const loadMoreBtn = document.getElementById('load-more-reviews');
    if (loadMoreBtn) {
        loadMoreBtn.addEventListener('click', function() {
            // Here you would load more reviews from server
            this.textContent = 'No More Reviews';
            this.disabled = true;
            this.style.opacity = '0.5';
        });
    }

    // Intro Video Play Functionality
    const introVideo = document.getElementById('intro-video');
    const introVideoOverlay = document.getElementById('intro-video-overlay');
    const playIntroBtn = document.getElementById('play-intro-video');
    
    if (introVideo && introVideoOverlay && playIntroBtn) {
        function playIntroVideo() {
            introVideoOverlay.style.display = 'none';
            playIntroBtn.style.display = 'none';
            introVideo.play();
        }
        
        introVideoOverlay.addEventListener('click', playIntroVideo);
        playIntroBtn.addEventListener('click', playIntroVideo);
        
        introVideo.addEventListener('play', function() {
            introVideoOverlay.style.display = 'none';
            playIntroBtn.style.display = 'none';
        });
    }
});
</script>

<?php
get_footer();
?>
