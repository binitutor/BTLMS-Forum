<?php
/**
 * BTForum Settings Page
 */

if (!defined('ABSPATH')) {
    exit;
}

class BTForum_Settings {
    /**
     * Render settings page
     */
    public static function render() {
        // Handle form submission
        if (isset($_POST['btforum_settings_nonce'])) {
            check_admin_referer('btforum_settings', 'btforum_settings_nonce');

            if (!current_user_can('manage_options')) {
                wp_die('Unauthorized access');
            }

            // Save settings
            update_option('btforum_enable_forum', isset($_POST['btforum_enable_forum']) ? 1 : 0);
            update_option('btforum_require_login', isset($_POST['btforum_require_login']) ? 1 : 0);
            update_option('btforum_allow_attachments', isset($_POST['btforum_allow_attachments']) ? 1 : 0);
            update_option('btforum_enable_notifications', isset($_POST['btforum_enable_notifications']) ? 1 : 0);
            update_option('btforum_posts_per_page', intval($_POST['btforum_posts_per_page'] ?? 20));
            update_option('btforum_moderation_mode', sanitize_text_field($_POST['btforum_moderation_mode'] ?? 'auto'));

            echo '<div class="notice notice-success"><p>' . esc_html__('Settings saved successfully!', 'btforum') . '</p></div>';
        }

        // Get current settings
        $enable_forum = get_option('btforum_enable_forum', 1);
        $require_login = get_option('btforum_require_login', 1);
        $allow_attachments = get_option('btforum_allow_attachments', 1);
        $enable_notifications = get_option('btforum_enable_notifications', 1);
        $posts_per_page = get_option('btforum_posts_per_page', 20);
        $moderation_mode = get_option('btforum_moderation_mode', 'auto');

        ?>
        <div class="wrap">
            <h1><?php esc_html_e('BTForum Settings', 'btforum'); ?></h1>

            <form method="POST" class="btforum-settings-form">
                <?php wp_nonce_field('btforum_settings', 'btforum_settings_nonce'); ?>

                <!-- General Settings -->
                <div class="settings-section">
                    <h2><?php esc_html_e('General Settings', 'btforum'); ?></h2>

                    <table class="form-table">
                        <tr>
                            <th scope="row">
                                <label for="btforum_enable_forum"><?php esc_html_e('Enable Forum', 'btforum'); ?></label>
                            </th>
                            <td>
                                <input type="checkbox" id="btforum_enable_forum" name="btforum_enable_forum" value="1" <?php checked($enable_forum, 1); ?> />
                                <p class="description"><?php esc_html_e('Enable or disable the forum functionality.', 'btforum'); ?></p>
                            </td>
                        </tr>

                        <tr>
                            <th scope="row">
                                <label for="btforum_require_login"><?php esc_html_e('Require Login to Post', 'btforum'); ?></label>
                            </th>
                            <td>
                                <input type="checkbox" id="btforum_require_login" name="btforum_require_login" value="1" <?php checked($require_login, 1); ?> />
                                <p class="description"><?php esc_html_e('Users must be logged in to create posts or replies.', 'btforum'); ?></p>
                            </td>
                        </tr>

                        <tr>
                            <th scope="row">
                                <label for="btforum_allow_attachments"><?php esc_html_e('Allow Attachments', 'btforum'); ?></label>
                            </th>
                            <td>
                                <input type="checkbox" id="btforum_allow_attachments" name="btforum_allow_attachments" value="1" <?php checked($allow_attachments, 1); ?> />
                                <p class="description"><?php esc_html_e('Allow users to attach files to posts and replies.', 'btforum'); ?></p>
                            </td>
                        </tr>

                        <tr>
                            <th scope="row">
                                <label for="btforum_posts_per_page"><?php esc_html_e('Posts Per Page', 'btforum'); ?></label>
                            </th>
                            <td>
                                <input type="number" id="btforum_posts_per_page" name="btforum_posts_per_page" value="<?php echo intval($posts_per_page); ?>" min="5" max="100" />
                                <p class="description"><?php esc_html_e('Number of posts to display per page in the forum.', 'btforum'); ?></p>
                            </td>
                        </tr>
                    </table>
                </div>

                <!-- Moderation Settings -->
                <div class="settings-section">
                    <h2><?php esc_html_e('Moderation Settings', 'btforum'); ?></h2>

                    <table class="form-table">
                        <tr>
                            <th scope="row">
                                <label for="btforum_moderation_mode"><?php esc_html_e('Moderation Mode', 'btforum'); ?></label>
                            </th>
                            <td>
                                <select id="btforum_moderation_mode" name="btforum_moderation_mode">
                                    <option value="auto" <?php selected($moderation_mode, 'auto'); ?>>
                                        <?php esc_html_e('Auto-approve', 'btforum'); ?>
                                    </option>
                                    <option value="manual" <?php selected($moderation_mode, 'manual'); ?>>
                                        <?php esc_html_e('Manual review', 'btforum'); ?>
                                    </option>
                                    <option value="strict" <?php selected($moderation_mode, 'strict'); ?>>
                                        <?php esc_html_e('Strict review', 'btforum'); ?>
                                    </option>
                                </select>
                                <p class="description"><?php esc_html_e('Choose how new posts and replies are moderated.', 'btforum'); ?></p>
                            </td>
                        </tr>

                        <tr>
                            <th scope="row">
                                <label for="btforum_enable_notifications"><?php esc_html_e('Enable Email Notifications', 'btforum'); ?></label>
                            </th>
                            <td>
                                <input type="checkbox" id="btforum_enable_notifications" name="btforum_enable_notifications" value="1" <?php checked($enable_notifications, 1); ?> />
                                <p class="description"><?php esc_html_e('Send email notifications for new posts and replies.', 'btforum'); ?></p>
                            </td>
                        </tr>
                    </table>
                </div>

                <!-- Submit Button -->
                <p class="submit">
                    <button type="submit" class="button button-primary">
                        <?php esc_html_e('Save Settings', 'btforum'); ?>
                    </button>
                </p>
            </form>
        </div>

        <style>
            .btforum-settings-form {
                background: white;
                padding: 20px;
                border: 1px solid #ccc;
                border-radius: 5px;
                margin-top: 20px;
            }

            .settings-section {
                margin-bottom: 40px;
            }

            .settings-section h2 {
                margin-bottom: 20px;
                padding-bottom: 10px;
                border-bottom: 2px solid #0073aa;
            }

            .form-table th {
                text-align: left;
                padding: 10px 0;
            }

            .form-table td {
                padding: 10px 0;
            }

            .submit {
                margin-top: 30px;
                padding-top: 20px;
                border-top: 1px solid #ccc;
            }
        </style>
        <?php
    }
}
