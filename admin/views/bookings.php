<?php
if (!defined('ABSPATH')) exit;

// Handle form submissions
if (isset($_POST['mybooking_save_booking']) && check_admin_referer('mybooking_save_booking')) {
    $booking_id = isset($_POST['booking_id']) ? intval($_POST['booking_id']) : 0;
    
    $data = array(
        'service_id' => intval($_POST['service_id']),
        'booking_date' => sanitize_text_field($_POST['booking_date']),
        'start_time' => sanitize_text_field($_POST['start_time']),
        'end_time' => sanitize_text_field($_POST['end_time']),
        'customer_name' => sanitize_text_field($_POST['customer_name']),
        'customer_email' => sanitize_email($_POST['customer_email']),
        'customer_phone' => sanitize_text_field($_POST['customer_phone']),
        'notes' => sanitize_textarea_field($_POST['notes']),
        'status' => sanitize_text_field($_POST['status'])
    );
    
    if ($booking_id) {
        MyBooking_Database::update_booking($booking_id, $data);
        $message = 'Booking updated successfully!';
    } else {
        $data['user_id'] = get_current_user_id();
        MyBooking_Database::create_booking($data);
        $message = 'Booking created successfully!';
    }
    
    echo '<div class="notice notice-success"><p>' . $message . '</p></div>';
}

// Handle delete
if (isset($_GET['action']) && $_GET['action'] == 'delete' && isset($_GET['id'])) {
    check_admin_referer('delete_booking_' . $_GET['id']);
    MyBooking_Database::delete_booking(intval($_GET['id']));
    echo '<div class="notice notice-success"><p>Booking deleted successfully!</p></div>';
}

// Get current action
$action = isset($_GET['action']) ? $_GET['action'] : 'list';
$booking_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($action == 'edit' && $booking_id):
    $booking = MyBooking_Database::get_booking($booking_id);
    $services = MyBooking_Database::get_services(false);
?>

<div class="wrap">
    <h1>Edit Booking</h1>
    
    <form method="post" action="">
        <?php wp_nonce_field('mybooking_save_booking'); ?>
        <input type="hidden" name="booking_id" value="<?php echo $booking->id; ?>">
        
        <table class="form-table">
            <tr>
                <th><label for="service_id">Service</label></th>
                <td>
                    <select name="service_id" id="service_id" required class="regular-text">
                        <?php foreach ($services as $service): ?>
                            <option value="<?php echo $service->id; ?>" <?php selected($booking->service_id, $service->id); ?>>
                                <?php echo esc_html($service->name); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </td>
            </tr>
            <tr>
                <th><label for="customer_name">Customer Name</label></th>
                <td>
                    <input type="text" name="customer_name" id="customer_name" value="<?php echo esc_attr($booking->customer_name); ?>" required class="regular-text">
                </td>
            </tr>
            <tr>
                <th><label for="customer_email">Customer Email</label></th>
                <td>
                    <input type="email" name="customer_email" id="customer_email" value="<?php echo esc_attr($booking->customer_email); ?>" required class="regular-text">
                </td>
            </tr>
            <tr>
                <th><label for="customer_phone">Customer Phone</label></th>
                <td>
                    <input type="text" name="customer_phone" id="customer_phone" value="<?php echo esc_attr($booking->customer_phone); ?>" class="regular-text">
                </td>
            </tr>
            <tr>
                <th><label for="booking_date">Date</label></th>
                <td>
                    <input type="date" name="booking_date" id="booking_date" value="<?php echo esc_attr($booking->booking_date); ?>" required class="regular-text">
                </td>
            </tr>
            <tr>
                <th><label for="start_time">Start Time</label></th>
                <td>
                    <input type="time" name="start_time" id="start_time" value="<?php echo esc_attr($booking->start_time); ?>" required class="regular-text">
                </td>
            </tr>
            <tr>
                <th><label for="end_time">End Time</label></th>
                <td>
                    <input type="time" name="end_time" id="end_time" value="<?php echo esc_attr($booking->end_time); ?>" required class="regular-text">
                </td>
            </tr>
            <tr>
                <th><label for="status">Status</label></th>
                <td>
                    <select name="status" id="status" required class="regular-text">
                        <option value="pending" <?php selected($booking->status, 'pending'); ?>>Pending</option>
                        <option value="approved" <?php selected($booking->status, 'approved'); ?>>Approved</option>
                        <option value="cancelled" <?php selected($booking->status, 'cancelled'); ?>>Cancelled</option>
                        <option value="rejected" <?php selected($booking->status, 'rejected'); ?>>Rejected</option>
                        <option value="completed" <?php selected($booking->status, 'completed'); ?>>Completed</option>
                    </select>
                </td>
            </tr>
            <tr>
                <th><label for="notes">Notes</label></th>
                <td>
                    <textarea name="notes" id="notes" rows="4" class="large-text"><?php echo esc_textarea($booking->notes); ?></textarea>
                </td>
            </tr>
        </table>
        
        <p class="submit">
            <input type="submit" name="mybooking_save_booking" class="button button-primary" value="Save Booking">
            <a href="?page=mybooking-bookings" class="button">Cancel</a>
        </p>
    </form>
