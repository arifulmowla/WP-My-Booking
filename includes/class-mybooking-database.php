<?php
/**
 * Database operations class
 */

if (!defined('ABSPATH')) {
    exit;
}

class MyBooking_Database {
    
    public static function get_bookings($args = array()) {
        global $wpdb;
        $table = $wpdb->prefix . 'mybooking_bookings';
        
        $defaults = array(
            'status' => '',
            'user_id' => '',
            'date_from' => '',
            'date_to' => '',
            'limit' => 50,
            'offset' => 0,
            'orderby' => 'booking_date',
            'order' => 'ASC'
        );
        
        $args = wp_parse_args($args, $defaults);
        
        $where = array('1=1');
        
        if (!empty($args['status'])) {
            $where[] = $wpdb->prepare("status = %s", $args['status']);
        }
        
        if (!empty($args['user_id'])) {
            $where[] = $wpdb->prepare("user_id = %d", $args['user_id']);
        }
        
        if (!empty($args['date_from'])) {
            $where[] = $wpdb->prepare("booking_date >= %s", $args['date_from']);
        }
        
        if (!empty($args['date_to'])) {
            $where[] = $wpdb->prepare("booking_date <= %s", $args['date_to']);
        }
        
        $where_clause = implode(' AND ', $where);
        
        $sql = "SELECT * FROM $table WHERE $where_clause 
                ORDER BY {$args['orderby']} {$args['order']} 
                LIMIT {$args['limit']} OFFSET {$args['offset']}";
        
        return $wpdb->get_results($sql);
    }
    
    public static function get_booking($id) {
        global $wpdb;
        $table = $wpdb->prefix . 'mybooking_bookings';
        
        return $wpdb->get_row($wpdb->prepare(
            "SELECT * FROM $table WHERE id = %d",
            $id
        ));
    }
    
    public static function create_booking($data) {
        global $wpdb;
        $table = $wpdb->prefix . 'mybooking_bookings';
        
        $result = $wpdb->insert($table, $data);
        
        if ($result) {
            return $wpdb->insert_id;
        }
        
        return false;
    }
    
    public static function update_booking($id, $data) {
        global $wpdb;
        $table = $wpdb->prefix . 'mybooking_bookings';
        
        return $wpdb->update($table, $data, array('id' => $id));
    }
    
    public static function delete_booking($id) {
        global $wpdb;
        $table = $wpdb->prefix . 'mybooking_bookings';
        
        return $wpdb->delete($table, array('id' => $id));
    }
    
    public static function get_services($active_only = true) {
        global $wpdb;
        $table = $wpdb->prefix . 'mybooking_services';
        
        $where = $active_only ? 'WHERE is_active = 1' : '';
        
        return $wpdb->get_results("SELECT * FROM $table $where ORDER BY name ASC");
    }
    
    public static function get_service($id) {
        global $wpdb;
        $table = $wpdb->prefix . 'mybooking_services';
        
        return $wpdb->get_row($wpdb->prepare(
            "SELECT * FROM $table WHERE id = %d",
            $id
        ));
    }
    
    public static function create_service($data) {
        global $wpdb;
        $table = $wpdb->prefix . 'mybooking_services';
        
        $result = $wpdb->insert($table, $data);
        
        if ($result) {
            return $wpdb->insert_id;
        }
        
        return false;
    }
    
    public static function update_service($id, $data) {
        global $wpdb;
        $table = $wpdb->prefix . 'mybooking_services';
        
        return $wpdb->update($table, $data, array('id' => $id));
    }
    
    public static function get_availability($user_id = null) {
        global $wpdb;
        $table = $wpdb->prefix . 'mybooking_availability';
        
        if ($user_id) {
            return $wpdb->get_results($wpdb->prepare(
                "SELECT * FROM $table WHERE user_id = %d AND is_active = 1 ORDER BY day_of_week, start_time",
                $user_id
            ));
        }
        
        return $wpdb->get_results("SELECT * FROM $table WHERE is_active = 1 ORDER BY user_id, day_of_week, start_time");
    }
    
    public static function get_setting($key) {
        global $wpdb;
        $table = $wpdb->prefix . 'mybooking_settings';
        
        $result = $wpdb->get_var($wpdb->prepare(
            "SELECT setting_value FROM $table WHERE setting_key = %s",
            $key
        ));
        
        return $result;
    }
    
