<?php
/**
 * Navigation Bar Template
 *
 * @package NourishLearnEngage
 */

$current_user = nle_get_current_user();
$user_initials = 'U';
if ($current_user) {
    $first = $current_user['first_name'] ?? '';
    $last = $current_user['last_name'] ?? '';
    if ($first && $last) {
        $user_initials = strtoupper(substr($first, 0, 1) . substr($last, 0, 1));
    } elseif ($current_user['email']) {
        $user_initials = strtoupper(substr($current_user['email'], 0, 1));
    }
}

// Menu will be loaded via wp_nav_menu()
?>

<nav class="fixed top-0 left-0 right-0 z-50 bg-background/95 backdrop-blur-md border-b border-border/50" id="navbar" style="height: 90px;">
    <div class="container-wellness h-full">
        <div class="flex items-center justify-between h-full">
            <!-- Logo -->
            <a href="<?php echo esc_url(home_url('/')); ?>" class="flex items-center gap-1">
                <img 
                    src="<?php echo esc_url(get_template_directory_uri() . '/assets/images/floara-logo.png'); ?>" 
                    alt="FLOARA" 
                    class="h-12 md:h-14 w-auto"
                />
            </a>

            <!-- Desktop Navigation -->
            <div class="hidden lg:flex items-center gap-8">
                <?php
                if (has_nav_menu('primary')) {
                    wp_nav_menu(array(
                        'theme_location' => 'primary',
                        'container' => false,
                        'menu_class' => 'flex items-center gap-8',
                        'fallback_cb' => false,
                        'walker' => new NLE_Nav_Walker(),
                        'items_wrap' => '<div class="flex items-center gap-8">%3$s</div>',
                    ));
                } else {
                    nle_fallback_menu();
                }
                ?>
            </div>

            <!-- Desktop CTA -->
            <div class="hidden lg:flex items-center gap-3">
                <?php 
                $is_instructor = false;
                if ($current_user) {
                    $user_id = get_current_user_id();
                    $is_instructor = get_user_meta($user_id, 'is_instructor', true) === '1' || get_user_meta($user_id, 'is_instructor', true) === true;
                }
                ?>
                
                <?php if ($current_user) : ?>
                    <div class="flex items-center gap-3">
                        <!-- Dashboard Button -->
                        <?php if ($is_instructor) : ?>
                            <a href="<?php echo esc_url(home_url('/instructor-dashboard/')); ?>" 
                               class="px-5 py-2.5 text-sm font-semibold uppercase tracking-wide text-white rounded hover:opacity-90 transition-opacity flex items-center gap-2" 
                               style="background-color: #909A78; font-family: 'Inter', sans-serif;">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                                </svg>
                                Dashboard
                            </a>
                        <?php else : ?>
                            <a href="<?php echo esc_url(home_url('/dashboard/')); ?>" 
                               class="px-5 py-2.5 text-sm font-semibold uppercase tracking-wide text-white rounded hover:opacity-90 transition-opacity flex items-center gap-2" 
                               style="background-color: #909A78; font-family: 'Inter', sans-serif;">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                                </svg>
                                Dashboard
                            </a>
                        <?php endif; ?>
                        
                        <!-- User Menu Dropdown -->
                        <div class="relative group">
                            <button class="flex items-center gap-2 px-2 py-1 text-xs font-medium uppercase tracking-wide hover:bg-muted rounded transition-colors">
                                <div class="w-8 h-8 rounded-full bg-primary text-primary-foreground flex items-center justify-center text-xs" style="background-color: #909A78;">
                                    <?php echo esc_html($user_initials); ?>
                                </div>
                                <span style="font-family: 'Inter', sans-serif; color: rgb(74, 56, 54);"><?php echo esc_html($current_user['first_name'] ?: 'Account'); ?></span>
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                                </svg>
                            </button>
                            <div class="absolute right-0 mt-2 w-48 bg-white border border-gray-200 rounded-lg shadow-lg opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all z-50" style="font-family: 'Inter', sans-serif;">
                                <a href="<?php echo esc_url(get_permalink(get_page_by_path('profile'))); ?>" 
                                   class="block px-4 py-2 text-sm hover:bg-gray-50" style="color: rgb(74, 56, 54);">
                                    My Profile
                                </a>
                                <hr class="my-1 border-gray-200">
                                <a href="<?php echo esc_url(wp_logout_url(home_url())); ?>" 
                                   class="block px-4 py-2 text-sm hover:bg-gray-50" style="color: #ef4444;">
                                    Sign Out
                                </a>
                            </div>
                        </div>
                    </div>
                <?php else : ?>
                    <div class="flex items-center gap-2">
                        <!-- Register Dropdown -->
                        <div class="relative" id="register-dropdown-container">
                            <button class="px-4 py-2 text-sm font-medium uppercase tracking-wide hover:bg-gray-50 rounded transition-colors flex items-center gap-2" style="font-family: 'Inter', sans-serif; color: rgb(74, 56, 54);" id="register-dropdown-btn">
                                Register
                                <svg class="w-4 h-4 transition-transform" id="register-arrow" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                                </svg>
                            </button>
                            <div class="absolute right-0 mt-2 w-72 bg-white border border-gray-200 rounded-lg shadow-lg opacity-0 invisible transition-all z-50" id="register-dropdown" style="font-family: 'Inter', sans-serif;">
                                <div class="p-2">
                                    <a href="<?php echo esc_url(home_url('/register/')); ?>" 
                                       class="flex items-center gap-3 px-4 py-3 text-sm hover:bg-gray-50 rounded transition-colors" style="color: rgb(74, 56, 54);">
                                        <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                                        </svg>
                                        <div>
                                            <div class="font-semibold">User Register</div>
                                            <div class="text-xs opacity-70">Create a student account</div>
                                        </div>
                                    </a>
                                    <a href="<?php echo esc_url(home_url('/instructor-register/')); ?>" 
                                       class="flex items-center gap-3 px-4 py-3 text-sm hover:bg-gray-50 rounded transition-colors" style="color: rgb(74, 56, 54);">
                                        <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                                        </svg>
                                        <div>
                                            <div class="font-semibold">Instructor Register</div>
                                            <div class="text-xs opacity-70">Become an instructor</div>
                                        </div>
                                    </a>
                                </div>
                                <hr class="my-1 border-gray-200">
                                <div class="p-2">
                                    <a href="<?php echo esc_url(home_url('/login/')); ?>" 
                                       class="block px-4 py-2 text-xs text-center hover:bg-gray-50 rounded transition-colors" style="color: rgb(74, 56, 54);">
                                        Already have an account? <span class="font-semibold" style="color: #909A78;">Login</span>
                                    </a>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Login Dropdown -->
                        <div class="relative" id="login-dropdown-container">
                            <button class="px-5 py-2.5 text-sm font-semibold uppercase tracking-wide text-white rounded hover:opacity-90 transition-opacity flex items-center gap-2" style="background-color: #909A78; font-family: 'Inter', sans-serif;" id="login-dropdown-btn">
                                Login
                                <svg class="w-4 h-4 transition-transform" id="login-arrow" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                                </svg>
                            </button>
                            <div class="absolute right-0 mt-2 w-72 bg-white border border-gray-200 rounded-lg shadow-lg opacity-0 invisible transition-all z-50" id="login-dropdown" style="font-family: 'Inter', sans-serif;">
                                <div class="p-2">
                                    <a href="<?php echo esc_url(home_url('/login/')); ?>" 
                                       class="flex items-center gap-3 px-4 py-3 text-sm hover:bg-gray-50 rounded transition-colors" style="color: rgb(74, 56, 54);">
                                        <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                                        </svg>
                                        <div>
                                            <div class="font-semibold">User Login</div>
                                            <div class="text-xs opacity-70">Sign in as a student</div>
                                        </div>
                                    </a>
                                    <a href="<?php echo esc_url(home_url('/instructor-login/')); ?>" 
                                       class="flex items-center gap-3 px-4 py-3 text-sm hover:bg-gray-50 rounded transition-colors" style="color: rgb(74, 56, 54);">
                                        <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                                        </svg>
                                        <div>
                                            <div class="font-semibold">Instructor Login</div>
                                            <div class="text-xs opacity-70">Sign in as an instructor</div>
                                        </div>
                                    </a>
                                </div>
                                <hr class="my-1 border-gray-200">
                                <div class="p-2">
                                    <a href="<?php echo esc_url(home_url('/register/')); ?>" 
                                       class="block px-4 py-2 text-xs text-center hover:bg-gray-50 rounded transition-colors" style="color: rgb(74, 56, 54);">
                                        Don't have an account? <span class="font-semibold" style="color: #909A78;">Register</span>
                                    </a>
                                </div>
                            </div>
                        </div>
                        
                        <script>
                        document.addEventListener('DOMContentLoaded', function() {
                            // Register Dropdown
                            const registerBtn = document.getElementById('register-dropdown-btn');
                            const registerDropdown = document.getElementById('register-dropdown');
                            const registerArrow = document.getElementById('register-arrow');
                            const registerContainer = document.getElementById('register-dropdown-container');
                            
                            if (registerBtn && registerDropdown) {
                                registerBtn.addEventListener('click', function(e) {
                                    e.stopPropagation();
                                    const isVisible = registerDropdown.classList.contains('opacity-100');
                                    
                                    if (isVisible) {
                                        registerDropdown.classList.remove('opacity-100', 'visible');
                                        registerDropdown.classList.add('opacity-0', 'invisible');
                                        registerArrow.style.transform = 'rotate(0deg)';
                                    } else {
                                        registerDropdown.classList.remove('opacity-0', 'invisible');
                                        registerDropdown.classList.add('opacity-100', 'visible');
                                        registerArrow.style.transform = 'rotate(180deg)';
                                    }
                                });
                                
                                // Close register dropdown when clicking outside
                                document.addEventListener('click', function(e) {
                                    if (!registerContainer.contains(e.target)) {
                                        registerDropdown.classList.remove('opacity-100', 'visible');
                                        registerDropdown.classList.add('opacity-0', 'invisible');
                                        registerArrow.style.transform = 'rotate(0deg)';
                                    }
                                });
                            }
                            
                            // Login Dropdown
                            const loginBtn = document.getElementById('login-dropdown-btn');
                            const loginDropdown = document.getElementById('login-dropdown');
                            const loginArrow = document.getElementById('login-arrow');
                            const loginContainer = document.getElementById('login-dropdown-container');
                            
                            if (loginBtn && loginDropdown) {
                                loginBtn.addEventListener('click', function(e) {
                                    e.stopPropagation();
                                    const isVisible = loginDropdown.classList.contains('opacity-100');
                                    
                                    if (isVisible) {
                                        loginDropdown.classList.remove('opacity-100', 'visible');
                                        loginDropdown.classList.add('opacity-0', 'invisible');
                                        loginArrow.style.transform = 'rotate(0deg)';
                                    } else {
                                        loginDropdown.classList.remove('opacity-0', 'invisible');
                                        loginDropdown.classList.add('opacity-100', 'visible');
                                        loginArrow.style.transform = 'rotate(180deg)';
                                    }
                                });
                                
                                // Close login dropdown when clicking outside
                                document.addEventListener('click', function(e) {
                                    if (!loginContainer.contains(e.target)) {
                                        loginDropdown.classList.remove('opacity-100', 'visible');
                                        loginDropdown.classList.add('opacity-0', 'invisible');
                                        loginArrow.style.transform = 'rotate(0deg)';
                                    }
                                });
                            }
                            
                            // Close one dropdown when opening the other
                            if (registerBtn && loginBtn) {
                                registerBtn.addEventListener('click', function() {
                                    if (loginDropdown && loginDropdown.classList.contains('opacity-100')) {
                                        loginDropdown.classList.remove('opacity-100', 'visible');
                                        loginDropdown.classList.add('opacity-0', 'invisible');
                                        loginArrow.style.transform = 'rotate(0deg)';
                                    }
                                });
                                
                                loginBtn.addEventListener('click', function() {
                                    if (registerDropdown && registerDropdown.classList.contains('opacity-100')) {
                                        registerDropdown.classList.remove('opacity-100', 'visible');
                                        registerDropdown.classList.add('opacity-0', 'invisible');
                                        registerArrow.style.transform = 'rotate(0deg)';
                                    }
                                });
                            }
                        });
                        </script>
                    </div>
                <?php endif; ?>
            </div>

            <!-- Mobile Menu Button -->
            <button class="lg:hidden p-2" id="mobile-menu-toggle" aria-label="Toggle menu">
                <svg class="w-6 h-6 text-foreground" fill="none" stroke="currentColor" viewBox="0 0 24 24" id="menu-icon">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                </svg>
                <svg class="w-6 h-6 text-foreground hidden" fill="none" stroke="currentColor" viewBox="0 0 24 24" id="close-icon">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                </svg>
            </button>
        </div>

        <!-- Mobile Navigation -->
        <div class="lg:hidden hidden py-4 border-t border-border/50" id="mobile-menu">
            <div class="flex flex-col gap-1">
                <?php
                if (has_nav_menu('primary')) {
                    wp_nav_menu(array(
                        'theme_location' => 'primary',
                        'container' => false,
                        'menu_class' => 'flex flex-col gap-1',
                        'fallback_cb' => false,
                        'walker' => new NLE_Nav_Walker_Mobile(),
                        'items_wrap' => '<div class="flex flex-col gap-1">%3$s</div>',
                    ));
                } else {
                    nle_fallback_menu_mobile();
                }
                ?>
                <div class="flex flex-col gap-3 pt-4 mt-2 border-t border-border/50">
                    <?php 
                    $is_instructor = false;
                    if ($current_user) {
                        $user_id = get_current_user_id();
                        $is_instructor = get_user_meta($user_id, 'is_instructor', true) === '1' || get_user_meta($user_id, 'is_instructor', true) === true;
                    }
                    ?>
                    
                    <?php if ($current_user) : ?>
                        <?php if ($is_instructor) : ?>
                            <a href="<?php echo esc_url(home_url('/instructor-dashboard/')); ?>" 
                               class="w-full text-center px-4 py-2 border border-gray-200 rounded uppercase tracking-wide text-sm hover:bg-gray-50" style="font-family: 'Inter', sans-serif; color: rgb(74, 56, 54);">
                                Instructor Dashboard
                            </a>
                        <?php endif; ?>
                        <a href="<?php echo esc_url(home_url('/dashboard/')); ?>" 
                           class="w-full text-center px-4 py-2 border border-gray-200 rounded uppercase tracking-wide text-sm hover:bg-gray-50" style="font-family: 'Inter', sans-serif; color: rgb(74, 56, 54);">
                            User Dashboard
                        </a>
                        <a href="<?php echo esc_url(get_permalink(get_page_by_path('profile'))); ?>" 
                           class="w-full text-center px-4 py-2 hover:bg-gray-50 rounded uppercase tracking-wide text-sm" style="font-family: 'Inter', sans-serif; color: rgb(74, 56, 54);">
                            My Profile
                        </a>
                        <a href="<?php echo esc_url(wp_logout_url(home_url())); ?>" 
                           class="w-full text-center px-4 py-2 text-white hover:opacity-90 rounded uppercase tracking-wide text-sm" style="background-color: #ef4444; font-family: 'Inter', sans-serif;">
                            Sign Out
                        </a>
                    <?php else : ?>
                        <a href="<?php echo esc_url(home_url('/register/')); ?>" 
                           class="w-full text-center px-4 py-2 border border-gray-200 rounded uppercase tracking-wide text-sm hover:bg-gray-50" style="font-family: 'Inter', sans-serif; color: rgb(74, 56, 54);">
                            Register
                        </a>
                        <div class="w-full border-t border-gray-200 my-2"></div>
                        <div class="text-xs font-semibold uppercase tracking-wide px-4 py-2" style="color: rgba(74, 56, 54, 0.6); font-family: 'Inter', sans-serif;">
                            Login Options
                        </div>
                        <a href="<?php echo esc_url(home_url('/login/')); ?>" 
                           class="w-full text-center px-4 py-2 bg-primary text-white rounded uppercase tracking-wide text-sm hover:opacity-90 flex items-center justify-center gap-2" style="background-color: #909A78; font-family: 'Inter', sans-serif;">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                            </svg>
                            User Login
                        </a>
                        <a href="<?php echo esc_url(home_url('/instructor-login/')); ?>" 
                           class="w-full text-center px-4 py-2 bg-primary text-white rounded uppercase tracking-wide text-sm hover:opacity-90 flex items-center justify-center gap-2" style="background-color: #909A78; font-family: 'Inter', sans-serif;">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                            </svg>
                            Instructor Login
                        </a>
                        <div class="w-full border-t border-gray-200 my-2"></div>
                        <a href="<?php echo esc_url(home_url('/instructor-register/')); ?>" 
                           class="w-full text-center px-4 py-2 border border-gray-200 rounded uppercase tracking-wide text-sm hover:bg-gray-50" style="font-family: 'Inter', sans-serif; color: rgb(74, 56, 54);">
                            Become an Instructor
                        </a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</nav>

