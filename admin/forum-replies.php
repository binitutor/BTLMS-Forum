<?php
/**
 * BTForum Replies List Page
 */

if (!defined('ABSPATH')) {
    exit;
}

class BTForum_Replies {
    /**
     * Render replies list page
     */
    public static function render() {
        // Get pagination
        $per_page = 20;
        $offset = isset($_GET['offset']) ? intval($_GET['offset']) : 0;

        $replies = btforum_get_all_replies($per_page, $offset);
        $total = intval($GLOBALS['wpdb']->get_var("SELECT COUNT(*) FROM {$GLOBALS['wpdb']->prefix}forum_posts WHERE parent_id IS NOT NULL"));
        $pages = ceil($total / $per_page);
        $current_page = floor($offset / $per_page) + 1;

        ?>
        <div class="wrap">
            <h1><?php esc_html_e('Forum Replies', 'btforum'); ?></h1>

            <?php if (!empty($replies)) : ?>
                <table class="widefat striped" id="forum-replies-table">
                    <thead>
                        <tr>
                            <th width="5%"><?php esc_html_e('ID', 'btforum'); ?></th>
                            <th width="25%"><?php esc_html_e('Parent Post', 'btforum'); ?></th>
                            <th width="15%"><?php esc_html_e('Author', 'btforum'); ?></th>
                            <th width="5%"><?php esc_html_e('Level', 'btforum'); ?></th>
                            <th width="30%"><?php esc_html_e('Content Preview', 'btforum'); ?></th>
                            <th width="12%"><?php esc_html_e('Date', 'btforum'); ?></th>
                            <th width="8%"><?php esc_html_e('Actions', 'btforum'); ?></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($replies as $reply) : ?>
                            <tr>
                                <td><?php echo intval($reply->id); ?></td>
                                <td>
                                    <strong><?php echo esc_html(substr($reply->parent_title, 0, 40)); ?></strong>
                                    <?php if (strlen($reply->parent_title) > 40) echo '...'; ?>
                                </td>
                                <td><?php echo esc_html($reply->author_name); ?></td>
                                <td>
                                    <span class="depth-badge">
                                        <?php echo intval($reply->depth); ?>
                                    </span>
                                </td>
                                <td>
                                    <em><?php echo esc_html(substr(strip_tags($reply->content), 0, 50)); ?></em>
                                    <?php if (strlen($reply->content) > 50) echo '...'; ?>
                                </td>
                                <td><?php echo esc_html(btforum_format_date($reply->created_at)); ?></td>
                                <td>
                                    <a href="<?php echo esc_url(add_query_arg(array('action' => 'view', 'reply_id' => $reply->id))); ?>" class="button button-small">
                                        <?php esc_html_e('View', 'btforum'); ?>
                                    </a>
                                    <?php if (current_user_can('manage_options')) : ?>
                                        <a href="<?php echo esc_url(add_query_arg(array('action' => 'delete', 'reply_id' => $reply->id, '_wpnonce' => wp_create_nonce('delete_reply_' . $reply->id)))); ?>" class="button button-small button-link-delete" onclick="return confirm('<?php echo esc_attr(__('Are you sure?', 'btforum')); ?>');"> 
                                            <?php esc_html_e('Delete', 'btforum'); ?>
                                        </a>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>

                <!-- Pagination -->
                <?php if ($pages > 1) : ?>
                    <div class="tablenav bottom">
                        <div class="tablenav-pages">
                            <?php
                            $page_links = paginate_links(array(
                                'base' => add_query_arg('offset', '%#%'),
                                'format' => '',
                                'prev_text' => __('&laquo; Previous'),
                                'next_text' => __('Next &raquo;'),
                                'total' => $pages,
                                'current' => $current_page,
                                'type' => 'array',
                            ));

                            echo implode("\n", $page_links);
                            ?>
                        </div>
                    </div>
                <?php endif; ?>

            <?php else : ?>
                <p><?php esc_html_e('No forum replies found.', 'btforum'); ?></p>
            <?php endif; ?>
        </div>

        <style>
            .depth-badge {
                display: inline-block;
                background-color: #0073aa;
                color: white;
                padding: 4px 8px;
                border-radius: 3px;
                font-size: 12px;
                font-weight: bold;
                text-align: center;
                min-width: 30px;
            }

            #forum-replies-table {
                margin-top: 20px;
            }

            .tablenav.bottom {
                margin-top: 20px;
            }
        </style>
        <?php
    }
}
