<?php
/**
 * Fired during plugin activation
 */

if (!defined('ABSPATH')) {
    exit;
}

class MyBooking_Activator {
    
    public static function activate() {
        global $wpdb;
        
        $charset_collate = $wpdb->get_charset_collate();
        
        // Bookings table
        $table_bookings = $wpdb->prefix . 'mybooking_bookings';
        $sql_bookings = "CREATE TABLE IF NOT EXISTS $table_bookings (
            id bigint(20) NOT NULL AUTO_INCREMENT,
            user_id bigint(20) NOT NULL,
            service_id bigint(20) NOT NULL,
            booking_date date NOT NULL,
            start_time time NOT NULL,
            end_time time NOT NULL,
            customer_name varchar(255) NOT NULL,
            customer_email varchar(255) NOT NULL,
            customer_phone varchar(50) DEFAULT NULL,
            notes text DEFAULT NULL,
            status varchar(50) DEFAULT 'pending',
            reminder_sent tinyint(1) DEFAULT 0,
            created_at datetime DEFAULT CURRENT_TIMESTAMP,
            updated_at datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            PRIMARY KEY (id),
            KEY user_id (user_id),
            KEY service_id (service_id),
            KEY booking_date (booking_date),
            KEY status (status),
            KEY reminder_sent (reminder_sent)
        ) $charset_collate;";
        
        // Services table
        $table_services = $wpdb->prefix . 'mybooking_services';
        $sql_services = "CREATE TABLE IF NOT EXISTS $table_services (
            id bigint(20) NOT NULL AUTO_INCREMENT,
            name varchar(255) NOT NULL,
            description text DEFAULT NULL,
            duration int(11) NOT NULL DEFAULT 30,
            price decimal(10,2) DEFAULT 0.00,
            color varchar(7) DEFAULT '#3498db',
            is_active tinyint(1) DEFAULT 1,
            created_at datetime DEFAULT CURRENT_TIMESTAMP,
            updated_at datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            PRIMARY KEY (id)
        ) $charset_collate;";
        
        // Availability table
        $table_availability = $wpdb->prefix . 'mybooking_availability';
        $sql_availability = "CREATE TABLE IF NOT EXISTS $table_availability (
            id bigint(20) NOT NULL AUTO_INCREMENT,
            user_id bigint(20) NOT NULL,
            day_of_week tinyint(1) NOT NULL,
            start_time time NOT NULL,
            end_time time NOT NULL,
            is_active tinyint(1) DEFAULT 1,
            created_at datetime DEFAULT CURRENT_TIMESTAMP,
            PRIMARY KEY (id),
            KEY user_id (user_id)
        ) $charset_collate;";
        
        // Settings table
        $table_settings = $wpdb->prefix . 'mybooking_settings';
        $sql_settings = "CREATE TABLE IF NOT EXISTS $table_settings (
            id bigint(20) NOT NULL AUTO_INCREMENT,
            setting_key varchar(255) NOT NULL,
            setting_value longtext DEFAULT NULL,
            PRIMARY KEY (id),
            UNIQUE KEY setting_key (setting_key)
        ) $charset_collate;";
        
        // Availability exceptions table
        $table_exceptions = $wpdb->prefix . 'mybooking_availability_exceptions';
        $sql_exceptions = "CREATE TABLE IF NOT EXISTS $table_exceptions (
            id bigint(20) NOT NULL AUTO_INCREMENT,
            user_id bigint(20) NOT NULL,
            exception_date date NOT NULL,
            exception_type varchar(20) NOT NULL,
            start_time time DEFAULT NULL,
            end_time time DEFAULT NULL,
            reason text DEFAULT NULL,
            created_at datetime DEFAULT CURRENT_TIMESTAMP,
            PRIMARY KEY (id),
            KEY user_id (user_id),
            KEY exception_date (exception_date)
        ) $charset_collate;";
        
        require_once(ABSPATH . 'wp-admin/includes/upgrade.php');
        dbDelta($sql_bookings);
        dbDelta($sql_services);
        dbDelta($sql_availability);
        dbDelta($sql_settings);
        dbDelta($sql_exceptions);
        
        // Check if we need to add reminder_sent column to existing installations
        self::maybe_add_reminder_column();
        
        // Insert default settings
        self::insert_default_settings();
        
        // Create default service
        self::create_default_service();
        
        // Add version
        add_option('mybooking_version', MYBOOKING_VERSION);
        
        // Flush rewrite rules
        flush_rewrite_rules();
    }
    
    /**
     * Add reminder_sent column if it doesn't exist (for updates from older versions)
     */
    private static function maybe_add_reminder_column() {
        global $wpdb;
        $table = $wpdb->prefix . 'mybooking_bookings';
        
        // Check if column exists
        $column_exists = $wpdb->get_results("SHOW COLUMNS FROM {$table} LIKE 'reminder_sent'");
        
        if (empty($column_exists)) {
            $wpdb->query("ALTER TABLE {$table} ADD COLUMN reminder_sent tinyint(1) DEFAULT 0 AFTER status");
            $wpdb->query("ALTER TABLE {$table} ADD KEY reminder_sent (reminder_sent)");
        }
    }
    
    private static function insert_default_settings() {
        global $wpdb;
        $table = $wpdb->prefix . 'mybooking_settings';
        
        $default_settings = array(
            'booking_page_id' => '',
            'time_slot_interval' => '30',
            'min_booking_notice' => '2',
            'max_booking_advance' => '30',
            'email_notifications_enabled' => '1',
            'admin_email_on_booking' => '1',
            'customer_email_on_booking' => '1',
            'reminder_hours_before' => '24',
            'calendar_sync_enabled' => '1',
            'google_calendar_enabled' => '0',
            'default_booking_status' => 'pending',
            'currency' => 'USD',
            'date_format' => 'Y-m-d',
            'time_format' => 'H:i',
        );
        
        foreach ($default_settings as $key => $value) {
            $wpdb->insert(
                $table,
                array('setting_key' => $key, 'setting_value' => $value),
                array('%s', '%s')
            );
        }
    }
    
    private static function create_default_service() {
        global $wpdb;
        $table = $wpdb->prefix . 'mybooking_services';
        
        $wpdb->insert(
            $table,
            array(
                'name' => 'General Consultation',
                'description' => 'Default booking service',
                'duration' => 30,
                'price' => 0.00,
                'color' => '#3498db',
                'is_active' => 1
            ),
            array('%s', '%s', '%d', '%f', '%s', '%d')
        );
    }
}
