<?php
if (!defined('ABSPATH')) exit;

$user_id = get_current_user_id();
$bookings = MyBooking_Database::get_bookings(array(
    'user_id' => $user_id,
    'limit' => 50,
    'orderby' => 'booking_date',
    'order' => 'DESC'
));
?>

<div class="mybooking-my-bookings">
    <h3>My Bookings</h3>
    
    <?php if (empty($bookings)): ?>
        <p>You don't have any bookings yet.</p>
    <?php else: ?>
        <div class="mybooking-bookings-list">
            <?php foreach ($bookings as $booking): ?>
                <?php $service = MyBooking_Database::get_service($booking->service_id); ?>
                <div class="booking-card status-<?php echo $booking->status; ?>">
                    <div class="booking-header">
                        <h4><?php echo esc_html($service->name); ?></h4>
                        <span class="booking-status status-<?php echo $booking->status; ?>">
                            <?php echo ucfirst($booking->status); ?>
                        </span>
                    </div>
                    <div class="booking-details">
                        <p><strong>Date:</strong> <?php echo date('F j, Y', strtotime($booking->booking_date)); ?></p>
                        <p><strong>Time:</strong> <?php echo date('g:i A', strtotime($booking->start_time)); ?> - <?php echo date('g:i A', strtotime($booking->end_time)); ?></p>
                        <?php if ($booking->notes): ?>
                            <p><strong>Notes:</strong> <?php echo esc_html($booking->notes); ?></p>
                        <?php endif; ?>
                        <p class="booking-created">Booked on <?php echo date('M j, Y', strtotime($booking->created_at)); ?></p>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>
