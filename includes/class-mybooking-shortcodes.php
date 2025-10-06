<?php
/**
 * Shortcodes class
 */

if (!defined('ABSPATH')) {
    exit;
}

class MyBooking_Shortcodes {
    
    public function __construct() {
        add_shortcode('mybooking_form', array($this, 'booking_form_shortcode'));
        add_shortcode('mybooking_calendar', array($this, 'booking_calendar_shortcode'));
        add_shortcode('mybooking_my_bookings', array($this, 'my_bookings_shortcode'));
        add_shortcode('mybooking_availability', array($this, 'availability_widget_shortcode'));
    }
    
    /**
     * Booking form shortcode
     */
    public function booking_form_shortcode($atts) {
        $atts = shortcode_atts(array(
            'service' => '',
            'show_services' => 'yes'
        ), $atts);
        
        ob_start();
        include MYBOOKING_PLUGIN_DIR . 'public/templates/booking-form.php';
        return ob_get_clean();
    }
    
    /**
     * Calendar view shortcode
     */
    public function booking_calendar_shortcode($atts) {
        $atts = shortcode_atts(array(
            'view' => 'month'
        ), $atts);
        
        ob_start();
        include MYBOOKING_PLUGIN_DIR . 'public/templates/booking-calendar.php';
        return ob_get_clean();
    }
    
    /**
     * My bookings shortcode
     */
    public function my_bookings_shortcode($atts) {
        if (!is_user_logged_in()) {
            return '<p>Please log in to view your bookings.</p>';
        }
        
        ob_start();
        include MYBOOKING_PLUGIN_DIR . 'public/templates/my-bookings.php';
        return ob_get_clean();
    }
    
    /**
     * Availability widget shortcode
     */
    public function availability_widget_shortcode($atts) {
        $atts = shortcode_atts(array(
            'user_id' => null
        ), $atts);
        
        return MyBooking_Availability_Helper::render_availability_widget($atts['user_id']);
    }
}
