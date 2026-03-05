# BTForum Plugin - Quick Start Guide

## ⚡ Quick Activation (1 minute)

### Step 1: Verify Plugin Files
The BTForum plugin is already in place at:
```
/wp-content/plugins/btforum/
```

Files included:
- ✅ btforum.php (main plugin)
- ✅ includes/ (helpers, diagnostics)
- ✅ admin/ (dashboard, posts, replies, settings, instructor-integration)
- ✅ assets/ (CSS, JavaScript)
- ✅ README.md (documentation)

### Step 2: Activate Plugin
1. Go to **WordPress Admin Dashboard**
2. Navigate to **Plugins** menu
3. Find **BTForum** in the list
4. Click **Activate**

### Step 3: Access BTForum
After activation, you'll see a new **BTForum** menu in the WordPress admin sidebar.

---

## 📋 Admin Menu Structure

Once activated, you'll have access to:

```
Plugins > BTForum (Main Menu)
├── Dashboard - Overview of forum activity
├── Forum Posts - Manage all forum posts
├── Forum Replies - Manage all forum replies
├── Settings - Configure forum options
└── Diagnostics - System health check
```

Plus action links on the Plugins page:
- **Settings** - Quick link to plugin settings
- **Diagnostics** - System diagnostics report

---

## 🚀 First Steps

### 1. Check System Health
```
BTForum > Diagnostics
```
Verify:
- ✅ Database tables exist
- ✅ Nested reply columns present
- ✅ Theme integration active
- ✅ File permissions correct
- ✅ Forum data statistics

### 2. Review Forum Statistics
```
BTForum > Dashboard
```
See:
- Total forum posts
- Total replies
- Pending posts awaiting approval
- Active forum users

### 3. Configure Settings
```
BTForum > Settings
```
Options to enable/disable:
- Forum functionality (global)
- Login requirement for posting
- File attachments
- Email notifications
- Moderation mode
- Posts per page display

### 4. Manage Forum Content
```
BTForum > Forum Posts - View all posts
BTForum > Forum Replies - View all replies
```
Features:
- Search posts/replies
- Sort by columns
- View details
- Delete content (admin only)
- Status indicators

### 5. Integration with Instructor Page
The plugin status appears on:
```
Instructor Settings Page (if your theme has one)
```
Shows:
- Plugin activation status
- Forum activity stats
- Quick links to manage forum

---

## 🔧 Configuration Guide

### Enable/Disable Forum
**Path**: BTForum > Settings

```
☑ Enable Forum - Toggles entire forum on/off
```
When unchecked:
- Forum menu hidden from theme
- Page shows "Forum Currently Unavailable"
- Forum data preserved in database

### Login Requirements
```
☑ Require Login to Post - Users must be logged in
```
When checked:
- Anonymous users cannot create posts
- Users must register/login first
- Helps control forum spam

### Attachments
```
☑ Allow Attachments - Users can upload files
```
When checked:
- Posts/replies can include file attachments
- Stored in wp_forum_post_attachments table
- Respects WordPress file upload limits

### Posts Per Page
```
Input: 5-100 (Default: 20)
```
Controls pagination on forum displays and admin tables.

### Moderation Mode
```
Dropdown: Auto-approve | Manual review | Strict
```

**Auto-approve**: Posts go live immediately
**Manual review**: New posts require approval (default)
**Strict**: Enhanced review with stricter rules

### Email Notifications
```
☑ Enable Email Notifications
```
When checked:
- New posts notify moderators
- New replies notify original poster
- Requires email configuration

---

## 🎯 Common Tasks

### View All Forum Posts
```
BTForum > Forum Posts
```
- Search by title or author
- Sort by any column
- Filter by status
- Pagination support

### View All Replies
```
BTForum > Forum Replies
```
- See nested depth level (1-4)
- Find parent post
- Search content preview
- Sort by date created

### Delete a Post (Admin Only)
```
BTForum > Forum Posts > [Find post] > Delete
```
- Requires admin capabilities
- Confirmation dialog shown
- All replies also deleted

### Delete a Reply (Admin Only)
```
BTForum > Forum Replies > [Find reply] > Delete
```
- Removes single reply
- Parent post remains
- Confirmation required

### Check System Status
```
BTForum > Diagnostics
```
Displays:
- Database table verification
- Theme integration status
- File permissions
- Forum data statistics

---

## 🔍 Troubleshooting

### Forum Menu Not Showing
**Problem**: Forum option doesn't appear in theme navigation

**Solution**:
1. Verify plugin is Activated (BTForum in plugins list)
2. Check that binitutorLMS theme is active
3. Run Diagnostics (BTForum > Diagnostics)
4. Verify "Theme Integration: Connected" ✅

### Can't Create Posts
**Problem**: Users can't post new forum topics

**Solutions**:
1. Enable forum: BTForum > Settings > ☑ Enable Forum
2. Check login requirement: BTForum > Settings > Require Login
3. Verify user role has forum_contributor permission
4. Check if user is suspended from forum

### Pending Posts Not Appearing
**Problem**: New posts stay in pending status

