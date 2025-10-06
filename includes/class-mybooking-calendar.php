<?php
/**
 * Calendar synchronization class
 */

if (!defined('ABSPATH')) {
    exit;
}

class MyBooking_Calendar {
    
    /**
     * Generate iCal file content for a booking
     */
    public static function generate_ical($booking_id) {
        $booking = MyBooking_Database::get_booking($booking_id);
        
        if (!$booking) {
            return false;
        }
        
        $service = MyBooking_Database::get_service($booking->service_id);
        
        $start_datetime = date('Ymd\THis', strtotime($booking->booking_date . ' ' . $booking->start_time));
        $end_datetime = date('Ymd\THis', strtotime($booking->booking_date . ' ' . $booking->end_time));
        $now = date('Ymd\THis');
        
        $ical = "BEGIN:VCALENDAR\r\n";
        $ical .= "VERSION:2.0\r\n";
        $ical .= "PRODID:-//MyBooking//NONSGML Event Calendar//EN\r\n";
        $ical .= "METHOD:REQUEST\r\n";
        $ical .= "BEGIN:VEVENT\r\n";
        $ical .= "UID:" . md5($booking_id . time()) . "@" . $_SERVER['HTTP_HOST'] . "\r\n";
        $ical .= "DTSTAMP:{$now}\r\n";
        $ical .= "DTSTART:{$start_datetime}\r\n";
        $ical .= "DTEND:{$end_datetime}\r\n";
        $ical .= "SUMMARY:" . self::escape_string($service->name) . "\r\n";
        $ical .= "DESCRIPTION:" . self::escape_string($booking->notes) . "\r\n";
        $ical .= "ORGANIZER:CN=" . get_bloginfo('name') . ":MAILTO:" . get_option('admin_email') . "\r\n";
        $ical .= "ATTENDEE:CN=" . self::escape_string($booking->customer_name) . ":MAILTO:" . $booking->customer_email . "\r\n";
        $ical .= "STATUS:CONFIRMED\r\n";
        $ical .= "SEQUENCE:0\r\n";
        $ical .= "BEGIN:VALARM\r\n";
        $ical .= "TRIGGER:-PT30M\r\n";
        $ical .= "ACTION:DISPLAY\r\n";
        $ical .= "DESCRIPTION:Reminder\r\n";
        $ical .= "END:VALARM\r\n";
        $ical .= "END:VEVENT\r\n";
        $ical .= "END:VCALENDAR\r\n";
        
        return $ical;
    }
    
    /**
     * Download iCal file
     */
    public static function download_ical($booking_id) {
        $ical = self::generate_ical($booking_id);
        
        if (!$ical) {
            return false;
        }
        
        header('Content-Type: text/calendar; charset=utf-8');
        header('Content-Disposition: attachment; filename="booking-' . $booking_id . '.ics"');
        
        echo $ical;
        exit;
    }
    
    /**
     * Get Google Calendar add link
     */
    public static function get_google_calendar_link($booking_id) {
        $booking = MyBooking_Database::get_booking($booking_id);
        
        if (!$booking) {
            return false;
        }
        
        $service = MyBooking_Database::get_service($booking->service_id);
        
        $start = date('Ymd\THis', strtotime($booking->booking_date . ' ' . $booking->start_time));
        $end = date('Ymd\THis', strtotime($booking->booking_date . ' ' . $booking->end_time));
        
        $params = array(
            'action' => 'TEMPLATE',
            'text' => $service->name,
            'dates' => $start . '/' . $end,
            'details' => $booking->notes,
            'location' => get_bloginfo('name')
        );
        
        return 'https://www.google.com/calendar/render?' . http_build_query($params);
    }
    
    /**
     * Get Outlook Calendar add link
     */
    public static function get_outlook_calendar_link($booking_id) {
        $booking = MyBooking_Database::get_booking($booking_id);
        
        if (!$booking) {
            return false;
        }
        
        $service = MyBooking_Database::get_service($booking->service_id);
        
        $start = date('Y-m-d\TH:i:s', strtotime($booking->booking_date . ' ' . $booking->start_time));
        $end = date('Y-m-d\TH:i:s', strtotime($booking->booking_date . ' ' . $booking->end_time));
        
        $params = array(
            'path' => '/calendar/action/compose',
            'rru' => 'addevent',
            'subject' => $service->name,
            'startdt' => $start,
            'enddt' => $end,
            'body' => $booking->notes,
            'location' => get_bloginfo('name')
        );
        
        return 'https://outlook.live.com/calendar/0/deeplink/compose?' . http_build_query($params);
    }
    
    /**
     * Escape special characters for iCal format
     */
    private static function escape_string($string) {
        $string = str_replace(array("\r\n", "\n", "\r"), "\\n", $string);
        $string = str_replace(array(",", ";"), array("\\,", "\\;"), $string);
        return $string;
    }
    
    /**
     * Generate calendar feed for all bookings
     */
    public static function generate_feed($user_id = null) {
        $args = array(
            'status' => 'approved',
            'limit' => 100
        );
        
        if ($user_id) {
            $args['user_id'] = $user_id;
        }
        
        $bookings = MyBooking_Database::get_bookings($args);
        
        $ical = "BEGIN:VCALENDAR\r\n";
        $ical .= "VERSION:2.0\r\n";
        $ical .= "PRODID:-//MyBooking//NONSGML Event Calendar//EN\r\n";
        $ical .= "X-WR-CALNAME:MyBooking Calendar\r\n";
        $ical .= "X-WR-TIMEZONE:UTC\r\n";
        
        foreach ($bookings as $booking) {
            $service = MyBooking_Database::get_service($booking->service_id);
            
            $start_datetime = date('Ymd\THis', strtotime($booking->booking_date . ' ' . $booking->start_time));
            $end_datetime = date('Ymd\THis', strtotime($booking->booking_date . ' ' . $booking->end_time));
            
            $ical .= "BEGIN:VEVENT\r\n";
            $ical .= "UID:" . md5($booking->id . $booking->created_at) . "@" . $_SERVER['HTTP_HOST'] . "\r\n";
            $ical .= "DTSTART:{$start_datetime}\r\n";
            $ical .= "DTEND:{$end_datetime}\r\n";
            $ical .= "SUMMARY:" . self::escape_string($service->name . ' - ' . $booking->customer_name) . "\r\n";
            $ical .= "DESCRIPTION:" . self::escape_string($booking->notes) . "\r\n";
            $ical .= "STATUS:CONFIRMED\r\n";
            $ical .= "END:VEVENT\r\n";
        }
        
        $ical .= "END:VCALENDAR\r\n";
        
        return $ical;
    }
}
