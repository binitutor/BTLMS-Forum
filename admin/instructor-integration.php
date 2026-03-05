<?php
/**
 * BTForum Instructor Integration
 * This file integrates BTForum plugin status with the BinitutorLMS instructor page
 */

if (!defined('ABSPATH')) {
    exit;
}

class BTForum_Instructor_Integration {
    /**
     * Initialize instructor integration
     */
    public static function init() {
        // Add plugin status to instructor page via hook
        add_action('binitutorlms_instructor_settings', array(__CLASS__, 'display_plugin_status'));
    }

    /**
     * Display plugin status on instructor page
     */
    public static function display_plugin_status() {
        $is_active = btforum_is_enabled();
        $status_color = $is_active ? '#27ae60' : '#e74c3c';
        $status_text = $is_active ? __('Active', 'btforum') : __('Inactive', 'btforum');

        ?>
        <div class="btforum-instructor-status" style="background: white; padding: 20px; margin: 20px 0; border-left: 4px solid <?php echo esc_attr($status_color); ?>; border-radius: 3px;">
            <div style="display: flex; justify-content: space-between; align-items: center;">
                <div>
                    <h3 style="margin-top: 0; margin-bottom: 8px;">
                        <span style="color: <?php echo esc_attr($status_color); ?>;">●</span>
                        <?php esc_html_e('BTForum Plugin', 'btforum'); ?>
                    </h3>
                    <p style="margin: 0; color: #666;">
                        <?php printf(esc_html__('Status: %s', 'btforum'), '<strong>' . esc_html($status_text) . '</strong>'); ?>
                    </p>
                </div>
                <div style="display: flex; gap: 10px;">
                    <?php if ($is_active) : ?>
                        <a href="<?php echo esc_url(admin_url('admin.php?page=btforum')); ?>" class="button button-primary" target="_blank">
                            <?php esc_html_e('Go to Dashboard', 'btforum'); ?>
                        </a>
                        <a href="<?php echo esc_url(admin_url('admin.php?page=btforum-settings')); ?>" class="button" target="_blank">
                            <?php esc_html_e('Settings', 'btforum'); ?>
                        </a>
                    <?php else : ?>
                        <p class="notice notice-warning">
                            <?php esc_html_e('Please activate the BTForum plugin to manage forum settings.', 'btforum'); ?>
                        </p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        <?php
    }

    /**
     * Add BTForum info to instructor dashboard
     */
    public static function add_forum_info() {
        $stats = btforum_get_stats();

        if ($stats === false) {
            return;
        }

        ?>
        <div class="btforum-instructor-info">
            <h4><?php esc_html_e('Forum Activity', 'btforum'); ?></h4>
            <ul style="list-style: none; padding-left: 0;">
                <li><?php printf(esc_html__('Total Posts: %d', 'btforum'), intval($stats['total_posts'])); ?></li>
                <li><?php printf(esc_html__('Total Replies: %d', 'btforum'), intval($stats['total_replies'])); ?></li>
                <li><?php printf(esc_html__('Pending Posts: %d', 'btforum'), intval($stats['pending_posts'])); ?></li>
                <li><?php printf(esc_html__('Active Users: %d', 'btforum'), intval($stats['active_users'])); ?></li>
            </ul>
        </div>
        <?php
    }
}

// Initialize instructor integration
BTForum_Instructor_Integration::init();

// Hook to display forum status in different instructor page locations
add_action('binitutorlms_instructor_main_content', array('BTForum_Instructor_Integration', 'add_forum_info'));
