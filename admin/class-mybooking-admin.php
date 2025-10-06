<?php
/**
 * Admin-specific functionality
 */

if (!defined('ABSPATH')) {
    exit;
}

class MyBooking_Admin {
    
    private $plugin_name;
    private $version;
    
    public function __construct($plugin_name, $version) {
        $this->plugin_name = $plugin_name;
        $this->version = $version;
    }
    
    public function enqueue_styles() {
        wp_enqueue_style(
            $this->plugin_name,
            MYBOOKING_PLUGIN_URL . 'admin/css/mybooking-admin.css',
            array(),
            $this->version
        );
    }
    
    public function enqueue_scripts() {
        wp_enqueue_script(
            $this->plugin_name,
            MYBOOKING_PLUGIN_URL . 'admin/js/mybooking-admin.js',
            array('jquery'),
            $this->version,
            false
        );
        
        wp_localize_script(
            $this->plugin_name,
            'mybooking_admin',
            array(
                'ajax_url' => admin_url('admin-ajax.php'),
                'nonce' => wp_create_nonce('mybooking_admin_nonce')
            )
        );
    }
    
    public function add_admin_menu() {
        add_menu_page(
            'MyBooking',
            'MyBooking',
            'manage_options',
            'mybooking',
            array($this, 'display_dashboard_page'),
            'dashicons-calendar-alt',
            26
        );
        
        add_submenu_page(
            'mybooking',
            'Dashboard',
            'Dashboard',
            'manage_options',
            'mybooking',
            array($this, 'display_dashboard_page')
        );
        
        add_submenu_page(
            'mybooking',
            'Bookings',
            'Bookings',
            'manage_options',
            'mybooking-bookings',
            array($this, 'display_bookings_page')
        );
        
        add_submenu_page(
            'mybooking',
            'Services',
            'Services',
            'manage_options',
            'mybooking-services',
            array($this, 'display_services_page')
        );
        
        add_submenu_page(
            'mybooking',
            'Availability',
            'Availability',
            'manage_options',
            'mybooking-availability',
            array($this, 'display_availability_page')
        );
        
        add_submenu_page(
            'mybooking',
            'Settings',
            'Settings',
            'manage_options',
            'mybooking-settings',
            array($this, 'display_settings_page')
        );
    }
    
    public function display_dashboard_page() {
        include MYBOOKING_PLUGIN_DIR . 'admin/views/dashboard.php';
    }
    
    public function display_bookings_page() {
        include MYBOOKING_PLUGIN_DIR . 'admin/views/bookings.php';
    }
    
    public function display_services_page() {
        include MYBOOKING_PLUGIN_DIR . 'admin/views/services.php';
    }
    
    public function display_availability_page() {
        include MYBOOKING_PLUGIN_DIR . 'admin/views/availability.php';
    }
    
    public function display_settings_page() {
        include MYBOOKING_PLUGIN_DIR . 'admin/views/settings.php';
    }
}
