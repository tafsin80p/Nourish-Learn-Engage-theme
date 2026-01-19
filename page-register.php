<?php
/**
 * Template Name: Register Page
 *
 * @package NourishLearnEngage
 */

// Handle registration form submission FIRST - before any output
if (isset($_POST['register_submit']) && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = sanitize_user($_POST['username']);
    $email = sanitize_email($_POST['email']);
    $password = $_POST['password'];
    $first_name = sanitize_text_field($_POST['first_name']);
    $last_name = sanitize_text_field($_POST['last_name']);
    
    $errors = array();
    
    // Validation
    if (empty($username)) {
        $errors[] = 'Username is required';
    } elseif (username_exists($username)) {
        $errors[] = 'Username already exists';
    }
    
    if (empty($email)) {
        $errors[] = 'Email is required';
    } elseif (!is_email($email)) {
        $errors[] = 'Invalid email address';
    } elseif (email_exists($email)) {
        $errors[] = 'Email already registered';
    }
    
    if (empty($password)) {
        $errors[] = 'Password is required';
    } elseif (strlen($password) < 8) {
        $errors[] = 'Password must be at least 8 characters';
    }
    
    if (empty($errors)) {
        $user_id = wp_create_user($username, $password, $email);
        
        if (!is_wp_error($user_id)) {
            // Update user meta
            update_user_meta($user_id, 'first_name', $first_name);
            update_user_meta($user_id, 'last_name', $last_name);
            
            // Auto login
            wp_set_current_user($user_id);
            wp_set_auth_cookie($user_id);
            
            // Clear ALL output buffers before redirect
            while (ob_get_level()) {
                ob_end_clean();
            }
            
            // Redirect immediately
            wp_redirect(home_url('/dashboard/'));
            exit;
        } else {
            $registration_error = $user_id->get_error_message();
        }
    } else {
        $registration_error = implode('<br>', $errors);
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
?>

<div class="min-h-screen bg-background flex items-center justify-center" style="padding-top: 90px; background-color: #F6F6F1;">
    <div class="w-full max-w-md px-4">
        <div class="bg-white rounded-2xl shadow-lg p-8">
            <div class="text-center mb-8">
                <h1 class="text-3xl font-bold mb-2" style="font-family: 'Playfair Display', Georgia, serif; color: rgb(74, 56, 54);">
                    Create Account
                </h1>
                <p class="text-sm" style="font-family: 'Inter', sans-serif; color: rgb(74, 56, 54); opacity: 0.7;">
                    Start your wellness journey today
                </p>
            </div>

            <?php if (isset($registration_error)) : ?>
                <div class="mb-6 p-4 bg-red-50 border border-red-200 rounded-lg">
                    <p class="text-sm text-red-600" style="font-family: 'Inter', sans-serif;">
                        <?php echo wp_kses_post($registration_error); ?>
                    </p>
                </div>
            <?php endif; ?>

            <form method="post" action="<?php echo esc_url($_SERVER['REQUEST_URI']); ?>" class="space-y-6">
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label for="first_name" class="block text-sm font-semibold mb-2" style="font-family: 'Inter', sans-serif; color: rgb(74, 56, 54);">
                            First Name
                        </label>
                        <input 
                            type="text" 
                            id="first_name" 
                            name="first_name" 
                            required
                            class="w-full px-4 py-3 rounded-lg border border-gray-200 focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent transition-all"
                            style="font-family: 'Inter', sans-serif; color: rgb(74, 56, 54); border-radius: 6px;"
                            placeholder="First name"
                        >
                    </div>
                    <div>
                        <label for="last_name" class="block text-sm font-semibold mb-2" style="font-family: 'Inter', sans-serif; color: rgb(74, 56, 54);">
                            Last Name
                        </label>
                        <input 
                            type="text" 
                            id="last_name" 
                            name="last_name" 
                            required
                            class="w-full px-4 py-3 rounded-lg border border-gray-200 focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent transition-all"
                            style="font-family: 'Inter', sans-serif; color: rgb(74, 56, 54); border-radius: 6px;"
                            placeholder="Last name"
                        >
                    </div>
                </div>

                <div>
                    <label for="username" class="block text-sm font-semibold mb-2" style="font-family: 'Inter', sans-serif; color: rgb(74, 56, 54);">
                        Username
                    </label>
                    <input 
                        type="text" 
                        id="username" 
                        name="username" 
                        required
                        class="w-full px-4 py-3 rounded-lg border border-gray-200 focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent transition-all"
                        style="font-family: 'Inter', sans-serif; color: rgb(74, 56, 54); border-radius: 6px;"
                        placeholder="Choose a username"
                    >
                </div>

                <div>
                    <label for="email" class="block text-sm font-semibold mb-2" style="font-family: 'Inter', sans-serif; color: rgb(74, 56, 54);">
                        Email
                    </label>
                    <input 
                        type="email" 
                        id="email" 
                        name="email" 
                        required
                        class="w-full px-4 py-3 rounded-lg border border-gray-200 focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent transition-all"
                        style="font-family: 'Inter', sans-serif; color: rgb(74, 56, 54); border-radius: 6px;"
                        placeholder="Enter your email"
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
                        minlength="8"
                        class="w-full px-4 py-3 rounded-lg border border-gray-200 focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent transition-all"
                        style="font-family: 'Inter', sans-serif; color: rgb(74, 56, 54); border-radius: 6px;"
                        placeholder="At least 8 characters"
                    >
                </div>

                <button 
                    type="submit" 
                    name="register_submit"
                    class="w-full px-6 py-3 rounded-xl font-semibold text-sm uppercase tracking-wide transition-all duration-300 hover:opacity-90 hover:shadow-lg"
                    style="background-color: #909A78; color: white; font-family: 'Inter', sans-serif; border-radius: 6px;"
                >
                    Create Account
                </button>
            </form>

            <div class="mt-6 text-center">
                <p class="text-sm" style="font-family: 'Inter', sans-serif; color: rgb(74, 56, 54); opacity: 0.7;">
                    Already have an account? 
                    <a href="<?php echo esc_url(home_url('/login/')); ?>" class="font-semibold hover:underline" style="color: #909A78;">
                        Sign in
                    </a>
                </p>
            </div>
        </div>
    </div>
</div>

<?php
get_footer();
?>
