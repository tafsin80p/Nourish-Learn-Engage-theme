<?php
/**
 * Admin Dashboard & Theme Settings - Comprehensive Management System
 *
 * @package NourishLearnEngage
 */

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Enqueue admin styles and scripts
 */
function nle_admin_enqueue_styles($hook) {
    if (strpos($hook, 'nle-') === false) {
        return;
    }
    
    wp_add_inline_style('wp-admin', nle_get_admin_styles());
    wp_add_inline_script('jquery', nle_get_admin_scripts());
}
add_action('admin_enqueue_scripts', 'nle_admin_enqueue_styles');

/**
 * Get admin styles
 */
function nle_get_admin_styles() {
    return '
        .nle-admin-wrapper {
            font-family: "Inter", -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
            color: rgb(74, 56, 54);
        }
        .nle-admin-wrapper h1 {
            font-family: "Playfair Display", Georgia, serif;
            font-size: 32px;
            font-weight: 700;
            color: rgb(74, 56, 54);
            margin-bottom: 30px;
        }
        .nle-admin-wrapper h2 {
            font-family: "Playfair Display", Georgia, serif;
            font-size: 24px;
            font-weight: 600;
            color: rgb(74, 56, 54);
            margin-top: 0;
            margin-bottom: 20px;
        }
        .nle-stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
            gap: 24px;
            margin: 30px 0;
        }
        .nle-stat-card {
            background: linear-gradient(135deg, #ffffff 0%, #f9fafb 100%);
            border: 1px solid #e5e7eb;
            border-radius: 16px;
            padding: 28px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.06);
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
            overflow: hidden;
        }
        .nle-stat-card::before {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, #909A78 0%, #a8b38a 100%);
        }
        .nle-stat-card:hover {
            box-shadow: 0 8px 24px rgba(144, 154, 120, 0.15);
            transform: translateY(-4px);
            border-color: #909A78;
        }
        .nle-stat-card h3 {
            margin: 0 0 12px 0;
            color: rgba(74, 56, 54, 0.7);
            font-size: 13px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            font-family: "Inter", sans-serif;
        }
        .nle-stat-card .nle-stat-value {
            margin: 0;
            font-size: 42px;
            font-weight: 700;
            color: #909A78;
            font-family: "Inter", sans-serif;
            line-height: 1.2;
        }
        .nle-stat-card .nle-stat-icon {
            position: absolute;
            top: 20px;
            right: 20px;
            width: 48px;
            height: 48px;
            background: rgba(144, 154, 120, 0.1);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #909A78;
        }
        .nle-card {
            background: #ffffff;
            border: 1px solid #e5e7eb;
            border-radius: 16px;
            padding: 32px;
            margin: 24px 0;
            box-shadow: 0 2px 8px rgba(0,0,0,0.06);
        }
        .nle-quick-actions {
            display: flex;
            gap: 12px;
            flex-wrap: wrap;
            margin-top: 20px;
        }
        .nle-btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 12px 24px;
            border-radius: 8px;
            font-weight: 600;
            font-size: 14px;
            text-decoration: none;
            transition: all 0.2s ease;
            font-family: "Inter", sans-serif;
            border: none;
            cursor: pointer;
        }
        .nle-btn-primary {
            background: #909A78;
            color: #ffffff;
        }
        .nle-btn-primary:hover {
            background: #7a8566;
            color: #ffffff;
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(144, 154, 120, 0.3);
        }
        .nle-btn-secondary {
            background: #f3f4f6;
            color: rgb(74, 56, 54);
            border: 1px solid #e5e7eb;
        }
        .nle-btn-secondary:hover {
            background: #e5e7eb;
            color: rgb(74, 56, 54);
        }
        .nle-btn-danger {
            background: #ef4444;
            color: #ffffff;
        }
        .nle-btn-danger:hover {
            background: #dc2626;
            color: #ffffff;
        }
        .nle-btn-success {
            background: #22c55e;
            color: #ffffff;
        }
        .nle-btn-success:hover {
            background: #16a34a;
            color: #ffffff;
        }
        .nle-btn-sm {
            padding: 8px 16px;
            font-size: 13px;
        }
        .nle-table-wrapper {
            overflow-x: auto;
            border-radius: 12px;
            border: 1px solid #e5e7eb;
        }
        .nle-table-wrapper table {
            width: 100%;
            border-collapse: collapse;
        }
        .nle-table-wrapper thead {
            background: #f9fafb;
        }
        .nle-table-wrapper th {
            padding: 16px;
            text-align: left;
            font-weight: 600;
            font-size: 13px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            color: rgba(74, 56, 54, 0.7);
            border-bottom: 2px solid #e5e7eb;
        }
        .nle-table-wrapper td {
            padding: 16px;
            border-bottom: 1px solid #f3f4f6;
        }
        .nle-table-wrapper tbody tr:hover {
            background: #f9fafb;
        }
        .nle-form-group {
            margin-bottom: 24px;
        }
        .nle-form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: rgb(74, 56, 54);
            font-size: 14px;
        }
        .nle-form-group input[type="text"],
        .nle-form-group input[type="email"],
        .nle-form-group input[type="url"],
        .nle-form-group input[type="number"],
        .nle-form-group textarea,
        .nle-form-group select {
            width: 100%;
            max-width: 600px;
            padding: 12px 16px;
            border: 1px solid #e5e7eb;
            border-radius: 8px;
            font-size: 14px;
            font-family: "Inter", sans-serif;
            transition: all 0.2s ease;
        }
        .nle-form-group input:focus,
        .nle-form-group textarea:focus,
        .nle-form-group select:focus {
            outline: none;
            border-color: #909A78;
            box-shadow: 0 0 0 3px rgba(144, 154, 120, 0.1);
        }
        .nle-badge {
            display: inline-flex;
            align-items: center;
            padding: 6px 12px;
            border-radius: 6px;
            font-size: 12px;
            font-weight: 600;
            background: rgba(144, 154, 120, 0.1);
            color: #909A78;
        }
        .nle-badge-success {
            background: rgba(34, 197, 94, 0.1);
            color: #22c55e;
        }
        .nle-badge-danger {
            background: rgba(239, 68, 68, 0.1);
            color: #ef4444;
        }
        .nle-badge-warning {
            background: rgba(251, 191, 36, 0.1);
            color: #fbbf24;
        }
        .nle-tabs {
            display: flex;
            gap: 8px;
            border-bottom: 2px solid #e5e7eb;
            margin-bottom: 24px;
        }
        .nle-tab {
            padding: 12px 24px;
            background: transparent;
            border: none;
            border-bottom: 2px solid transparent;
            cursor: pointer;
            font-weight: 600;
            color: rgba(74, 56, 54, 0.7);
            transition: all 0.2s ease;
        }
        .nle-tab.active {
            color: #909A78;
            border-bottom-color: #909A78;
        }
        .nle-tab-content {
            display: none;
        }
        .nle-tab-content.active {
            display: block;
        }
        .nle-search-box {
            display: flex;
            gap: 12px;
            margin-bottom: 24px;
        }
        .nle-search-box input {
            flex: 1;
            padding: 12px 16px;
            border: 1px solid #e5e7eb;
            border-radius: 8px;
        }
        .nle-action-buttons {
            display: flex;
            gap: 8px;
        }
    ';
}

