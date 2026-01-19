<?php
/**
 * Extended Admin Functions - Comprehensive Management Features
 *
 * @package NourishLearnEngage
 */

if (!defined('ABSPATH')) {
    exit;
}

require_once(ABSPATH . 'wp-admin/includes/user.php');

/**
 * Users Management Page - Full CRUD
 */
function nle_users_page() {
    if (!current_user_can('manage_options')) {
        wp_die(__('You do not have sufficient permissions to access this page.'));
    }
    
    // Handle actions
    $action = isset($_GET['action']) ? sanitize_text_field($_GET['action']) : 'list';
    $user_id = isset($_GET['user_id']) ? intval($_GET['user_id']) : 0;
    
    if ($action === 'edit' && $user_id) {
        nle_edit_user_page($user_id);
        return;
    }
    
    // Search and filter
    $search = isset($_GET['s']) ? sanitize_text_field($_GET['s']) : '';
    $role = isset($_GET['role']) ? sanitize_text_field($_GET['role']) : '';
    
    $args = array('number' => 50);
    if ($search) {
        $args['search'] = '*' . $search . '*';
    }
    if ($role) {
        $args['role'] = $role;
    }
    
    $users = get_users($args);
    $total_users = count_users();
    
    ?>
    <div class="wrap nle-admin-wrapper">
        <h1><?php _e('Users Management', 'nourish-learn-engage'); ?></h1>
        
        <div class="nle-card">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px;">
                <div class="nle-search-box" style="flex: 1; max-width: 400px;">
                    <form method="get" action="">
                        <input type="hidden" name="page" value="nle-users">
                        <input type="text" name="s" value="<?php echo esc_attr($search); ?>" placeholder="<?php _e('Search users...', 'nourish-learn-engage'); ?>" style="width: 100%;">
                    </form>
                </div>
                <a href="<?php echo admin_url('user-new.php'); ?>" class="nle-btn nle-btn-primary">
                    <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                    </svg>
                    <?php _e('Add New User', 'nourish-learn-engage'); ?>
                </a>
            </div>
            
            <div class="nle-tabs">
                <button class="nle-tab <?php echo $role === '' ? 'active' : ''; ?>" data-target="#all-users">
                    <?php _e('All Users', 'nourish-learn-engage'); ?> (<?php echo $total_users['total_users']; ?>)
                </button>
                <?php foreach ($total_users['avail_roles'] as $role_name => $count) : ?>
                    <button class="nle-tab <?php echo $role === $role_name ? 'active' : ''; ?>" data-target="#role-<?php echo esc_attr($role_name); ?>">
                        <?php echo esc_html(ucfirst($role_name)); ?> (<?php echo $count; ?>)
                    </button>
                <?php endforeach; ?>
            </div>
            
            <div class="nle-table-wrapper">
                <table>
                    <thead>
                        <tr>
                            <th><?php _e('User', 'nourish-learn-engage'); ?></th>
                            <th><?php _e('Email', 'nourish-learn-engage'); ?></th>
                            <th><?php _e('Role', 'nourish-learn-engage'); ?></th>
                            <th><?php _e('Registered', 'nourish-learn-engage'); ?></th>
                            <th><?php _e('Status', 'nourish-learn-engage'); ?></th>
                            <th><?php _e('Actions', 'nourish-learn-engage'); ?></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($users as $user) : 
                            $is_instructor = get_user_meta($user->ID, 'is_instructor', true);
                            $user_progress = get_user_meta($user->ID, 'user_progress', true);
                            $enrolled_courses = get_user_meta($user->ID, 'enrolled_courses', true);
                            $enrolled_count = is_array($enrolled_courses) ? count($enrolled_courses) : 0;
                        ?>
                            <tr>
                                <td>
                                    <strong><?php echo esc_html($user->display_name); ?></strong><br>
                                    <small style="color: rgba(74, 56, 54, 0.6);">@<?php echo esc_html($user->user_login); ?></small>
                                </td>
                                <td><?php echo esc_html($user->user_email); ?></td>
                                <td>
                                    <span class="nle-badge"><?php echo esc_html(implode(', ', $user->roles)); ?></span>
                                    <?php if ($is_instructor) : ?>
                                        <span class="nle-badge nle-badge-success" style="margin-left: 8px;"><?php _e('Instructor', 'nourish-learn-engage'); ?></span>
                                    <?php endif; ?>
                                </td>
                                <td><?php echo esc_html(date_i18n(get_option('date_format'), strtotime($user->user_registered))); ?></td>
                                <td>
                                    <?php if ($user->user_status == 0) : ?>
                                        <span class="nle-badge nle-badge-success"><?php _e('Active', 'nourish-learn-engage'); ?></span>
                                    <?php else : ?>
                                        <span class="nle-badge nle-badge-danger"><?php _e('Inactive', 'nourish-learn-engage'); ?></span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <div class="nle-action-buttons">
                                        <a href="<?php echo admin_url('admin.php?page=nle-users&action=edit&user_id=' . $user->ID); ?>" class="nle-btn nle-btn-secondary nle-btn-sm">
                                            <?php _e('Edit', 'nourish-learn-engage'); ?>
                                        </a>
                                        <a href="<?php echo admin_url('user-edit.php?user_id=' . $user->ID); ?>" class="nle-btn nle-btn-secondary nle-btn-sm" target="_blank">
                                            <?php _e('WP Edit', 'nourish-learn-engage'); ?>
                                        </a>
                                        <?php if ($user->ID != get_current_user_id()) : ?>
                                            <a href="<?php echo wp_nonce_url(admin_url('admin.php?page=nle-users&nle_action=delete_user&user_id=' . $user->ID), 'nle_admin_action'); ?>" class="nle-btn nle-btn-danger nle-btn-sm">
                                                <?php _e('Delete', 'nourish-learn-engage'); ?>
                                            </a>
                                        <?php endif; ?>
                                    </div>
                                    <?php if ($enrolled_count > 0) : ?>
                                        <small style="display: block; margin-top: 8px; color: rgba(74, 56, 54, 0.6);">
                                            <?php echo esc_html($enrolled_count); ?> <?php _e('courses enrolled', 'nourish-learn-engage'); ?>
                                        </small>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    
    <style><?php echo nle_get_admin_styles(); ?></style>
    <script><?php echo nle_get_admin_scripts(); ?></script>
    <?php
}

