<?php
/**
 * BTForum Helper Functions
 */

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Get forum statistics
 */
function btforum_get_stats() {
    global $wpdb;

    $posts_table = $wpdb->prefix . 'forum_posts';

    $stats = array(
        'total_posts' => intval($wpdb->get_var("SELECT COUNT(*) FROM $posts_table WHERE parent_id IS NULL")),
        'total_replies' => intval($wpdb->get_var("SELECT COUNT(*) FROM $posts_table WHERE parent_id IS NOT NULL")),
        'pending_posts' => intval($wpdb->get_var("SELECT COUNT(*) FROM $posts_table WHERE parent_id IS NULL AND status = 'pending'")),
        'approved_posts' => intval($wpdb->get_var("SELECT COUNT(*) FROM $posts_table WHERE parent_id IS NULL AND status = 'approved'")),
        'active_users' => intval($wpdb->get_var("SELECT COUNT(DISTINCT author_id) FROM $posts_table")),
    );

    return $stats;
}

/**
 * Get recent forum posts
 */
function btforum_get_recent_posts($limit = 10) {
    global $wpdb;

    $posts_table = $wpdb->prefix . 'forum_posts';

    $posts = $wpdb->get_results($wpdb->prepare(
        "SELECT * FROM $posts_table WHERE parent_id IS NULL ORDER BY created_at DESC LIMIT %d",
        $limit
    ));

    return $posts;
}

/**
 * Get all forum posts with author info
 */
function btforum_get_all_posts($limit = -1, $offset = 0) {
    global $wpdb;

    $posts_table = $wpdb->prefix . 'forum_posts';

    if ($limit === -1) {
        $posts = $wpdb->get_results("SELECT * FROM $posts_table WHERE parent_id IS NULL ORDER BY created_at DESC");
    } else {
        $posts = $wpdb->get_results($wpdb->prepare(
            "SELECT * FROM $posts_table WHERE parent_id IS NULL ORDER BY created_at DESC LIMIT %d OFFSET %d",
            $limit,
            $offset
        ));
    }

    // Enrich with author data
    foreach ($posts as $post) {
        $author = get_userdata($post->author_id);
        $post->author_name = $author ? $author->display_name : 'Unknown User';
        $post->author_email = $author ? $author->user_email : '';

        // Count replies
        $post->reply_count = intval($wpdb->get_var($wpdb->prepare(
            "SELECT COUNT(*) FROM $posts_table WHERE parent_id = %d",
            $post->id
        )));
    }

    return $posts;
}

/**
 * Get all forum replies
 */
function btforum_get_all_replies($limit = -1, $offset = 0) {
    global $wpdb;

    $posts_table = $wpdb->prefix . 'forum_posts';

    if ($limit === -1) {
        $replies = $wpdb->get_results("SELECT * FROM $posts_table WHERE parent_id IS NOT NULL ORDER BY created_at DESC");
    } else {
        $replies = $wpdb->get_results($wpdb->prepare(
            "SELECT * FROM $posts_table WHERE parent_id IS NOT NULL ORDER BY created_at DESC LIMIT %d OFFSET %d",
            $limit,
            $offset
        ));
    }

    // Enrich with author and parent post data
    foreach ($replies as $reply) {
        $author = get_userdata($reply->author_id);
        $reply->author_name = $author ? $author->display_name : 'Unknown User';
        $reply->author_email = $author ? $author->user_email : '';

        // Get parent post info
        $parent = $wpdb->get_row($wpdb->prepare(
            "SELECT id, title FROM $posts_table WHERE id = %d",
            $reply->parent_id
        ));
        $reply->parent_title = $parent ? $parent->title : 'Post Deleted';
        $reply->parent_id_display = $parent ? $parent->id : 'N/A';
    }

    return $replies;
}

/**
 * Format date for display
 */
function btforum_format_date($date) {
    return wp_date('M j, Y g:i A', strtotime($date));
}

/**
 * Get plugin status
 */
function btforum_get_status() {
    return array(
        'installed' => file_exists(WP_PLUGIN_DIR . '/btforum/btforum.php'),
        'activated' => is_plugin_active('btforum/btforum.php'),
        'version' => defined('BTFORUM_VERSION') ? BTFORUM_VERSION : 'Unknown',
    );
}

/**
 * Check if forum functionality is enabled
 */
function btforum_is_enabled() {
    return is_plugin_active('btforum/btforum.php');
}

/**
 * Render admin notice
 */
function btforum_admin_notice($message, $type = 'info') {
    $classes = 'notice notice-' . esc_attr($type) . ' is-dismissible';
    printf('<div class="%s"><p>%s</p></div>', $classes, esc_html($message));
}
