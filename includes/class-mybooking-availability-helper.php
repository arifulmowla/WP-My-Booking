<?php
/**
 * Availability helper functions
 */

if (!defined('ABSPATH')) {
    exit;
}

class MyBooking_Availability_Helper {
    
    /**
     * Get formatted availability schedule for display
     */
    public static function get_formatted_schedule($user_id = null) {
        global $wpdb;
        $table = $wpdb->prefix . 'mybooking_availability';
        
        $user_id = $user_id ?: get_current_user_id();
        
        $availability = $wpdb->get_results($wpdb->prepare(
            "SELECT * FROM $table WHERE user_id = %d AND is_active = 1 ORDER BY day_of_week, start_time",
            $user_id
        ));
        
        $days = array(
            0 => 'Sunday',
            1 => 'Monday',
            2 => 'Tuesday',
            3 => 'Wednesday',
            4 => 'Thursday',
            5 => 'Friday',
            6 => 'Saturday'
        );
        
        $schedule = array();
        
        foreach ($days as $day_num => $day_name) {
            $schedule[$day_num] = array(
                'name' => $day_name,
                'slots' => array(),
                'is_available' => false
            );
        }
        
        foreach ($availability as $slot) {
            $schedule[$slot->day_of_week]['slots'][] = array(
                'start' => date('g:i A', strtotime($slot->start_time)),
                'end' => date('g:i A', strtotime($slot->end_time))
            );
            $schedule[$slot->day_of_week]['is_available'] = true;
        }
        
        return $schedule;
    }
    
    /**
     * Check if currently open/available
     */
    public static function is_currently_open($user_id = null) {
        $current_day = date('w');
        $current_time = date('H:i:s');
        $current_date = date('Y-m-d');
        
        // Check for exception first
        $exception = MyBooking_Database::get_availability_exception($current_date, $user_id);
        
        if ($exception) {
            if ($exception->exception_type == 'unavailable') {
                return false;
            }
            
            if ($exception->exception_type == 'custom') {
                return ($current_time >= $exception->start_time && $current_time <= $exception->end_time);
            }
        }
        
        // Check regular availability
        global $wpdb;
        $table = $wpdb->prefix . 'mybooking_availability';
        
        $query = "SELECT COUNT(*) FROM $table 
                  WHERE day_of_week = %d 
                  AND is_active = 1 
                  AND start_time <= %s 
                  AND end_time >= %s";
        
        $params = array($current_day, $current_time, $current_time);
        
        if ($user_id) {
            $query .= " AND user_id = %d";
            $params[] = $user_id;
        }
        
        $count = $wpdb->get_var($wpdb->prepare($query, $params));
        
        return $count > 0;
    }
    
    /**
     * Get next available time slot
     */
    public static function get_next_available_slot($user_id = null) {
        $current_datetime = current_time('mysql');
        
        // Check next 14 days
        for ($i = 0; $i < 14; $i++) {
            $check_date = date('Y-m-d', strtotime("+$i days"));
            $day_of_week = date('w', strtotime($check_date));
            
            // Get availability for this day
            $slots = MyBooking_Database::get_user_availability_for_day($user_id ?: get_current_user_id(), $day_of_week);
            
            if (!empty($slots)) {
                foreach ($slots as $slot) {
                    $slot_datetime = $check_date . ' ' . $slot->start_time;
                    
                    if (strtotime($slot_datetime) > strtotime($current_datetime)) {
                        return array(
                            'date' => $check_date,
                            'time' => date('g:i A', strtotime($slot->start_time)),
                            'formatted' => date('l, F j', strtotime($check_date)) . ' at ' . date('g:i A', strtotime($slot->start_time))
                        );
                    }
                }
            }
        }
        
        return null;
    }
    
    /**
     * Get availability summary
     */
    public static function get_availability_summary($user_id = null) {
        $schedule = self::get_formatted_schedule($user_id);
        $available_days = array();
        
        foreach ($schedule as $day_num => $day_info) {
            if ($day_info['is_available']) {
                $available_days[] = $day_info['name'];
            }
        }
        
        if (empty($available_days)) {
            return 'No availability set';
        }
        
        if (count($available_days) == 7) {
            return 'Available every day';
        }
        
        return 'Available on ' . implode(', ', $available_days);
    }
    
    /**
     * Generate availability widget HTML
     */
    public static function render_availability_widget($user_id = null) {
        $schedule = self::get_formatted_schedule($user_id);
        $is_open = self::is_currently_open($user_id);
        $next_slot = self::get_next_available_slot($user_id);
        
        ob_start();
        ?>
        <div class="mybooking-availability-widget">
            <div class="availability-status <?php echo $is_open ? 'open' : 'closed'; ?>">
                <span class="status-indicator"></span>
                <span class="status-text">
                    <?php echo $is_open ? 'Currently Available' : 'Currently Unavailable'; ?>
                </span>
            </div>
            
            <?php if (!$is_open && $next_slot): ?>
                <div class="next-available">
                    <strong>Next available:</strong> <?php echo $next_slot['formatted']; ?>
                </div>
            <?php endif; ?>
            
            <div class="weekly-schedule">
                <h4>Weekly Schedule</h4>
                <?php foreach ($schedule as $day): ?>
                    <div class="schedule-day <?php echo $day['is_available'] ? 'available' : 'unavailable'; ?>">
                        <span class="day-name"><?php echo $day['name']; ?></span>
                        <span class="day-hours">
                            <?php if ($day['is_available']): ?>
                                <?php foreach ($day['slots'] as $index => $slot): ?>
                                    <?php echo $slot['start'] . ' - ' . $slot['end']; ?>
                                    <?php if ($index < count($day['slots']) - 1): ?>, <?php endif; ?>
                                <?php endforeach; ?>
                            <?php else: ?>
                                Closed
                            <?php endif; ?>
                        </span>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
        
        <style>
        .mybooking-availability-widget {
            background: white;
            border: 1px solid #ddd;
            border-radius: 8px;
            padding: 20px;
            margin: 20px 0;
        }
        
        .availability-status {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 15px;
            border-radius: 6px;
            margin-bottom: 15px;
            font-weight: 600;
        }
        
        .availability-status.open {
            background: #d4edda;
            color: #155724;
        }
        
        .availability-status.closed {
            background: #f8d7da;
            color: #721c24;
        }
        
        .status-indicator {
            width: 12px;
            height: 12px;
            border-radius: 50%;
            display: inline-block;
        }
        
        .availability-status.open .status-indicator {
            background: #28a745;
            animation: pulse 2s infinite;
        }
        
        .availability-status.closed .status-indicator {
            background: #dc3545;
        }
        
        @keyframes pulse {
            0%, 100% { opacity: 1; }
            50% { opacity: 0.5; }
        }
        
        .next-available {
            background: #fff3cd;
            padding: 10px 15px;
            border-radius: 6px;
            margin-bottom: 15px;
            color: #856404;
        }
        
        .weekly-schedule h4 {
            margin: 0 0 15px 0;
            padding-bottom: 10px;
            border-bottom: 2px solid #e0e0e0;
        }
        
        .schedule-day {
            display: flex;
            justify-content: space-between;
            padding: 10px;
            border-bottom: 1px solid #f0f0f0;
        }
        
        .schedule-day:last-child {
            border-bottom: none;
        }
        
        .schedule-day.available .day-name {
            font-weight: 600;
            color: #333;
        }
        
        .schedule-day.unavailable {
            opacity: 0.5;
        }
        
        .day-hours {
            color: #666;
            font-size: 14px;
        }
        </style>
        <?php
        return ob_get_clean();
    }
}