/**
 * Edit User Page
 */
function nle_edit_user_page($user_id) {
    $user = get_userdata($user_id);
    if (!$user) {
        wp_die(__('User not found', 'nourish-learn-engage'));
    }
    
    // Handle update
    if (isset($_POST['nle_update_user']) && check_admin_referer('nle_update_user_' . $user_id)) {
        $first_name = sanitize_text_field($_POST['first_name'] ?? '');
        $last_name = sanitize_text_field($_POST['last_name'] ?? '');
        $email = sanitize_email($_POST['email'] ?? '');
        
        wp_update_user(array(
            'ID' => $user_id,
            'first_name' => $first_name,
            'last_name' => $last_name,
            'user_email' => $email,
        ));
        
        update_user_meta($user_id, 'first_name', $first_name);
        update_user_meta($user_id, 'last_name', $last_name);
        
        echo '<div class="notice notice-success"><p>' . __('User updated successfully!', 'nourish-learn-engage') . '</p></div>';
    }
    
    $first_name = get_user_meta($user_id, 'first_name', true);
    $last_name = get_user_meta($user_id, 'last_name', true);
    $user_progress = get_user_meta($user_id, 'user_progress', true) ?: array();
    $enrolled_courses = get_user_meta($user_id, 'enrolled_courses', true) ?: array();
    
    ?>
    <div class="wrap nle-admin-wrapper">
        <h1><?php _e('Edit User', 'nourish-learn-engage'); ?>: <?php echo esc_html($user->display_name); ?></h1>
        
        <div class="nle-card">
            <h2><?php _e('User Information', 'nourish-learn-engage'); ?></h2>
            <form method="post" action="">
                <?php wp_nonce_field('nle_update_user_' . $user_id); ?>
                
                <div class="nle-form-group">
                    <label><?php _e('First Name', 'nourish-learn-engage'); ?></label>
                    <input type="text" name="first_name" value="<?php echo esc_attr($first_name); ?>" />
                </div>
                
                <div class="nle-form-group">
                    <label><?php _e('Last Name', 'nourish-learn-engage'); ?></label>
                    <input type="text" name="last_name" value="<?php echo esc_attr($last_name); ?>" />
                </div>
                
                <div class="nle-form-group">
                    <label><?php _e('Email', 'nourish-learn-engage'); ?></label>
                    <input type="email" name="email" value="<?php echo esc_attr($user->user_email); ?>" />
                </div>
                
                <?php submit_button(__('Update User', 'nourish-learn-engage'), 'primary', 'nle_update_user'); ?>
            </form>
        </div>
        
        <div class="nle-card">
            <h2><?php _e('User Statistics', 'nourish-learn-engage'); ?></h2>
            <div class="nle-stats-grid" style="grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));">
                <div>
                    <p style="color: rgba(74, 56, 54, 0.7); font-size: 14px;"><?php _e('Enrolled Courses', 'nourish-learn-engage'); ?></p>
                    <p style="font-size: 32px; font-weight: 700; color: #909A78;"><?php echo is_array($enrolled_courses) ? count($enrolled_courses) : 0; ?></p>
                </div>
                <div>
                    <p style="color: rgba(74, 56, 54, 0.7); font-size: 14px;"><?php _e('Current Streak', 'nourish-learn-engage'); ?></p>
                    <p style="font-size: 32px; font-weight: 700; color: #909A78;"><?php echo isset($user_progress['current_streak']) ? esc_html($user_progress['current_streak']) : 0; ?></p>
                </div>
                <div>
                    <p style="color: rgba(74, 56, 54, 0.7); font-size: 14px;"><?php _e('Classes Completed', 'nourish-learn-engage'); ?></p>
                    <p style="font-size: 32px; font-weight: 700; color: #909A78;"><?php echo isset($user_progress['classes_completed']) ? esc_html($user_progress['classes_completed']) : 0; ?></p>
                </div>
            </div>
        </div>
        
        <a href="<?php echo admin_url('admin.php?page=nle-users'); ?>" class="nle-btn nle-btn-secondary"><?php _e('Back to Users', 'nourish-learn-engage'); ?></a>
    </div>
    
    <style><?php echo nle_get_admin_styles(); ?></style>
    <?php
}

