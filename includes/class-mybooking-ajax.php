<?php
/**
 * AJAX handlers class
 */

if (!defined('ABSPATH')) {
    exit;
}

class MyBooking_Ajax {
    
    public function __construct() {
        // Public AJAX actions
        add_action('wp_ajax_mybooking_get_available_slots', array($this, 'get_available_slots'));
        add_action('wp_ajax_nopriv_mybooking_get_available_slots', array($this, 'get_available_slots'));
        
        add_action('wp_ajax_mybooking_check_date_availability', array($this, 'check_date_availability'));
        add_action('wp_ajax_nopriv_mybooking_check_date_availability', array($this, 'check_date_availability'));
        
        add_action('wp_ajax_mybooking_create_booking', array($this, 'create_booking'));
        add_action('wp_ajax_nopriv_mybooking_create_booking', array($this, 'create_booking'));
        
        add_action('wp_ajax_mybooking_get_bookings', array($this, 'get_bookings'));
        
        add_action('wp_ajax_mybooking_download_ical', array($this, 'download_ical'));
        add_action('wp_ajax_nopriv_mybooking_download_ical', array($this, 'download_ical'));
        
        // Admin AJAX actions
        add_action('wp_ajax_mybooking_update_booking_status', array($this, 'update_booking_status'));
        add_action('wp_ajax_mybooking_delete_booking', array($this, 'delete_booking'));
    }
    
    /**
     * Get available time slots for a specific date
     */
    public function get_available_slots() {
        check_ajax_referer('mybooking_nonce', 'nonce');
        
        $date = sanitize_text_field($_POST['date']);
        $service_id = intval($_POST['service_id']);
        
        if (!$date || !$service_id) {
            wp_send_json_error('Invalid parameters');
        }
        
        $service = MyBooking_Database::get_service($service_id);
        
        if (!$service) {
            wp_send_json_error('Service not found');
        }
        
        $slots = $this->generate_time_slots($date, $service->duration);
        
        wp_send_json_success($slots);
    }
    
    /**
     * Check if a date is available for booking
     */
    public function check_date_availability() {
        check_ajax_referer('mybooking_nonce', 'nonce');
        
        $date = sanitize_text_field($_POST['date']);
        
        if (!$date) {
            wp_send_json_error('Invalid date');
        }
        
        // Check if date is in the past
        if (strtotime($date) < strtotime(date('Y-m-d'))) {
            wp_send_json_success(array('available' => false, 'reason' => 'past'));
        }
        
        // Check for unavailable exception
        $exception = MyBooking_Database::get_availability_exception($date);
        if ($exception && $exception->exception_type == 'unavailable') {
            wp_send_json_success(array(
                'available' => false, 
                'reason' => 'unavailable',
                'message' => $exception->reason ?: 'Closed on this date'
            ));
        }
        
        // Check if day of week has availability
        $day_of_week = date('w', strtotime($date));
        $has_schedule = false;
        
        // If there's a custom hours exception, it's available
        if ($exception && $exception->exception_type == 'custom') {
            $has_schedule = true;
        } else {
            // Check regular weekly schedule
            $availability = MyBooking_Database::get_availability();
            foreach ($availability as $avail) {
                if ($avail->day_of_week == $day_of_week && $avail->is_active) {
                    $has_schedule = true;
                    break;
                }
            }
            
            // If no schedule, check if we have default (Mon-Fri)
            if (!$has_schedule && $day_of_week >= 1 && $day_of_week <= 5) {
                $has_schedule = true; // Default weekday availability
            }
        }
        
        if (!$has_schedule) {
            wp_send_json_success(array(
                'available' => false, 
                'reason' => 'no_schedule',
                'message' => 'No availability on this day'
            ));
        }
        
        wp_send_json_success(array('available' => true));
    }
    
