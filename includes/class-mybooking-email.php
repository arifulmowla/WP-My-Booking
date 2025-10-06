<?php
/**
 * Email notifications class
 */

if (!defined('ABSPATH')) {
    exit;
}

class MyBooking_Email {
    
    public static function send_booking_confirmation($booking_id) {
        $booking = MyBooking_Database::get_booking($booking_id);
        
        if (!$booking) {
            return false;
        }
        
        $service = MyBooking_Database::get_service($booking->service_id);
        
        // Send to customer
        if (MyBooking_Database::get_setting('customer_email_on_booking') == '1') {
            self::send_customer_confirmation($booking, $service);
        }
        
        // Send to admin
        if (MyBooking_Database::get_setting('admin_email_on_booking') == '1') {
            self::send_admin_notification($booking, $service);
        }
        
        return true;
    }
    
    private static function send_customer_confirmation($booking, $service) {
        $to = $booking->customer_email;
        $subject = 'Booking Confirmation - ' . $service->name;
        
        // Generate calendar links
        $google_link = MyBooking_Calendar::get_google_calendar_link($booking->id);
        $outlook_link = MyBooking_Calendar::get_outlook_calendar_link($booking->id);
        $ical_link = add_query_arg(array(
            'action' => 'mybooking_download_ical',
            'booking_id' => $booking->id,
            'token' => wp_create_nonce('download_ical_' . $booking->id)
        ), admin_url('admin-ajax.php'));
        
        $message = self::get_email_template('customer_confirmation', array(
            'customer_name' => $booking->customer_name,
            'service_name' => $service->name,
            'booking_date' => date('F j, Y', strtotime($booking->booking_date)),
            'start_time' => date('g:i A', strtotime($booking->start_time)),
            'end_time' => date('g:i A', strtotime($booking->end_time)),
            'notes' => $booking->notes,
            'status' => ucfirst($booking->status),
            'google_calendar_link' => $google_link,
            'outlook_calendar_link' => $outlook_link,
            'ical_link' => $ical_link
        ));
        
        $headers = array('Content-Type: text/html; charset=UTF-8');
        
        return wp_mail($to, $subject, $message, $headers);
    }
    
    private static function send_admin_notification($booking, $service) {
        $to = get_option('admin_email');
        $subject = 'New Booking Received - ' . $service->name;
        
        $message = self::get_email_template('admin_notification', array(
            'customer_name' => $booking->customer_name,
            'customer_email' => $booking->customer_email,
            'customer_phone' => $booking->customer_phone,
            'service_name' => $service->name,
            'booking_date' => date('F j, Y', strtotime($booking->booking_date)),
            'start_time' => date('g:i A', strtotime($booking->start_time)),
            'end_time' => date('g:i A', strtotime($booking->end_time)),
            'notes' => $booking->notes,
            'status' => ucfirst($booking->status),
            'booking_id' => $booking->id
        ));
        
        $headers = array('Content-Type: text/html; charset=UTF-8');
        
        return wp_mail($to, $subject, $message, $headers);
    }
    
    public static function send_booking_reminder($booking_id) {
        $booking = MyBooking_Database::get_booking($booking_id);
        
        if (!$booking || $booking->status != 'approved') {
            return false;
        }
        
        $service = MyBooking_Database::get_service($booking->service_id);
        
        $to = $booking->customer_email;
        $subject = 'Reminder: Upcoming Appointment - ' . $service->name;
        
        // Calculate time until appointment
        $booking_datetime = strtotime($booking->booking_date . ' ' . $booking->start_time);
        $hours_until = round(($booking_datetime - current_time('timestamp')) / 3600);
        
        // Generate calendar links
        $google_link = MyBooking_Calendar::get_google_calendar_link($booking->id);
        $outlook_link = MyBooking_Calendar::get_outlook_calendar_link($booking->id);
        $ical_link = add_query_arg(array(
            'action' => 'mybooking_download_ical',
            'booking_id' => $booking->id,
            'token' => wp_create_nonce('download_ical_' . $booking->id)
        ), admin_url('admin-ajax.php'));
        
        $message = self::get_email_template('reminder', array(
            'customer_name' => $booking->customer_name,
            'service_name' => $service->name,
            'booking_date' => date('F j, Y', strtotime($booking->booking_date)),
            'start_time' => date('g:i A', strtotime($booking->start_time)),
            'end_time' => date('g:i A', strtotime($booking->end_time)),
            'hours_until' => $hours_until,
            'google_calendar_link' => $google_link,
            'outlook_calendar_link' => $outlook_link,
            'ical_link' => $ical_link
        ));
        
        $headers = array('Content-Type: text/html; charset=UTF-8');
        
        $result = wp_mail($to, $subject, $message, $headers);
        
        // Mark reminder as sent
        if ($result) {
            self::mark_reminder_sent($booking_id);
        }
        
        return $result;
    }
    