/**
 * Instructors Management Page
 */
function nle_instructors_page() {
    if (!current_user_can('manage_options')) {
        wp_die(__('You do not have sufficient permissions to access this page.'));
    }
    
    $all_instructors = get_users(array(
        'meta_key' => 'is_instructor',
        'number' => -1
    ));
    
    $approved_instructors = array();
    $pending_instructors = array();
    
    foreach ($all_instructors as $instructor) {
        $is_approved = get_user_meta($instructor->ID, 'is_instructor', true) === '1';
        if ($is_approved) {
            $approved_instructors[] = $instructor;
        } else {
            $pending_instructors[] = $instructor;
        }
    }
    
    ?>
    <div class="wrap nle-admin-wrapper">
        <h1><?php _e('Instructors Management', 'nourish-learn-engage'); ?></h1>
        
        <div class="nle-stats-grid">
            <div class="nle-stat-card">
                <h3><?php _e('Total Instructors', 'nourish-learn-engage'); ?></h3>
                <p class="nle-stat-value"><?php echo count($approved_instructors); ?></p>
            </div>
            <div class="nle-stat-card">
                <h3><?php _e('Pending Approval', 'nourish-learn-engage'); ?></h3>
                <p class="nle-stat-value"><?php echo count($pending_instructors); ?></p>
            </div>
        </div>
        
        <?php if (!empty($pending_instructors)) : ?>
            <div class="nle-card">
                <h2><?php _e('Pending Instructor Approvals', 'nourish-learn-engage'); ?></h2>
                <div class="nle-table-wrapper">
                    <table>
                        <thead>
                            <tr>
                                <th><?php _e('Name', 'nourish-learn-engage'); ?></th>
                                <th><?php _e('Email', 'nourish-learn-engage'); ?></th>
                                <th><?php _e('Specialty', 'nourish-learn-engage'); ?></th>
                                <th><?php _e('Experience', 'nourish-learn-engage'); ?></th>
                                <th><?php _e('Actions', 'nourish-learn-engage'); ?></th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($pending_instructors as $instructor) : 
                                $specialty = get_user_meta($instructor->ID, 'instructor_specialty', true);
                                $experience = get_user_meta($instructor->ID, 'instructor_experience', true);
                            ?>
                                <tr>
                                    <td><strong><?php echo esc_html($instructor->display_name); ?></strong></td>
                                    <td><?php echo esc_html($instructor->user_email); ?></td>
                                    <td><?php echo esc_html($specialty ?: '-'); ?></td>
                                    <td><?php echo esc_html($experience ?: '-'); ?></td>
                                    <td>
                                        <div class="nle-action-buttons">
                                            <a href="<?php echo wp_nonce_url(admin_url('admin.php?page=nle-instructors&nle_action=approve_instructor&user_id=' . $instructor->ID), 'nle_admin_action'); ?>" class="nle-btn nle-btn-success nle-btn-sm">
                                                <?php _e('Approve', 'nourish-learn-engage'); ?>
                                            </a>
                                            <a href="<?php echo wp_nonce_url(admin_url('admin.php?page=nle-instructors&nle_action=reject_instructor&user_id=' . $instructor->ID), 'nle_admin_action'); ?>" class="nle-btn nle-btn-danger nle-btn-sm">
                                                <?php _e('Reject', 'nourish-learn-engage'); ?>
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        <?php endif; ?>
        
        <div class="nle-card">
            <h2><?php _e('Approved Instructors', 'nourish-learn-engage'); ?></h2>
            <div class="nle-table-wrapper">
                <table>
                    <thead>
                        <tr>
                            <th><?php _e('Name', 'nourish-learn-engage'); ?></th>
                            <th><?php _e('Email', 'nourish-learn-engage'); ?></th>
                            <th><?php _e('Specialty', 'nourish-learn-engage'); ?></th>
                            <th><?php _e('Classes', 'nourish-learn-engage'); ?></th>
                            <th><?php _e('Students', 'nourish-learn-engage'); ?></th>
                            <th><?php _e('Actions', 'nourish-learn-engage'); ?></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($approved_instructors as $instructor) : 
                            $specialty = get_user_meta($instructor->ID, 'instructor_specialty', true);
                            $classes = nle_get_instructor_classes_count($instructor->ID);
                            $students = nle_get_instructor_students_count($instructor->ID);
                        ?>
                            <tr>
                                <td><strong><?php echo esc_html($instructor->display_name); ?></strong></td>
                                <td><?php echo esc_html($instructor->user_email); ?></td>
                                <td><?php echo esc_html($specialty ?: '-'); ?></td>
                                <td><?php echo esc_html($classes); ?></td>
                                <td><?php echo esc_html($students); ?></td>
                                <td>
                                    <div class="nle-action-buttons">
                                        <a href="<?php echo admin_url('admin.php?page=nle-users&action=edit&user_id=' . $instructor->ID); ?>" class="nle-btn nle-btn-secondary nle-btn-sm">
                                            <?php _e('Edit', 'nourish-learn-engage'); ?>
                                        </a>
                                        <a href="<?php echo home_url('/instructor/' . sanitize_title($instructor->display_name) . '/'); ?>" class="nle-btn nle-btn-secondary nle-btn-sm" target="_blank">
                                            <?php _e('View', 'nourish-learn-engage'); ?>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    
    <style><?php echo nle_get_admin_styles(); ?></style>
    <?php
}

