<?php
/**
 * Dashboard widgets
 */

if (!defined('ABSPATH')) {
    exit;
}

class MyBooking_Dashboard_Widgets {
    
    public function __construct() {
        add_action('wp_dashboard_setup', array($this, 'add_dashboard_widgets'));
    }
    
    /**
     * Add dashboard widgets
     */
    public function add_dashboard_widgets() {
        if (current_user_can('manage_options')) {
            wp_add_dashboard_widget(
                'mybooking_availability_widget',
                'Your Availability Status',
                array($this, 'render_availability_widget')
            );
            
            wp_add_dashboard_widget(
                'mybooking_upcoming_widget',
                'Upcoming Bookings',
                array($this, 'render_upcoming_widget')
            );
        }
    }
    
    /**
     * Render availability widget
     */
    public function render_availability_widget() {
        $is_open = MyBooking_Availability_Helper::is_currently_open();
        $next_slot = MyBooking_Availability_Helper::get_next_available_slot();
        $summary = MyBooking_Availability_Helper::get_availability_summary();
        
        ?>
        <div class="mybooking-dashboard-widget">
            <div class="status-banner <?php echo $is_open ? 'open' : 'closed'; ?>">
                <span class="status-dot"></span>
                <span class="status-label">
                    <?php echo $is_open ? 'You are currently AVAILABLE' : 'You are currently UNAVAILABLE'; ?>
                </span>
            </div>
            
            <?php if (!$is_open && $next_slot): ?>
                <div class="next-slot">
                    <strong>📅 Next available:</strong> <?php echo $next_slot['formatted']; ?>
                </div>
            <?php endif; ?>
            
            <div class="schedule-summary">
                <p><strong>Schedule:</strong> <?php echo $summary; ?></p>
            </div>
            
            <div class="widget-actions">
                <a href="<?php echo admin_url('admin.php?page=mybooking-availability'); ?>" class="button button-primary">
                    Manage Availability
                </a>
                <a href="<?php echo admin_url('admin.php?page=mybooking-bookings'); ?>" class="button">
                    View Bookings
                </a>
            </div>
        </div>
        
        <style>
        .mybooking-dashboard-widget .status-banner {
            padding: 15px;
            border-radius: 6px;
            margin-bottom: 15px;
            display: flex;
            align-items: center;
            gap: 10px;
            font-weight: 600;
        }
        
        .mybooking-dashboard-widget .status-banner.open {
            background: #d4edda;
            color: #155724;
        }
        
        .mybooking-dashboard-widget .status-banner.closed {
            background: #f8d7da;
            color: #721c24;
        }
        
        .mybooking-dashboard-widget .status-dot {
            width: 10px;
            height: 10px;
            border-radius: 50%;
            display: inline-block;
        }
        
        .mybooking-dashboard-widget .status-banner.open .status-dot {
            background: #28a745;
            animation: pulse 2s infinite;
        }
        
        .mybooking-dashboard-widget .status-banner.closed .status-dot {
            background: #dc3545;
        }
        
        @keyframes pulse {
            0%, 100% { opacity: 1; }
            50% { opacity: 0.3; }
        }
        
        .mybooking-dashboard-widget .next-slot {
            background: #fff3cd;
            padding: 12px;
            border-radius: 6px;
            margin-bottom: 15px;
            color: #856404;
        }
        
        .mybooking-dashboard-widget .schedule-summary {
            padding: 10px 0;
            color: #666;
        }
        
        .mybooking-dashboard-widget .widget-actions {
            display: flex;
            gap: 10px;
            margin-top: 15px;
            padding-top: 15px;
            border-top: 1px solid #ddd;
        }
        </style>
        <?php
    }
    
    /**
     * Render upcoming bookings widget
     */
    public function render_upcoming_widget() {
        $upcoming = MyBooking_Database::get_bookings(array(
            'date_from' => date('Y-m-d'),
            'status' => 'approved',
            'limit' => 5,
            'orderby' => 'booking_date, start_time',
            'order' => 'ASC'
        ));
        
        if (empty($upcoming)) {
            echo '<p>No upcoming bookings.</p>';
            echo '<a href="' . admin_url('admin.php?page=mybooking-bookings') . '" class="button">View All Bookings</a>';
            return;
        }
        
        echo '<ul class="mybooking-upcoming-list">';
        
        foreach ($upcoming as $booking) {
            $service = MyBooking_Database::get_service($booking->service_id);
            $date_formatted = date('M j', strtotime($booking->booking_date));
            $time_formatted = date('g:i A', strtotime($booking->start_time));
            
            $is_today = date('Y-m-d', strtotime($booking->booking_date)) == date('Y-m-d');
            
            echo '<li class="' . ($is_today ? 'today' : '') . '">';
            echo '<strong>' . esc_html($booking->customer_name) . '</strong><br>';
            echo '<span class="service">' . esc_html($service->name) . '</span><br>';
            echo '<span class="datetime">';
            if ($is_today) {
                echo '🔴 Today at ' . $time_formatted;
            } else {
                echo $date_formatted . ' at ' . $time_formatted;
            }
            echo '</span>';
            echo '</li>';
        }
        
        echo '</ul>';
        
        echo '<div style="margin-top: 15px; padding-top: 15px; border-top: 1px solid #ddd;">';
        echo '<a href="' . admin_url('admin.php?page=mybooking-bookings') . '" class="button">View All Bookings</a>';
        echo '</div>';
        
        ?>
        <style>
        .mybooking-upcoming-list {
            margin: 0;
            padding: 0;
            list-style: none;
        }
        
        .mybooking-upcoming-list li {
            padding: 12px;
            margin-bottom: 10px;
            background: #f8f9fa;
            border-left: 4px solid #2271b1;
            border-radius: 4px;
        }
        
        .mybooking-upcoming-list li.today {
            background: #fff3cd;
            border-left-color: #ffc107;
        }
        
        .mybooking-upcoming-list .service {
            color: #666;
            font-size: 13px;
        }
        
        .mybooking-upcoming-list .datetime {
            color: #999;
            font-size: 12px;
        }
        </style>
        <?php
    }
}

// Initialize dashboard widgets
new MyBooking_Dashboard_Widgets();
