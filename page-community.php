<?php
/**
 * Template Name: Community Page
 * 
 * This template displays the community feed page with social media style layout
 *
 * @package NourishLearnEngage
 */

if (!defined('ABSPATH')) {
    exit; // Exit if accessed directly
}

get_header();
?>

<div class="min-h-screen" style="padding-top: 90px; background-color: #F6F6F1;">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
            
            <!-- Left Sidebar -->
            <aside class="hidden lg:block lg:col-span-3">
                <div class="sticky top-28 space-y-6">
                    <!-- User Profile Card -->
                    <div class="bg-white rounded-2xl p-5 border border-gray-200 shadow-sm">
                        <div class="flex items-center gap-3 mb-4">
                            <img 
                                src="https://images.unsplash.com/photo-1494790108377-be9c29b29330?w=60&h=60&fit=crop" 
                                alt="User Avatar"
                                class="w-14 h-14 rounded-full object-cover"
                            >
                            <div>
                                <h3 class="font-semibold text-sm" style="font-family: 'Inter', sans-serif; color: rgb(74, 56, 54);">
                                    Jessica Davis
                                </h3>
                                <p class="text-xs" style="font-family: 'Inter', sans-serif; color: rgb(74, 56, 54); opacity: 0.7;">
                                    Wellness Enthusiast
                                </p>
                            </div>
                        </div>
                        <div class="flex items-center justify-between pt-4 border-t border-gray-100">
                            <div class="text-center">
                                <p class="text-sm font-semibold" style="font-family: 'Inter', sans-serif; color: rgb(74, 56, 54);">23</p>
                                <p class="text-xs" style="font-family: 'Inter', sans-serif; color: rgb(74, 56, 54); opacity: 0.7;">Posts</p>
                            </div>
                            <div class="text-center">
                                <p class="text-sm font-semibold" style="font-family: 'Inter', sans-serif; color: rgb(74, 56, 54);">128</p>
                                <p class="text-xs" style="font-family: 'Inter', sans-serif; color: rgb(74, 56, 54); opacity: 0.7;">Following</p>
                            </div>
                            <div class="text-center">
                                <p class="text-sm font-semibold" style="font-family: 'Inter', sans-serif; color: rgb(74, 56, 54);">80</p>
                                <p class="text-xs" style="font-family: 'Inter', sans-serif; color: rgb(74, 56, 54); opacity: 0.7;">Followers</p>
                            </div>
                        </div>
                    </div>

                    <!-- Navigation -->
                    <div class="bg-white rounded-2xl p-5 border border-gray-200 shadow-sm">
                        <nav class="space-y-2">
                            <a href="#" id="nav-news-feed" class="nav-menu-item flex items-center gap-3 px-3 py-2 rounded-lg text-sm font-medium transition-colors" style="background-color: #909A78; color: white; font-family: 'Inter', sans-serif;">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path>
                                </svg>
                                News Feed
                            </a>
                            <a href="#" id="nav-saved-posts" class="nav-menu-item flex items-center gap-3 px-3 py-2 rounded-lg text-sm font-medium transition-colors hover:bg-gray-50" style="font-family: 'Inter', sans-serif; color: rgb(74, 56, 54);">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 5a2 2 0 012-2h10a2 2 0 012 2v16l-7-3.5L5 21V5z"></path>
                                </svg>
                                Saved Posts
                            </a>
                            <a href="#" id="nav-events" class="nav-menu-item flex items-center gap-3 px-3 py-2 rounded-lg text-sm font-medium transition-colors hover:bg-gray-50" style="font-family: 'Inter', sans-serif; color: rgb(74, 56, 54);">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                </svg>
                                Events
                            </a>
                            <a href="#" id="nav-challenges" class="nav-menu-item flex items-center gap-3 px-3 py-2 rounded-lg text-sm font-medium transition-colors hover:bg-gray-50" style="font-family: 'Inter', sans-serif; color: rgb(74, 56, 54);">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z"></path>
                                </svg>
                                Challenges
                            </a>
                            <button 
                                id="sidebar-chat-btn"
                                class="nav-menu-item w-full flex items-center gap-3 px-3 py-2 rounded-lg text-sm font-medium transition-colors hover:bg-gray-50" 
                                style="font-family: 'Inter', sans-serif; color: rgb(74, 56, 54);"
                            >
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path>
                                </svg>
                                Messages
                                <span id="sidebar-chat-badge" class="ml-auto w-5 h-5 bg-red-500 rounded-full text-xs font-bold text-white flex items-center justify-center">3</span>
                            </button>
                        </nav>
                    </div>

                    <!-- Create Group Button -->
                    <div class="bg-white rounded-2xl p-5 border border-gray-200 shadow-sm">
                        <button 
                            id="create-group-btn"
                            class="w-full flex items-center justify-center gap-2 px-4 py-3 rounded-lg text-sm font-semibold transition-colors hover:opacity-90"
                            style="background-color: #909A78; color: white; font-family: 'Inter', sans-serif;"
                        >
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                            </svg>
                            Create Group
                        </button>
                    </div>

                    <!-- Upcoming Events -->
                    <div class="bg-white rounded-2xl p-5 border border-gray-200 shadow-sm">
                        <h3 class="font-semibold mb-4 text-sm" style="font-family: 'Inter', sans-serif; color: rgb(74, 56, 54);">
                            Upcoming Events
                        </h3>
                        <div class="space-y-4">
                            <div class="pb-4 border-b border-gray-100">
                                <p class="text-sm font-medium mb-1" style="font-family: 'Inter', sans-serif; color: rgb(74, 56, 54);">
                                    Live Sunrise Yoga
                                </p>
                                <p class="text-xs" style="font-family: 'Inter', sans-serif; color: rgb(74, 56, 54); opacity: 0.7;">
                                    Tomorrow, 6:00 AM
                                </p>
                                <p class="text-xs mt-1" style="font-family: 'Inter', sans-serif; color: rgb(74, 56, 54); opacity: 0.7;">
                                    with Sarah Mitchell
                                </p>
                            </div>
                            <div>
                                <p class="text-sm font-medium mb-1" style="font-family: 'Inter', sans-serif; color: rgb(74, 56, 54);">
                                    Nutrition Workshop
                                </p>
                                <p class="text-xs" style="font-family: 'Inter', sans-serif; color: rgb(74, 56, 54); opacity: 0.7;">
                                    Sat, Jan 15, 2:00 PM
                                </p>
                                <p class="text-xs mt-1" style="font-family: 'Inter', sans-serif; color: rgb(74, 56, 54); opacity: 0.7;">
                                    with Emma Rodriguez
                                </p>
                            </div>
                        </div>
                        <button class="w-full mt-4 px-4 py-2 text-sm font-medium rounded-lg transition-colors hover:bg-gray-50" style="font-family: 'Inter', sans-serif; color: #909A78; border: 1px solid #909A78;">
                            View All Events
                        </button>
                    </div>
                </div>
            </aside>

            <!-- Main Feed -->
            <main class="lg:col-span-6" id="main-feed-content">
                <!-- Chat Window (shown when Messages tab is clicked) -->
                <div id="chat-window" class="hidden bg-white rounded-2xl border border-gray-200 shadow-sm flex flex-col overflow-hidden mb-6" style="font-family: 'Inter', sans-serif; min-height: 600px;">
                </div>
                
                <!-- Post Creation Input -->
                <div class="bg-white rounded-2xl p-5 border border-gray-200 shadow-sm mb-6">
                    <div class="flex items-start gap-3">
                        <img 
                            src="https://images.unsplash.com/photo-1494790108377-be9c29b29330?w=50&h=50&fit=crop" 
                            alt="User Avatar"
                            class="w-10 h-10 rounded-full object-cover"
                        >
                        <div class="flex-1">
                            <textarea 
                                id="post-content"
                                placeholder="Share your wellness journey..."
                                class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:outline-none focus:ring-2 focus:ring-primary resize-none"
                                style="font-family: 'Inter', sans-serif; min-height: 80px;"
                            ></textarea>
                            <div id="image-preview" class="mt-3 hidden">
                                <img id="preview-img" src="" alt="Preview" class="max-w-full rounded-lg max-h-64 object-cover">
                                <button id="remove-image" class="mt-2 text-sm text-red-600 hover:text-red-700" style="font-family: 'Inter', sans-serif;">
                                    Remove Image
                                </button>
                            </div>
                            <div class="flex items-center justify-between mt-3">
                                <label class="flex items-center gap-2 px-4 py-2 text-sm font-medium rounded-lg transition-colors hover:bg-gray-50 cursor-pointer" style="font-family: 'Inter', sans-serif; color: rgb(74, 56, 54);">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                    </svg>
                                    Photo
                                    <input type="file" id="post-image" accept="image/*" class="hidden">
                                </label>
                                <button id="submit-post" class="px-6 py-2 text-sm font-semibold rounded-lg transition-colors hover:opacity-90" style="background-color: #909A78; color: white; font-family: 'Inter', sans-serif;">
                                    Post
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Posts Feed -->
                <div class="space-y-6" id="posts-feed">
                    <?php
                    // Dummy posts data
                    $posts = [
                        [
                            'author' => 'Sarah Mitchell',
                            'avatar' => 'https://images.unsplash.com/photo-1494790108377-be9c29b29330?w=150',
                            'is_instructor' => true,
                            'time_ago' => '2h ago',
                            'content' => 'Just finished an amazing sunrise yoga session on the beach! 🏖️ There is something magical about greeting the day with sun salutations. Who else loves morning practice? #MindfulMorning #YogaLife #WellnessJourney',
                            'image' => 'https://images.unsplash.com/photo-1506126613408-eca07ce68773?w=800',
                            'likes' => 235,
                            'comments' => 45,
                            'shares' => 12,
                        ],
                        [
                            'author' => 'Michael Chen',
                            'avatar' => 'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?w=150',
                            'is_instructor' => false,
                            'time_ago' => '4h ago',
                            'content' => 'Day 30 of my meditation challenge! 🧘 I never thought I could quiet my mind for even 5 minutes, but here I am doing 20-minute sessions. The key was consistency over perfection. Thanks @FLOARA for the guided sessions!',
                            'image' => null,
                            'likes' => 89,
                            'comments' => 23,
                            'shares' => 5,
                        ],
                        [
                            'author' => 'Emma Rodriguez',
                            'avatar' => 'https://images.unsplash.com/photo-1544005313-94ddf0286df2?w=150',
                            'is_instructor' => true,
                            'time_ago' => '6h ago',
                            'content' => 'New healthy recipe alert! 🥗 This Buddha bowl is packed with: • Quinoa • Roasted chickpeas • Fresh avocado • Rainbow veggies • Tahini dressing Perfect post-workout fuel! Recipe in my latest class.',
                            'image' => 'https://images.unsplash.com/photo-1512621776951-a57141f2eefd?w=800',
                            'likes' => 567,
                            'comments' => 78,
                            'shares' => 34,
                        ],
                        [
                            'author' => 'David Park',
                            'avatar' => 'https://images.unsplash.com/photo-1500648767791-00dcc994a43e?w=150',
                            'is_instructor' => false,
                            'time_ago' => '8h ago',
                            'content' => 'Started my fitness journey 3 months ago and I am finally seeing results! 💪 Down 15 lbs and feeling stronger than ever. The FLOARA community has been so supportive throughout this journey. You all inspire me daily!',
                            'image' => null,
                            'likes' => 346,
                            'comments' => 67,
                            'shares' => 8,
                        ],
                        [
                            'author' => 'Luna Williams',
                            'avatar' => 'https://images.unsplash.com/photo-1534528741775-53994a69daeb?w=150',
                            'is_instructor' => true,
                            'time_ago' => '12h ago',
                            'content' => 'Breathing exercise for stress relief: 1. Inhale for 4 counts 2. Hold for 7 counts 3. Exhale for 8 counts Repeat 4 times. This 4-7-8 technique activates your parasympathetic nervous system. Try it before bed! 🧘‍♀️',
                            'image' => 'https://images.unsplash.com/photo-1506126613408-eca07ce68773?w=800',
                            'likes' => 892,
                            'comments' => 156,
                            'shares' => 89,
                        ],
                    ];

                    foreach ($posts as $index => $post) : ?>
                        <div class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden">
                            <!-- Post Header -->
                            <div class="p-5 pb-3">
                                <div class="flex items-center justify-between">
                                    <div class="flex items-center gap-3">
                                        <img 
                                            src="<?php echo esc_url($post['avatar']); ?>" 
                                            alt="<?php echo esc_attr($post['author']); ?>"
                                            class="w-10 h-10 rounded-full object-cover"
                                        >
                                        <div>
                                            <div class="flex items-center gap-2">
                                                <h4 class="font-semibold text-sm" style="font-family: 'Inter', sans-serif; color: rgb(74, 56, 54);">
                                                    <?php echo esc_html($post['author']); ?>
                                                </h4>
                                                <?php if ($post['is_instructor']) : ?>
                                                    <span class="px-2 py-0.5 rounded text-xs font-semibold text-white" style="background-color: #909A78; font-family: 'Inter', sans-serif;">
                                                        Instructor
                                                    </span>
                                                <?php endif; ?>
                                            </div>
                                            <p class="text-xs" style="font-family: 'Inter', sans-serif; color: rgb(74, 56, 54); opacity: 0.7;">
                                                <?php echo esc_html($post['time_ago']); ?>
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Post Content -->
                            <div class="px-5 pb-3">
                                <p class="text-sm leading-relaxed whitespace-pre-line" style="font-family: 'Inter', sans-serif; color: rgb(74, 56, 54);">
                                    <?php echo esc_html($post['content']); ?>
                                </p>
                            </div>

                            <!-- Post Image -->
                            <?php if ($post['image']) : ?>
                                <div class="w-full">
                                    <img 
                                        src="<?php echo esc_url($post['image']); ?>" 
                                        alt="Post image"
                                        class="w-full h-auto object-cover"
                                        loading="lazy"
                                    >
                                </div>
                            <?php endif; ?>

                            <!-- Post Engagement -->
                            <div class="px-5 py-3 border-t border-gray-100">
                                <div class="flex items-center justify-between mb-3">
                                    <div class="flex items-center gap-4 text-xs" style="font-family: 'Inter', sans-serif; color: rgb(74, 56, 54); opacity: 0.7;">
                                        <span><?php echo esc_html($post['likes']); ?> likes</span>
                                        <span><?php echo esc_html($post['comments']); ?> comments</span>
                                        <span><?php echo esc_html($post['shares']); ?> shares</span>
                                    </div>
                                </div>
                                <div class="flex items-center gap-4">
                                    <button 
                                        class="like-btn flex items-center gap-2 text-sm font-medium transition-colors hover:text-primary" 
                                        data-post-id="<?php echo esc_attr($post['author'] . '-' . $index); ?>"
                                        data-liked="false"
                                        style="font-family: 'Inter', sans-serif; color: rgb(74, 56, 54);"
                                    >
                                        <svg class="w-5 h-5 like-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path>
                                        </svg>
                                        <span class="like-text">Like</span>
                                    </button>
                                    <button 
                                        class="comment-btn flex items-center gap-2 text-sm font-medium transition-colors hover:text-primary" 
                                        data-post-id="<?php echo esc_attr($post['author'] . '-' . $index); ?>"
                                        style="font-family: 'Inter', sans-serif; color: rgb(74, 56, 54);"
                                    >
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path>
                                        </svg>
                                        Comment
                                    </button>
                                    <button 
                                        class="share-btn flex items-center gap-2 text-sm font-medium transition-colors hover:text-primary" 
                                        data-post-id="<?php echo esc_attr($post['author'] . '-' . $index); ?>"
                                        style="font-family: 'Inter', sans-serif; color: rgb(74, 56, 54);"
                                    >
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.684 13.342C8.885 12.938 9 12.482 9 12c0-.482-.115-.938-.316-1.342m0 2.684a3 3 0 110-2.684m0 2.684l6.632 3.316m-6.632-6l6.632-3.316m0 0a3 3 0 105.367-2.684 3 3 0 00-5.367 2.684zm0 9.316a3 3 0 105.368 2.684 3 3 0 00-5.368-2.684z"></path>
                                        </svg>
                                        Share
                                    </button>
                                    <button 
                                        class="save-btn ml-auto flex items-center gap-2 text-sm font-medium transition-colors hover:text-primary" 
                                        data-post-id="<?php echo esc_attr($post['author'] . '-' . $index); ?>"
                                        data-saved="false"
                                        style="font-family: 'Inter', sans-serif; color: rgb(74, 56, 54);"
                                    >
                                        <svg class="w-5 h-5 save-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 5a2 2 0 012-2h10a2 2 0 012 2v16l-7-3.5L5 21V5z"></path>
                                        </svg>
                                    </button>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>

                <!-- Load More Button -->
                <div class="text-center mt-6">
                    <button id="load-more-posts" class="px-8 py-3 text-sm font-semibold rounded-lg transition-colors hover:opacity-90" style="background-color: #909A78; color: white; font-family: 'Inter', sans-serif;">
                        Load More Posts
                    </button>
                </div>
            </main>

            <!-- Right Sidebar -->
            <aside class="hidden lg:block lg:col-span-3">
                <div class="sticky top-28 space-y-6">
                    <!-- Search Community -->
                    <div class="bg-white rounded-2xl p-5 border border-gray-200 shadow-sm">
                        <div class="relative">
                            <input 
                                type="text" 
                                placeholder="Q Search community..."
                                class="w-full pl-4 pr-12 py-3 rounded-xl border border-gray-200 focus:outline-none focus:ring-2 focus:ring-primary"
                                style="font-family: 'Inter', sans-serif;"
                            >
                            <div class="absolute inset-y-0 right-0 pr-4 flex items-center pointer-events-none">
                                <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                                </svg>
                            </div>
                        </div>
                    </div>

                    <!-- Trending Topics -->
                    <div class="bg-white rounded-2xl p-5 border border-gray-200 shadow-sm">
                        <h3 class="font-semibold mb-4 text-sm" style="font-family: 'Inter', sans-serif; color: rgb(74, 56, 54);">
                            Trending Topics
                        </h3>
                        <div class="space-y-3">
                            <?php
                            $trending = [
                                ['hashtag' => '#MindfulMorning', 'count' => 1234],
                                ['hashtag' => '#WellnessJourney', 'count' => 987],
                                ['hashtag' => '#HealthyRecipes', 'count' => 856],
                                ['hashtag' => '#YogaEveryday', 'count' => 745],
                                ['hashtag' => '#MeditationTips', 'count' => 654],
                            ];
                            foreach ($trending as $index => $topic) : ?>
                                <div class="flex items-center justify-between">
                                    <div class="flex items-center gap-2">
                                        <span class="text-xs font-semibold" style="font-family: 'Inter', sans-serif; color: rgb(74, 56, 54); opacity: 0.7;">
                                            <?php echo esc_html($index + 1); ?>
                                        </span>
                                        <a href="#" class="text-sm font-medium hover:text-primary transition-colors" style="font-family: 'Inter', sans-serif; color: #909A78;">
                                            <?php echo esc_html($topic['hashtag']); ?>
                                        </a>
                                    </div>
                                    <span class="text-xs" style="font-family: 'Inter', sans-serif; color: rgb(74, 56, 54); opacity: 0.7;">
                                        <?php echo esc_html($topic['count']); ?> posts
                                    </span>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>

                    <!-- Suggested For You -->
                    <div class="bg-white rounded-2xl p-5 border border-gray-200 shadow-sm">
                        <h3 class="font-semibold mb-4 text-sm" style="font-family: 'Inter', sans-serif; color: rgb(74, 56, 54);">
                            Suggested For You
                        </h3>
                        <div class="space-y-4">
                            <?php
                            $suggested = [
                                ['name' => 'Alex Thomps.', 'focus' => 'HIIT & Strength'],
                                ['name' => 'Priya Sharma', 'focus' => 'Meditation'],
                                ['name' => 'James Wilson', 'focus' => 'Yoga Enthusiast'],
                            ];
                            foreach ($suggested as $user) : ?>
                                <div class="flex items-center justify-between">
                                    <div class="flex items-center gap-3">
                                        <img 
                                            src="https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?w=40&h=40&fit=crop" 
                                            alt="<?php echo esc_attr($user['name']); ?>"
                                            class="w-10 h-10 rounded-full object-cover"
                                        >
                                        <div>
                                            <p class="text-sm font-medium" style="font-family: 'Inter', sans-serif; color: rgb(74, 56, 54);">
                                                <?php echo esc_html($user['name']); ?>
                                            </p>
                                            <p class="text-xs" style="font-family: 'Inter', sans-serif; color: rgb(74, 56, 54); opacity: 0.7;">
                                                <?php echo esc_html($user['focus']); ?>
                                            </p>
                                        </div>
                                    </div>
                                    <button 
                                        class="follow-btn px-4 py-1.5 text-xs font-semibold rounded-lg transition-colors hover:opacity-90" 
                                        data-user="<?php echo esc_attr($user['name']); ?>"
                                        data-following="false"
                                        style="background-color: #909A78; color: white; font-family: 'Inter', sans-serif;"
                                    >
                                        Follow
                                    </button>
                                </div>
                            <?php endforeach; ?>
                        </div>
                        <button class="w-full mt-4 px-4 py-2 text-sm font-medium rounded-lg transition-colors hover:bg-gray-50" style="font-family: 'Inter', sans-serif; color: #909A78;">
                            View More
                        </button>
                    </div>

                    <!-- Community Stats -->
                    <div class="bg-white rounded-2xl p-5 border border-gray-200 shadow-sm">
                        <h3 class="font-semibold mb-4 text-sm" style="font-family: 'Inter', sans-serif; color: rgb(74, 56, 54);">
                            Community Stats
                        </h3>
                        <div class="grid grid-cols-2 gap-4">
                            <div class="text-center p-3 rounded-xl" style="background-color: #F6F6F1;">
                                <p class="text-2xl font-semibold" style="font-family: 'Inter', sans-serif; color: #909A78;">25K</p>
                                <p class="text-xs mt-1" style="font-family: 'Inter', sans-serif; color: rgb(74, 56, 54); opacity: 0.7;">Members</p>
                            </div>
                            <div class="text-center p-3 rounded-xl" style="background-color: #F6F6F1;">
                                <p class="text-2xl font-semibold" style="font-family: 'Inter', sans-serif; color: #909A78;">150</p>
                                <p class="text-xs mt-1" style="font-family: 'Inter', sans-serif; color: rgb(74, 56, 54); opacity: 0.7;">Instructors</p>
                            </div>
                            <div class="text-center p-3 rounded-xl" style="background-color: #F6F6F1;">
                                <p class="text-2xl font-semibold" style="font-family: 'Inter', sans-serif; color: #909A78;">5K</p>
                                <p class="text-xs mt-1" style="font-family: 'Inter', sans-serif; color: rgb(74, 56, 54); opacity: 0.7;">Daily Posts</p>
                            </div>
                            <div class="text-center p-3 rounded-xl" style="background-color: #F6F6F1;">
                                <p class="text-2xl font-semibold" style="font-family: 'Inter', sans-serif; color: #909A78;">98%</p>
                                <p class="text-xs mt-1" style="font-family: 'Inter', sans-serif; color: rgb(74, 56, 54); opacity: 0.7;">Positive</p>
                            </div>
                        </div>
                    </div>
                </div>
            </aside>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Post Creation
    const postContent = document.getElementById('post-content');
    const postImage = document.getElementById('post-image');
    const imagePreview = document.getElementById('image-preview');
    const previewImg = document.getElementById('preview-img');
    const removeImage = document.getElementById('remove-image');
    const submitPost = document.getElementById('submit-post');
    const postsFeed = document.getElementById('posts-feed');
    let selectedImage = null;

    // Image preview
    if (postImage) {
        postImage.addEventListener('change', function(e) {
            const file = e.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    previewImg.src = e.target.result;
                    imagePreview.classList.remove('hidden');
                    selectedImage = file;
                };
                reader.readAsDataURL(file);
            }
        });
    }

    // Remove image
    if (removeImage) {
        removeImage.addEventListener('click', function() {
            imagePreview.classList.add('hidden');
            postImage.value = '';
            selectedImage = null;
        });
    }

    // Submit post
    if (submitPost) {
        submitPost.addEventListener('click', function() {
            const content = postContent.value.trim();
            if (!content && !selectedImage) {
                alert('Please add some content or an image to your post.');
                return;
            }

            // Create new post element
            const newPost = createPostElement({
                author: 'You',
                avatar: 'https://images.unsplash.com/photo-1494790108377-be9c29b29330?w=150',
                is_instructor: false,
                time_ago: 'Just now',
                content: content,
                image: selectedImage ? URL.createObjectURL(selectedImage) : null,
                likes: 0,
                comments: 0,
                shares: 0,
            });

            // Insert at top of feed
            postsFeed.insertBefore(newPost, postsFeed.firstChild);

            // Reset form
            postContent.value = '';
            imagePreview.classList.add('hidden');
            postImage.value = '';
            selectedImage = null;

            // Scroll to new post
            newPost.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
        });
    }

    // Like functionality
    document.querySelectorAll('.like-btn').forEach(btn => {
        btn.addEventListener('click', function() {
            const isLiked = this.dataset.liked === 'true';
            const icon = this.querySelector('.like-icon');
            const text = this.querySelector('.like-text');
            const postId = this.dataset.postId;
            
            if (isLiked) {
                this.dataset.liked = 'false';
                icon.setAttribute('fill', 'none');
                icon.setAttribute('stroke', 'currentColor');
                text.textContent = 'Like';
            } else {
                this.dataset.liked = 'true';
                icon.setAttribute('fill', 'currentColor');
                icon.setAttribute('stroke', 'none');
                text.textContent = 'Liked';
                this.style.color = '#909A78';
            }
        });
    });

    // Save functionality
    document.querySelectorAll('.save-btn').forEach(btn => {
        btn.addEventListener('click', function() {
            const isSaved = this.dataset.saved === 'true';
            const icon = this.querySelector('.save-icon');
            
            if (isSaved) {
                this.dataset.saved = 'false';
                icon.setAttribute('fill', 'none');
                icon.setAttribute('stroke', 'currentColor');
            } else {
                this.dataset.saved = 'true';
                icon.setAttribute('fill', 'currentColor');
                icon.setAttribute('stroke', 'none');
                this.style.color = '#909A78';
            }
        });
    });

    // Share functionality
    document.querySelectorAll('.share-btn').forEach(btn => {
        btn.addEventListener('click', function() {
            if (navigator.share) {
                navigator.share({
                    title: 'FLOARA Community Post',
                    text: 'Check out this post from FLOARA community!',
                    url: window.location.href
                }).catch(err => console.log('Error sharing', err));
            } else {
                // Fallback: Copy to clipboard
                navigator.clipboard.writeText(window.location.href).then(() => {
                    alert('Link copied to clipboard!');
                });
            }
        });
    });

    // Follow functionality
    document.querySelectorAll('.follow-btn').forEach(btn => {
        btn.addEventListener('click', function() {
            const isFollowing = this.dataset.following === 'true';
            const userName = this.dataset.user;
            
            if (isFollowing) {
                this.dataset.following = 'false';
                this.textContent = 'Follow';
                this.style.backgroundColor = '#909A78';
            } else {
                this.dataset.following = 'true';
                this.textContent = 'Following';
                this.style.backgroundColor = '#E5E5E5';
                this.style.color = 'rgb(74, 56, 54)';
            }
        });
    });

    // Load More Posts
    const loadMoreBtn = document.getElementById('load-more-posts');
    if (loadMoreBtn) {
        loadMoreBtn.addEventListener('click', function() {
            // Simulate loading more posts
            this.textContent = 'Loading...';
            this.disabled = true;
            
            setTimeout(() => {
                // In a real app, this would fetch from server
                this.textContent = 'Load More Posts';
                this.disabled = false;
                alert('More posts would be loaded here. This is a demo.');
            }, 1000);
        });
    }

    // Search functionality
    const searchInput = document.querySelector('input[placeholder="Q Search community..."]');
    if (searchInput) {
        searchInput.addEventListener('keypress', function(e) {
            if (e.key === 'Enter') {
                const query = this.value.trim();
                if (query) {
                    // Filter posts by search query
                    filterPosts(query);
                }
            }
        });
    }

    // Create post element helper
    function createPostElement(post) {
        const postDiv = document.createElement('div');
        postDiv.className = 'bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden';
        postDiv.innerHTML = `
            <div class="p-5 pb-3">
                <div class="flex items-center justify-between">
                    <div class="flex items-center gap-3">
                        <img src="${post.avatar}" alt="${post.author}" class="w-10 h-10 rounded-full object-cover">
                        <div>
                            <div class="flex items-center gap-2">
                                <h4 class="font-semibold text-sm" style="font-family: 'Inter', sans-serif; color: rgb(74, 56, 54);">
                                    ${post.author}
                                </h4>
                                ${post.is_instructor ? '<span class="px-2 py-0.5 rounded text-xs font-semibold text-white" style="background-color: #909A78; font-family: \'Inter\', sans-serif;">Instructor</span>' : ''}
                            </div>
                            <p class="text-xs" style="font-family: 'Inter', sans-serif; color: rgb(74, 56, 54); opacity: 0.7;">
                                ${post.time_ago}
                            </p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="px-5 pb-3">
                <p class="text-sm leading-relaxed whitespace-pre-line" style="font-family: 'Inter', sans-serif; color: rgb(74, 56, 54);">
                    ${post.content}
                </p>
            </div>
            ${post.image ? `<div class="w-full"><img src="${post.image}" alt="Post image" class="w-full h-auto object-cover" loading="lazy"></div>` : ''}
            <div class="px-5 py-3 border-t border-gray-100">
                <div class="flex items-center justify-between mb-3">
                    <div class="flex items-center gap-4 text-xs" style="font-family: 'Inter', sans-serif; color: rgb(74, 56, 54); opacity: 0.7;">
                        <span>${post.likes} likes</span>
                        <span>${post.comments} comments</span>
                        <span>${post.shares} shares</span>
                    </div>
                </div>
                <div class="flex items-center gap-4">
                    <button class="like-btn flex items-center gap-2 text-sm font-medium transition-colors hover:text-primary" data-liked="false" style="font-family: 'Inter', sans-serif; color: rgb(74, 56, 54);">
                        <svg class="w-5 h-5 like-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path>
                        </svg>
                        <span class="like-text">Like</span>
                    </button>
                    <button class="comment-btn flex items-center gap-2 text-sm font-medium transition-colors hover:text-primary" style="font-family: 'Inter', sans-serif; color: rgb(74, 56, 54);">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path>
                        </svg>
                        Comment
                    </button>
                    <button class="share-btn flex items-center gap-2 text-sm font-medium transition-colors hover:text-primary" style="font-family: 'Inter', sans-serif; color: rgb(74, 56, 54);">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.684 13.342C8.885 12.938 9 12.482 9 12c0-.482-.115-.938-.316-1.342m0 2.684a3 3 0 110-2.684m0 2.684l6.632 3.316m-6.632-6l6.632-3.316m0 0a3 3 0 105.367-2.684 3 3 0 00-5.367 2.684zm0 9.316a3 3 0 105.368 2.684 3 3 0 00-5.368-2.684z"></path>
                        </svg>
                        Share
                    </button>
                    <button class="save-btn ml-auto flex items-center gap-2 text-sm font-medium transition-colors hover:text-primary" data-saved="false" style="font-family: 'Inter', sans-serif; color: rgb(74, 56, 54);">
                        <svg class="w-5 h-5 save-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 5a2 2 0 012-2h10a2 2 0 012 2v16l-7-3.5L5 21V5z"></path>
                        </svg>
                    </button>
                </div>
            </div>
        `;
        
        // Re-attach event listeners for new post
        attachPostListeners(postDiv);
        return postDiv;
    }

    // Attach listeners to post
    function attachPostListeners(postElement) {
        const likeBtn = postElement.querySelector('.like-btn');
        const saveBtn = postElement.querySelector('.save-btn');
        const shareBtn = postElement.querySelector('.share-btn');

        if (likeBtn) {
            likeBtn.addEventListener('click', function() {
                const isLiked = this.dataset.liked === 'true';
                const icon = this.querySelector('.like-icon');
                const text = this.querySelector('.like-text');
                
                if (isLiked) {
                    this.dataset.liked = 'false';
                    icon.setAttribute('fill', 'none');
                    icon.setAttribute('stroke', 'currentColor');
                    text.textContent = 'Like';
                    this.style.color = 'rgb(74, 56, 54)';
                } else {
                    this.dataset.liked = 'true';
                    icon.setAttribute('fill', 'currentColor');
                    icon.setAttribute('stroke', 'none');
                    text.textContent = 'Liked';
                    this.style.color = '#909A78';
                }
            });
        }

        if (saveBtn) {
            saveBtn.addEventListener('click', function() {
                const isSaved = this.dataset.saved === 'true';
                const icon = this.querySelector('.save-icon');
                
                if (isSaved) {
                    this.dataset.saved = 'false';
                    icon.setAttribute('fill', 'none');
                    icon.setAttribute('stroke', 'currentColor');
                    this.style.color = 'rgb(74, 56, 54)';
                } else {
                    this.dataset.saved = 'true';
                    icon.setAttribute('fill', 'currentColor');
                    icon.setAttribute('stroke', 'none');
                    this.style.color = '#909A78';
                }
            });
        }

        if (shareBtn) {
            shareBtn.addEventListener('click', function() {
                if (navigator.share) {
                    navigator.share({
                        title: 'FLOARA Community Post',
                        text: 'Check out this post from FLOARA community!',
                        url: window.location.href
                    }).catch(err => console.log('Error sharing', err));
                } else {
                    navigator.clipboard.writeText(window.location.href).then(() => {
                        alert('Link copied to clipboard!');
                    });
                }
            });
        }
    }

    // Filter posts by search query
    function filterPosts(query) {
        const posts = document.querySelectorAll('#posts-feed > div');
        let visibleCount = 0;
        
        posts.forEach(post => {
            const content = post.querySelector('p').textContent.toLowerCase();
            if (content.includes(query.toLowerCase())) {
                post.style.display = 'block';
                visibleCount++;
            } else {
                post.style.display = 'none';
            }
        });

        if (visibleCount === 0) {
            alert('No posts found matching your search.');
        }
    }

    // Create Group Modal
    const createGroupBtn = document.getElementById('create-group-btn');
    if (createGroupBtn) {
        createGroupBtn.addEventListener('click', function() {
            showCreateGroupModal();
        });
    }

    function showCreateGroupModal() {
        // Create modal overlay
        const modal = document.createElement('div');
        modal.className = 'fixed inset-0 bg-black bg-opacity-50 z-50 flex items-center justify-center p-4';
        modal.id = 'create-group-modal';
        
        modal.innerHTML = `
            <div class="bg-white rounded-2xl max-w-md w-full p-6 relative" style="max-height: 90vh; overflow-y: auto;">
                <button class="absolute top-4 right-4 text-gray-400 hover:text-gray-600" id="close-group-modal">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
                
                <h2 class="text-2xl font-bold mb-6" style="font-family: 'Playfair Display', serif; color: rgb(74, 56, 54);">
                    Create New Group
                </h2>
                
                <form id="create-group-form" class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium mb-2" style="font-family: 'Inter', sans-serif; color: rgb(74, 56, 54);">
                            Group Name *
                        </label>
                        <input 
                            type="text" 
                            id="group-name"
                            required
                            placeholder="Enter group name"
                            class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:outline-none focus:ring-2 focus:ring-primary"
                            style="font-family: 'Inter', sans-serif;"
                        >
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium mb-2" style="font-family: 'Inter', sans-serif; color: rgb(74, 56, 54);">
                            Description *
                        </label>
                        <textarea 
                            id="group-description"
                            required
                            placeholder="Describe your group..."
                            rows="4"
                            class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:outline-none focus:ring-2 focus:ring-primary resize-none"
                            style="font-family: 'Inter', sans-serif;"
                        ></textarea>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium mb-2" style="font-family: 'Inter', sans-serif; color: rgb(74, 56, 54);">
                            Category
                        </label>
                        <select 
                            id="group-category"
                            class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:outline-none focus:ring-2 focus:ring-primary"
                            style="font-family: 'Inter', sans-serif;"
                        >
                            <option value="">Select category</option>
                            <option value="yoga">Yoga</option>
                            <option value="fitness">Fitness</option>
                            <option value="meditation">Meditation</option>
                            <option value="nutrition">Nutrition</option>
                            <option value="wellness">Wellness</option>
                            <option value="other">Other</option>
                        </select>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium mb-2" style="font-family: 'Inter', sans-serif; color: rgb(74, 56, 54);">
                            Group Image
                        </label>
                        <div class="flex items-center gap-4">
                            <label class="flex items-center gap-2 px-4 py-2 text-sm font-medium rounded-lg transition-colors hover:bg-gray-50 cursor-pointer border border-gray-200" style="font-family: 'Inter', sans-serif; color: rgb(74, 56, 54);">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                </svg>
                                Upload Image
                                <input type="file" id="group-image" accept="image/*" class="hidden">
                            </label>
                            <div id="group-image-preview" class="hidden">
                                <img id="group-preview-img" src="" alt="Preview" class="w-20 h-20 rounded-lg object-cover">
                            </div>
                        </div>
                    </div>
                    
                    <div>
                        <label class="flex items-center gap-2 mb-2" style="font-family: 'Inter', sans-serif; color: rgb(74, 56, 54);">
                            <input type="checkbox" id="group-private" class="rounded">
                            <span class="text-sm">Private Group (Members need approval to join)</span>
                        </label>
                    </div>
                    
                    <div class="flex gap-3 pt-4">
                        <button 
                            type="button"
                            id="cancel-group-btn"
                            class="flex-1 px-4 py-3 rounded-lg text-sm font-semibold transition-colors hover:bg-gray-50 border border-gray-200"
                            style="font-family: 'Inter', sans-serif; color: rgb(74, 56, 54);"
                        >
                            Cancel
                        </button>
                        <button 
                            type="submit"
                            class="flex-1 px-4 py-3 rounded-lg text-sm font-semibold transition-colors hover:opacity-90"
                            style="background-color: #909A78; color: white; font-family: 'Inter', sans-serif;"
                        >
                            Create Group
                        </button>
                    </div>
                </form>
            </div>
        `;
        
        document.body.appendChild(modal);
        
        // Image preview
        const groupImage = document.getElementById('group-image');
        const imagePreview = document.getElementById('group-image-preview');
        const previewImg = document.getElementById('group-preview-img');
        
        if (groupImage) {
            groupImage.addEventListener('change', function(e) {
                const file = e.target.files[0];
                if (file) {
                    const reader = new FileReader();
                    reader.onload = function(e) {
                        previewImg.src = e.target.result;
                        imagePreview.classList.remove('hidden');
                    };
                    reader.readAsDataURL(file);
                }
            });
        }
        
        // Close modal
        const closeBtn = document.getElementById('close-group-modal');
        const cancelBtn = document.getElementById('cancel-group-btn');
        const closeModal = () => {
            document.body.removeChild(modal);
        };
        
        if (closeBtn) closeBtn.addEventListener('click', closeModal);
        if (cancelBtn) cancelBtn.addEventListener('click', closeModal);
        modal.addEventListener('click', function(e) {
            if (e.target === modal) closeModal();
        });
        
        // Form submission
        const form = document.getElementById('create-group-form');
        if (form) {
            form.addEventListener('submit', function(e) {
                e.preventDefault();
                
                const groupData = {
                    name: document.getElementById('group-name').value,
                    description: document.getElementById('group-description').value,
                    category: document.getElementById('group-category').value,
                    isPrivate: document.getElementById('group-private').checked,
                    image: groupImage?.files[0] || null
                };
                
                // Here you would send to server
                console.log('Creating group:', groupData);
                
                // Show success message
                alert('Group created successfully!');
                closeModal();
                
                // In a real app, you would:
                // 1. Upload image to server
                // 2. Create group via API
                // 3. Redirect to group page or refresh
            });
        }
    }
});
</script>