/**
 * Get admin scripts
 */
function nle_get_admin_scripts() {
    return '
        jQuery(document).ready(function($) {
            // Tab switching
            $(".nle-tab").on("click", function() {
                var target = $(this).data("target");
                $(".nle-tab").removeClass("active");
                $(".nle-tab-content").removeClass("active");
                $(this).addClass("active");
                $(target).addClass("active");
            });
            
            // Confirm delete
            $(".nle-btn-danger").on("click", function(e) {
                if (!confirm("Are you sure you want to delete this item?")) {
                    e.preventDefault();
                }
            });
        });
    ';
}

/**
 * Add admin menu pages
 */
function nle_add_admin_menu() {
    add_menu_page(
        __('NLE Dashboard', 'nourish-learn-engage'),
        __('NLE Dashboard', 'nourish-learn-engage'),
        'manage_options',
        'nle-dashboard',
        'nle_admin_dashboard_page',
        'dashicons-admin-generic',
        30
    );
    
    add_submenu_page(
        'nle-dashboard',
        __('Theme Settings', 'nourish-learn-engage'),
        __('Theme Settings', 'nourish-learn-engage'),
        'manage_options',
        'nle-settings',
        'nle_settings_page'
    );
    
    add_submenu_page(
        'nle-dashboard',
        __('Users Management', 'nourish-learn-engage'),
        __('Users', 'nourish-learn-engage'),
        'manage_options',
        'nle-users',
        'nle_users_page'
    );
    
    add_submenu_page(
        'nle-dashboard',
        __('Instructors Management', 'nourish-learn-engage'),
        __('Instructors', 'nourish-learn-engage'),
        'manage_options',
        'nle-instructors',
        'nle_instructors_page'
    );
    
    add_submenu_page(
        'nle-dashboard',
        __('Courses Management', 'nourish-learn-engage'),
        __('Courses', 'nourish-learn-engage'),
        'manage_options',
        'nle-courses',
        'nle_courses_page'
    );
    
    add_submenu_page(
        'nle-dashboard',
        __('Enrollments', 'nourish-learn-engage'),
        __('Enrollments', 'nourish-learn-engage'),
        'manage_options',
        'nle-enrollments',
        'nle_enrollments_page'
    );
    
    add_submenu_page(
        'nle-dashboard',
        __('Analytics & Reports', 'nourish-learn-engage'),
        __('Analytics', 'nourish-learn-engage'),
        'manage_options',
        'nle-analytics',
        'nle_analytics_page'
    );
    
    add_submenu_page(
        'nle-dashboard',
        __('System Status', 'nourish-learn-engage'),
        __('System Status', 'nourish-learn-engage'),
        'manage_options',
        'nle-system',
        'nle_system_page'
    );
}
add_action('admin_menu', 'nle_add_admin_menu');

