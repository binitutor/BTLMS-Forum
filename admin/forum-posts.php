<?php
/**
 * BTForum Posts List Page
 */

if (!defined('ABSPATH')) {
    exit;
}

class BTForum_Posts {
    /**
     * Render posts list page
     */
    public static function render() {
        // Get pagination
        $per_page = 20;
        $offset = isset($_GET['offset']) ? intval($_GET['offset']) : 0;

        $posts = btforum_get_all_posts($per_page, $offset);
        $total = intval($GLOBALS['wpdb']->get_var("SELECT COUNT(*) FROM {$GLOBALS['wpdb']->prefix}forum_posts WHERE parent_id IS NULL"));
        $pages = ceil($total / $per_page);
        $current_page = floor($offset / $per_page) + 1;

        ?>
        <div class="wrap">
            <h1><?php esc_html_e('Forum Posts', 'btforum'); ?></h1>

            <?php if (!empty($posts)) : ?>
                <table class="widefat striped" id="forum-posts-table">
                    <thead>
                        <tr>
                            <th width="5%"><?php esc_html_e('ID', 'btforum'); ?></th>
                            <th width="35%"><?php esc_html_e('Title', 'btforum'); ?></th>
                            <th width="15%"><?php esc_html_e('Author', 'btforum'); ?></th>
                            <th width="10%"><?php esc_html_e('Status', 'btforum'); ?></th>
                            <th width="8%"><?php esc_html_e('Replies', 'btforum'); ?></th>
                            <th width="15%"><?php esc_html_e('Created', 'btforum'); ?></th>
                            <th width="12%"><?php esc_html_e('Actions', 'btforum'); ?></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($posts as $post) : ?>
                            <tr>
                                <td><?php echo intval($post->id); ?></td>
                                <td>
                                    <strong><?php echo esc_html(substr($post->title, 0, 60)); ?></strong>
                                    <?php if (strlen($post->title) > 60) echo '...'; ?>
                                </td>
                                <td><?php echo esc_html($post->author_name); ?></td>
                                <td>
                                    <span class="status-badge status-<?php echo esc_attr($post->status); ?>">
                                        <?php echo esc_html(ucfirst($post->status)); ?>
                                    </span>
                                </td>
                                <td><?php echo intval($post->reply_count); ?></td>
                                <td><?php echo esc_html(btforum_format_date($post->created_at)); ?></td>
                                <td>
                                    <a href="<?php echo esc_url(add_query_arg(array('action' => 'view', 'post_id' => $post->id))); ?>" class="button button-small">
                                        <?php esc_html_e('View', 'btforum'); ?>
                                    </a>
                                    <?php if (current_user_can('manage_options')) : ?>
                                        <a href="<?php echo esc_url(add_query_arg(array('action' => 'delete', 'post_id' => $post->id, '_wpnonce' => wp_create_nonce('delete_post_' . $post->id)))); ?>" class="button button-small button-link-delete" onclick="return confirm('<?php echo esc_attr(__('Are you sure?', 'btforum')); ?>');"> 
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
                <p><?php esc_html_e('No forum posts found.', 'btforum'); ?></p>
            <?php endif; ?>
        </div>

        <style>
            .status-badge {
                display: inline-block;
                padding: 4px 8px;
                border-radius: 3px;
                font-size: 12px;
                font-weight: bold;
                text-align: center;
                min-width: 70px;
            }

            .status-approved {
                background-color: #d4edda;
                color: #155724;
            }

            .status-pending {
                background-color: #fff3cd;
                color: #856404;
            }

            .status-rejected {
                background-color: #f8d7da;
                color: #721c24;
            }

            #forum-posts-table {
                margin-top: 20px;
            }

            .tablenav.bottom {
                margin-top: 20px;
            }
        </style>
        <?php
    }
}