/**
 * Courses Management Page
 */
function nle_courses_page() {
    if (!current_user_can('manage_options')) {
        wp_die(__('You do not have sufficient permissions to access this page.'));
    }
    
    // Get all courses from page-courses.php data
    $all_courses = nle_get_all_courses();
    
    ?>
    <div class="wrap nle-admin-wrapper">
        <h1><?php _e('Courses Management', 'nourish-learn-engage'); ?></h1>
        
        <div class="nle-card">
            <h2><?php _e('Course Statistics', 'nourish-learn-engage'); ?></h2>
            <div class="nle-stats-grid" style="grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));">
                <div>
                    <p style="color: rgba(74, 56, 54, 0.7); font-size: 14px; margin: 0 0 8px 0;"><?php _e('Total Courses', 'nourish-learn-engage'); ?></p>
                    <p style="font-size: 32px; font-weight: 700; color: #909A78; margin: 0;"><?php echo count($all_courses); ?></p>
                </div>
                <div>
                    <p style="color: rgba(74, 56, 54, 0.7); font-size: 14px; margin: 0 0 8px 0;"><?php _e('Total Enrollments', 'nourish-learn-engage'); ?></p>
                    <p style="font-size: 32px; font-weight: 700; color: #909A78; margin: 0;"><?php echo esc_html(nle_count_enrollments()); ?></p>
                </div>
            </div>
        </div>
        
        <div class="nle-card">
            <h2><?php _e('All Courses', 'nourish-learn-engage'); ?></h2>
            <div class="nle-table-wrapper">
                <table>
                    <thead>
                        <tr>
                            <th><?php _e('Course Title', 'nourish-learn-engage'); ?></th>
                            <th><?php _e('Instructor', 'nourish-learn-engage'); ?></th>
                            <th><?php _e('Category', 'nourish-learn-engage'); ?></th>
                            <th><?php _e('Duration', 'nourish-learn-engage'); ?></th>
                            <th><?php _e('Difficulty', 'nourish-learn-engage'); ?></th>
                            <th><?php _e('Enrollments', 'nourish-learn-engage'); ?></th>
                            <th><?php _e('Actions', 'nourish-learn-engage'); ?></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($all_courses as $course) : 
                            $course_slug = sanitize_title($course['title']);
                            $enrollments = nle_get_course_enrollments($course_slug);
                        ?>
                            <tr>
                                <td><strong><?php echo esc_html($course['title']); ?></strong></td>
                                <td><?php echo esc_html($course['instructor']); ?></td>
                                <td><span class="nle-badge"><?php echo esc_html($course['category']); ?></span></td>
                                <td><?php echo esc_html($course['duration']); ?></td>
                                <td><?php echo esc_html($course['difficulty']); ?></td>
                                <td><?php echo esc_html($enrollments); ?></td>
                                <td>
                                    <div class="nle-action-buttons">
                                        <a href="<?php echo home_url('/course/' . $course_slug . '/'); ?>" class="nle-btn nle-btn-secondary nle-btn-sm" target="_blank">
                                            <?php _e('View', 'nourish-learn-engage'); ?>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    
    <style><?php echo nle_get_admin_styles(); ?></style>
    <?php
}

