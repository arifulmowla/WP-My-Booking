<?php
if (!defined('ABSPATH')) exit;

// Get statistics
global $wpdb;
$bookings_table = $wpdb->prefix . 'mybooking_bookings';

$total_bookings = $wpdb->get_var("SELECT COUNT(*) FROM $bookings_table");
$pending_bookings = $wpdb->get_var("SELECT COUNT(*) FROM $bookings_table WHERE status = 'pending'");
$approved_bookings = $wpdb->get_var("SELECT COUNT(*) FROM $bookings_table WHERE status = 'approved'");
$today_bookings = $wpdb->get_var($wpdb->prepare(
    "SELECT COUNT(*) FROM $bookings_table WHERE booking_date = %s",
    date('Y-m-d')
));

$recent_bookings = MyBooking_Database::get_bookings(array('limit' => 10, 'orderby' => 'created_at', 'order' => 'DESC'));
?>

<div class="wrap mybooking-dashboard">
    <h1>MyBooking Dashboard</h1>
    
    <div class="mybooking-stats">
        <div class="stat-box">
            <div class="stat-icon">📅</div>
            <div class="stat-content">
                <h3><?php echo $total_bookings; ?></h3>
                <p>Total Bookings</p>
            </div>
        </div>
        
        <div class="stat-box pending">
            <div class="stat-icon">⏳</div>
            <div class="stat-content">
                <h3><?php echo $pending_bookings; ?></h3>
                <p>Pending</p>
            </div>
        </div>
        
        <div class="stat-box approved">
            <div class="stat-icon">✅</div>
            <div class="stat-content">
                <h3><?php echo $approved_bookings; ?></h3>
                <p>Approved</p>
            </div>
        </div>
        
        <div class="stat-box today">
            <div class="stat-icon">📆</div>
            <div class="stat-content">
                <h3><?php echo $today_bookings; ?></h3>
                <p>Today</p>
            </div>
        </div>
    </div>
    
    <div class="mybooking-recent">
        <h2>Recent Bookings</h2>
        <table class="wp-list-table widefat fixed striped">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Customer</th>
                    <th>Service</th>
                    <th>Date</th>
                    <th>Time</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($recent_bookings)): ?>
                    <tr>
                        <td colspan="7" style="text-align: center;">No bookings found</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($recent_bookings as $booking): ?>
                        <?php $service = MyBooking_Database::get_service($booking->service_id); ?>
                        <tr>
                            <td><?php echo $booking->id; ?></td>
                            <td>
                                <strong><?php echo esc_html($booking->customer_name); ?></strong><br>
                                <small><?php echo esc_html($booking->customer_email); ?></small>
                            </td>
                            <td><?php echo esc_html($service->name); ?></td>
                            <td><?php echo date('M j, Y', strtotime($booking->booking_date)); ?></td>
                            <td><?php echo date('g:i A', strtotime($booking->start_time)); ?></td>
                            <td>
                                <span class="status-badge status-<?php echo $booking->status; ?>">
                                    <?php echo ucfirst($booking->status); ?>
                                </span>
                            </td>
                            <td>
                                <a href="?page=mybooking-bookings&action=edit&id=<?php echo $booking->id; ?>" class="button button-small">
                                    View
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
    
    <div class="mybooking-quick-links">
        <h2>Quick Links</h2>
        <div class="quick-links-grid">
            <a href="?page=mybooking-bookings" class="quick-link">
                <span class="dashicons dashicons-calendar-alt"></span>
                <span>View All Bookings</span>
            </a>
            <a href="?page=mybooking-services" class="quick-link">
                <span class="dashicons dashicons-products"></span>
                <span>Manage Services</span>
            </a>
            <a href="?page=mybooking-availability" class="quick-link">
                <span class="dashicons dashicons-clock"></span>
                <span>Set Availability</span>
            </a>
            <a href="?page=mybooking-settings" class="quick-link">
                <span class="dashicons dashicons-admin-settings"></span>
                <span>Settings</span>
            </a>
        </div>
    </div>
</div>