/**
 * Handle AJAX actions
 */
function nle_handle_admin_actions() {
    if (!current_user_can('manage_options')) {
        wp_die(__('Unauthorized', 'nourish-learn-engage'));
    }
    
    if (!isset($_GET['nle_action']) || !isset($_GET['_wpnonce'])) {
        return;
    }
    
    if (!wp_verify_nonce($_GET['_wpnonce'], 'nle_admin_action')) {
        wp_die(__('Security check failed', 'nourish-learn-engage'));
    }
    
    $action = sanitize_text_field($_GET['nle_action']);
    $user_id = isset($_GET['user_id']) ? intval($_GET['user_id']) : 0;
    $course_slug = isset($_GET['course_slug']) ? sanitize_text_field($_GET['course_slug']) : '';
    
    switch ($action) {
        case 'approve_instructor':
            if ($user_id) {
                update_user_meta($user_id, 'is_instructor', '1');
                update_user_meta($user_id, 'instructor_approved', current_time('mysql'));
                wp_redirect(admin_url('admin.php?page=nle-instructors&approved=1'));
                exit;
            }
            break;
            
        case 'reject_instructor':
            if ($user_id) {
                delete_user_meta($user_id, 'is_instructor');
                wp_redirect(admin_url('admin.php?page=nle-instructors&rejected=1'));
                exit;
            }
            break;
            
        case 'delete_user':
            if ($user_id && $user_id != get_current_user_id()) {
                wp_delete_user($user_id);
                wp_redirect(admin_url('admin.php?page=nle-users&deleted=1'));
                exit;
            }
            break;
            
        case 'toggle_user_status':
            if ($user_id) {
                $user = get_userdata($user_id);
                if ($user) {
                    wp_update_user(array(
                        'ID' => $user_id,
                        'user_status' => $user->user_status == 0 ? 1 : 0
                    ));
                    wp_redirect(admin_url('admin.php?page=nle-users&status_changed=1'));
                    exit;
                }
            }
            break;
    }
}
add_action('admin_init', 'nle_handle_admin_actions');

/**
 * Admin Dashboard Page
 */