    /**
     * Generate available time slots
     */
    private function generate_time_slots($date, $duration) {
        $day_of_week = date('w', strtotime($date));
        $slots = array();
        
        // First check if there's an exception for this date
        $exception = MyBooking_Database::get_availability_exception($date);
        
        $business_hours = array();
        
        if ($exception) {
            // If unavailable exception, return empty slots
            if ($exception->exception_type == 'unavailable') {
                return $slots;
            }
            
            // If custom hours exception, use those hours
            if ($exception->exception_type == 'custom') {
                $business_hours[] = array(
                    'start' => $exception->start_time,
                    'end' => $exception->end_time
                );
            }
        } else {
            // Get regular availability for the day
            $availability = MyBooking_Database::get_availability();
            
            foreach ($availability as $avail) {
                if ($avail->day_of_week == $day_of_week) {
                    $business_hours[] = array(
                        'start' => $avail->start_time,
                        'end' => $avail->end_time
                    );
                }
            }
            
            // If no availability set, use default 9-5
            if (empty($business_hours)) {
                $business_hours[] = array(
                    'start' => '09:00:00',
                    'end' => '17:00:00'
                );
            }
        }
        
        $interval = intval(MyBooking_Database::get_setting('time_slot_interval')) ?: 30;
        
        foreach ($business_hours as $hours) {
            $start = strtotime($date . ' ' . $hours['start']);
            $end = strtotime($date . ' ' . $hours['end']);
            
            $current = $start;
            
            while ($current < $end) {
                $slot_start = date('H:i:s', $current);
                $slot_end = date('H:i:s', $current + ($duration * 60));
                
                // Make sure the slot doesn't extend beyond business hours
                if (strtotime($date . ' ' . $slot_end) > strtotime($date . ' ' . $hours['end'])) {
                    break;
                }
                
                // Check if slot is available (no conflicting bookings)
                if (MyBooking_Database::check_availability($date, $slot_start, $slot_end)) {
                    // Check minimum booking notice
                    $min_notice = intval(MyBooking_Database::get_setting('min_booking_notice')) ?: 2;
                    $slot_datetime = strtotime($date . ' ' . $slot_start);
                    
                    if ($slot_datetime > (time() + ($min_notice * 3600))) {
                        $slots[] = array(
                            'start' => date('g:i A', $current),
                            'value' => $slot_start
                        );
                    }
                }
                
                $current += ($interval * 60);
            }
        }
        
        return $slots;
    }
    
    /**
     * Create a new booking
     */
    public function create_booking() {
        check_ajax_referer('mybooking_nonce', 'nonce');
        
        $service_id = intval($_POST['service_id']);
        $date = sanitize_text_field($_POST['date']);
        $time = sanitize_text_field($_POST['time']);
        $name = sanitize_text_field($_POST['name']);
        $email = sanitize_email($_POST['email']);
        $phone = sanitize_text_field($_POST['phone']);
        $notes = sanitize_textarea_field($_POST['notes']);
        
        // Validation
        if (!$service_id || !$date || !$time || !$name || !$email) {
            wp_send_json_error('Please fill in all required fields');
        }
        
        if (!is_email($email)) {
            wp_send_json_error('Invalid email address');
        }
        
        $service = MyBooking_Database::get_service($service_id);
        
        if (!$service) {
            wp_send_json_error('Invalid service');
        }
        
        // Calculate end time
        $start_time = $time;
        $end_time = date('H:i:s', strtotime($time) + ($service->duration * 60));
        
        // Check if within business hours first
        if (!MyBooking_Database::is_within_business_hours($date, $start_time, $end_time)) {
            wp_send_json_error('This time is outside of business hours');
        }
        
        // Check for booking conflicts
        if (!MyBooking_Database::check_availability($date, $start_time, $end_time)) {
            wp_send_json_error('This time slot is no longer available');
        }
        
        // Create booking
        $user_id = get_current_user_id();
        $default_status = MyBooking_Database::get_setting('default_booking_status') ?: 'pending';
        
        $booking_data = array(
            'user_id' => $user_id,
            'service_id' => $service_id,
            'booking_date' => $date,
            'start_time' => $start_time,
            'end_time' => $end_time,
            'customer_name' => $name,
            'customer_email' => $email,
            'customer_phone' => $phone,
            'notes' => $notes,
            'status' => $default_status
        );
        
        $booking_id = MyBooking_Database::create_booking($booking_data);
        
        if ($booking_id) {
            // Send email notifications
            if (MyBooking_Database::get_setting('email_notifications_enabled') == '1') {
                MyBooking_Email::send_booking_confirmation($booking_id);
            }
            
            // Generate calendar links
            $google_link = MyBooking_Calendar::get_google_calendar_link($booking_id);
            $outlook_link = MyBooking_Calendar::get_outlook_calendar_link($booking_id);
            $ical_link = add_query_arg(array(
                'action' => 'mybooking_download_ical',
                'booking_id' => $booking_id,
                'token' => wp_create_nonce('download_ical_' . $booking_id)
            ), admin_url('admin-ajax.php'));
            
            wp_send_json_success(array(
                'message' => 'Booking created successfully!',
                'booking_id' => $booking_id,
                'calendar_links' => array(
                    'google' => $google_link,
                    'outlook' => $outlook_link,
                    'ical' => $ical_link
                )
            ));
        } else {
            wp_send_json_error('Failed to create booking');
        }
    }
    
