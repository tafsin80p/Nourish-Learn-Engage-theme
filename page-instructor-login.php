<?php
/**
 * Template Name: Instructor Login Page
 *
 * @package NourishLearnEngage
 */

// Handle login form submission FIRST - before any output
if (isset($_POST['instructor_login_submit']) && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = sanitize_user($_POST['username']);
    $password = $_POST['password'];
    $remember = isset($_POST['rememberme']);
    
    $creds = array(
        'user_login'    => $username,
        'user_password' => $password,
        'remember'      => $remember
    );
    
    $user = wp_signon($creds, false);
    
    if (!is_wp_error($user)) {
        // Check if user has instructor role or meta
        $is_instructor = get_user_meta($user->ID, 'is_instructor', true);
        if ($is_instructor) {
            // Clear ALL output buffers before redirect
            while (ob_get_level()) {
                ob_end_clean();
            }
            
            // Redirect immediately
            wp_redirect(home_url('/instructor-dashboard/'));
            exit;
        } else {
            wp_logout();
            $login_error = 'This account is not registered as an instructor. Please use the regular login page.';
        }
    } else {
        // Store error for display
        $login_error = $user;
    }
}

// If already logged in, redirect to appropriate dashboard BEFORE any output
if (is_user_logged_in()) {
    $user_id = get_current_user_id();
    $is_instructor = get_user_meta($user_id, 'is_instructor', true);
    
    // Clear any output buffers
    while (ob_get_level()) {
        ob_end_clean();
    }
    
    // Redirect immediately
    if ($is_instructor) {
        wp_redirect(home_url('/instructor-dashboard/'));
    } else {
        wp_redirect(home_url('/dashboard/'));
    }
    exit;
}

get_header();

// Get error if login failed
$login_error_obj = isset($login_error) ? $login_error : null;
?>

<div class="min-h-screen bg-background flex items-center justify-center" style="padding-top: 90px; background-color: #F6F6F1;">
    <div class="w-full max-w-md px-4">
        <div class="bg-white rounded-2xl shadow-lg p-8">
            <div class="text-center mb-8">
                <h1 class="text-3xl font-bold mb-2" style="font-family: 'Playfair Display', Georgia, serif; color: rgb(74, 56, 54);">
                    Instructor Login
                </h1>
                <p class="text-sm" style="font-family: 'Inter', sans-serif; color: rgb(74, 56, 54); opacity: 0.7;">
                    Sign in to your instructor account
                </p>
            </div>

            <?php if ($login_error_obj) : 
                if (is_wp_error($login_error_obj)) {
                    // Customize error messages for better UX
                    $error_code = $login_error_obj->get_error_code();
                    if ($error_code === 'incorrect_password') {
                        $error_message = 'The password you entered is incorrect. Please try again or use the "Forgot password?" link below.';
                    } elseif ($error_code === 'invalid_username') {
                        $error_message = 'The username or email you entered is not registered. Please check and try again.';
                    } elseif ($error_code === 'invalid_email') {
                        $error_message = 'The email address you entered is not valid. Please check and try again.';
                    } else {
                        $error_message = $login_error_obj->get_error_message();
                    }
                } else {
                    $error_message = $login_error_obj;
                }
            ?>
                <div class="mb-6 p-4 bg-red-50 border border-red-200 rounded-lg">
                    <div class="flex items-start gap-3">
                        <svg class="w-5 h-5 text-red-600 flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"></path>
                        </svg>
                        <div>
                            <p class="text-sm font-semibold text-red-800 mb-1" style="font-family: 'Inter', sans-serif;">
                                Login Failed
                            </p>
                            <p class="text-sm text-red-600" style="font-family: 'Inter', sans-serif;">
                                <?php echo esc_html($error_message); ?>
                            </p>
                        </div>
                    </div>
                </div>
            <?php endif; ?>

            <form method="post" action="<?php echo esc_url($_SERVER['REQUEST_URI']); ?>" class="space-y-6">
                <div>
                    <label for="username" class="block text-sm font-semibold mb-2" style="font-family: 'Inter', sans-serif; color: rgb(74, 56, 54);">
                        Username or Email
                    </label>
                    <input 
                        type="text" 
                        id="username" 
                        name="username" 
                        required
                        class="w-full px-4 py-3 rounded-lg border border-gray-200 focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent transition-all"
                        style="font-family: 'Inter', sans-serif; color: rgb(74, 56, 54); border-radius: 6px;"
                        placeholder="Enter your username or email"
                    >
                </div>

                <div>
                    <label for="password" class="block text-sm font-semibold mb-2" style="font-family: 'Inter', sans-serif; color: rgb(74, 56, 54);">
                        Password
                    </label>
                    <input 
                        type="password" 
                        id="password" 
                        name="password" 
                        required
                        class="w-full px-4 py-3 rounded-lg border border-gray-200 focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent transition-all"
                        style="font-family: 'Inter', sans-serif; color: rgb(74, 56, 54); border-radius: 6px;"
                        placeholder="Enter your password"
                    >
                </div>

                <div class="flex items-center justify-between">
                    <label class="flex items-center">
                        <input type="checkbox" name="rememberme" value="forever" class="mr-2">
                        <span class="text-sm" style="font-family: 'Inter', sans-serif; color: rgb(74, 56, 54); opacity: 0.7;">
                            Remember me
                        </span>
                    </label>
                    <a href="<?php echo esc_url(wp_lostpassword_url()); ?>" class="text-sm hover:underline" style="font-family: 'Inter', sans-serif; color: #909A78;">
                        Forgot password?
                    </a>
                </div>

                <button 
                    type="submit" 
                    name="instructor_login_submit"
                    class="w-full px-6 py-3 rounded-xl font-semibold text-sm uppercase tracking-wide transition-all duration-300 hover:opacity-90 hover:shadow-lg"
                    style="background-color: #909A78; color: white; font-family: 'Inter', sans-serif; border-radius: 6px;"
                >
                    Sign In
                </button>
            </form>

            <div class="mt-6 text-center">
                <p class="text-sm" style="font-family: 'Inter', sans-serif; color: rgb(74, 56, 54); opacity: 0.7;">
                    Don't have an instructor account? 
                    <a href="<?php echo esc_url(home_url('/instructor-register/')); ?>" class="font-semibold hover:underline" style="color: #909A78;">
                        Register as Instructor
                    </a>
                </p>
            </div>
        </div>
    </div>
</div>

<?php
get_footer();
?>
