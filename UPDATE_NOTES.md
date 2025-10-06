# MyBooking Plugin - Update Notes

## Latest Updates

### ✨ New Feature: Automated Email Reminders (v1.0.0)

#### What's New
- **Automated reminder emails** sent to customers before their appointments
- **Configurable timing** - set how many hours before appointment to send reminder (default: 24 hours)
- **WordPress cron integration** - automatically processes reminders every hour
- **Test email functionality** - verify your email configuration is working
- **Manual reminder trigger** - send reminders immediately without waiting for cron

#### Database Changes
- Added `reminder_sent` column to `wp_mybooking_bookings` table
- Automatic migration for existing installations
- New setting: `reminder_hours_before` (default: 24)

#### How to Use

1. **Configure Reminders**
   - Go to **MyBooking → Settings**
   - Scroll to **Email Notifications** section
   - Set **Reminder Email (hours before)** to desired value
   - Set to `0` to disable reminders
   - Click **Save Settings**

2. **Test Email System**
   - Scroll to **Email Testing** section
   - Enter your email address
   - Click **Send Test Email**
   - Check your inbox (and spam folder)

3. **Manual Reminder Processing**
   - Click **Send Reminders Now** button
   - View success message showing how many reminders were sent

#### Technical Details

**Cron Job**
- Hook: `mybooking_send_reminders`
- Frequency: Hourly
- Auto-scheduled on plugin activation
- Auto-cleared on plugin deactivation

**Reminder Logic**
- Only sends to **approved** bookings
- Checks bookings within the configured time window
- Prevents duplicate reminders with `reminder_sent` flag
- Calculates and displays hours until appointment

**Email Template**
- Professional HTML design
- Shows time until appointment
- Includes all booking details
- Matches other plugin emails for consistency

#### Upgrade Instructions

**From Previous Version:**
1. **Deactivate** the plugin
2. **Reactivate** the plugin (triggers database update)
3. Go to **Settings** to configure reminder timing
4. Test with **Send Test Email** button

**Fresh Installation:**
- No action needed, reminder system is active by default

#### Troubleshooting

**Reminders Not Sending?**
1. ✅ Check reminder hours is > 0 in settings
2. ✅ Verify bookings are in "approved" status
3. ✅ Ensure WordPress cron is running
4. ✅ Use "Send Reminders Now" to test manually
5. ✅ Check email configuration with test email feature

**Email Configuration Issues?**
1. ✅ Install SMTP plugin (recommended: WP Mail SMTP)
2. ✅ Configure proper email credentials
3. ✅ Check spam/junk folders
4. ✅ Verify server allows email sending

#### Settings Summary

| Setting | Default | Description |
|---------|---------|-------------|
| `reminder_hours_before` | 24 | Hours before appointment to send reminder |
| `email_notifications_enabled` | 1 | Master email toggle |
| `admin_email_on_booking` | 1 | Notify admin on new booking |
| `customer_email_on_booking` | 1 | Send confirmation to customer |

#### File Changes

**Modified Files:**
- `/includes/class-mybooking-email.php` - Added reminder processing
- `/includes/class-mybooking-activator.php` - Added reminder_sent column
- `/admin/views/settings.php` - Added reminder settings UI
- `/my_booking.php` - Added cron scheduling

**New Files:**
- `/EMAIL_SYSTEM.md` - Complete email system documentation

#### API Reference

```php
// Send reminder for specific booking
MyBooking_Email::send_booking_reminder($booking_id);

// Process all pending reminders (cron runs this)
MyBooking_Email::process_reminders();

// Send test email
MyBooking_Email::send_test_email($email_address);

// Check cron status
wp_next_scheduled('mybooking_send_reminders');

// Manually trigger cron
do_action('mybooking_send_reminders');
```

#### Future Enhancements
- Multiple reminder emails (e.g., 24h and 2h before)
- SMS reminder integration
- Email preference management
- Custom reminder templates per service
- Email analytics and tracking

