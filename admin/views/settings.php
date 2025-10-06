<?php
if (!defined('ABSPATH')) exit;

// Handle form submission
if (isset($_POST['mybooking_save_settings']) && check_admin_referer('mybooking_save_settings')) {
    $settings = array(
        'time_slot_interval' => intval($_POST['time_slot_interval']),
        'min_booking_notice' => intval($_POST['min_booking_notice']),
        'max_booking_advance' => intval($_POST['max_booking_advance']),
        'email_notifications_enabled' => isset($_POST['email_notifications_enabled']) ? '1' : '0',
        'admin_email_on_booking' => isset($_POST['admin_email_on_booking']) ? '1' : '0',
        'customer_email_on_booking' => isset($_POST['customer_email_on_booking']) ? '1' : '0',
        'reminder_hours_before' => intval($_POST['reminder_hours_before']),
        'calendar_sync_enabled' => isset($_POST['calendar_sync_enabled']) ? '1' : '0',
        'default_booking_status' => sanitize_text_field($_POST['default_booking_status']),
        'currency' => sanitize_text_field($_POST['currency'])
    );
    
    foreach ($settings as $key => $value) {
        MyBooking_Database::update_setting($key, $value);
    }
    
    echo '<div class="notice notice-success"><p>Settings saved successfully!</p></div>';
}

// Handle test email
if (isset($_POST['mybooking_test_email']) && check_admin_referer('mybooking_test_email')) {
    $test_email = sanitize_email($_POST['test_email_address']);
    if ($test_email && MyBooking_Email::send_test_email($test_email)) {
        echo '<div class="notice notice-success"><p>Test email sent successfully to ' . esc_html($test_email) . '!</p></div>';
    } else {
        echo '<div class="notice notice-error"><p>Failed to send test email. Please check your email configuration.</p></div>';
    }
}

// Handle manual reminder trigger
if (isset($_POST['mybooking_send_reminders_now']) && check_admin_referer('mybooking_send_reminders_now')) {
    $sent_count = MyBooking_Email::process_reminders();
    if ($sent_count > 0) {
        echo '<div class="notice notice-success"><p>' . $sent_count . ' reminder email(s) sent successfully!</p></div>';
    } else {
        echo '<div class="notice notice-info"><p>No reminders to send at this time. Either no bookings are due for reminders or all reminders have already been sent.</p></div>';
    }
}

// Get current settings
$settings = array(
    'time_slot_interval' => MyBooking_Database::get_setting('time_slot_interval') ?: '30',
    'min_booking_notice' => MyBooking_Database::get_setting('min_booking_notice') ?: '2',
    'max_booking_advance' => MyBooking_Database::get_setting('max_booking_advance') ?: '30',
    'email_notifications_enabled' => MyBooking_Database::get_setting('email_notifications_enabled') ?: '1',
    'admin_email_on_booking' => MyBooking_Database::get_setting('admin_email_on_booking') ?: '1',
    'customer_email_on_booking' => MyBooking_Database::get_setting('customer_email_on_booking') ?: '1',
    'reminder_hours_before' => MyBooking_Database::get_setting('reminder_hours_before') ?: '24',
    'calendar_sync_enabled' => MyBooking_Database::get_setting('calendar_sync_enabled') ?: '1',
    'default_booking_status' => MyBooking_Database::get_setting('default_booking_status') ?: 'pending',
    'currency' => MyBooking_Database::get_setting('currency') ?: 'USD'
);
?>