<!-- Chat Window Content (will be moved to main column via JavaScript) -->
<div id="chat-window-content" style="display: none;">
        <!-- Chat Header - Messenger Style -->
        <div class="bg-white border-b border-gray-200 px-4 py-3 flex items-center justify-between" style="min-height: 60px; box-shadow: 0 1px 2px rgba(0,0,0,0.05);">
            <div class="flex items-center gap-3 flex-1">
                <div class="relative">
                    <div class="w-10 h-10 rounded-full bg-gradient-to-br from-[#909A78] to-[#7a8568] flex items-center justify-center">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path>
                        </svg>
                    </div>
                </div>
                <div class="flex-1">
                    <h3 class="font-semibold text-base" style="color: rgb(74, 56, 54);">Messages</h3>
                    <p class="text-xs" style="color: rgb(74, 56, 54); opacity: 0.7;" id="online-status">Active now</p>
                </div>
            </div>
            <div class="flex items-center gap-1">
                <button id="search-messages-btn" class="p-2 hover:bg-gray-100 rounded-full transition-colors" title="Search Messages">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" style="color: rgb(74, 56, 54);">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                    </svg>
                </button>
                <button id="new-message-btn" class="p-2 hover:bg-gray-100 rounded-full transition-colors" title="New Message">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" style="color: rgb(74, 56, 54);">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                    </svg>
                </button>
                <button id="minimize-chat" class="p-2 hover:bg-gray-100 rounded-full transition-colors" title="Minimize">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" style="color: rgb(74, 56, 54);">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>
        </div>

        <!-- Search Bar (Hidden by default) -->
        <div id="chat-search-bar" class="hidden px-4 pt-3 pb-3 border-b border-gray-200 bg-white">
            <div class="relative">
                <input 
                    type="text" 
                    id="conversation-search"
                    placeholder="Search conversations..."
                    class="w-full pl-10 pr-4 py-2.5 rounded-full bg-gray-100 border-0 focus:outline-none focus:ring-2 focus:ring-primary focus:bg-white text-sm"
                    style="font-family: 'Inter', sans-serif;"
                >
                <svg class="absolute left-3 top-3 w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                </svg>
            </div>
        </div>

        <!-- Conversations List -->
        <div id="conversations-list" class="flex-1 overflow-y-auto" style="scrollbar-width: thin;">
            <?php
            // Dummy conversations
            $conversations = [
                [
                    'name' => 'Sarah Mitchell',
                    'avatar' => 'https://images.unsplash.com/photo-1494790108377-be9c29b29330?w=50&h=50&fit=crop',
                    'last_message' => 'Thanks for the yoga tips!',
                    'time' => '2m ago',
                    'unread' => 2,
                    'is_online' => true,
                ],
                [
                    'name' => 'Michael Chen',
                    'avatar' => 'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?w=50&h=50&fit=crop',
                    'last_message' => 'See you at the meditation session!',
                    'time' => '1h ago',
                    'unread' => 0,
                    'is_online' => false,
                ],
                [
                    'name' => 'Emma Rodriguez',
                    'avatar' => 'https://images.unsplash.com/photo-1544005313-94ddf0286df2?w=50&h=50&fit=crop',
                    'last_message' => 'The recipe was amazing!',
                    'time' => '3h ago',
                    'unread' => 1,
                    'is_online' => true,
                ],
                [
                    'name' => 'David Park',
                    'avatar' => 'https://images.unsplash.com/photo-1500648767791-00dcc994a43e?w=50&h=50&fit=crop',
                    'last_message' => 'Great progress on your fitness journey!',
                    'time' => '5h ago',
                    'unread' => 0,
                    'is_online' => false,
                ],
            ];

            foreach ($conversations as $conv) : ?>
                <div 
                    class="conversation-item px-4 py-3 border-b border-gray-100 hover:bg-gray-50 cursor-pointer transition-all duration-150 active:bg-gray-100"
                    data-conversation="<?php echo esc_attr(strtolower(str_replace(' ', '-', $conv['name']))); ?>"
                    data-name="<?php echo esc_attr($conv['name']); ?>"
                >
                    <div class="flex items-center gap-3">
                        <div class="relative flex-shrink-0">
                            <img 
                                src="<?php echo esc_url($conv['avatar']); ?>" 
                                alt="<?php echo esc_attr($conv['name']); ?>"
                                class="w-12 h-12 rounded-full object-cover"
                            >
                            <?php if ($conv['is_online']) : ?>
                                <span class="absolute bottom-0 right-0 w-3 h-3 bg-green-500 rounded-full border-2 border-white"></span>
                            <?php endif; ?>
                        </div>
                        <div class="flex-1 min-w-0">
                            <div class="flex items-center justify-between mb-0.5">
                                <h4 class="font-semibold text-sm truncate" style="color: rgb(74, 56, 54);">
                                    <?php echo esc_html($conv['name']); ?>
                                </h4>
                                <span class="text-xs flex-shrink-0 ml-2" style="color: rgb(74, 56, 54); opacity: 0.6;">
                                    <?php echo esc_html($conv['time']); ?>
                                </span>
                            </div>
                            <div class="flex items-center justify-between gap-2">
                                <p class="text-xs truncate flex-1" style="color: rgb(74, 56, 54); opacity: 0.7; font-weight: <?php echo $conv['unread'] > 0 ? '500' : '400'; ?>;">
                                    <?php echo esc_html($conv['last_message']); ?>
                                </p>
                                <?php if ($conv['unread'] > 0) : ?>
                                    <span class="w-5 h-5 bg-primary rounded-full text-xs font-bold text-white flex items-center justify-center flex-shrink-0" style="background-color: #909A78; min-width: 20px; font-size: 11px;">
                                        <?php echo esc_html($conv['unread']); ?>
                                    </span>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <!-- Active Chat View (Hidden by default) -->
        <div id="active-chat" class="hidden flex-1 flex flex-col bg-white">
            <!-- Chat Header - Messenger Style -->
            <div class="bg-white px-4 py-3 border-b border-gray-200 flex items-center justify-between" style="min-height: 60px; box-shadow: 0 1px 2px rgba(0,0,0,0.05);">
                <div class="flex items-center gap-3 flex-1 min-w-0">
                    <button id="back-to-conversations" class="p-1.5 hover:bg-gray-100 rounded-full transition-colors flex-shrink-0 mr-1">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" style="color: rgb(74, 56, 54);">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                        </svg>
                    </button>
                    <div class="relative flex-shrink-0">
                        <img id="active-chat-avatar" src="" alt="" class="w-10 h-10 rounded-full object-cover">
                        <span id="active-chat-online" class="absolute bottom-0 right-0 w-3 h-3 bg-green-500 rounded-full border-2 border-white hidden"></span>
                    </div>
                    <div class="flex-1 min-w-0">
                        <h4 id="active-chat-name" class="font-semibold text-sm truncate" style="color: rgb(74, 56, 54);"></h4>
                        <p id="active-chat-status" class="text-xs flex items-center gap-1" style="color: rgb(74, 56, 54); opacity: 0.7;">
                            <span id="typing-indicator" class="hidden italic">typing...</span>
                            <span id="status-text">Active now</span>
                        </p>
                    </div>
                </div>
                <div class="flex items-center gap-1 flex-shrink-0">
                    <button id="video-call-btn" class="p-2 hover:bg-gray-100 rounded-full transition-colors" title="Video Call">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" style="color: rgb(74, 56, 54);">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"></path>
                        </svg>
                    </button>
                    <button id="more-options-btn" class="p-2 hover:bg-gray-100 rounded-full transition-colors" title="More Options">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" style="color: rgb(74, 56, 54);">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 5v.01M12 12v.01M12 19v.01M12 6a1 1 0 110-2 1 1 0 010 2zm0 7a1 1 0 110-2 1 1 0 010 2zm0 7a1 1 0 110-2 1 1 0 010 2z"></path>
                        </svg>
                    </button>
                </div>
            </div>

            <!-- Messages Area - Messenger Style -->
            <div id="messages-container" class="flex-1 overflow-y-auto px-4 py-3 bg-gray-50" style="scrollbar-width: thin; background-color: #F0F2F5;">
                <!-- Messages will be loaded here -->
            </div>

            <!-- Typing Indicator -->
            <div id="typing-indicator-container" class="hidden px-4 py-2 bg-gray-50 border-t border-gray-200">
                <div class="flex items-center gap-2 text-sm" style="color: rgb(74, 56, 54); opacity: 0.7;">
                    <div class="flex gap-1 px-3 py-1.5 bg-white rounded-full">
                        <span class="w-2 h-2 bg-gray-400 rounded-full animate-bounce" style="animation-delay: 0s;"></span>
                        <span class="w-2 h-2 bg-gray-400 rounded-full animate-bounce" style="animation-delay: 0.2s;"></span>
                        <span class="w-2 h-2 bg-gray-400 rounded-full animate-bounce" style="animation-delay: 0.4s;"></span>
                    </div>
                    <span id="typing-user-name" class="text-xs"></span> is typing...
                </div>
            </div>

            <!-- Message Input - Messenger Style -->
            <div class="px-4 py-3 border-t border-gray-200 bg-white">
                <div class="flex items-end gap-2">
                    <button id="attach-file-btn" class="p-2 hover:bg-gray-100 rounded-full transition-colors flex-shrink-0" title="Attach File" style="color: rgb(74, 56, 54); opacity: 0.7;">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.415 6.585a6 6 0 108.486 8.486L20.5 13"></path>
                        </svg>
                    </button>
                    <button id="emoji-btn" class="p-2 hover:bg-gray-100 rounded-full transition-colors flex-shrink-0" title="Emoji" style="color: rgb(74, 56, 54); opacity: 0.7;">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.828 14.828a4 4 0 01-5.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </button>
                    <div class="flex-1 relative">
                        <textarea 
                            id="message-input"
                            placeholder="Type a message..."
                            rows="1"
                            class="w-full px-4 py-2.5 rounded-full bg-gray-100 border-0 focus:outline-none focus:ring-2 focus:ring-primary focus:bg-white resize-none overflow-hidden"
                            style="font-family: 'Inter', sans-serif; max-height: 120px; min-height: 40px; color: rgb(74, 56, 54);"
                        ></textarea>
                    </div>
                    <button 
                        id="send-message-btn"
                        class="p-2.5 rounded-full transition-all hover:scale-105 flex-shrink-0 disabled:opacity-30 disabled:cursor-not-allowed"
                        style="background-color: #909A78; color: white;"
                        disabled
                    >
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"></path>
                        </svg>
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
@keyframes slideUp {
    from {
        opacity: 0;
        transform: translateY(20px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

@keyframes fadeIn {
    from {
        opacity: 0;
    }
    to {
        opacity: 1;
    }
}

.animate-fade-in {
    animation: fadeIn 0.3s ease-out;
}

#chat-window {
    animation: slideUp 0.3s ease-out;
}

/* Custom scrollbar for chat */
#conversations-list::-webkit-scrollbar,
#messages-container::-webkit-scrollbar {
    width: 6px;
}

#conversations-list::-webkit-scrollbar-track,
#messages-container::-webkit-scrollbar-track {
    background: #f1f1f1;
    border-radius: 10px;
}

