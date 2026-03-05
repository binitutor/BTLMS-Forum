# BTForum Plugin

**Advanced forum management system integrated with BinitutorLMS theme**

## Overview

BTForum is a dedicated WordPress plugin that manages forum functionality for the BinitutorLMS theme. It provides:

- Admin dashboard with forum statistics
- Forum posts management interface
- Forum replies management interface with nested reply support (up to 4 levels deep)
- Settings page for forum configuration
- Integration with instructor settings page
- Email notifications for new posts/replies
- @ mention functionality for referencing users
- Moderation tools

## Installation

1. Upload the `btforum` folder to `/wp-content/plugins/`
2. Activate the plugin from the WordPress admin panel
3. Navigate to **BTForum** menu in the admin sidebar to access the forum dashboard

## Features

### 1. Dashboard
- **Overview Statistics**: Total posts, replies, pending posts, and active users
- **Recent Posts**: Display of the 5 most recent forum posts
- **Quick Actions**: Direct links to forum management pages
- **Forum Status**: Shows plugin activation status and theme integration status

### 2. Forum Posts Management
- View all forum posts in a searchable, sortable table
- Columns: ID, Title, Author, Status, Number of Replies, Creation Date
- Actions: View post details, delete posts
- Status indicators: Approved, Pending, Rejected
- Pagination for easy navigation

### 3. Forum Replies Management
- View all forum replies in a searchable, sortable table
- Columns: ID, Parent Post, Author, Reply Depth Level, Content Preview, Creation Date
- Actions: View reply, delete reply
- Depth indicators show the nested level of each reply (1-4)
- Pagination for easy navigation

### 4. Settings
- **Enable/Disable Forum**: Turn forum functionality on/off globally
- **Login Requirements**: Require users to login before posting
- **Attachments**: Allow/disallow file attachments to posts and replies
- **Posts Per Page**: Configure display pagination (5-100 posts)
- **Moderation Mode**: Choose between auto-approve, manual review, or strict review
- **Email Notifications**: Enable/disable notifications for new activity

### 5. Instructor Integration
- Plugin status display on instructor settings page
- Direct links to forum dashboard and settings
- Forum activity statistics (total posts, replies, pending posts, active users)
- Quick action buttons for forum management

## Database

The plugin uses the following WordPress tables:
- `wp_forum_posts` - Main forum posts and replies table
- `wp_forum_reactions` - Post/reply reactions (likes, etc.)
- `wp_forum_post_attachments` - Attached files to posts

### Key Fields in wp_forum_posts:
- `id` - Post/reply ID
- `title` - Post title (NULL for replies)
- `content` - Post/reply body content
- `author_id` - WordPress user ID of the author
- `parent_id` - ID of parent post (NULL for main posts)
- `root_post_id` - ID of the original post (for nested replies tracking)
- `depth` - Nesting level (0 for main posts, 1-4 for replies)
- `status` - Approval status (approved, pending, rejected)
- `created_at` - Timestamp when created
- `updated_at` - Timestamp of last update

## Admin Menu Structure

```
BTForum (Main Menu)
├── Dashboard
├── Forum Posts
├── Forum Replies
└── Settings
```

Additional plugin action links appear on the **Plugins** page:
- Settings
- Diagnostics

## Diagnostics

Click the **Diagnostics** link on the Plugins page to access the system check, which verifies:
- Database table existence and structure
- Nested reply columns (depth, root_post_id)
- Theme integration (BinitutorLMS detected)
- File permissions
- Forum data statistics

## @ Mention Functionality

Users can reference other forum members using the @ symbol:
- Type `@username` in post/reply content
- Mentioned users are highlighted in the forum interface
- Clicking a mention shows the mentioned user's profile

## Nested Replies (Up to 4 Levels)

Forum supports threaded discussions with up to 4 nesting levels:
- **Level 0**: Original post (main thread)
- **Level 1**: First reply to the post
- **Level 2**: Reply to a level 1 reply
- **Level 3**: Reply to a level 2 reply
- **Level 4**: Reply to a level 3 reply (maximum depth)