<div class="wrap">
    <h1>MyBooking Settings</h1>
    
    <form method="post" action="">
        <?php wp_nonce_field('mybooking_save_settings'); ?>
        
        <h2 class="title">Booking Settings</h2>
        <table class="form-table">
            <tr>
                <th><label for="time_slot_interval">Time Slot Interval (minutes)</label></th>
                <td>
                    <select name="time_slot_interval" id="time_slot_interval">
                        <option value="15" <?php selected($settings['time_slot_interval'], '15'); ?>>15 minutes</option>
                        <option value="30" <?php selected($settings['time_slot_interval'], '30'); ?>>30 minutes</option>
                        <option value="60" <?php selected($settings['time_slot_interval'], '60'); ?>>60 minutes</option>
                    </select>
                    <p class="description">The interval between available booking slots</p>
                </td>
            </tr>
            <tr>
                <th><label for="min_booking_notice">Minimum Booking Notice (hours)</label></th>
                <td>
                    <input type="number" name="min_booking_notice" id="min_booking_notice" value="<?php echo esc_attr($settings['min_booking_notice']); ?>" class="small-text" min="0">
                    <p class="description">Minimum hours in advance required for bookings</p>
                </td>
            </tr>
            <tr>
                <th><label for="max_booking_advance">Maximum Booking Advance (days)</label></th>
                <td>
                    <input type="number" name="max_booking_advance" id="max_booking_advance" value="<?php echo esc_attr($settings['max_booking_advance']); ?>" class="small-text" min="1">
                    <p class="description">Maximum days in advance customers can book</p>
                </td>
            </tr>
            <tr>
                <th><label for="default_booking_status">Default Booking Status</label></th>
                <td>
                    <select name="default_booking_status" id="default_booking_status">
                        <option value="pending" <?php selected($settings['default_booking_status'], 'pending'); ?>>Pending (Requires Approval)</option>
                        <option value="approved" <?php selected($settings['default_booking_status'], 'approved'); ?>>Approved (Auto-Confirm)</option>
                    </select>
                </td>
            </tr>
            <tr>
                <th><label for="currency">Currency</label></th>
                <td>
                    <input type="text" name="currency" id="currency" value="<?php echo esc_attr($settings['currency']); ?>" class="regular-text">
                </td>
            </tr>
        </table>
        
        <h2 class="title">Email Notifications</h2>
        <table class="form-table">
            <tr>
                <th>Enable Email Notifications</th>
                <td>
                    <label>
                        <input type="checkbox" name="email_notifications_enabled" value="1" <?php checked($settings['email_notifications_enabled'], '1'); ?>>
                        Send email notifications for bookings
                    </label>
                </td>
            </tr>
            <tr>
                <th>Admin Notifications</th>
                <td>
                    <label>
                        <input type="checkbox" name="admin_email_on_booking" value="1" <?php checked($settings['admin_email_on_booking'], '1'); ?>>
                        Send email to admin when a new booking is created
                    </label>
                </td>
            </tr>
            <tr>
                <th>Customer Notifications</th>
                <td>
                    <label>
                        <input type="checkbox" name="customer_email_on_booking" value="1" <?php checked($settings['customer_email_on_booking'], '1'); ?>>
                        Send confirmation email to customers
                    </label>
                </td>
            </tr>
            <tr>
                <th><label for="reminder_hours_before">Reminder Email (hours before)</label></th>
                <td>
                    <input type="number" name="reminder_hours_before" id="reminder_hours_before" value="<?php echo esc_attr($settings['reminder_hours_before']); ?>" class="small-text" min="0" max="168">
                    <p class="description">Send reminder email X hours before appointment (0 to disable, max 168 hours/7 days). A cron job runs hourly to send reminders.</p>
                </td>
            </tr>
        </table>
        
        <h2 class="title">Email Testing</h2>
        <table class="form-table">
            <tr>
                <th><label for="test_email_address">Test Email Configuration</label></th>
                <td>
                    <form method="post" action="" style="display: inline-block;">
                        <?php wp_nonce_field('mybooking_test_email'); ?>
                        <input type="email" name="test_email_address" id="test_email_address" value="<?php echo esc_attr(get_option('admin_email')); ?>" class="regular-text" required>
                        <input type="submit" name="mybooking_test_email" class="button" value="Send Test Email">
                        <p class="description">Send a test email to verify your email configuration is working</p>
                    </form>
                </td>
            </tr>
            <tr>
                <th><label>Send Reminders Manually</label></th>
                <td>
                    <form method="post" action="" style="display: inline-block;">
                        <?php wp_nonce_field('mybooking_send_reminders_now'); ?>
                        <input type="submit" name="mybooking_send_reminders_now" class="button" value="Send Reminders Now">
                        <p class="description">Manually trigger the reminder email process (normally runs hourly via cron)</p>
                    </form>
                </td>
            </tr>
        </table>
        
        <h2 class="title">Calendar Integration</h2>
        <table class="form-table">
            <tr>
                <th>Calendar Synchronization</th>
                <td>
                    <label>
                        <input type="checkbox" name="calendar_sync_enabled" value="1" <?php checked($settings['calendar_sync_enabled'], '1'); ?>>
                        Enable calendar sync features (iCal, Google Calendar, Outlook)
                    </label>
                    <p class="description">Allows customers to add bookings to their calendars</p>
                </td>
            </tr>
        </table>
        
        <p class="submit">
            <input type="submit" name="mybooking_save_settings" class="button button-primary" value="Save Settings">
        </p>
    </form>
    
    <hr>
    
    <h2>Shortcodes</h2>
    <p>Use these shortcodes to display booking functionality on your pages:</p>
    <table class="widefat">
        <thead>
            <tr>
                <th>Shortcode</th>
                <th>Description</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td><code>[mybooking_form]</code></td>
                <td>Display the booking form</td>
            </tr>
            <tr>
                <td><code>[mybooking_calendar]</code></td>
                <td>Display a calendar view of bookings</td>
            </tr>
            <tr>
                <td><code>[mybooking_my_bookings]</code></td>
                <td>Display user's bookings (requires login)</td>
            </tr>
            <tr>
                <td><code>[mybooking_availability]</code></td>
                <td>Display availability schedule widget with current status</td>
            </tr>
        </tbody>
    </table>
</div>