    /**
     * Mark that a reminder has been sent for this booking
     */
    private static function mark_reminder_sent($booking_id) {
        global $wpdb;
        $table = $wpdb->prefix . 'mybooking_bookings';
        
        return $wpdb->update(
            $table,
            array('reminder_sent' => 1),
            array('id' => $booking_id),
            array('%d'),
            array('%d')
        );
    }
    
    /**
     * Process all pending reminders based on settings
     */
    public static function process_reminders() {
        $reminder_hours = (int) MyBooking_Database::get_setting('reminder_hours_before', 24);
        
        if ($reminder_hours <= 0) {
            return; // Reminders disabled
        }
        
        global $wpdb;
        $table = $wpdb->prefix . 'mybooking_bookings';
        
        // Get approved bookings that need reminders
        $reminder_time = current_time('mysql', false);
        $future_time = date('Y-m-d H:i:s', strtotime("+{$reminder_hours} hours", current_time('timestamp')));
        
        $query = $wpdb->prepare(
            "SELECT id FROM {$table} 
            WHERE status = 'approved' 
            AND reminder_sent = 0 
            AND CONCAT(booking_date, ' ', start_time) <= %s
            AND CONCAT(booking_date, ' ', start_time) > %s",
            $future_time,
            $reminder_time
        );
        
        $bookings = $wpdb->get_col($query);
        
        $sent_count = 0;
        foreach ($bookings as $booking_id) {
            if (self::send_booking_reminder($booking_id)) {
                $sent_count++;
            }
        }
        
        return $sent_count;
    }
    
    /**
     * Test email configuration
     */
    public static function send_test_email($to_email) {
        $subject = 'Test Email from MyBooking Plugin';
        $message = self::get_email_template('test', array(
            'test_time' => current_time('mysql')
        ));
        
        $headers = array('Content-Type: text/html; charset=UTF-8');
        
        return wp_mail($to_email, $subject, $message, $headers);
    }
    
    public static function send_status_update($booking_id, $new_status) {
        $booking = MyBooking_Database::get_booking($booking_id);
        
        if (!$booking) {
            return false;
        }
        
        $service = MyBooking_Database::get_service($booking->service_id);
        
        $to = $booking->customer_email;
        $subject = 'Booking Status Update - ' . ucfirst($new_status);
        
        $message = self::get_email_template('status_update', array(
            'customer_name' => $booking->customer_name,
            'service_name' => $service->name,
            'booking_date' => date('F j, Y', strtotime($booking->booking_date)),
            'start_time' => date('g:i A', strtotime($booking->start_time)),
            'status' => ucfirst($new_status)
        ));
        
        $headers = array('Content-Type: text/html; charset=UTF-8');
        
        return wp_mail($to, $subject, $message, $headers);
    }
    