function nle_admin_dashboard_page() {
    if (!current_user_can('manage_options')) {
        wp_die(__('You do not have sufficient permissions to access this page.'));
    }
    
    // Get statistics
    $total_users = count_users();
    $total_instructors = nle_count_instructors();
    $total_courses = nle_count_courses();
    $total_enrollments = nle_count_enrollments();
    $pending_instructors = nle_count_pending_instructors();
    $active_users = nle_count_active_users();
    $total_revenue = nle_get_total_revenue();
    
    ?>
    <div class="wrap nle-admin-wrapper">
        <h1><?php _e('NLE Dashboard', 'nourish-learn-engage'); ?></h1>
        
        <!-- Stats Overview -->
        <div class="nle-stats-grid">
            <div class="nle-stat-card">
                <div class="nle-stat-icon">
                    <svg width="24" height="24" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path>
                    </svg>
                </div>
                <h3><?php _e('Total Users', 'nourish-learn-engage'); ?></h3>
                <p class="nle-stat-value"><?php echo esc_html($total_users['total_users']); ?></p>
            </div>
            
            <div class="nle-stat-card">
                <div class="nle-stat-icon">
                    <svg width="24" height="24" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                    </svg>
                </div>
                <h3><?php _e('Instructors', 'nourish-learn-engage'); ?></h3>
                <p class="nle-stat-value"><?php echo esc_html($total_instructors); ?></p>
                <?php if ($pending_instructors > 0) : ?>
                    <p style="margin-top: 8px; font-size: 12px; color: #fbbf24;">
                        <?php echo esc_html($pending_instructors); ?> pending approval
                    </p>
                <?php endif; ?>
            </div>
            
            <div class="nle-stat-card">
                <div class="nle-stat-icon">
                    <svg width="24" height="24" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                    </svg>
                </div>
                <h3><?php _e('Total Courses', 'nourish-learn-engage'); ?></h3>
                <p class="nle-stat-value"><?php echo esc_html($total_courses); ?></p>
            </div>
            
            <div class="nle-stat-card">
                <div class="nle-stat-icon">
                    <svg width="24" height="24" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>
                <h3><?php _e('Total Enrollments', 'nourish-learn-engage'); ?></h3>
                <p class="nle-stat-value"><?php echo esc_html($total_enrollments); ?></p>
            </div>
            
            <div class="nle-stat-card">
                <div class="nle-stat-icon">
                    <svg width="24" height="24" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                    </svg>
                </div>
                <h3><?php _e('Active Users', 'nourish-learn-engage'); ?></h3>
                <p class="nle-stat-value"><?php echo esc_html($active_users); ?></p>
            </div>
            
            <div class="nle-stat-card">
                <div class="nle-stat-icon">
                    <svg width="24" height="24" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>
                <h3><?php _e('Total Revenue', 'nourish-learn-engage'); ?></h3>
                <p class="nle-stat-value">$<?php echo esc_html(number_format($total_revenue, 2)); ?></p>
            </div>
        </div>
        
        <!-- Quick Actions -->
        <div class="nle-card">
            <h2><?php _e('Quick Actions', 'nourish-learn-engage'); ?></h2>
            <div class="nle-quick-actions">
                <a href="<?php echo admin_url('admin.php?page=nle-settings'); ?>" class="nle-btn nle-btn-primary">
                    <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                    </svg>
                    <?php _e('Theme Settings', 'nourish-learn-engage'); ?>
                </a>
                <a href="<?php echo admin_url('admin.php?page=nle-users'); ?>" class="nle-btn nle-btn-secondary">
                    <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path>
                    </svg>
                    <?php _e('Manage Users', 'nourish-learn-engage'); ?>
                </a>
                <a href="<?php echo admin_url('admin.php?page=nle-instructors'); ?>" class="nle-btn nle-btn-secondary">
                    <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                    </svg>
                    <?php _e('Manage Instructors', 'nourish-learn-engage'); ?>
                </a>
                <a href="<?php echo admin_url('admin.php?page=nle-courses'); ?>" class="nle-btn nle-btn-secondary">
                    <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                    </svg>
                    <?php _e('Manage Courses', 'nourish-learn-engage'); ?>
                </a>
                <a href="<?php echo admin_url('admin.php?page=nle-enrollments'); ?>" class="nle-btn nle-btn-secondary">
                    <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    <?php _e('View Enrollments', 'nourish-learn-engage'); ?>
                </a>
                <a href="<?php echo admin_url('admin.php?page=nle-analytics'); ?>" class="nle-btn nle-btn-secondary">
                    <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                    </svg>
                    <?php _e('View Analytics', 'nourish-learn-engage'); ?>
                </a>
            </div>
        </div>
        
        <!-- Recent Activity -->
        <div class="nle-card">
            <h2><?php _e('Recent Activity', 'nourish-learn-engage'); ?></h2>
            <?php nle_display_recent_activity(); ?>
        </div>
    </div>
    
    <style><?php echo nle_get_admin_styles(); ?></style>
    <?php
}