**Solutions**:
1. Check moderation mode: BTForum > Settings
2. Set to "Auto-approve" for instant publishing
3. Or manually approve in Forum Posts list
4. Check post status shows "pending"

### Database Errors
**Problem**: Getting database-related error messages

**Solutions**:
1. Run Diagnostics (BTForum > Diagnostics)
2. Verify all tables exist: wp_forum_posts, etc.
3. Check nested reply columns exist (depth, root_post_id)
4. Contact WordPress hosting support if tables missing

### Performance Issues
**Problem**: Admin pages loading slowly

**Solutions**:
1. Reduce "Posts Per Page" setting (smaller pages load faster)
2. Use search/filters instead of viewing all items
3. Archive old posts if needed
4. Check database size and optimize if needed

---

## 🔐 Security Notes

### Admin Capabilities
- Only users with "manage_options" can access BTForum menu
- Settings, diagnostics require admin privilege
- Post/replies deletion requires admin confirmation

### Form Security
- All forms include nonce verification
- CSRF protection enabled
- Input data sanitized and escaped
- SQL prepared statements used

### File Security
- index.php files prevent direct web access
- Plugin directory protected from browsing
- Assets loaded only on BTForum pages

---

## 📊 Data Structure

### Forum Posts Table
```
wp_forum_posts
├── id (Post/Reply ID)
├── title (Post title only)
├── content (Post/Reply body)
├── author_id (WordPress user)
├── parent_id (NULL for posts, ID for replies)
├── root_post_id (Original post ID for nested tracking)
├── depth (0=post, 1-4=reply levels)
├── status (approved/pending/rejected)
├── created_at (Timestamp)
└── updated_at (Last modified)
```

### Database Relationships
```
Posts (parent_id = NULL)
└── Replies Level 1 (parent_id = post.id, depth = 1)
    └── Replies Level 2 (parent_id = level1.id, depth = 2)
        └── Replies Level 3 (parent_id = level2.id, depth = 3)
            └── Replies Level 4 (parent_id = level3.id, depth = 4)
```

Max nesting: 4 levels deep per original post

---

## 👥 User Roles & Permissions

### Default Permissions
| Role | Forum Posting | Moderation | Admin Panel |
|------|---------------|-----------|------------|
| Guest | No | No | No |
| Subscriber | Yes* | No | No |
| Contributor | Yes* | No | No |
| Editor | Yes* | Yes | No |
| Admin | Yes | Yes | Yes |

*Depends on "Require Login" setting and user suspension status

### Community Roles (Theme-specific)
- forum_contributor - Can post/reply
- forum_moderator - Can approve/reject content
- (Defined in binitutorLMS theme)

---

## 🎓 Features Explained

### @ Mentions
Tag other users in posts/replies:
```
@username - Highlighted in post preview
- Email notification sent to mentioned user
- Click mention to view user profile
```

### Nested Replies
Reply to replies up to 4 levels deep:
```
Post (Level 0)
└── Reply (Level 1)
    └── Reply to reply (Level 2)
        └── Reply to reply (Level 3)
            └── Reply to reply (Level 4) - MAX DEPTH
```

### Status System
```
Approved - Visible to all users
Pending - Awaiting moderator approval
Rejected - Hidden from users, archived
```

### Moderation Workflow
1. User creates post
2. System checks moderation mode
3. If "Manual Review": Post stays pending
4. If "Auto-approve": Post goes live immediately
5. Moderators can approve/reject pending posts
6. Users notified of status via email (if enabled)

---

## 📞 Support & Documentation

### Help Resources
- **Plugin README**: /wp-content/plugins/btforum/README.md
- **Implementation Details**: /wp-content/plugins/btforum/IMPLEMENTATION.md
- **This Guide**: /wp-content/plugins/btforum/QUICKSTART.md

### Check Diagnostics
```
BTForum > Diagnostics
```
Provides detailed system information for troubleshooting.

### Contact Developer
For issues or feature requests:
- Visit: https://binitutor.com
- Website includes support contacts

---

## 🚀 Next Steps

1. **Activate Plugin**
   ```
   Plugins > BTForum > Activate
   ```

2. **Review Settings**
   ```
   BTForum > Settings > Review options
   ```

3. **Check Health**
   ```
   BTForum > Diagnostics > Verify all ✅
   ```

4. **Start Managing**
   ```
   BTForum > Dashboard > See forum activity
   ```

5. **Test Forum**
   ```
   Visit forum page on website
   Test posting/replying functionality
   ```

---

## ✅ Activation Checklist

```
☐ Plugin files in place (/wp-content/plugins/btforum/)
☐ Plugin activated (Plugins > BTForum > Activate)
☐ Diagnostics show all green (BTForum > Diagnostics)
☐ Settings reviewed (BTForum > Settings)
☐ Forum menu visible on theme
☐ Admin can access BTForum menu
☐ Test post creation works
☐ Test post approval works (if manual mode)
☐ Instructor page shows plugin status (if applicable)
```

---

**Status**: ✅ Ready to activate and use immediately

The BTForum plugin is fully installed and configured. Simply activate it in WordPress Plugins page to begin managing your forum!
