/**
 * BTForum Admin JavaScript
 */

jQuery(document).ready(function ($) {
    // Initialize DataTables for forum posts
    if ($('#forum-posts-table').length) {
        $('#forum-posts-table').DataTable({
            "paging": false,
            "info": false,
            "searching": true,
            "ordering": true,
            "order": [[5, 'desc']],
            "columnDefs": [
                {
                    "targets": 6,
                    "orderable": false
                }
            ],
            "language": {
                "search": "Search posts:",
                "emptyTable": "No posts found"
            }
        });
    }

    // Initialize DataTables for forum replies
    if ($('#forum-replies-table').length) {
        $('#forum-replies-table').DataTable({
            "paging": false,
            "info": false,
            "searching": true,
            "ordering": true,
            "order": [[5, 'desc']],
            "columnDefs": [
                {
                    "targets": 6,
                    "orderable": false
                }
            ],
            "language": {
                "search": "Search replies:",
                "emptyTable": "No replies found"
            }
        });
    }

    // Handle delete confirmations
    $(document).on('click', '.button-link-delete', function (e) {
        if (!confirm('Are you sure you want to delete this item?')) {
            e.preventDefault();
        }
    });

    // Form validation for settings page
    $(document).on('submit', '.btforum-settings-form', function (e) {
        var postsPerPage = parseInt($('#btforum_posts_per_page').val());
        if (postsPerPage < 5 || postsPerPage > 100) {
            alert('Posts per page must be between 5 and 100');
            e.preventDefault();
        }
    });

    // Add visual feedback for checkbox toggles
    $(document).on('change', 'input[type="checkbox"]', function () {
        $(this).closest('tr').toggleClass('highlight-enabled', this.checked);
    });

    // Initialize tooltips if Bootstrap is available
    if (typeof $ !== 'undefined' && $.fn.tooltip) {
        $('[data-toggle="tooltip"]').tooltip();
    }

    // Handle status filtering if needed
    $(document).on('change', '.status-filter', function () {
        var status = $(this).val();
        if (status === '') {
            $('table tbody tr').show();
        } else {
            $('table tbody tr').hide();
            $('table tbody tr').filter(function () {
                return $(this).find('.status-badge').hasClass('status-' + status);
            }).show();
        }
    });

    // Add animation to stat cards on page load
    $('.stat-card').each(function (index) {
        $(this).delay(index * 100).fadeIn(600);
    });

    // Handle form submission with AJAX for future enhancements
    $(document).on('submit', '.btforum-form', function (e) {
        if ($(this).data('ajax')) {
            e.preventDefault();
            var $form = $(this);
            var data = $form.serialize();

            $.ajax({
                type: $form.attr('method'),
                url: $form.attr('action'),
                data: data,
                success: function (response) {
                    // Display success message
                    $form.before('<div class="notice notice-success"><p>Settings saved successfully!</p></div>');

                    // Remove old notices
                    setTimeout(function () {
                        $('.notice').fadeOut(function () {
                            $(this).remove();
                        });
                    }, 3000);
                },
                error: function () {
                    // Display error message
                    $form.before('<div class="notice notice-error"><p>An error occurred. Please try again.</p></div>');
                }
            });
        }
    });

    // Keyboard shortcuts
    $(document).on('keydown', function (e) {
        // Ctrl/Cmd + S to save settings
        if ((e.ctrlKey || e.metaKey) && e.key === 's') {
            e.preventDefault();
            $('button[type="submit"]').first().click();
        }
    });

    // Monitor table changes
    if ($.fn.DataTable) {
        $(document).on('draw.dt', function () {
            // Re-bind any event handlers if needed
            console.log('DataTable redrawn');
        });
    }

    // Load more functionality for tables
    $(document).on('click', '.load-more', function () {
        var $btn = $(this);
        var url = $btn.attr('data-url');
        var $table = $btn.closest('table');

        $.ajax({
            url: url,
            type: 'GET',
            dataType: 'html',
            success: function (html) {
                $table.find('tbody').append(html);
                $btn.remove();
            },
            error: function () {
                alert('Error loading more items');
            }
        });
    });
});

/**
 * BTForum API Functions
 */
var BTForumAPI = {
    /**
     * Get forum statistics
     */
    getStats: function () {
        return jQuery.ajax({
            url: ajaxurl,
            type: 'POST',
            data: {
                action: 'btforum_get_stats',
                nonce: btf_nonce
            }
        });
    },

    /**
     * Get forum posts
     */
    getPosts: function (page) {
        page = page || 1;
        return jQuery.ajax({
            url: ajaxurl,
            type: 'POST',
            data: {
                action: 'btforum_get_posts',
                page: page,
                nonce: btf_nonce
            }
        });
    },

    /**
     * Delete forum post
     */
    deletePost: function (postId) {
        if (!confirm('Are you sure you want to delete this post?')) {
            return false;
        }

        return jQuery.ajax({
            url: ajaxurl,
            type: 'POST',
            data: {
                action: 'btforum_delete_post',
                post_id: postId,
                nonce: btf_nonce
            }
        });
    },

    /**
     * Delete forum reply
     */
    deleteReply: function (replyId) {
        if (!confirm('Are you sure you want to delete this reply?')) {
            return false;
        }

        return jQuery.ajax({
            url: ajaxurl,
            type: 'POST',
            data: {
                action: 'btforum_delete_reply',
                reply_id: replyId,
                nonce: btf_nonce
            }
        });
    }
};