The nested structure is tracked using:
- `parent_id`: ID of the immediate parent
- `root_post_id`: ID of the original post
- `depth`: Numeric level (0-4)

## Moderation Modes

### Auto-Approve
New posts and replies are automatically published.

### Manual Review
New posts and replies require admin approval before appearing.

### Strict Review
All content requires administrator review, with stricter filtering rules.

## Integration with BinitutorLMS

The plugin integrates with the BinitutorLMS theme using WordPress hooks:

### Filter: `binitutorlms_show_forum_menu`
Determines if the forum menu should be displayed in the theme.
- Returns: `true` if plugin is active, `false` otherwise
- The theme checks this filter to hide forum menu when plugin is inactive

### Action: `binitutorlms_instructor_settings`
Called on the instructor settings page to display plugin status.

### Action: `binitutorlms_instructor_main_content`
Called on instructor main content area to display forum statistics.

## Theme Integration Notes

The BinitutorLMS theme's `page-forum.php` template should check the `binitutorlms_show_forum_menu` filter:

```php
<?php
if (apply_filters('binitutorlms_show_forum_menu', false)) {
    // Display forum content
} else {
    echo 'Forum functionality is currently disabled.';
}
?>
```

## Security Features

- **Capability Checks**: Only users with `manage_options` capability can access the forum admin
- **Nonce Verification**: All forms include nonce fields for CSRF protection
- **Input Sanitization**: All user inputs are sanitized before processing
- **Output Escaping**: All displayed content is properly escaped

## Hooks Reference

### Filters

**binitutorlms_show_forum_menu**
Determines if forum is enabled based on plugin activation status.
```php
apply_filters('binitutorlms_show_forum_menu', false)
```

**list_pages_excludelist**
Excludes forum page from page lists when needed.

### Actions

**binitutorlms_instructor_settings**
Display forum status on instructor settings page.

**binitutorlms_instructor_main_content**
Display forum statistics on instructor dashboard.

## Helper Functions

The plugin provides several helper functions for use in themes and other plugins:

### `btforum_get_stats()`
Returns array with forum statistics:
- `total_posts` - Total main posts
- `total_replies` - Total replies
- `pending_posts` - Posts pending approval
- `approved_posts` - Posts that are approved
- `active_users` - Unique post authors

### `btforum_get_recent_posts($limit = 10)`
Returns array of recent forum posts with author information.

### `btforum_get_all_posts($limit = 20, $offset = 0)`
Returns paginated list of forum posts.

### `btforum_get_all_replies($limit = 20, $offset = 0)`
Returns paginated list of forum replies with parent post information.

### `btforum_format_date($date)`
Formats a date string using WordPress date formatting.

### `btforum_get_status()`
Returns status information about the plugin installation.

### `btforum_is_enabled()`
Returns true if the plugin is active, false otherwise.

## Troubleshooting

**Forum menu not showing:**
- Verify the plugin is activated
- Check that the BinitutorLMS theme is active
- Check the theme's `page-forum.php` has the filter check

**Pending posts not appearing:**
- Check the moderation mode setting
- Verify the post status in the database is 'pending'
- Check if user has approval rights

**Database errors:**
- Click "Diagnostics" to check table structure
- Verify `root_post_id` and `depth` columns exist in wp_forum_posts
- Run database upgrade if needed

**Performance issues with large forums:**
- Reduce "Posts Per Page" setting
- Enable pagination
- Check server database for slow queries

## Support & Documentation

For more information, visit: https://binitutor.com

## Changelog

### Version 1.0.0
- Initial release
- Forum dashboard with statistics
- Posts and replies management
- Settings page
- Instructor integration
- Diagnostics page
- @ mention support
- Nested replies up to 4 levels

## License

GPL v2 or later

## Author

BINITUTOR Development
https://binitutor.com