/**
 * Enrollments Management Page
 */
function nle_enrollments_page() {
    if (!current_user_can('manage_options')) {
        wp_die(__('You do not have sufficient permissions to access this page.'));
    }
    
    global $wpdb;
    
    // Get all enrollments
    $enrollments = $wpdb->get_results("
        SELECT user_id, meta_value as course_slug
        FROM {$wpdb->usermeta}
        WHERE meta_key = 'enrolled_courses'
    ");
    
    $enrollment_list = array();
    foreach ($enrollments as $enrollment) {
        $courses = maybe_unserialize($enrollment->course_slug);
        if (is_array($courses)) {
            foreach ($courses as $course_slug) {
                $enrollment_list[] = array(
                    'user_id' => $enrollment->user_id,
                    'course_slug' => $course_slug
                );
            }
        }
    }
    
    ?>
    <div class="wrap nle-admin-wrapper">
        <h1><?php _e('Enrollments Management', 'nourish-learn-engage'); ?></h1>
        
        <div class="nle-card">
            <h2><?php _e('All Enrollments', 'nourish-learn-engage'); ?></h2>
            <p style="margin-bottom: 20px;"><?php _e('Total Enrollments:', 'nourish-learn-engage'); ?> <strong><?php echo count($enrollment_list); ?></strong></p>
            
            <div class="nle-table-wrapper">
                <table>
                    <thead>
                        <tr>
                            <th><?php _e('User', 'nourish-learn-engage'); ?></th>
                            <th><?php _e('Course', 'nourish-learn-engage'); ?></th>
                            <th><?php _e('Progress', 'nourish-learn-engage'); ?></th>
                            <th><?php _e('Enrolled Date', 'nourish-learn-engage'); ?></th>
                            <th><?php _e('Actions', 'nourish-learn-engage'); ?></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach (array_slice($enrollment_list, 0, 50) as $enrollment) : 
                            $user = get_userdata($enrollment['user_id']);
                            $course_progress = get_user_meta($enrollment['user_id'], 'course_progress_' . $enrollment['course_slug'], true);
                            $progress = isset($course_progress['completed_lessons']) ? $course_progress['completed_lessons'] : 0;
                            $total = isset($course_progress['total_lessons']) ? $course_progress['total_lessons'] : 20;
                            $progress_percent = $total > 0 ? round(($progress / $total) * 100) : 0;
                        ?>
                            <tr>
                                <td><?php echo $user ? esc_html($user->display_name) : __('User Deleted', 'nourish-learn-engage'); ?></td>
                                <td><strong><?php echo esc_html(str_replace('-', ' ', ucwords($enrollment['course_slug']))); ?></strong></td>
                                <td>
                                    <div style="display: flex; align-items: center; gap: 12px;">
                                        <div style="flex: 1; height: 8px; background: #e5e7eb; border-radius: 4px; overflow: hidden;">
                                            <div style="height: 100%; width: <?php echo esc_attr($progress_percent); ?>%; background: #909A78; transition: width 0.3s;"></div>
                                        </div>
                                        <span style="font-size: 12px; color: rgba(74, 56, 54, 0.7);"><?php echo esc_html($progress_percent); ?>%</span>
                                    </div>
                                </td>
                                <td><?php echo isset($course_progress['enrolled_date']) ? esc_html($course_progress['enrolled_date']) : '-'; ?></td>
                                <td>
                                    <a href="<?php echo home_url('/course/' . $enrollment['course_slug'] . '/'); ?>" class="nle-btn nle-btn-secondary nle-btn-sm" target="_blank">
                                        <?php _e('View Course', 'nourish-learn-engage'); ?>
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    
    <style><?php echo nle_get_admin_styles(); ?></style>
    <?php
}

/**
 * Analytics Page
 */
function nle_analytics_page() {
    if (!current_user_can('manage_options')) {
        wp_die(__('You do not have sufficient permissions to access this page.'));
    }
    
    $total_users = count_users();
    $total_instructors = nle_count_instructors();
    $total_courses = nle_count_courses();
    $total_enrollments = nle_count_enrollments();
    $active_users = nle_count_active_users();
    
    ?>
    <div class="wrap nle-admin-wrapper">
        <h1><?php _e('Analytics & Reports', 'nourish-learn-engage'); ?></h1>
        
        <div class="nle-stats-grid">
            <div class="nle-stat-card">
                <h3><?php _e('Total Users', 'nourish-learn-engage'); ?></h3>
                <p class="nle-stat-value"><?php echo esc_html($total_users['total_users']); ?></p>
            </div>
            <div class="nle-stat-card">
                <h3><?php _e('Active Users', 'nourish-learn-engage'); ?></h3>
                <p class="nle-stat-value"><?php echo esc_html($active_users); ?></p>
            </div>
            <div class="nle-stat-card">
                <h3><?php _e('Instructors', 'nourish-learn-engage'); ?></h3>
                <p class="nle-stat-value"><?php echo esc_html($total_instructors); ?></p>
            </div>
            <div class="nle-stat-card">
                <h3><?php _e('Courses', 'nourish-learn-engage'); ?></h3>
                <p class="nle-stat-value"><?php echo esc_html($total_courses); ?></p>
            </div>
            <div class="nle-stat-card">
                <h3><?php _e('Enrollments', 'nourish-learn-engage'); ?></h3>
                <p class="nle-stat-value"><?php echo esc_html($total_enrollments); ?></p>
            </div>
            <div class="nle-stat-card">
                <h3><?php _e('Avg. Enrollments/Course', 'nourish-learn-engage'); ?></h3>
                <p class="nle-stat-value"><?php echo $total_courses > 0 ? round($total_enrollments / $total_courses, 1) : 0; ?></p>
            </div>
        </div>
        
        <div class="nle-card">
            <h2><?php _e('User Growth', 'nourish-learn-engage'); ?></h2>
            <p style="color: rgba(74, 56, 54, 0.7);"><?php _e('User registration trends and analytics will be displayed here.', 'nourish-learn-engage'); ?></p>
        </div>
        
        <div class="nle-card">
            <h2><?php _e('Course Performance', 'nourish-learn-engage'); ?></h2>
            <p style="color: rgba(74, 56, 54, 0.7);"><?php _e('Course enrollment and completion statistics will be displayed here.', 'nourish-learn-engage'); ?></p>
        </div>
    </div>
    
    <style><?php echo nle_get_admin_styles(); ?></style>
    <?php
}

/**
 * System Status Page
 */
function nle_system_page() {
    if (!current_user_can('manage_options')) {
        wp_die(__('You do not have sufficient permissions to access this page.'));
    }
    
    global $wpdb;
    
    $php_version = PHP_VERSION;
    $wp_version = get_bloginfo('version');
    $theme_version = wp_get_theme()->get('Version');
    $db_version = $wpdb->db_version();
    $memory_limit = ini_get('memory_limit');
    $max_upload_size = wp_max_upload_size();
    
    ?>
    <div class="wrap nle-admin-wrapper">
        <h1><?php _e('System Status', 'nourish-learn-engage'); ?></h1>
        
        <div class="nle-card">
            <h2><?php _e('System Information', 'nourish-learn-engage'); ?></h2>
            <div class="nle-table-wrapper">
                <table>
                    <tbody>
                        <tr>
                            <td><strong><?php _e('PHP Version', 'nourish-learn-engage'); ?></strong></td>
                            <td><?php echo esc_html($php_version); ?></td>
                        </tr>
                        <tr>
                            <td><strong><?php _e('WordPress Version', 'nourish-learn-engage'); ?></strong></td>
                            <td><?php echo esc_html($wp_version); ?></td>
                        </tr>
                        <tr>
                            <td><strong><?php _e('Theme Version', 'nourish-learn-engage'); ?></strong></td>
                            <td><?php echo esc_html($theme_version); ?></td>
                        </tr>
                        <tr>
                            <td><strong><?php _e('Database Version', 'nourish-learn-engage'); ?></strong></td>
                            <td><?php echo esc_html($db_version); ?></td>
                        </tr>
                        <tr>
                            <td><strong><?php _e('Memory Limit', 'nourish-learn-engage'); ?></strong></td>
                            <td><?php echo esc_html($memory_limit); ?></td>
                        </tr>
                        <tr>
                            <td><strong><?php _e('Max Upload Size', 'nourish-learn-engage'); ?></strong></td>
                            <td><?php echo esc_html(size_format($max_upload_size)); ?></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
        
        <div class="nle-card">
            <h2><?php _e('Database Information', 'nourish-learn-engage'); ?></h2>
            <div class="nle-stats-grid" style="grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));">
                <div>
                    <p style="color: rgba(74, 56, 54, 0.7); font-size: 14px;"><?php _e('Total Users', 'nourish-learn-engage'); ?></p>
                    <p style="font-size: 24px; font-weight: 700; color: #909A78;"><?php echo count_users()['total_users']; ?></p>
                </div>
                <div>
                    <p style="color: rgba(74, 56, 54, 0.7); font-size: 14px;"><?php _e('Total Posts', 'nourish-learn-engage'); ?></p>
                    <p style="font-size: 24px; font-weight: 700; color: #909A78;"><?php echo wp_count_posts()->publish; ?></p>
                </div>
                <div>
                    <p style="color: rgba(74, 56, 54, 0.7); font-size: 14px;"><?php _e('Total Pages', 'nourish-learn-engage'); ?></p>
                    <p style="font-size: 24px; font-weight: 700; color: #909A78;"><?php echo wp_count_posts('page')->publish; ?></p>
                </div>
            </div>
        </div>
    </div>
    
    <style><?php echo nle_get_admin_styles(); ?></style>
    <?php
}

/**
 * Helper Functions
 */
function nle_get_all_courses() {
    // Get courses from page-courses.php
    return array(
        array('title' => 'Morning Elixir', 'instructor' => 'Diana Wiler', 'category' => 'NUTRITION', 'duration' => '5:14', 'difficulty' => 'Beginner'),
        array('title' => 'Glow & Radiate', 'instructor' => 'Diana Wiler', 'category' => 'SELF-CARE', 'duration' => '7:18', 'difficulty' => 'Beginner'),
        array('title' => 'Complete Yoga Foundations', 'instructor' => 'Sarah Mitchell', 'category' => 'YOGA', 'duration' => '45:00', 'difficulty' => 'Beginner'),
        // Add more courses as needed
    );
}

function nle_get_course_enrollments($course_slug) {
    global $wpdb;
    $count = $wpdb->get_var($wpdb->prepare("
        SELECT COUNT(*)
        FROM {$wpdb->usermeta}
        WHERE meta_key = 'enrolled_courses'
        AND meta_value LIKE %s
    ", '%' . $wpdb->esc_like($course_slug) . '%'));
    return $count ?: 0;
}

function nle_get_instructor_classes_count($user_id) {
    // Count classes for instructor
    return 0; // Placeholder
}

function nle_get_instructor_students_count($user_id) {
    // Count students for instructor
    return 0; // Placeholder
}

// Helper functions are defined in admin-settings.php
// Only define if they don't exist
if (!function_exists('nle_count_pending_instructors')) {
    function nle_count_pending_instructors() {
        $instructors = get_users(array(
            'meta_key' => 'is_instructor',
            'meta_value' => '',
            'number' => -1
        ));
        return count($instructors);
    }
}

if (!function_exists('nle_count_active_users')) {
    function nle_count_active_users() {
        $users = get_users(array('number' => -1));
        $active = 0;
        foreach ($users as $user) {
            if ($user->user_status == 0) {
                $active++;
            }
        }
        return $active;
    }
}

if (!function_exists('nle_get_total_revenue')) {
    function nle_get_total_revenue() {
        // Calculate total revenue from enrollments
        return 0; // Placeholder
    }
}

if (!function_exists('nle_display_recent_activity')) {
    function nle_display_recent_activity() {
        ?>
        <div style="color: rgba(74, 56, 54, 0.7);">
            <p><?php _e('Recent activity logs will be displayed here.', 'nourish-learn-engage'); ?></p>
        </div>
        <?php
    }
}

// Functions are already defined in admin-settings.php, no override needed

