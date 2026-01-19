<?php
/**
 * Template Name: Instructor Register Page
 *
 * @package NourishLearnEngage
 */

// Handle registration form submission FIRST - before any output
if (isset($_POST['instructor_register_submit']) && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = sanitize_user($_POST['username']);
    $email = sanitize_email($_POST['email']);
    $password = $_POST['password'];
    $first_name = sanitize_text_field($_POST['first_name']);
    $last_name = sanitize_text_field($_POST['last_name']);
    $specialty = sanitize_text_field($_POST['specialty']);
    $bio = sanitize_textarea_field($_POST['bio']);
    $experience = sanitize_text_field($_POST['experience']);
    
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
    
    if (empty($specialty)) {
        $errors[] = 'Specialty is required';
    }
    
    if (empty($bio)) {
        $errors[] = 'Bio is required';
    }
    
    if (empty($experience)) {
        $errors[] = 'Years of experience is required';
    }
    
    // Check terms acceptance
    if (!isset($_POST['terms'])) {
        $errors[] = 'You must agree to the Terms of Use and Privacy Policy';
    }
    
    if (empty($errors)) {
        $user_id = wp_create_user($username, $password, $email);
        
        if (!is_wp_error($user_id)) {
            // Update user meta
            update_user_meta($user_id, 'first_name', $first_name);
            update_user_meta($user_id, 'last_name', $last_name);
            update_user_meta($user_id, 'is_instructor', true);
            update_user_meta($user_id, 'instructor_specialty', $specialty);
            update_user_meta($user_id, 'instructor_bio', $bio);
            update_user_meta($user_id, 'instructor_experience', $experience);
            update_user_meta($user_id, 'instructor_approved', false); // Pending approval
            update_user_meta($user_id, 'instructor_registered_date', current_time('mysql'));
            
            // Auto login
            wp_set_current_user($user_id);
            wp_set_auth_cookie($user_id);
            
            // Clear ALL output buffers before redirect
            while (ob_get_level()) {
                ob_end_clean();
            }
            
            // Redirect immediately
            wp_redirect(home_url('/instructor-dashboard/?registered=1'));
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

<div class="min-h-screen bg-background flex items-center justify-center py-12" style="padding-top: 90px; background-color: #F6F6F1;">
    <div class="w-full max-w-2xl px-4">
        <div class="bg-white rounded-2xl shadow-lg p-8 md:p-10">
            <div class="text-center mb-8">
                <h1 class="text-3xl font-bold mb-2" style="font-family: 'Playfair Display', Georgia, serif; color: rgb(74, 56, 54);">
                    Become an Instructor
                </h1>
                <p class="text-sm" style="font-family: 'Inter', sans-serif; color: rgb(74, 56, 54); opacity: 0.7;">
                    Join our community of wellness experts
                </p>
            </div>

            <?php if (isset($registration_error)) : ?>
                <div class="mb-6 p-4 bg-red-50 border border-red-200 rounded-lg">
                    <p class="text-sm text-red-600" style="font-family: 'Inter', sans-serif;">
                        <?php echo wp_kses_post($registration_error); ?>
                    </p>
                </div>
            <?php endif; ?>

            <form method="post" action="<?php echo esc_url($_SERVER['REQUEST_URI']); ?>" class="space-y-5">
                <!-- Personal Information Section -->
                <div class="space-y-4">
                    <h3 class="text-base font-semibold mb-3" style="font-family: 'Inter', sans-serif; color: rgb(74, 56, 54);">
                        Personal Information
                    </h3>
                    
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label for="first_name" class="block text-sm font-semibold mb-2" style="font-family: 'Inter', sans-serif; color: rgb(74, 56, 54);">
                                First Name <span class="text-red-500">*</span>
                            </label>
                            <input 
                                type="text" 
                                id="first_name" 
                                name="first_name" 
                                required
                                class="w-full px-4 py-2.5 rounded-lg border border-gray-200 focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent transition-all"
                                style="font-family: 'Inter', sans-serif; color: rgb(74, 56, 54); border-radius: 6px;"
                                placeholder="First name"
                            >
                        </div>
                        <div>
                            <label for="last_name" class="block text-sm font-semibold mb-2" style="font-family: 'Inter', sans-serif; color: rgb(74, 56, 54);">
                                Last Name <span class="text-red-500">*</span>
                            </label>
                            <input 
                                type="text" 
                                id="last_name" 
                                name="last_name" 
                                required
                                class="w-full px-4 py-2.5 rounded-lg border border-gray-200 focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent transition-all"
                                style="font-family: 'Inter', sans-serif; color: rgb(74, 56, 54); border-radius: 6px;"
                                placeholder="Last name"
                            >
                        </div>
                    </div>

                    <div>
                        <label for="username" class="block text-sm font-semibold mb-2" style="font-family: 'Inter', sans-serif; color: rgb(74, 56, 54);">
                            Username <span class="text-red-500">*</span>
                        </label>
                        <input 
                            type="text" 
                            id="username" 
                            name="username" 
                            required
                            class="w-full px-4 py-2.5 rounded-lg border border-gray-200 focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent transition-all"
                            style="font-family: 'Inter', sans-serif; color: rgb(74, 56, 54); border-radius: 6px;"
                            placeholder="Choose a username"
                        >
                        <p class="text-xs mt-1" style="font-family: 'Inter', sans-serif; color: rgba(74, 56, 54, 0.6);">
                            This will be your unique identifier
                        </p>
                    </div>

                    <div>
                        <label for="email" class="block text-sm font-semibold mb-2" style="font-family: 'Inter', sans-serif; color: rgb(74, 56, 54);">
                            Email Address <span class="text-red-500">*</span>
                        </label>
                        <input 
                            type="email" 
                            id="email" 
                            name="email" 
                            required
                            class="w-full px-4 py-2.5 rounded-lg border border-gray-200 focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent transition-all"
                            style="font-family: 'Inter', sans-serif; color: rgb(74, 56, 54); border-radius: 6px;"
                            placeholder="your.email@example.com"
                        >
                    </div>

                    <div>
                        <label for="password" class="block text-sm font-semibold mb-2" style="font-family: 'Inter', sans-serif; color: rgb(74, 56, 54);">
                            Password <span class="text-red-500">*</span>
                        </label>
                        <input 
                            type="password" 
                            id="password" 
                            name="password" 
                            required
                            minlength="8"
                            class="w-full px-4 py-2.5 rounded-lg border border-gray-200 focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent transition-all"
                            style="font-family: 'Inter', sans-serif; color: rgb(74, 56, 54); border-radius: 6px;"
                            placeholder="At least 8 characters"
                        >
                        <p class="text-xs mt-1" style="font-family: 'Inter', sans-serif; color: rgba(74, 56, 54, 0.6);">
                            Must be at least 8 characters long
                        </p>
                    </div>
                </div>

                <!-- Instructor Information Section -->
                <div class="space-y-4 pt-4 border-t border-gray-200">
                    <h3 class="text-base font-semibold mb-3" style="font-family: 'Inter', sans-serif; color: rgb(74, 56, 54);">
                        Instructor Information
                    </h3>

                    <div>
                        <label for="specialty" class="block text-sm font-semibold mb-2" style="font-family: 'Inter', sans-serif; color: rgb(74, 56, 54);">
                            Specialty <span class="text-red-500">*</span>
                        </label>
                        <select 
                            id="specialty" 
                            name="specialty" 
                            required
                            class="w-full px-4 py-2.5 rounded-lg border border-gray-200 focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent transition-all appearance-none bg-white"
                            style="font-family: 'Inter', sans-serif; color: rgb(74, 56, 54); border-radius: 6px; background-image: url('data:image/svg+xml;charset=UTF-8,<svg xmlns=\'http://www.w3.org/2000/svg\' viewBox=\'0 0 24 24\' fill=\'none\' stroke=\'%234a3836\' stroke-width=\'2\' stroke-linecap=\'round\' stroke-linejoin=\'round\'><path d=\'M19 9l-7 7-7-7\'></path></svg>'); background-repeat: no-repeat; background-position: right 12px center; background-size: 16px; padding-right: 40px;"
                        >
                            <option value="">Select your specialty</option>
                            <option value="Yoga">Yoga</option>
                            <option value="Fitness">Fitness</option>
                            <option value="Nutrition">Nutrition</option>
                            <option value="Meditation">Meditation</option>
                            <option value="Pilates">Pilates</option>
                            <option value="Wellness">Wellness</option>
                            <option value="Mindfulness">Mindfulness</option>
                            <option value="Recovery">Recovery</option>
                            <option value="Other">Other</option>
                        </select>
                    </div>

                    <div>
                        <label for="experience" class="block text-sm font-semibold mb-2" style="font-family: 'Inter', sans-serif; color: rgb(74, 56, 54);">
                            Years of Experience <span class="text-red-500">*</span>
                        </label>
                        <select 
                            id="experience" 
                            name="experience" 
                            required
                            class="w-full px-4 py-2.5 rounded-lg border border-gray-200 focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent transition-all appearance-none bg-white"
                            style="font-family: 'Inter', sans-serif; color: rgb(74, 56, 54); border-radius: 6px; background-image: url('data:image/svg+xml;charset=UTF-8,<svg xmlns=\'http://www.w3.org/2000/svg\' viewBox=\'0 0 24 24\' fill=\'none\' stroke=\'%234a3836\' stroke-width=\'2\' stroke-linecap=\'round\' stroke-linejoin=\'round\'><path d=\'M19 9l-7 7-7-7\'></path></svg>'); background-repeat: no-repeat; background-position: right 12px center; background-size: 16px; padding-right: 40px;"
                        >
                            <option value="">Select years of experience</option>
                            <option value="Less than 1 year">Less than 1 year</option>
                            <option value="1-2 years">1-2 years</option>
                            <option value="3-5 years">3-5 years</option>
                            <option value="5-10 years">5-10 years</option>
                            <option value="10+ years">10+ years</option>
                        </select>
                    </div>

                    <div>
                        <label for="bio" class="block text-sm font-semibold mb-2" style="font-family: 'Inter', sans-serif; color: rgb(74, 56, 54);">
                            Bio / About You <span class="text-red-500">*</span>
                        </label>
                        <textarea 
                            id="bio" 
                            name="bio" 
                            rows="4"
                            required
                            class="w-full px-4 py-2.5 rounded-lg border border-gray-200 focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent transition-all resize-none"
                            style="font-family: 'Inter', sans-serif; color: rgb(74, 56, 54); border-radius: 6px;"
                            placeholder="Tell us about yourself, your expertise, and what makes you unique as an instructor..."
                        ></textarea>
                        <p class="text-xs mt-1" style="font-family: 'Inter', sans-serif; color: rgba(74, 56, 54, 0.6);">
                            This will be displayed on your instructor profile
                        </p>
                    </div>
                </div>

                <!-- Terms and Conditions -->
                <div class="pt-4 border-t border-gray-200">
                    <label class="flex items-start gap-3 cursor-pointer">
                        <input 
                            type="checkbox" 
                            id="terms" 
                            name="terms" 
                            required
                            class="mt-1 w-4 h-4 rounded border-gray-300 text-primary focus:ring-primary"
                            style="border-radius: 4px; accent-color: #909A78;"
                        >
                        <span class="text-sm" style="font-family: 'Inter', sans-serif; color: rgb(74, 56, 54);">
                            I agree to the <a href="<?php echo esc_url(home_url('/terms/')); ?>" class="font-semibold hover:underline" style="color: #909A78;">Terms of Use</a> and <a href="<?php echo esc_url(home_url('/privacy/')); ?>" class="font-semibold hover:underline" style="color: #909A78;">Privacy Policy</a>
                        </span>
                    </label>
                </div>

                <button 
                    type="submit" 
                    name="instructor_register_submit"
                    class="w-full px-6 py-3 rounded-lg font-semibold text-sm uppercase tracking-wide transition-all duration-300 hover:opacity-90 hover:shadow-lg mt-6"
                    style="background-color: #909A78; color: white; font-family: 'Inter', sans-serif; border-radius: 6px;"
                >
                    Register as Instructor
                </button>
            </form>

            <div class="mt-6 text-center">
                <p class="text-sm" style="font-family: 'Inter', sans-serif; color: rgb(74, 56, 54); opacity: 0.7;">
                    Already have an instructor account? 
                    <a href="<?php echo esc_url(home_url('/instructor-login/')); ?>" class="font-semibold hover:underline" style="color: #909A78;">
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
