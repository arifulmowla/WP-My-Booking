<?php
/**
 * Public-facing functionality
 */

if (!defined('ABSPATH')) {
    exit;
}

class MyBooking_Public {
    
    private $plugin_name;
    private $version;
    
    public function __construct($plugin_name, $version) {
        $this->plugin_name = $plugin_name;
        $this->version = $version;
    }
    
    public function enqueue_styles() {
        wp_enqueue_style(
            $this->plugin_name,
            MYBOOKING_PLUGIN_URL . 'public/css/mybooking-public.css',
            array(),
            $this->version
        );
    }
    
    public function enqueue_scripts() {
        wp_enqueue_script(
            $this->plugin_name,
            MYBOOKING_PLUGIN_URL . 'public/js/mybooking-public.js',
            array('jquery'),
            $this->version,
            false
        );
        
        wp_localize_script(
            $this->plugin_name,
            'mybooking_public',
            array(
                'ajax_url' => admin_url('admin-ajax.php'),
                'nonce' => wp_create_nonce('mybooking_nonce')
            )
        );
    }
}