#conversations-list::-webkit-scrollbar-thumb,
#messages-container::-webkit-scrollbar-thumb {
    background: #909A78;
    border-radius: 10px;
}

#conversations-list::-webkit-scrollbar-thumb:hover,
#messages-container::-webkit-scrollbar-thumb:hover {
    background: #7a8568;
}

/* Message hover effect */
.conversation-item:hover {
    background-color: #f9fafb !important;
}

/* Messenger-style message bubbles */
#messages-container .flex.justify-end .rounded-2xl {
    border-bottom-right-radius: 4px !important;
}

#messages-container .flex.justify-start .rounded-2xl {
    border-bottom-left-radius: 4px !important;
}

/* Smooth transitions */
#chat-toggle-btn {
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
}

#chat-toggle-btn:hover {
    transform: scale(1.1);
    box-shadow: 0 6px 25px rgba(144, 154, 120, 0.5);
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Chat Messenger Functionality
    const chatWindow = document.getElementById('chat-window');
    const chatWindowContent = document.getElementById('chat-window-content');
    const mainFeedContent = document.getElementById('main-feed-content');
    const minimizeChat = document.getElementById('minimize-chat');
    const conversationsList = document.getElementById('conversations-list');
    const activeChat = document.getElementById('active-chat');
    
    // Initialize chat window content
    if (chatWindowContent && chatWindowContent.innerHTML) {
        // Store the content for later use
        const chatHTML = chatWindowContent.innerHTML;
    }
    const backToConversations = document.getElementById('back-to-conversations');
    const messageInput = document.getElementById('message-input');
    const sendMessageBtn = document.getElementById('send-message-btn');
    const messagesContainer = document.getElementById('messages-container');
    const newMessageBtn = document.getElementById('new-message-btn');

    // Enhanced Chat State
    let currentConversationId = null;
    let typingTimeout = null;
    let isTyping = false;

    // Dummy messages data with more details
    const messagesData = {
        'sarah-mitchell': [
            { sender: 'sarah', text: 'Hey! Thanks for joining my yoga class! 🧘‍♀️', time: '10:30 AM', read: true },
            { sender: 'me', text: 'It was amazing! Your instructions were so clear. I learned a lot!', time: '10:32 AM', read: true },
            { sender: 'sarah', text: 'Thanks for the yoga tips! Looking forward to the next session.', time: '2:00 PM', read: false },
        ],
        'michael-chen': [
            { sender: 'michael', text: 'See you at the meditation session! 🧘', time: '1:00 PM', read: true },
        ],
        'emma-rodriguez': [
            { sender: 'emma', text: 'The recipe was amazing! My family loved it. Can you share more?', time: '3:00 PM', read: false },
        ],
        'david-park': [
            { sender: 'david', text: 'Great progress on your fitness journey! Keep it up! 💪', time: '5:00 PM', read: true },
        ],
    };

    // Toggle chat window in main column
    function toggleChatWindow() {
        const mainFeedContent = document.getElementById('main-feed-content');
        const chatWindowContent = document.getElementById('chat-window-content');
        const isHidden = chatWindow.classList.contains('hidden');
        
        if (isHidden) {
            // Show chat window, hide posts
            chatWindow.classList.remove('hidden');
            // Copy content from chat-window-content to chat-window
            if (chatWindowContent && chatWindowContent.innerHTML) {
                chatWindow.innerHTML = chatWindowContent.innerHTML;
                // Re-initialize chat functionality after content is moved
                setTimeout(() => {
                    initializeChatAfterLoad();
                }, 100);
            }
            // Hide all posts and post creation
            const allPosts = mainFeedContent.querySelectorAll('.bg-white.rounded-2xl:not(#chat-window), .bg-white.rounded-2xl:not(#chat-window) ~ *');
            allPosts.forEach(post => {
                if (post.id !== 'chat-window' && post.parentElement === mainFeedContent) {
                    post.style.display = 'none';
                }
            });
            // Hide post creation input
            const postCreation = mainFeedContent.querySelector('.bg-white.rounded-2xl:first-of-type:not(#chat-window)');
            if (postCreation) postCreation.style.display = 'none';
        } else {
            // Hide chat window, show posts
            chatWindow.classList.add('hidden');
            // Show all posts and post creation
            showAllPosts();
        }
        
        // Hide notification badge
        const sidebarBadge = document.getElementById('sidebar-chat-badge');
        if (sidebarBadge) sidebarBadge.classList.add('hidden');
    }

    // Sidebar chat button
    const sidebarChatBtn = document.getElementById('sidebar-chat-btn');
    if (sidebarChatBtn) {
        sidebarChatBtn.addEventListener('click', function(e) {
            e.preventDefault();
            toggleChatWindow();
            // Set Messages as active
            setActiveNavItem('messages');
        });
    }
    
    // Set active navigation item
    function setActiveNavItem(activeId) {
        // Remove active state from all nav items
        document.querySelectorAll('.nav-menu-item').forEach(item => {
            item.style.backgroundColor = '';
            item.style.color = 'rgb(74, 56, 54)';
        });
        
        // Set active state for selected item
        let activeItem = null;
        if (activeId === 'news-feed') {
            activeItem = document.getElementById('nav-news-feed');
        } else if (activeId === 'saved-posts') {
            activeItem = document.getElementById('nav-saved-posts');
        } else if (activeId === 'events') {
            activeItem = document.getElementById('nav-events');
        } else if (activeId === 'challenges') {
            activeItem = document.getElementById('nav-challenges');
        } else if (activeId === 'messages') {
            activeItem = document.getElementById('sidebar-chat-btn');
        }
        
        if (activeItem) {
            activeItem.style.backgroundColor = '#909A78';
            activeItem.style.color = 'white';
        }
    }
    
    // Navigation menu item click handlers
    document.getElementById('nav-news-feed')?.addEventListener('click', function(e) {
        e.preventDefault();
        setActiveNavItem('news-feed');
        // Hide chat if open
        const chatWindow = document.getElementById('chat-window');
        if (chatWindow && !chatWindow.classList.contains('hidden')) {
            toggleChatWindow();
        }
        // Show all posts
        showAllPosts();
    });
    
    // Show all posts function
    function showAllPosts() {
        const mainFeedContent = document.getElementById('main-feed-content');
        if (!mainFeedContent) return;
        
        // Show all posts and post creation
        const allPosts = mainFeedContent.querySelectorAll('.bg-white.rounded-2xl:not(#chat-window)');
        allPosts.forEach(post => {
            if (post.id !== 'chat-window') {
                post.style.display = '';
            }
        });
    }
    
    document.getElementById('nav-saved-posts')?.addEventListener('click', function(e) {
        e.preventDefault();
        setActiveNavItem('saved-posts');
        const chatWindow = document.getElementById('chat-window');
        if (chatWindow && !chatWindow.classList.contains('hidden')) {
            toggleChatWindow();
        }
    });
    
    document.getElementById('nav-events')?.addEventListener('click', function(e) {
        e.preventDefault();
        setActiveNavItem('events');
        const chatWindow = document.getElementById('chat-window');
        if (chatWindow && !chatWindow.classList.contains('hidden')) {
            toggleChatWindow();
        }
    });
    
    document.getElementById('nav-challenges')?.addEventListener('click', function(e) {
        e.preventDefault();
        setActiveNavItem('challenges');
        const chatWindow = document.getElementById('chat-window');
        if (chatWindow && !chatWindow.classList.contains('hidden')) {
            toggleChatWindow();
        }
    });

    // Initialize chat functions after content is loaded
    function initializeChatAfterLoad() {
        // Re-initialize minimize chat button
        const minimizeChatBtn = document.getElementById('minimize-chat');
        if (minimizeChatBtn) {
            minimizeChatBtn.addEventListener('click', function() {
                toggleChatWindow();
            });
        }
        
        // Re-initialize conversation click handlers
        const conversationsList = document.getElementById('conversations-list');
        if (conversationsList) {
            const conversationItems = conversationsList.querySelectorAll('.conversation-item');
            conversationItems.forEach(item => {
                item.addEventListener('click', function() {
                    const conversationId = this.getAttribute('data-conversation');
                    openChat(conversationId);
                    // Mark as read
                    const unreadBadge = this.querySelector('.bg-primary');
                    if (unreadBadge) {
                        unreadBadge.remove();
                    }
                });
            });
        }
        
        // Re-initialize other chat elements
        const backToConversations = document.getElementById('back-to-conversations');
        const messageInput = document.getElementById('message-input');
        const sendMessageBtn = document.getElementById('send-message-btn');
        const messagesContainer = document.getElementById('messages-container');
        const activeChat = document.getElementById('active-chat');
        const searchMessagesBtn = document.getElementById('search-messages-btn');
        const chatSearchBar = document.getElementById('chat-search-bar');
        const conversationSearch = document.getElementById('conversation-search');
        const attachFileBtn = document.getElementById('attach-file-btn');
        const emojiBtn = document.getElementById('emoji-btn');
        const newMessageBtn = document.getElementById('new-message-btn');
        const videoCallBtn = document.getElementById('video-call-btn');
        
        // Back to conversations
        if (backToConversations) {
            backToConversations.addEventListener('click', function() {
                if (conversationsList) conversationsList.classList.remove('hidden');
                if (activeChat) activeChat.classList.add('hidden');
                if (chatSearchBar) chatSearchBar.classList.add('hidden');
                currentConversationId = null;
            });
        }
        
        // Search messages button
        if (searchMessagesBtn) {
            searchMessagesBtn.addEventListener('click', function() {
                if (chatSearchBar) {
                    chatSearchBar.classList.toggle('hidden');
                    if (!chatSearchBar.classList.contains('hidden') && conversationSearch) {
                        conversationSearch.focus();
                    }
                }
            });
        }
        
        // Conversation search
        if (conversationSearch) {
            conversationSearch.addEventListener('input', function() {
                const query = this.value.toLowerCase().trim();
                filterConversations(query);
            });
        }
        
        // Initialize message input and send button
        if (messageInput && sendMessageBtn) {
            messageInput.addEventListener('input', function() {
                this.style.height = 'auto';
                this.style.height = Math.min(this.scrollHeight, 120) + 'px';
                sendMessageBtn.disabled = this.value.trim() === '';
                handleTyping();
            });
            
            sendMessageBtn.addEventListener('click', function() {
                sendMessage();
            });
            
            messageInput.addEventListener('keydown', function(e) {
                if (e.key === 'Enter' && !e.shiftKey) {
                    e.preventDefault();
                    if (!sendMessageBtn.disabled) {
                        sendMessage();
                    }
                }
            });
        }
        
        // Attach file button
        if (attachFileBtn) {
            attachFileBtn.addEventListener('click', function() {
                const input = document.createElement('input');
                input.type = 'file';
                input.accept = 'image/*,video/*,.pdf,.doc,.docx';
                input.onchange = function(e) {
                    const file = e.target.files[0];
                    if (file) {
                        sendFileMessage(file);
                    }
                };
                input.click();
            });
        }
        
        // Emoji button
        if (emojiBtn) {
            emojiBtn.addEventListener('click', function() {
                const emojis = ['😊', '👍', '❤️', '🎉', '🙏', '💪', '🧘‍♀️', '✨', '🔥', '⭐', '💯', '🎯'];
                const randomEmoji = emojis[Math.floor(Math.random() * emojis.length)];
                if (messageInput) {
                    messageInput.value += randomEmoji + ' ';
                    messageInput.focus();
                    messageInput.dispatchEvent(new Event('input'));
                }
            });
        }
        
        // New message button
        if (newMessageBtn) {
            newMessageBtn.addEventListener('click', function() {
                showNewMessageModal();
            });
        }
        
        // Video call button
        if (videoCallBtn) {
            videoCallBtn.addEventListener('click', function() {
                if (currentConversationId) {
                    const name = document.getElementById('active-chat-name');
                    if (name) {
                        alert('Video call feature - would initiate video call with ' + name.textContent);
                    }
                }
            });
        }
        
        // Set chat window height
        const chatWindow = document.getElementById('chat-window');
        if (chatWindow) {
            chatWindow.style.height = 'calc(100vh - 200px)';
            chatWindow.style.maxHeight = '800px';
            chatWindow.style.minHeight = '600px';
        }
        
        // Ensure conversations list has proper height
        if (conversationsList) {
            conversationsList.style.maxHeight = 'calc(100vh - 300px)';
            conversationsList.style.overflowY = 'auto';
        }
        
        // Ensure messages container has proper height
        if (messagesContainer) {
            messagesContainer.style.maxHeight = 'calc(100vh - 400px)';
            messagesContainer.style.overflowY = 'auto';
        }
    }
    
    // Filter conversations
    function filterConversations(query) {
        const conversationItems = document.querySelectorAll('.conversation-item');
        conversationItems.forEach(item => {
            const name = item.getAttribute('data-name').toLowerCase();
            const lastMessage = item.querySelector('p').textContent.toLowerCase();
            if (name.includes(query) || lastMessage.includes(query)) {
                item.style.display = '';
            } else {
                item.style.display = 'none';
            }
        });
    }
    
    // Show new message modal
    function showNewMessageModal() {
        alert('New message feature - would open a modal to start a new conversation');
    }
    
    // Handle typing indicator
    function handleTyping() {
        if (!currentConversationId) return;
        
        const typingContainer = document.getElementById('typing-indicator-container');
        if (!typingContainer) return;
        
        // Show typing indicator
        typingContainer.classList.remove('hidden');
        
        // Clear existing timeout
        if (typingTimeout) {
            clearTimeout(typingTimeout);
        }
        
        // Hide typing indicator after 2 seconds of no typing
        typingTimeout = setTimeout(() => {
            typingContainer.classList.add('hidden');
        }, 2000);
    }
    
    // Note: All chat functionality is initialized in initializeChatAfterLoad() 
    // which is called when chat window is opened

    function openChat(conversationId) {
        const conversation = document.querySelector(`[data-conversation="${conversationId}"]`);
        if (!conversation) return;

        currentConversationId = conversationId;

        // Get conversation data
        const name = conversation.querySelector('h4').textContent;
        const avatar = conversation.querySelector('img').src;
        const isOnline = conversation.querySelector('.bg-green-500') !== null;

        // Update active chat header
        document.getElementById('active-chat-name').textContent = name;
        document.getElementById('active-chat-avatar').src = avatar;
        const statusText = document.getElementById('status-text');
        const typingIndicator = document.getElementById('typing-indicator');
        
        if (isOnline) {
            document.getElementById('active-chat-online').classList.remove('hidden');
            statusText.textContent = 'Active now';
            typingIndicator.classList.add('hidden');
        } else {
            document.getElementById('active-chat-online').classList.add('hidden');
            statusText.textContent = 'Offline';
            typingIndicator.classList.add('hidden');
        }

        // Load messages
        loadMessages(conversationId);

        // Show active chat, hide conversations
        const conversationsList = document.getElementById('conversations-list');
        const activeChat = document.getElementById('active-chat');
        const chatSearchBar = document.getElementById('chat-search-bar');
        const messageInput = document.getElementById('message-input');
        
        if (conversationsList) conversationsList.classList.add('hidden');
        if (activeChat) activeChat.classList.remove('hidden');
        if (chatSearchBar) chatSearchBar.classList.add('hidden');
        
        // Focus input
        if (messageInput) {
            setTimeout(() => messageInput.focus(), 100);
        }
    }

    function loadMessages(conversationId) {
        const messagesContainer = document.getElementById('messages-container');
        if (!messagesContainer) return;
        
        const messages = messagesData[conversationId] || [];
        messagesContainer.innerHTML = '';

        let lastDate = null;
        messages.forEach((msg, index) => {
            // Add date separator if needed
            const msgDate = msg.time.split(' ')[1] || 'Today';
            if (lastDate !== msgDate) {
                const dateDiv = document.createElement('div');
                dateDiv.className = 'flex justify-center my-3';
                dateDiv.innerHTML = `<span class="text-xs px-3 py-1 rounded-full" style="background-color: rgba(0,0,0,0.1); color: rgb(74, 56, 54); opacity: 0.8; font-weight: 500;">${msgDate}</span>`;
                messagesContainer.appendChild(dateDiv);
                lastDate = msgDate;
            }

            const messageDiv = document.createElement('div');
            messageDiv.className = `flex ${msg.sender === 'me' ? 'justify-end' : 'justify-start'} mb-2 animate-fade-in`;
            messageDiv.style.animationDelay = (index * 0.05) + 's';
            
            const isMe = msg.sender === 'me';
            messageDiv.innerHTML = `
                <div class="flex items-end gap-2 max-w-[75%] ${isMe ? 'flex-row-reverse' : ''}">
                    ${!isMe ? `<img src="${document.getElementById('active-chat-avatar').src}" alt="" class="w-6 h-6 rounded-full object-cover flex-shrink-0 mb-1">` : ''}
                    <div class="${isMe ? 'bg-primary text-white' : 'bg-white'} rounded-2xl px-3 py-2 shadow-sm" style="${isMe ? 'background-color: #909A78; border-bottom-right-radius: 4px;' : 'border: 1px solid #E5E5E5; border-bottom-left-radius: 4px;'}">
                        <p class="text-sm leading-relaxed whitespace-pre-wrap" style="font-family: 'Inter', sans-serif; word-break: break-word; ${isMe ? 'color: white;' : 'color: rgb(74, 56, 54);'}">${escapeHtml(msg.text)}</p>
                        <div class="flex items-center justify-end gap-1 mt-1">
                            <span class="text-xs opacity-70" style="font-family: 'Inter', sans-serif; ${isMe ? 'color: rgba(255,255,255,0.8);' : 'color: rgb(74, 56, 54); opacity: 0.6;'}">${msg.time}</span>
                            ${isMe ? `<svg class="w-3 h-3 ${msg.read ? 'text-white opacity-80' : 'text-white opacity-50'}" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                            </svg>` : ''}
                        </div>
                    </div>
                </div>
            `;
            
            messagesContainer.appendChild(messageDiv);
        });

        // Scroll to bottom smoothly
        setTimeout(() => {
            messagesContainer.scrollTo({
                top: messagesContainer.scrollHeight,
                behavior: 'smooth'
            });
        }, 100);
    }

    function sendMessage() {
        const messageInput = document.getElementById('message-input');
        const sendMessageBtn = document.getElementById('send-message-btn');
        const messagesContainer = document.getElementById('messages-container');
        
        if (!messageInput || !currentConversationId || !messagesContainer) return;
        
        const message = messageInput.value.trim();
        if (!message) return;

        // Disable send button
        if (sendMessageBtn) {
            sendMessageBtn.disabled = true;
        }

        // Add message to UI
        const now = new Date();
        const time = now.toLocaleTimeString('en-US', { hour: '2-digit', minute: '2-digit' });
        
        const messageDiv = document.createElement('div');
        messageDiv.className = 'flex justify-end mb-2';
        messageDiv.innerHTML = `
            <div class="flex items-end gap-2 max-w-[75%] flex-row-reverse">
                <div class="bg-primary text-white rounded-2xl px-4 py-2.5 shadow-sm" style="background: linear-gradient(135deg, #909A78 0%, #7a8568 100%);">
                    <p class="text-sm leading-relaxed whitespace-pre-wrap" style="font-family: 'Inter', sans-serif; word-break: break-word;">${escapeHtml(message)}</p>
                    <div class="flex items-center justify-end gap-1.5 mt-1.5">
                        <span class="text-xs opacity-70" style="font-family: 'Inter', sans-serif;">${time}</span>
                        <svg class="w-3 h-3 text-white opacity-50" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                        </svg>
                    </div>
                </div>
            </div>
        `;
        
        messagesContainer.appendChild(messageDiv);
        messageInput.value = '';
        messageInput.style.height = 'auto';
        
        // Re-enable send button
        if (sendMessageBtn) {
            sendMessageBtn.disabled = true;
        }
        
        // Add to messages data
        if (!messagesData[currentConversationId]) {
            messagesData[currentConversationId] = [];
        }
        messagesData[currentConversationId].push({
            sender: 'me',
            text: message,
            time: time,
            read: false
        });
        
        // Scroll to bottom
        setTimeout(() => {
            messagesContainer.scrollTo({
                top: messagesContainer.scrollHeight,
                behavior: 'smooth'
            });
        }, 50);

        // Add to messages data
        if (!messagesData[currentConversationId]) {
            messagesData[currentConversationId] = [];
        }
        messagesData[currentConversationId].push({
            sender: 'me',
            text: message,
            time: time,
            read: false
        });

        // Simulate response after 1-2 seconds
        setTimeout(() => {
            simulateTyping();
            setTimeout(() => {
                receiveMessage();
            }, 1500);
        }, 1000 + Math.random() * 1000);
    }

    function sendFileMessage(file) {
        const messagesContainer = document.getElementById('messages-container');
        if (!messagesContainer || !currentConversationId) return;
        
        const reader = new FileReader();
        reader.onload = function(e) {
            const isImage = file.type.startsWith('image/');
            const now = new Date();
            const time = now.toLocaleTimeString('en-US', { hour: '2-digit', minute: '2-digit' });
            
            const messageDiv = document.createElement('div');
            messageDiv.className = 'flex justify-end mb-2';
            
            if (isImage) {
                messageDiv.innerHTML = `
                    <div class="flex items-end gap-2 max-w-[75%] flex-row-reverse">
                        <div class="bg-primary text-white rounded-2xl p-2 shadow-sm" style="background: linear-gradient(135deg, #909A78 0%, #7a8568 100%);">
                            <img src="${e.target.result}" alt="Attachment" class="max-w-full rounded-lg max-h-64 object-cover">
                            <div class="flex items-center justify-end gap-1.5 mt-1.5">
                                <span class="text-xs opacity-70" style="font-family: 'Inter', sans-serif;">${time}</span>
                            </div>
                        </div>
                    </div>
                `;
            } else {
                messageDiv.innerHTML = `
                    <div class="flex items-end gap-2 max-w-[75%] flex-row-reverse">
                        <div class="bg-primary text-white rounded-2xl px-4 py-2.5 shadow-sm" style="background: linear-gradient(135deg, #909A78 0%, #7a8568 100%);">
                            <div class="flex items-center gap-2">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"></path>
                                </svg>
                                <span class="text-sm" style="font-family: 'Inter', sans-serif;">${file.name}</span>
                            </div>
                            <div class="flex items-center justify-end gap-1.5 mt-1.5">
                                <span class="text-xs opacity-70" style="font-family: 'Inter', sans-serif;">${time}</span>
                            </div>
                        </div>
                    </div>
                `;
            }
            
            messagesContainer.appendChild(messageDiv);
            
            // Add to messages data
            if (!messagesData[currentConversationId]) {
                messagesData[currentConversationId] = [];
            }
            messagesData[currentConversationId].push({
                sender: 'me',
                text: isImage ? '[Image]' : `[File: ${file.name}]`,
                time: time,
                read: false,
                file: e.target.result
            });
            
            setTimeout(() => {
                messagesContainer.scrollTo({
                    top: messagesContainer.scrollHeight,
                    behavior: 'smooth'
                });
            }, 50);
        };
        reader.readAsDataURL(file);
    }

    function receiveMessage() {
        const messagesContainer = document.getElementById('messages-container');
        const activeChatAvatar = document.getElementById('active-chat-avatar');
        const typingContainer = document.getElementById('typing-indicator-container');
        
        if (!currentConversationId || !messagesContainer || !activeChatAvatar) return;
        
        const responses = [
            'That sounds great! 👍',
            'Thanks for sharing! 😊',
            'I appreciate that! 🙏',
            'Looking forward to it! ✨',
            'Awesome! Keep it up! 💪'
        ];
        
        const response = responses[Math.floor(Math.random() * responses.length)];
        const now = new Date();
        const time = now.toLocaleTimeString('en-US', { hour: '2-digit', minute: '2-digit' });
        
        const messageDiv = document.createElement('div');
        messageDiv.className = 'flex justify-start mb-2 animate-fade-in';
        const avatar = activeChatAvatar.src;
        
        messageDiv.innerHTML = `
            <div class="flex items-end gap-2 max-w-[75%]">
                <img src="${avatar}" alt="" class="w-6 h-6 rounded-full object-cover flex-shrink-0">
                <div class="bg-white rounded-2xl px-4 py-2.5 shadow-sm" style="border: 1px solid #E5E5E5;">
                    <p class="text-sm leading-relaxed" style="font-family: 'Inter', sans-serif; color: rgb(74, 56, 54);">${escapeHtml(response)}</p>
                    <div class="flex items-center justify-end gap-1.5 mt-1.5">
                        <span class="text-xs opacity-70" style="font-family: 'Inter', sans-serif; color: rgb(74, 56, 54);">${time}</span>
                    </div>
                </div>
            </div>
        `;
        
        messagesContainer.appendChild(messageDiv);
        
        // Hide typing indicator
        if (typingContainer) {
            typingContainer.classList.add('hidden');
        }
        
        // Add to messages data
        if (!messagesData[currentConversationId]) {
            messagesData[currentConversationId] = [];
        }
        messagesData[currentConversationId].push({
            sender: currentConversationId.split('-')[0],
            text: response,
            time: time,
            read: true
        });
        
        // Scroll to bottom
        setTimeout(() => {
            messagesContainer.scrollTo({
                top: messagesContainer.scrollHeight,
                behavior: 'smooth'
            });
        }, 50);
    }

    function simulateTyping() {
        const typingContainer = document.getElementById('typing-indicator-container');
        const typingUserName = document.getElementById('typing-user-name');
        const userName = document.getElementById('active-chat-name').textContent;
        
        typingUserName.textContent = userName;
        typingContainer.classList.remove('hidden');
    }

    function handleTyping() {
        if (!currentConversationId) return;
        
        clearTimeout(typingTimeout);
        
        if (!isTyping) {
            isTyping = true;
            // In a real app, send typing indicator to server
        }
        
        typingTimeout = setTimeout(() => {
            isTyping = false;
            // In a real app, stop typing indicator
        }, 1000);
    }

    function filterConversations(query) {
        const items = document.querySelectorAll('.conversation-item');
        let visibleCount = 0;
        
        items.forEach(item => {
            const name = item.dataset.name.toLowerCase();
            if (name.includes(query)) {
                item.style.display = 'flex';
                visibleCount++;
            } else {
                item.style.display = 'none';
            }
        });
    }

    function showNewMessageModal() {
        // In a real app, this would show a contact list
        const contacts = ['Sarah Mitchell', 'Michael Chen', 'Emma Rodriguez', 'David Park', 'Luna Williams'];
        const contact = contacts[Math.floor(Math.random() * contacts.length)];
        alert(`Starting new conversation with ${contact}`);
    }

    function escapeHtml(text) {
        const div = document.createElement('div');
        div.textContent = text;
        return div.innerHTML;
    }

    // Update unread count
    function updateUnreadCount() {
        const unreadItems = document.querySelectorAll('.conversation-item .bg-primary');
        const totalUnread = Array.from(unreadItems).reduce((sum, badge) => {
            return sum + parseInt(badge.textContent) || 0;
        }, 0);
        
        const notification = document.getElementById('chat-notification');
        if (totalUnread > 0) {
            notification.textContent = totalUnread > 9 ? '9+' : totalUnread;
            notification.classList.remove('hidden');
        } else {
            notification.classList.add('hidden');
        }
    }

    // Initial unread count
    updateUnreadCount();
});
</script>

<?php
get_footer();
?>
