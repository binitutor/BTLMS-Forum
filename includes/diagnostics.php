<?php
/**
 * BTForum Diagnostics
 */

if (!defined('ABSPATH')) {
    exit;
}

class BTForum_Diagnostics {
    /**
     * Run all diagnostics
     */
    public static function run_all() {
        return array(
            'database' => self::check_database(),
            'theme' => self::check_theme(),
            'permissions' => self::check_permissions(),
            'forum_data' => self::check_forum_data(),
        );
    }

    /**
     * Check database tables
     */
    public static function check_database() {
        global $wpdb;

        $posts_table = $wpdb->prefix . 'forum_posts';
        $reactions_table = $wpdb->prefix . 'forum_reactions';
        $attachments_table = $wpdb->prefix . 'forum_post_attachments';

        $results = array(
            'forum_posts' => $wpdb->get_var("SHOW TABLES LIKE '$posts_table'") !== null,
            'forum_reactions' => $wpdb->get_var("SHOW TABLES LIKE '$reactions_table'") !== null,
            'forum_attachments' => $wpdb->get_var("SHOW TABLES LIKE '$attachments_table'") !== null,
        );

        // Check columns
        if ($results['forum_posts']) {
            $columns = $wpdb->get_col("DESCRIBE $posts_table");
            $results['forum_posts_columns'] = array(
                'root_post_id' => in_array('root_post_id', $columns),
                'depth' => in_array('depth', $columns),
            );
        }

        return $results;
    }

    /**
     * Check theme integration
     */
    public static function check_theme() {
        $theme = wp_get_theme();

        return array(
            'active_theme' => $theme->get('Name'),
            'is_binitutorlms' => strpos($theme->get('Name'), 'binitutorLMS') !== false || $theme->get('Template') === 'binitutorLMS',
            'btforum_support' => has_filter('binitutorlms_show_forum_menu'),
        );
    }

    /**
     * Check file permissions
     */
    public static function check_permissions() {
        $plugin_dir = BTFORUM_PLUGIN_DIR;

        return array(
            'plugin_dir_writable' => is_writable($plugin_dir),
            'uploads_writable' => is_writable(wp_upload_dir()['basedir']),
        );
    }

    /**
     * Check forum data
     */
    public static function check_forum_data() {
        global $wpdb;

        $posts_table = $wpdb->prefix . 'forum_posts';

        return array(
            'total_posts' => intval($wpdb->get_var("SELECT COUNT(*) FROM $posts_table WHERE parent_id IS NULL")),
            'total_replies' => intval($wpdb->get_var("SELECT COUNT(*) FROM $posts_table WHERE parent_id IS NOT NULL")),
            'total_users' => intval($wpdb->get_var("SELECT COUNT(DISTINCT author_id) FROM $posts_table")),
        );
    }

    /**
     * Render diagnostics report
     */
    public static function render_report() {
        $diagnostics = self::run_all();
        ?>
        <div class="wrap">
            <h1><?php esc_html_e('BTForum Diagnostics', 'btforum'); ?></h1>

            <!-- Database Status -->
            <h2><?php esc_html_e('Database Status', 'btforum'); ?></h2>
            <table class="widefat">
                <tbody>
                    <?php foreach ($diagnostics['database'] as $key => $value) : ?>
                        <tr>
                            <td><?php echo esc_html(ucfirst(str_replace('_', ' ', $key))); ?></td>
                            <td>
                                <?php if (is_bool($value)) : ?>
                                    <span class="<?php echo $value ? 'success' : 'error'; ?>">
                                        <?php echo $value ? '✅ OK' : '❌ Failed'; ?>
                                    </span>
                                <?php elseif (is_array($value)) : ?>
                                    <pre><?php print_r($value, true); ?></pre>
                                <?php else : ?>
                                    <?php echo esc_html($value); ?>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>

            <!-- Theme Integration -->
            <h2><?php esc_html_e('Theme Integration', 'btforum'); ?></h2>
            <table class="widefat">
                <tbody>
                    <?php foreach ($diagnostics['theme'] as $key => $value) : ?>
                        <tr>
                            <td><?php echo esc_html(ucfirst(str_replace('_', ' ', $key))); ?></td>
                            <td>
                                <?php if (is_bool($value)) : ?>
                                    <span class="<?php echo $value ? 'success' : 'warning'; ?>">
                                        <?php echo $value ? '✅ OK' : '⚠️ Warning'; ?>
                                    </span>
                                <?php else : ?>
                                    <?php echo esc_html($value); ?>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>

            <!-- Forum Data -->
            <h2><?php esc_html_e('Forum Data', 'btforum'); ?></h2>
            <table class="widefat">
                <tbody>
                    <?php foreach ($diagnostics['forum_data'] as $key => $value) : ?>
                        <tr>
                            <td><?php echo esc_html(ucfirst(str_replace('_', ' ', $key))); ?></td>
                            <td><?php echo esc_html($value); ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <?php
    }
}
