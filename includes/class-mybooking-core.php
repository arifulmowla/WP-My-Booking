<?php
/**
 * Core plugin class
 */

if (!defined('ABSPATH')) {
    exit;
}

class MyBooking_Core {
    
    protected $loader;
    protected $plugin_name;
    protected $version;
    
    public function __construct() {
        $this->version = MYBOOKING_VERSION;
        $this->plugin_name = 'mybooking';
        
        $this->load_dependencies();
        $this->define_admin_hooks();
        $this->define_public_hooks();
    }
    
    private function load_dependencies() {
        // Admin
        require_once MYBOOKING_PLUGIN_DIR . 'admin/class-mybooking-admin.php';
        
        // Public
        require_once MYBOOKING_PLUGIN_DIR . 'public/class-mybooking-public.php';
        
        // Database
        require_once MYBOOKING_PLUGIN_DIR . 'includes/class-mybooking-database.php';
        
        // Email
        require_once MYBOOKING_PLUGIN_DIR . 'includes/class-mybooking-email.php';
        
        // Calendar
        require_once MYBOOKING_PLUGIN_DIR . 'includes/class-mybooking-calendar.php';
        
        // Availability Helper
        require_once MYBOOKING_PLUGIN_DIR . 'includes/class-mybooking-availability-helper.php';
        
        // Dashboard Widgets
        require_once MYBOOKING_PLUGIN_DIR . 'includes/class-mybooking-dashboard-widgets.php';
        
        // Shortcodes
        require_once MYBOOKING_PLUGIN_DIR . 'includes/class-mybooking-shortcodes.php';
        
        // AJAX
        require_once MYBOOKING_PLUGIN_DIR . 'includes/class-mybooking-ajax.php';
    }
    
    private function define_admin_hooks() {
        $admin = new MyBooking_Admin($this->get_plugin_name(), $this->get_version());
        
        add_action('admin_enqueue_scripts', array($admin, 'enqueue_styles'));
        add_action('admin_enqueue_scripts', array($admin, 'enqueue_scripts'));
        add_action('admin_menu', array($admin, 'add_admin_menu'));
    }
    
    private function define_public_hooks() {
        $public = new MyBooking_Public($this->get_plugin_name(), $this->get_version());
        
        add_action('wp_enqueue_scripts', array($public, 'enqueue_styles'));
        add_action('wp_enqueue_scripts', array($public, 'enqueue_scripts'));
        
        // Initialize shortcodes
        $shortcodes = new MyBooking_Shortcodes();
        
        // Initialize AJAX handlers
        $ajax = new MyBooking_Ajax();
    }
    
    public function run() {
        // Plugin is running
    }
    
    public function get_plugin_name() {
        return $this->plugin_name;
    }
    
    public function get_version() {
        return $this->version;
    }
}