    /**
     * Get bookings (for calendar view)
     */
    public function get_bookings() {
        check_ajax_referer('mybooking_nonce', 'nonce');
        
        $start = sanitize_text_field($_POST['start']);
        $end = sanitize_text_field($_POST['end']);
        
        $bookings = MyBooking_Database::get_bookings(array(
            'date_from' => $start,
            'date_to' => $end,
            'limit' => 200
        ));
        
        $events = array();
        
        foreach ($bookings as $booking) {
            $service = MyBooking_Database::get_service($booking->service_id);
            
            $events[] = array(
                'id' => $booking->id,
                'title' => $service->name . ' - ' . $booking->customer_name,
                'start' => $booking->booking_date . 'T' . $booking->start_time,
                'end' => $booking->booking_date . 'T' . $booking->end_time,
                'color' => $service->color,
                'extendedProps' => array(
                    'status' => $booking->status,
                    'customer_email' => $booking->customer_email,
                    'customer_phone' => $booking->customer_phone
                )
            );
        }
        
        wp_send_json_success($events);
    }
    
    /**
     * Update booking status
     */
    public function update_booking_status() {
        check_ajax_referer('mybooking_admin_nonce', 'nonce');
        
        if (!current_user_can('manage_options')) {
            wp_send_json_error('Unauthorized');
        }
        
        $booking_id = intval($_POST['booking_id']);
        $status = sanitize_text_field($_POST['status']);
        
        $result = MyBooking_Database::update_booking($booking_id, array('status' => $status));
        
        if ($result !== false) {
            // Send status update email
            MyBooking_Email::send_status_update($booking_id, $status);
            
            wp_send_json_success('Status updated successfully');
        } else {
            wp_send_json_error('Failed to update status');
        }
    }
    
    /**
     * Delete booking
     */
    public function delete_booking() {
        check_ajax_referer('mybooking_admin_nonce', 'nonce');
        
        if (!current_user_can('manage_options')) {
            wp_send_json_error('Unauthorized');
        }
        
        $booking_id = intval($_POST['booking_id']);
        
        $result = MyBooking_Database::delete_booking($booking_id);
        
        if ($result) {
            wp_send_json_success('Booking deleted successfully');
        } else {
            wp_send_json_error('Failed to delete booking');
        }
    }
    
    /**
     * Download iCal file for a booking
     */
    public function download_ical() {
        $booking_id = isset($_GET['booking_id']) ? intval($_GET['booking_id']) : 0;
        $token = isset($_GET['token']) ? sanitize_text_field($_GET['token']) : '';
        
        if (!$booking_id || !$token) {
            wp_die('Invalid request');
        }
        
        // Verify nonce
        if (!wp_verify_nonce($token, 'download_ical_' . $booking_id)) {
            wp_die('Security check failed');
        }
        
        // Get booking
        $booking = MyBooking_Database::get_booking($booking_id);
        
        if (!$booking) {
            wp_die('Booking not found');
        }
        
        // Generate and download iCal file
        $ical = MyBooking_Calendar::generate_ical($booking_id);
        
        if (!$ical) {
            wp_die('Failed to generate calendar file');
        }
        
        // Set headers for download
        header('Content-Type: text/calendar; charset=utf-8');
        header('Content-Disposition: attachment; filename="booking-' . $booking_id . '.ics"');
        header('Cache-Control: no-cache, must-revalidate');
        header('Expires: Sat, 26 Jul 1997 05:00:00 GMT');
        
        echo $ical;
        exit;
    }
}