---

### 📅 Custom Calendar Interface (v1.0.0)

#### What's New
- **Visual calendar picker** replacing native date input
- **Color-coded dates** showing availability at a glance
- **Month navigation** to browse available dates
- **Real-time availability checking** via AJAX
- **Legend** showing what each color means

#### Features
- 🟢 **Green** = Available dates
- 🔴 **Red with strikethrough** = Unavailable dates
- 🔵 **Blue** = Selected date
- 🟡 **Orange border** = Today's date
- ⚪ **Gray** = Past dates (disabled)

#### Technical Details
- Custom JavaScript calendar renderer
- AJAX integration for availability checking
- Responsive grid layout
- Accessible keyboard navigation
- No external dependencies

#### Files Changed
- `/public/templates/booking-form.php` - New calendar HTML
- `/public/css/mybooking-public.css` - Calendar styling
- `/public/js/mybooking-public.js` - Calendar functionality

---

### 🔒 Availability Enforcement (v1.0.0)

#### What's New
- **Server-side validation** prevents bookings outside business hours
- **Client-side checking** before showing time slots
- **Visual feedback** for date selection
- **Error messages** explaining why dates are unavailable

#### How It Works
1. User selects date
2. AJAX checks availability against schedule
3. Visual feedback (green/red) applied
4. Time slots only shown for available dates
5. Server validates before creating booking

#### Security
- ✅ Nonce verification on all AJAX calls
- ✅ Server-side validation (not just client-side)
- ✅ Business hours checking
- ✅ Exception date checking
- ✅ Past date prevention

---

## Installation & Activation

### First Time Setup
1. Upload plugin to `/wp-content/plugins/MyBooking/`
2. Activate via WordPress admin
3. Database tables created automatically
4. Cron jobs scheduled automatically
5. Default settings applied

### Configuration Steps
1. **Set Availability** (MyBooking → Availability)
   - Configure weekly schedule
   - Add exceptions/holidays
   
2. **Configure Services** (MyBooking → Services)
   - Add your services
   - Set duration and pricing
   
3. **Email Settings** (MyBooking → Settings)
   - Enable notifications
   - Set reminder timing
   - Test email configuration
   
4. **Add to Pages**
   - Create page for booking form
   - Add shortcode: `[mybooking_form]`
   - Publish page

### System Requirements
- WordPress 5.0 or higher
- PHP 7.2 or higher
- MySQL 5.6 or higher
- WordPress cron enabled (or system cron)

### Recommended Plugins
- **WP Mail SMTP** - For reliable email delivery
- **WP Crontrol** - To manage and monitor cron jobs
- **Query Monitor** - For debugging (development)

---

## Support & Documentation

### Documentation Files
- `README.md` - Plugin overview and features
- `QUICK_START.md` - Getting started guide
- `AVAILABILITY_GUIDE.md` - Availability system guide
- `EMAIL_SYSTEM.md` - Email system documentation
- `UPDATE_NOTES.md` - This file

### Common Issues

**Q: Emails not being received?**
A: Install WP Mail SMTP plugin and configure SMTP settings

**Q: Reminders not sending?**
A: Check cron is running, bookings are approved, and reminder_hours_before > 0

**Q: Calendar not showing availability colors?**
A: Clear browser cache, check JavaScript console for errors

**Q: Can't book available dates?**
A: Verify availability schedule is set up in Availability page

### Getting Help
1. Check documentation files
2. Review email system settings
3. Test with "Send Test Email" button
4. Check WordPress error logs
5. Use "Send Reminders Now" to test manually

---

## Version History

### v1.0.0 (Current)
- ✅ Complete booking system
- ✅ Visual calendar interface
- ✅ Availability management
- ✅ Email notifications
- ✅ Automated reminders
- ✅ Calendar sync (iCal, Google, Outlook)
- ✅ Dashboard widgets
- ✅ Comprehensive documentation

---

*Last Updated: October 6, 2025*