// Continue with other pages... (Due to length, I'll create separate functions)

/**
 * Settings Page
 */
function nle_settings_page() {
    if (!current_user_can('manage_options')) {
        wp_die(__('You do not have sufficient permissions to access this page.'));
    }
    
    // Handle form submission
    if (isset($_POST['nle_save_settings']) && check_admin_referer('nle_settings_nonce')) {
        update_option('nle_site_title', sanitize_text_field($_POST['nle_site_title'] ?? ''));
        update_option('nle_site_description', sanitize_textarea_field($_POST['nle_site_description'] ?? ''));
        update_option('nle_primary_color', sanitize_hex_color($_POST['nle_primary_color'] ?? '#909A78'));
        update_option('nle_enable_registration', isset($_POST['nle_enable_registration']) ? 1 : 0);
        update_option('nle_enable_instructor_registration', isset($_POST['nle_enable_instructor_registration']) ? 1 : 0);
        update_option('nle_maintenance_mode', isset($_POST['nle_maintenance_mode']) ? 1 : 0);
        update_option('nle_email_notifications', isset($_POST['nle_email_notifications']) ? 1 : 0);
        
        echo '<div class="notice notice-success is-dismissible"><p>' . __('Settings saved successfully!', 'nourish-learn-engage') . '</p></div>';
    }
    
    // Get current settings
    $site_title = get_option('nle_site_title', '');
    $site_description = get_option('nle_site_description', '');
    $primary_color = get_option('nle_primary_color', '#909A78');
    $enable_registration = get_option('nle_enable_registration', 1);
    $enable_instructor_registration = get_option('nle_enable_instructor_registration', 1);
    $maintenance_mode = get_option('nle_maintenance_mode', 0);
    $email_notifications = get_option('nle_email_notifications', 1);
    
    ?>
    <div class="wrap nle-admin-wrapper">
        <h1><?php _e('Theme Settings', 'nourish-learn-engage'); ?></h1>
        
        <form method="post" action="">
            <?php wp_nonce_field('nle_settings_nonce'); ?>
            
            <div class="nle-card">
                <h2><?php _e('General Settings', 'nourish-learn-engage'); ?></h2>
                
                <div class="nle-form-group">
                    <label for="nle_site_title"><?php _e('Site Title', 'nourish-learn-engage'); ?></label>
                    <input type="text" id="nle_site_title" name="nle_site_title" value="<?php echo esc_attr($site_title); ?>" />
                    <p class="description" style="margin-top: 8px; color: rgba(74, 56, 54, 0.6); font-size: 13px;"><?php _e('Custom site title for the theme.', 'nourish-learn-engage'); ?></p>
                </div>
                
                <div class="nle-form-group">
                    <label for="nle_site_description"><?php _e('Site Description', 'nourish-learn-engage'); ?></label>
                    <textarea id="nle_site_description" name="nle_site_description" rows="4"><?php echo esc_textarea($site_description); ?></textarea>
                    <p class="description" style="margin-top: 8px; color: rgba(74, 56, 54, 0.6); font-size: 13px;"><?php _e('Site description or tagline.', 'nourish-learn-engage'); ?></p>
                </div>
                
                <div class="nle-form-group">
                    <label for="nle_primary_color"><?php _e('Primary Color', 'nourish-learn-engage'); ?></label>
                    <input type="color" id="nle_primary_color" name="nle_primary_color" value="<?php echo esc_attr($primary_color); ?>" style="width: 80px; height: 40px; border-radius: 8px; border: 1px solid #e5e7eb; cursor: pointer;" />
                    <p class="description" style="margin-top: 8px; color: rgba(74, 56, 54, 0.6); font-size: 13px;"><?php _e('Primary theme color.', 'nourish-learn-engage'); ?></p>
                </div>
            </div>
            
            <div class="nle-card">
                <h2><?php _e('Registration Settings', 'nourish-learn-engage'); ?></h2>
                
                <div class="nle-form-group">
                    <label style="display: flex; align-items: center; gap: 12px; cursor: pointer;">
                        <input type="checkbox" id="nle_enable_registration" name="nle_enable_registration" value="1" <?php checked($enable_registration, 1); ?> style="width: 20px; height: 20px; cursor: pointer;" />
                        <span><?php _e('Enable user registration', 'nourish-learn-engage'); ?></span>
                    </label>
                </div>
                
                <div class="nle-form-group">
                    <label style="display: flex; align-items: center; gap: 12px; cursor: pointer;">
                        <input type="checkbox" id="nle_enable_instructor_registration" name="nle_enable_instructor_registration" value="1" <?php checked($enable_instructor_registration, 1); ?> style="width: 20px; height: 20px; cursor: pointer;" />
                        <span><?php _e('Enable instructor registration', 'nourish-learn-engage'); ?></span>
                    </label>
                </div>
            </div>
            
            <div class="nle-card">
                <h2><?php _e('System Settings', 'nourish-learn-engage'); ?></h2>
                
                <div class="nle-form-group">
                    <label style="display: flex; align-items: center; gap: 12px; cursor: pointer;">
                        <input type="checkbox" id="nle_maintenance_mode" name="nle_maintenance_mode" value="1" <?php checked($maintenance_mode, 1); ?> style="width: 20px; height: 20px; cursor: pointer;" />
                        <span><?php _e('Enable maintenance mode', 'nourish-learn-engage'); ?></span>
                    </label>
                </div>
                
                <div class="nle-form-group">
                    <label style="display: flex; align-items: center; gap: 12px; cursor: pointer;">
                        <input type="checkbox" id="nle_email_notifications" name="nle_email_notifications" value="1" <?php checked($email_notifications, 1); ?> style="width: 20px; height: 20px; cursor: pointer;" />
                        <span><?php _e('Enable email notifications', 'nourish-learn-engage'); ?></span>
                    </label>
                </div>
            </div>
            
            <?php submit_button(__('Save Settings', 'nourish-learn-engage'), 'primary nle-btn nle-btn-primary', 'nle_save_settings', false); ?>
        </form>
    </div>
    
    <style><?php echo nle_get_admin_styles(); ?></style>
    <?php
}

