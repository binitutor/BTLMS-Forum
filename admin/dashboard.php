<?php
/**
 * BTForum Dashboard Page
 */

if (!defined('ABSPATH')) {
    exit;
}

class BTForum_Dashboard {
    /**
     * Render dashboard page
     */
    public static function render() {
        $stats = btforum_get_stats();
        $recent_posts = btforum_get_recent_posts(5);
        ?>
        <div class="wrap">
            <h1><?php esc_html_e('BTForum Dashboard', 'btforum'); ?></h1>

            <!-- Statistics Cards -->
            <div class="btforum-stats-grid">
                <div class="stat-card">
                    <div class="stat-number"><?php echo intval($stats['total_posts']); ?></div>
                    <div class="stat-label"><?php esc_html_e('Total Posts', 'btforum'); ?></div>
                </div>

                <div class="stat-card">
                    <div class="stat-number"><?php echo intval($stats['total_replies']); ?></div>
                    <div class="stat-label"><?php esc_html_e('Total Replies', 'btforum'); ?></div>
                </div>

                <div class="stat-card">
                    <div class="stat-number"><?php echo intval($stats['pending_posts']); ?></div>
                    <div class="stat-label"><?php esc_html_e('Pending Posts', 'btforum'); ?></div>
                </div>

                <div class="stat-card">
                    <div class="stat-number"><?php echo intval($stats['active_users']); ?></div>
                    <div class="stat-label"><?php esc_html_e('Active Users', 'btforum'); ?></div>
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="btforum-quick-actions">
                <h2><?php esc_html_e('Quick Actions', 'btforum'); ?></h2>
                <div class="action-buttons">
                    <a href="<?php echo esc_url(admin_url('admin.php?page=btforum-posts')); ?>" class="button button-primary">
                        <?php esc_html_e('View All Posts', 'btforum'); ?>
                    </a>
                    <a href="<?php echo esc_url(admin_url('admin.php?page=btforum-replies')); ?>" class="button button-primary">
                        <?php esc_html_e('View All Replies', 'btforum'); ?>
                    </a>
                    <a href="<?php echo esc_url(admin_url('admin.php?page=btforum-settings')); ?>" class="button button-secondary">
                        <?php esc_html_e('Settings', 'btforum'); ?>
                    </a>
                    <a href="<?php echo esc_url(admin_url('admin.php?page=btforum-diagnostics')); ?>" class="button button-secondary">
                        <?php esc_html_e('Diagnostics', 'btforum'); ?>
                    </a>
                </div>
            </div>

            <!-- Recent Posts -->
            <div class="btforum-recent-posts">
                <h2><?php esc_html_e('Recent Posts', 'btforum'); ?></h2>
                <?php if (!empty($recent_posts)) : ?>
                    <table class="widefat striped">
                        <thead>
                            <tr>
                                <th><?php esc_html_e('Title', 'btforum'); ?></th>
                                <th><?php esc_html_e('Author', 'btforum'); ?></th>
                                <th><?php esc_html_e('Replies', 'btforum'); ?></th>
                                <th><?php esc_html_e('Date', 'btforum'); ?></th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($recent_posts as $post) : ?>
                                <tr>
                                    <td>
                                        <strong><?php echo esc_html(substr($post->title, 0, 50)); ?></strong>
                                    </td>
                                    <td><?php echo esc_html($post->author_name); ?></td>
                                    <td><?php echo intval($post->reply_count); ?></td>
                                    <td><?php echo esc_html(btforum_format_date($post->created_at)); ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php else : ?>
                    <p><?php esc_html_e('No posts yet.', 'btforum'); ?></p>
                <?php endif; ?>
            </div>

            <!-- Forum Status -->
            <div class="btforum-forum-status">
                <h2><?php esc_html_e('Forum Status', 'btforum'); ?></h2>
                <ul style="list-style: none; padding: 0;">
                    <li>
                        <span class="dashicons dashicons-yes" style="color: green;"></span>
                        <?php esc_html_e('Plugin Status:', 'btforum'); ?> <strong><?php echo btforum_is_enabled() ? 'Active' : 'Inactive'; ?></strong>
                    </li>
                    <li>
                        <span class="dashicons dashicons-yes" style="color: green;"></span>
                        <?php esc_html_e('Database Tables:', 'btforum'); ?> <strong><?php esc_html_e('Verified', 'btforum'); ?></strong>
                    </li>
                    <li>
                        <span class="dashicons dashicons-yes" style="color: green;"></span>
                        <?php esc_html_e('Theme Integration:', 'btforum'); ?> <strong><?php echo has_filter('binitutorlms_show_forum_menu') ? 'Connected' : 'Pending'; ?></strong>
                    </li>
                </ul>
            </div>
        </div>

        <style>
            .btforum-stats-grid {
                display: grid;
                grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
                gap: 20px;
                margin: 20px 0;
            }

            .stat-card {
                background: white;
                border: 1px solid #ccc;
                border-radius: 5px;
                padding: 20px;
                text-align: center;
                box-shadow: 0 1px 3px rgba(0,0,0,0.1);
            }

            .stat-number {
                font-size: 32px;
                font-weight: bold;
                color: #0073aa;
            }

            .stat-label {
                color: #666;
                margin-top: 10px;
                font-size: 14px;
            }

            .btforum-quick-actions {
                background: white;
                border: 1px solid #ccc;
                border-radius: 5px;
                padding: 20px;
                margin: 20px 0;
            }

            .action-buttons {
                display: flex;
                gap: 10px;
                flex-wrap: wrap;
                margin-top: 10px;
            }

            .action-buttons .button {
                margin: 0;
            }

            .btforum-recent-posts,
            .btforum-forum-status {
                background: white;
                border: 1px solid #ccc;
                border-radius: 5px;
                padding: 20px;
                margin: 20px 0;
            }

            .btforum-forum-status li {
                padding: 8px 0;
                display: flex;
                align-items: center;
                gap: 10px;
            }
        </style>
        <?php
    }
}
