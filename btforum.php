<?php
/**
 * Plugin Name: BTLMS Forum - BiniTutor Forum Management
 * Plugin URI: https://binitutor.com
 * Description: Advanced forum management system integrated with BinitutorLMS theme. Replaces the default forum with a dedicated plugin providing enhanced admin controls and forum statistics.
 * Version: 1.0.0
 * Author: BINITUTOR Development
 * Author URI: https://binitutor.com
 * License: GPL v2 or later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain: btforum
 * Domain Path: /languages
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

// Define plugin constants
define('BTFORUM_VERSION', '1.0.0');
define('BTFORUM_PLUGIN_DIR', plugin_dir_path(__FILE__));
define('BTFORUM_PLUGIN_URL', plugin_dir_url(__FILE__));
define('BTFORUM_ASSETS_URL', BTFORUM_PLUGIN_URL . 'assets/');

/**
 * Main BTForum Plugin Class
 */
class BTForum {
    private static $instance = null;

    /**
     * Singleton instance
     */
    public static function get_instance() {
        if (null === self::$instance) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    /**
     * Constructor
     */
    public function __construct() {
        // Load plugin files
        $this->load_files();

        // Hook into WordPress
        add_action('admin_menu', array($this, 'register_admin_menu'));
        add_action('admin_enqueue_scripts', array($this, 'enqueue_admin_scripts'));
        
        // Check if binitutorLMS theme is active and hide forum menu if plugin is disabled
        add_filter('list_pages_excludelist', array($this, 'maybe_hide_forum'));
        
        // Integration with theme
        add_filter('binitutorlms_show_forum_menu', array($this, 'is_forum_enabled'));
        
        // Activation/Deactivation hooks
        register_activation_hook(__FILE__, array($this, 'activate'));
        register_deactivation_hook(__FILE__, array($this, 'deactivate'));

        // Add plugin action links
        add_filter('plugin_action_links_' . plugin_basename(__FILE__), array($this, 'add_plugin_action_links'));
    }

    /**
     * Load plugin files
     */
    private function load_files() {
        // Include helper functions
        require_once BTFORUM_PLUGIN_DIR . 'includes/helpers.php';
        require_once BTFORUM_PLUGIN_DIR . 'includes/diagnostics.php';

        // Include admin pages
        require_once BTFORUM_PLUGIN_DIR . 'admin/dashboard.php';
        require_once BTFORUM_PLUGIN_DIR . 'admin/forum-posts.php';
        require_once BTFORUM_PLUGIN_DIR . 'admin/forum-replies.php';
        require_once BTFORUM_PLUGIN_DIR . 'admin/settings.php';
        require_once BTFORUM_PLUGIN_DIR . 'admin/instructor-integration.php';
    }

    /**
     * Register admin menu and submenus
     */
    public function register_admin_menu() {
        // Main menu
        add_menu_page(
            'BTForum',
            'BTForum',
            'manage_options',
            'btforum',
            array($this, 'render_dashboard_page'),
            'dashicons-comments-alt',
            6
        );

        // Dashboard submenu
        add_submenu_page(
            'btforum',
            'Dashboard',
            'Dashboard',
            'manage_options',
            'btforum',
            array($this, 'render_dashboard_page')
        );

        // Forum Posts submenu
        add_submenu_page(
            'btforum',
            'Forum Posts',
            'Forum Posts',
            'manage_options',
            'btforum-posts',
            array($this, 'render_forum_posts_page')
        );

        // Forum Replies submenu
        add_submenu_page(
            'btforum',
            'Forum Replies',
            'Forum Replies',
            'manage_options',
            'btforum-replies',
            array($this, 'render_forum_replies_page')
        );

        // Settings submenu
        add_submenu_page(
            'btforum',
            'Settings',
            'Settings',
            'manage_options',
            'btforum-settings',
            array($this, 'render_settings_page')
        );

        // Diagnostics submenu
        add_submenu_page(
            'btforum',
            'Diagnostics',
            'Diagnostics',
            'manage_options',
            'btforum-diagnostics',
            array($this, 'render_diagnostics_page')
        );
    }

    /**
     * Render dashboard page
     */
    public function render_dashboard_page() {
        BTForum_Dashboard::render();
    }

    /**
     * Render forum posts page
     */
    public function render_forum_posts_page() {
        BTForum_Posts::render();
    }

    /**
     * Render forum replies page
     */
    public function render_forum_replies_page() {
        BTForum_Replies::render();
    }

    /**
     * Render settings page
     */
    public function render_settings_page() {
        BTForum_Settings::render();
    }

    /**
     * Render diagnostics page
     */
    public function render_diagnostics_page() {
        BTForum_Diagnostics::render_report();
    }

    /**
     * Check if forum is enabled (plugin is active)
     */
    public static function is_forum_enabled() {
        return is_plugin_active('btforum/btforum.php');
    }

    /**
     * Hide forum menu from theme unless plugin is enabled
     */
    public function maybe_hide_forum() {
        // This is handled via the filter in the theme
        return true;
    }

    /**
     * Enqueue admin scripts and styles
     */
    public function enqueue_admin_scripts($hook) {
        // Only load on BTForum pages
        if (strpos($hook, 'btforum') === false) {
            return;
        }

        // Enqueue Bootstrap for table styling
        wp_enqueue_script('jquery');
        
        // Plugin custom scripts
        wp_enqueue_script(
            'btforum-admin',
            BTFORUM_ASSETS_URL . 'js/admin.js',
            array('jquery'),
            BTFORUM_VERSION,
            true
        );

        // Plugin custom styles
        wp_enqueue_style(
            'btforum-admin',
            BTFORUM_ASSETS_URL . 'css/admin.css',
            array(),
            BTFORUM_VERSION
        );

        // DataTables for table functionality
        wp_enqueue_script(
            'datatables',
            'https://cdn.datatables.net/1.11.5/js/jquery.dataTables.min.js',
            array('jquery'),
            '1.11.5',
            true
        );

        wp_enqueue_style(
            'datatables',
            'https://cdn.datatables.net/1.11.5/css/jquery.dataTables.min.css',
            array(),
            '1.11.5'
        );
    }

    /**
     * Plugin activation hook
     */
    public function activate() {
        // Create plugin options
        add_option('btforum_enabled', '1');
        add_option('btforum_version', BTFORUM_VERSION);
        
        // Flush rewrite rules if needed
        flush_rewrite_rules();
    }

    /**
     * Plugin deactivation hook
     */
    public function deactivate() {
        // Delete plugin options on deactivation
        delete_option('btforum_enabled');
        
        // Flush rewrite rules
        flush_rewrite_rules();
    }

    /**
     * Add plugin action links
     */
    public function add_plugin_action_links($links) {
        $settings_link = '<a href="' . admin_url('admin.php?page=btforum-settings') . '">' . __('Settings', 'btforum') . '</a>';
        $diagnostics_link = '<a href="' . admin_url('admin.php?page=btforum-diagnostics') . '">' . __('Diagnostics', 'btforum') . '</a>';
        
        array_unshift($links, $settings_link, $diagnostics_link);
        
        return $links;
    }
}

// Initialize the plugin
function btforum_init() {
    return BTForum::get_instance();
}

// Start the plugin
add_action('plugins_loaded', 'btforum_init');

/**
 * Check if plugin is active
 */
function is_btforum_active() {
    return BTForum::is_forum_enabled();
}
