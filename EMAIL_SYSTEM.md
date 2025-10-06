# MyBooking Email System Documentation

## Overview
The MyBooking plugin includes a comprehensive email notification system that automatically sends emails to both customers and administrators at various stages of the booking process.

## Email Types

### 1. Booking Confirmation
- **Sent to**: Customer and Admin
- **When**: Immediately after a booking is created
- **Contains**: Service details, date/time, booking status, customer information

### 2. Status Update Notifications
- **Sent to**: Customer
- **When**: Booking status changes (pending → approved, approved → cancelled, etc.)
- **Contains**: Updated status, booking details

### 3. Reminder Emails ⏰ (NEW)
- **Sent to**: Customer
- **When**: Configurable hours before the appointment (default: 24 hours)
- **Contains**: Upcoming appointment details, time until appointment
- **Automatic**: Runs hourly via WordPress cron job

### 4. Test Email
- **Sent to**: Any email address
- **When**: Manually triggered from settings page
- **Purpose**: Verify email configuration is working

## Configuration

### Basic Settings
Navigate to **MyBooking → Settings → Email Notifications**

- ✅ **Enable Email Notifications**: Master switch for all emails
- ✅ **Admin Notifications**: Notify admin when new booking is created
- ✅ **Customer Notifications**: Send confirmation to customers
- ⏰ **Reminder Hours Before**: Set how many hours before appointment to send reminder (0 to disable)

### Reminder System Settings
- **Default**: 24 hours before appointment
- **Range**: 0-168 hours (0-7 days)
- **Frequency**: Checked hourly by WordPress cron
- **Requirements**: Booking must be in "approved" status

## How It Works

### Booking Creation Flow
1. Customer submits booking form
2. Booking saved to database with `reminder_sent = 0`
3. If enabled, confirmation email sent to customer
4. If enabled, notification email sent to admin

### Reminder System Flow
1. WordPress cron runs hourly (`mybooking_send_reminders` hook)
2. System checks for approved bookings within the reminder window
3. Filters out bookings that already received reminders (`reminder_sent = 0`)
4. Sends reminder emails to qualifying bookings
5. Marks bookings as `reminder_sent = 1` to prevent duplicates

### Email Template Structure
All emails use HTML templates with:
- Site branding header
- Formatted content area
- Booking details in styled info boxes
- Footer with site links
- Responsive design

## Database Schema

### Bookings Table Addition
```sql
reminder_sent tinyint(1) DEFAULT 0
```
- Tracks whether reminder email has been sent
- Prevents duplicate reminders
- Indexed for query performance

### Settings Table
```
reminder_hours_before: Number of hours before appointment to send reminder
email_notifications_enabled: Master switch
admin_email_on_booking: Admin notification toggle
customer_email_on_booking: Customer confirmation toggle
```

## Testing Email System

### Test Email Feature
1. Go to **MyBooking → Settings**
2. Scroll to **Email Testing** section
3. Enter test email address (defaults to admin email)
4. Click **Send Test Email**
5. Check inbox for test message

### Manual Reminder Test
To manually trigger reminder processing:
```php
// In WordPress admin or via PHP
MyBooking_Email::process_reminders();
```

### Check Cron Status
```php
// Check if cron is scheduled
wp_next_scheduled('mybooking_send_reminders');

// Manually run cron (for testing)
do_action('mybooking_send_reminders');
```

## Troubleshooting

### Emails Not Sending
1. ✅ Check **Enable Email Notifications** is checked
2. ✅ Verify WordPress can send emails (use test email feature)
3. ✅ Check spam/junk folders
4. ✅ Verify `wp_mail()` is working on your server
5. ✅ Consider using SMTP plugin (WP Mail SMTP, Easy WP SMTP, etc.)

### Reminders Not Working
1. ✅ Check `reminder_hours_before` setting is > 0
2. ✅ Verify booking status is "approved"
3. ✅ Check cron is scheduled: `wp_next_scheduled('mybooking_send_reminders')`
4. ✅ Verify server cron or WordPress cron is running
5. ✅ Check `reminder_sent` column in database

### Email Goes to Spam
1. ✅ Use SMTP plugin instead of PHP mail()
2. ✅ Configure SPF, DKIM, and DMARC records
3. ✅ Use professional email service (SendGrid, Mailgun, etc.)
4. ✅ Ensure "From" address matches your domain

## WordPress Cron

### How It Works
- WordPress checks for scheduled tasks on page loads
- Not a true system cron (runs on visitor activity)
- For guaranteed execution, set up system cron to trigger `wp-cron.php`

### System Cron Setup (Recommended for Production)
```bash
# Add to server crontab
*/15 * * * * wget -q -O - https://yoursite.com/wp-cron.php?doing_wp_cron >/dev/null 2>&1
```

Then disable WordPress default cron in `wp-config.php`:
```php
define('DISABLE_WP_CRON', true);
```

## Email Customization

### Template Modification
Edit: `/includes/class-mybooking-email.php`

Modify the `get_email_template()` method to customize:
- HTML structure
- Styling (inline CSS)
- Content layout
- Branding colors

### Adding Custom Email Types
1. Add new case in `get_email_template()` switch statement
2. Create public static method (e.g., `send_custom_email()`)
3. Call where needed in booking flow

## API Reference

### MyBooking_Email Class Methods

#### `send_booking_confirmation($booking_id)`
Sends confirmation emails for a new booking
- **Returns**: `bool` - Success status

#### `send_booking_reminder($booking_id)`
Sends reminder email for upcoming appointment
- **Returns**: `bool` - Success status
- **Note**: Automatically marks reminder as sent

#### `send_status_update($booking_id, $new_status)`
Sends status change notification
- **Returns**: `bool` - Success status

#### `process_reminders()`
Processes all pending reminders (called by cron)
- **Returns**: `int` - Number of reminders sent

#### `send_test_email($to_email)`
Sends test email to verify configuration
- **Returns**: `bool` - Success status

## Best Practices

1. ✅ **Always test** email configuration before going live
2. ✅ **Use SMTP plugin** for reliable delivery
3. ✅ **Set appropriate reminder timing** (24 hours is good default)
4. ✅ **Monitor email logs** for delivery issues
5. ✅ **Keep templates professional** and on-brand
6. ✅ **Include unsubscribe option** if sending marketing emails
7. ✅ **Test on multiple email clients** (Gmail, Outlook, etc.)

## Future Enhancements

Potential additions:
- Multiple reminder emails (e.g., 24h and 2h before)
- SMS notifications integration
- Email queue system for bulk sending
- Email open/click tracking
- Customer email preferences
- Email template editor in admin
- Multi-language email templates