/**
 * Helper Functions
 */
function nle_count_instructors() {
    $instructors = get_users(array(
        'meta_key' => 'is_instructor',
        'meta_value' => '1',
        'number' => -1
    ));
    return count($instructors);
}

function nle_count_courses() {
    // Count courses from user meta enrollments
    global $wpdb;
    $count = $wpdb->get_var("SELECT COUNT(DISTINCT meta_value) FROM {$wpdb->usermeta} WHERE meta_key = 'enrolled_courses'");
    return $count ?: 0;
}

function nle_count_enrollments() {
    global $wpdb;
    $count = $wpdb->get_var("SELECT COUNT(*) FROM {$wpdb->usermeta} WHERE meta_key LIKE 'course_progress_%'");
    return $count ?: 0;
}

function nle_count_pending_instructors() {
    $instructors = get_users(array(
        'meta_key' => 'is_instructor',
        'meta_value' => '',
        'number' => -1
    ));
    return count($instructors);
}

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

function nle_get_total_revenue() {
    // Calculate total revenue from enrollments
    return 0; // Placeholder
}

function nle_display_recent_activity() {
    ?>
    <div style="color: rgba(74, 56, 54, 0.7);">
        <p><?php _e('Recent activity logs will be displayed here.', 'nourish-learn-engage'); ?></p>
    </div>
    <?php
}