    private static function get_email_template($type, $data) {
        $site_name = get_bloginfo('name');
        $site_url = get_site_url();
        
        $header = "
        <!DOCTYPE html>
        <html>
        <head>
            <meta charset='UTF-8'>
            <style>
                body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
                .container { max-width: 600px; margin: 0 auto; padding: 20px; }
                .header { background: #3498db; color: white; padding: 20px; text-align: center; }
                .content { background: #f9f9f9; padding: 30px; margin-top: 20px; }
                .footer { text-align: center; padding: 20px; color: #777; font-size: 12px; }
                .button { display: inline-block; padding: 10px 20px; background: #3498db; color: white; text-decoration: none; border-radius: 5px; }
                .info-box { background: white; padding: 15px; margin: 15px 0; border-left: 4px solid #3498db; }
            </style>
        </head>
        <body>
            <div class='container'>
                <div class='header'>
                    <h1>{$site_name}</h1>
                </div>
                <div class='content'>
        ";
        
        $footer = "
                </div>
                <div class='footer'>
                    <p>&copy; " . date('Y') . " {$site_name}. All rights reserved.</p>
                    <p><a href='{$site_url}'>Visit our website</a></p>
                </div>
            </div>
        </body>
        </html>
        ";
        
        $content = '';
        
        switch ($type) {
            case 'customer_confirmation':
                $calendar_buttons = '';
                if (!empty($data['google_calendar_link']) || !empty($data['outlook_calendar_link']) || !empty($data['ical_link'])) {
                    $calendar_buttons = "<div style='margin: 20px 0; padding: 20px; background: #f9f9f9; border-radius: 8px;'>
                        <h4 style='margin-top: 0; color: #2c3e50;'>📅 Add to Your Calendar:</h4>
                        <p style='margin-bottom: 15px;'>Click a button below to add this appointment to your calendar:</p>
                        <div style='text-align: center;'>";
                    
                    if (!empty($data['google_calendar_link'])) {
                        $calendar_buttons .= "<a href='{$data['google_calendar_link']}' target='_blank' style='display: inline-block; margin: 5px; padding: 12px 24px; background: #4285f4; color: white; text-decoration: none; border-radius: 5px; font-weight: bold;'>
                            📅 Google Calendar
                        </a>";
                    }
                    
                    if (!empty($data['outlook_calendar_link'])) {
                        $calendar_buttons .= "<a href='{$data['outlook_calendar_link']}' target='_blank' style='display: inline-block; margin: 5px; padding: 12px 24px; background: #0078d4; color: white; text-decoration: none; border-radius: 5px; font-weight: bold;'>
                            📅 Outlook
                        </a>";
                    }
                    
                    if (!empty($data['ical_link'])) {
                        $calendar_buttons .= "<a href='{$data['ical_link']}' style='display: inline-block; margin: 5px; padding: 12px 24px; background: #34c759; color: white; text-decoration: none; border-radius: 5px; font-weight: bold;'>
                            📅 Download iCal
                        </a>";
                    }
                    
                    $calendar_buttons .= "</div></div>";
                }
                
                $content = "
                    <h2>Booking Confirmation</h2>
                    <p>Dear {$data['customer_name']},</p>
                    <p>Thank you for your booking! Your appointment has been received and is currently <strong>{$data['status']}</strong>.</p>
                    
                    <div class='info-box'>
                        <h3>Booking Details:</h3>
                        <p><strong>Service:</strong> {$data['service_name']}</p>
                        <p><strong>Date:</strong> {$data['booking_date']}</p>
                        <p><strong>Time:</strong> {$data['start_time']} - {$data['end_time']}</p>
                        " . (!empty($data['notes']) ? "<p><strong>Notes:</strong> {$data['notes']}</p>" : "") . "
                    </div>
                    
                    {$calendar_buttons}
                    
                    <p>We'll send you a confirmation once your booking is approved.</p>
                    <p>Best regards,<br>{$site_name} Team</p>
                ";
                break;
                
            case 'admin_notification':
                $content = "
                    <h2>New Booking Received</h2>
                    <p>A new booking has been submitted:</p>
                    
                    <div class='info-box'>
                        <h3>Customer Information:</h3>
                        <p><strong>Name:</strong> {$data['customer_name']}</p>
                        <p><strong>Email:</strong> {$data['customer_email']}</p>
                        <p><strong>Phone:</strong> {$data['customer_phone']}</p>
                    </div>
                    
                    <div class='info-box'>
                        <h3>Booking Details:</h3>
                        <p><strong>Service:</strong> {$data['service_name']}</p>
                        <p><strong>Date:</strong> {$data['booking_date']}</p>
                        <p><strong>Time:</strong> {$data['start_time']} - {$data['end_time']}</p>
                        <p><strong>Status:</strong> {$data['status']}</p>
                        " . (!empty($data['notes']) ? "<p><strong>Notes:</strong> {$data['notes']}</p>" : "") . "
                    </div>
                    
                    <p><a href='{$site_url}/wp-admin/admin.php?page=mybooking-bookings&action=edit&id={$data['booking_id']}' class='button'>Manage Booking</a></p>
                ";
                break;
                
            case 'reminder':
                $hours_text = isset($data['hours_until']) ? "in approximately {$data['hours_until']} hours" : "soon";
                
                $calendar_buttons = '';
                if (!empty($data['google_calendar_link']) || !empty($data['outlook_calendar_link']) || !empty($data['ical_link'])) {
                    $calendar_buttons = "<div style='margin: 20px 0; padding: 20px; background: #f9f9f9; border-radius: 8px;'>
                        <h4 style='margin-top: 0; color: #2c3e50;'>📅 Add to Your Calendar:</h4>
                        <p style='margin-bottom: 15px;'>Don't forget! Add this to your calendar:</p>
                        <div style='text-align: center;'>";
                    
                    if (!empty($data['google_calendar_link'])) {
                        $calendar_buttons .= "<a href='{$data['google_calendar_link']}' target='_blank' style='display: inline-block; margin: 5px; padding: 12px 24px; background: #4285f4; color: white; text-decoration: none; border-radius: 5px; font-weight: bold;'>
                            📅 Google Calendar
                        </a>";
                    }
                    
                    if (!empty($data['outlook_calendar_link'])) {
                        $calendar_buttons .= "<a href='{$data['outlook_calendar_link']}' target='_blank' style='display: inline-block; margin: 5px; padding: 12px 24px; background: #0078d4; color: white; text-decoration: none; border-radius: 5px; font-weight: bold;'>
                            📅 Outlook
                        </a>";
                    }
                    
                    if (!empty($data['ical_link'])) {
                        $calendar_buttons .= "<a href='{$data['ical_link']}' style='display: inline-block; margin: 5px; padding: 12px 24px; background: #34c759; color: white; text-decoration: none; border-radius: 5px; font-weight: bold;'>
                            📅 Download iCal
                        </a>";
                    }
                    
                    $calendar_buttons .= "</div></div>";
                }
                
                $content = "
                    <h2>⏰ Appointment Reminder</h2>
                    <p>Dear {$data['customer_name']},</p>
                    <p>This is a friendly reminder that your appointment is coming up {$hours_text}!</p>
                    
                    <div class='info-box'>
                        <h3>📅 Appointment Details:</h3>
                        <p><strong>Service:</strong> {$data['service_name']}</p>
                        <p><strong>Date:</strong> {$data['booking_date']}</p>
                        <p><strong>Time:</strong> {$data['start_time']} - {$data['end_time']}</p>
                    </div>
                    
                    {$calendar_buttons}
                    
                    <p><strong>Important:</strong> Please arrive 5-10 minutes early. If you need to reschedule or cancel, please contact us as soon as possible.</p>
                    <p>We look forward to seeing you!</p>
                    <p>Best regards,<br>{$site_name} Team</p>
                ";
                break;
                
            case 'status_update':
                $content = "
                    <h2>Booking Status Update</h2>
                    <p>Dear {$data['customer_name']},</p>
                    <p>Your booking status has been updated to: <strong>{$data['status']}</strong></p>
                    
                    <div class='info-box'>
                        <h3>Booking Details:</h3>
                        <p><strong>Service:</strong> {$data['service_name']}</p>
                        <p><strong>Date:</strong> {$data['booking_date']}</p>
                        <p><strong>Time:</strong> {$data['start_time']}</p>
                    </div>
                    
                    <p>Best regards,<br>{$site_name} Team</p>
                ";
                break;
                
            case 'test':
                $content = "
                    <h2>✅ Test Email Successful</h2>
                    <p>Congratulations! Your email configuration is working correctly.</p>
                    
                    <div class='info-box'>
                        <h3>Test Details:</h3>
                        <p><strong>Sent at:</strong> {$data['test_time']}</p>
                        <p><strong>From:</strong> MyBooking Plugin</p>
                    </div>
                    
                    <p>Your booking confirmation and reminder emails will be sent successfully.</p>
                    <p>Best regards,<br>{$site_name} Team</p>
                ";
                break;
        }
        
        return $header . $content . $footer;
    }
}