</div>

<?php else: ?>

<div class="wrap">
    <h1>
        Bookings
        <a href="?page=mybooking-bookings&action=add" class="page-title-action">Add New</a>
    </h1>
    
    <?php
    $status_filter = isset($_GET['status']) ? sanitize_text_field($_GET['status']) : '';
    $bookings = MyBooking_Database::get_bookings(array(
        'status' => $status_filter,
        'limit' => 100,
        'orderby' => 'booking_date',
        'order' => 'DESC'
    ));
    ?>
    
    <div class="tablenav top">
        <div class="alignleft actions">
            <select name="status_filter" onchange="location.href='?page=mybooking-bookings&status=' + this.value;">
                <option value="">All Statuses</option>
                <option value="pending" <?php selected($status_filter, 'pending'); ?>>Pending</option>
                <option value="approved" <?php selected($status_filter, 'approved'); ?>>Approved</option>
                <option value="cancelled" <?php selected($status_filter, 'cancelled'); ?>>Cancelled</option>
                <option value="rejected" <?php selected($status_filter, 'rejected'); ?>>Rejected</option>
                <option value="completed" <?php selected($status_filter, 'completed'); ?>>Completed</option>
            </select>
        </div>
    </div>
    
    <table class="wp-list-table widefat fixed striped">
        <thead>
            <tr>
                <th>ID</th>
                <th>Customer</th>
                <th>Service</th>
                <th>Date</th>
                <th>Time</th>
                <th>Status</th>
                <th>Created</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($bookings)): ?>
                <tr>
                    <td colspan="8" style="text-align: center;">No bookings found</td>
                </tr>
            <?php else: ?>
                <?php foreach ($bookings as $booking): ?>
                    <?php $service = MyBooking_Database::get_service($booking->service_id); ?>
                    <tr>
                        <td><?php echo $booking->id; ?></td>
                        <td>
                            <strong><?php echo esc_html($booking->customer_name); ?></strong><br>
                            <small><?php echo esc_html($booking->customer_email); ?></small>
                            <?php if ($booking->customer_phone): ?>
                                <br><small><?php echo esc_html($booking->customer_phone); ?></small>
                            <?php endif; ?>
                        </td>
                        <td><?php echo esc_html($service->name); ?></td>
                        <td><?php echo date('M j, Y', strtotime($booking->booking_date)); ?></td>
                        <td>
                            <?php echo date('g:i A', strtotime($booking->start_time)); ?> - 
                            <?php echo date('g:i A', strtotime($booking->end_time)); ?>
                        </td>
                        <td>
                            <span class="status-badge status-<?php echo $booking->status; ?>">
                                <?php echo ucfirst($booking->status); ?>
                            </span>
                        </td>
                        <td><?php echo date('M j, Y', strtotime($booking->created_at)); ?></td>
                        <td>
                            <a href="?page=mybooking-bookings&action=edit&id=<?php echo $booking->id; ?>" class="button button-small">
                                Edit
                            </a>
                            <a href="?page=mybooking-bookings&action=delete&id=<?php echo $booking->id; ?>&_wpnonce=<?php echo wp_create_nonce('delete_booking_' . $booking->id); ?>" 
                               class="button button-small" 
                               onclick="return confirm('Are you sure you want to delete this booking?');">
                                Delete
                            </a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<?php endif; ?>