    public static function update_setting($key, $value) {
        global $wpdb;
        $table = $wpdb->prefix . 'mybooking_settings';
        
        $exists = $wpdb->get_var($wpdb->prepare(
            "SELECT COUNT(*) FROM $table WHERE setting_key = %s",
            $key
        ));
        
        if ($exists) {
            return $wpdb->update(
                $table,
                array('setting_value' => $value),
                array('setting_key' => $key)
            );
        } else {
            return $wpdb->insert(
                $table,
                array('setting_key' => $key, 'setting_value' => $value)
            );
        }
    }
    
    public static function check_availability($date, $start_time, $end_time, $exclude_booking_id = null) {
        global $wpdb;
        $table = $wpdb->prefix . 'mybooking_bookings';
        
        $exclude = $exclude_booking_id ? $wpdb->prepare("AND id != %d", $exclude_booking_id) : '';
        
        $conflicts = $wpdb->get_var($wpdb->prepare(
            "SELECT COUNT(*) FROM $table 
             WHERE booking_date = %s 
             AND status NOT IN ('cancelled', 'rejected')
             AND ((start_time < %s AND end_time > %s) 
                  OR (start_time >= %s AND start_time < %s))
             $exclude",
            $date, $end_time, $start_time, $start_time, $end_time
        ));
        
        return $conflicts == 0;
    }
    
    /**
     * Check if a specific date/time is within business hours
     */
    public static function is_within_business_hours($date, $start_time, $end_time, $user_id = null) {
        global $wpdb;
        
        // First check for exceptions
        $exception = self::get_availability_exception($date, $user_id);
        
        if ($exception) {
            // If unavailable exception, return false
            if ($exception->exception_type == 'unavailable') {
                return false;
            }
            
            // If custom hours exception, check against those hours
            if ($exception->exception_type == 'custom') {
                return ($start_time >= $exception->start_time && $end_time <= $exception->end_time);
            }
        }
        
        // Check regular availability
        $day_of_week = date('w', strtotime($date));
        $table = $wpdb->prefix . 'mybooking_availability';
        
        $query = "SELECT * FROM $table 
                  WHERE day_of_week = %d 
                  AND is_active = 1 
                  AND start_time <= %s 
                  AND end_time >= %s";
        
        $params = array($day_of_week, $start_time, $end_time);
        
        if ($user_id) {
            $query .= " AND user_id = %d";
            $params[] = $user_id;
        }
        
        $available_slot = $wpdb->get_row($wpdb->prepare($query, $params));
        
        return !empty($available_slot);
    }
    
    /**
     * Get availability exception for a specific date
     */
    public static function get_availability_exception($date, $user_id = null) {
        global $wpdb;
        $table = $wpdb->prefix . 'mybooking_availability_exceptions';
        
        // Check if table exists
        if ($wpdb->get_var("SHOW TABLES LIKE '$table'") != $table) {
            return null;
        }
        
        $query = "SELECT * FROM $table WHERE exception_date = %s";
        $params = array($date);
        
        if ($user_id) {
            $query .= " AND user_id = %d";
            $params[] = $user_id;
        }
        
        $query .= " LIMIT 1";
        
        return $wpdb->get_row($wpdb->prepare($query, $params));
    }
    
    /**
     * Get all availability exceptions
     */
    public static function get_availability_exceptions($user_id = null, $from_date = null) {
        global $wpdb;
        $table = $wpdb->prefix . 'mybooking_availability_exceptions';
        
        // Check if table exists
        if ($wpdb->get_var("SHOW TABLES LIKE '$table'") != $table) {
            return array();
        }
        
        $query = "SELECT * FROM $table WHERE 1=1";
        $params = array();
        
        if ($user_id) {
            $query .= " AND user_id = %d";
            $params[] = $user_id;
        }
        
        if ($from_date) {
            $query .= " AND exception_date >= %s";
            $params[] = $from_date;
        }
        
        $query .= " ORDER BY exception_date ASC";
        
        if (empty($params)) {
            return $wpdb->get_results($query);
        }
        
        return $wpdb->get_results($wpdb->prepare($query, $params));
    }
    
    /**
     * Delete availability exception
     */
    public static function delete_availability_exception($id) {
        global $wpdb;
        $table = $wpdb->prefix . 'mybooking_availability_exceptions';
        
        return $wpdb->delete($table, array('id' => $id));
    }
    
    /**
     * Get availability slots for a user on a specific day
     */
    public static function get_user_availability_for_day($user_id, $day_of_week) {
        global $wpdb;
        $table = $wpdb->prefix . 'mybooking_availability';
        
        return $wpdb->get_results($wpdb->prepare(
            "SELECT * FROM $table 
             WHERE user_id = %d 
             AND day_of_week = %d 
             AND is_active = 1 
             ORDER BY start_time",
            $user_id,
            $day_of_week
        ));
    }
}
