# 🚀 Installation & Setup Guide

Complete installation instructions for the MyBooking WordPress plugin.

---

## 📋 Requirements

Before installing, ensure your system meets these requirements:

### Minimum Requirements
- **WordPress:** 5.0 or higher
- **PHP:** 7.2 or higher
- **MySQL:** 5.6 or higher
- **Browser:** Any modern browser with JavaScript enabled

### Recommended Requirements
- **WordPress:** 6.0 or higher
- **PHP:** 8.0 or higher
- **MySQL:** 8.0 or higher
- **SSL Certificate:** For secure bookings
- **SMTP Plugin:** For reliable email delivery

---

## 📥 Installation Methods

### Method 1: WordPress Admin (Recommended)

**From WordPress.org (when approved):**

1. Log in to your WordPress admin dashboard
2. Go to **Plugins** → **Add New**
3. Search for "MyBooking"
4. Click **Install Now**
5. Click **Activate**
6. You'll see "MyBooking" in your admin menu

**From ZIP file:**

1. Download the plugin ZIP file
2. Go to **Plugins** → **Add New** → **Upload Plugin**
3. Click **Choose File** and select the ZIP
4. Click **Install Now**
5. Click **Activate Plugin**

### Method 2: FTP Upload

1. Download and extract the ZIP file
2. Connect to your server via FTP
3. Navigate to `/wp-content/plugins/`
4. Upload the extracted `MyBooking` folder
5. Go to **Plugins** in WordPress admin
6. Find "MyBooking" and click **Activate**

### Method 3: WP-CLI

```bash
# Install from WordPress.org (when available)
wp plugin install mybooking --activate

# Or install from ZIP file
wp plugin install /path/to/mybooking.zip --activate
```

---

## ✅ Post-Installation Checklist

### 1. Verify Installation

After activation, check:
- [ ] "MyBooking" menu appears in WordPress admin
- [ ] No error messages displayed
- [ ] Dashboard widget appears on main dashboard

### 2. Database Tables Created

The plugin creates 5 tables:
- [ ] `wp_mybooking_bookings`
- [ ] `wp_mybooking_services`
- [ ] `wp_mybooking_availability`
- [ ] `wp_mybooking_availability_exceptions`
- [ ] `wp_mybooking_settings`

**To verify (optional):**
```sql
SHOW TABLES LIKE 'wp_mybooking_%';
```

### 3. Default Settings Applied

Check **MyBooking** → **Settings** for:
- [ ] Time slot interval: 30 minutes
- [ ] Minimum notice: 2 hours
- [ ] Maximum advance: 30 days
- [ ] Email notifications: Enabled
- [ ] Reminder hours: 24 hours

### 4. Default Service Created

Check **MyBooking** → **Services**:
- [ ] "General Consultation" service exists
- [ ] Duration: 30 minutes
- [ ] Price: $0.00

---

## ⚙️ Initial Configuration

### Step 1: Configure General Settings (5 minutes)

1. Go to **MyBooking** → **Settings**

2. **Booking Settings:**
   - Time slot interval: Choose 15, 30, or 60 minutes
   - Minimum booking notice: Set hours in advance (e.g., 2)
   - Maximum booking advance: Set days ahead (e.g., 30)
   - Default booking status: Choose "Pending" or "Approved"

3. **Email Notifications:**
   - ✅ Enable email notifications
   - ✅ Admin email on booking (get notified)
   - ✅ Customer email on booking (send confirmation)
   - Set reminder hours before (e.g., 24)

4. **Click "Save Settings"**

### Step 2: Test Email Configuration (2 minutes)

1. Scroll to **Email Testing** section
2. Enter your email address
3. Click **Send Test Email**
4. Check your inbox (and spam folder)
5. Verify email arrives correctly

**If email doesn't arrive:**
- Install **WP Mail SMTP** plugin
- Configure with your email provider
- Test again

### Step 3: Set Your Availability (10 minutes)

1. Go to **MyBooking** → **Availability**

2. **Weekly Schedule:**
   - Check each day you're available
   - Set start and end times
   - Add multiple slots if needed (for lunch breaks)
   - OR use "Quick Set" buttons for common schedules

3. **Add Holidays (Optional):**
   - Click **Add Exception**
   - Choose date
   - Select "Unavailable"
   - Add reason (e.g., "Christmas")
   - Save exception

4. **Click "Save Availability Schedule"**

### Step 4: Create Your Services (5 minutes)

1. Go to **MyBooking** → **Services**

2. Click **Add New** (or edit default service)

3. Fill in:
   - **Service Name:** e.g., "30-Minute Consultation"
   - **Description:** Brief description of service
   - **Duration:** In minutes (e.g., 30)
   - **Price:** Optional (e.g., 50.00)
   - **Color:** Pick a color for calendar display
   - **Active:** ✅ Checked

4. Click **Save Service**

5. Repeat for additional services

### Step 5: Add Booking Form to Page (3 minutes)

1. Create a new page or edit existing:
   - Go to **Pages** → **Add New**
   - Give it a title (e.g., "Book an Appointment")

2. Add the shortcode:
   ```
   [mybooking_form]
   ```

3. **Publish** the page

4. Visit the page to see your booking form

---

## 🧪 Testing Your Setup

### Test 1: Make a Test Booking

1. Visit your booking form page
2. Select a service
3. Choose a date (should see color-coded availability)
4. Pick a time slot
5. Fill in details with YOUR email
6. Submit booking

**Expected results:**
- ✅ Success page with calendar buttons
- ✅ Confirmation email received
- ✅ Booking appears in admin (MyBooking → Bookings)

### Test 2: Test Calendar Integration

On the success page:
1. Click **Google Calendar** button
   - Should open Google Calendar with event details
2. Click **Outlook** button
   - Should open Outlook.com calendar
3. Click **Download iCal** button
   - Should download .ics file

**In your confirmation email:**
- Verify same 3 buttons appear
- Test each button works

### Test 3: Test Availability

1. Try booking outside business hours
   - Should show error message
2. Try booking on an exception date
   - Should show as unavailable
3. Try booking a past date
   - Should be grayed out/disabled

### Test 4: Test Admin Functions

1. Go to **MyBooking** → **Bookings**
2. Find your test booking
3. Click **Edit**
4. Change status to "Approved"
5. Check your email for status update

---

## 🔌 Recommended Plugins

### Essential
- **WP Mail SMTP** - For reliable email delivery
  - Install and configure with Gmail/SendGrid/Mailgun
  - Test thoroughly before going live

### Optional but Useful
- **WP Crontrol** - Monitor and manage WordPress cron jobs
  - Verify reminder cron is scheduled
  - Manually trigger crons for testing
- **Query Monitor** - Debug tool for development
  - Check database queries
  - Monitor AJAX requests

---

## 🎨 Customization Options

### Change Colors

Edit `/public/css/mybooking-public.css`:
```css
/* Primary color */
.mybooking-btn {
    background: #3498db; /* Change this */
}

/* Available dates */
.calendar-day.available {
    background: #d4edda; /* Change this */
}
```

### Modify Email Templates

Edit `/includes/class-mybooking-email.php`:
- Find `get_email_template()` method
- Modify HTML in switch cases
- Keep inline CSS for email compatibility

### Add Custom CSS

Go to **Appearance** → **Customize** → **Additional CSS**:
```css
/* Example: Make form wider */
.mybooking-form-wrapper {
    max-width: 800px;
    margin: 0 auto;
}
```

---

## 🔄 Upgrade from Older Versions

### From Pre-1.0 Version

1. **Backup first!**
   - Backup database
   - Backup plugin files

2. **Deactivate plugin**
3. **Upload new version**
4. **Activate plugin**
   - Database migration runs automatically
   - New `reminder_sent` column added

5. **Check settings**
   - New "Reminder hours" setting added
   - Default: 24 hours

6. **Test functionality**
   - Make a test booking
   - Send test email
   - Verify reminders work

---

## 🗑️ Uninstallation

### Complete Removal

1. **Deactivate Plugin**
   - Go to **Plugins**
   - Find "MyBooking"
   - Click **Deactivate**

2. **Delete Plugin**
   - Click **Delete**
   - Confirms deletion

**This will:**
- ✅ Remove all plugin files
- ✅ Delete all database tables
- ✅ Remove all settings
- ✅ Clear WordPress cron jobs
- ⚠️ **Delete ALL booking data** (not recoverable)

### Keep Data (Temporary Deactivation)

Just deactivate without deleting:
- Plugin files remain
- Database tables remain
- All data preserved
- Can reactivate anytime

---

## 🆘 Troubleshooting Installation

### Plugin Won't Activate

**Check PHP version:**
```php
<?php echo phpversion(); ?>
```
Must be 7.2 or higher.

**Check error log:**
- Enable `WP_DEBUG` in `wp-config.php`
- Check `/wp-content/debug.log`

**Common causes:**
- PHP version too old
- Missing PHP extensions
- File permission issues

### Database Tables Not Created

**Manual check:**
```sql
SHOW TABLES LIKE 'wp_mybooking_%';
```

**If missing, deactivate and reactivate plugin**

**Check database permissions:**
- User needs CREATE TABLE privilege

### White Screen After Activation

**Check for errors:**
1. Enable debug mode
2. Check error log
3. Look for PHP fatal errors

**Common causes:**
- Memory limit too low (increase in wp-config.php)
- Plugin conflict
- Theme compatibility issue

### Menu Not Appearing

**Check user role:**
- Must have `manage_options` capability
- Usually Administrator role

**Check for plugin conflicts:**
- Deactivate other plugins
- Reactivate one by one

---

## 📞 Post-Installation Support

### Getting Help

1. **Read Documentation**
   - [QUICK_START.md](QUICK_START.md)
   - [DOCUMENTATION_INDEX.md](DOCUMENTATION_INDEX.md)

2. **Check Common Issues**
   - Email problems → [EMAIL_SYSTEM.md](EMAIL_SYSTEM.md)
   - Availability issues → [AVAILABILITY_GUIDE.md](AVAILABILITY_GUIDE.md)

3. **Enable Debug Mode**
   ```php
   define('WP_DEBUG', true);
   define('WP_DEBUG_LOG', true);
   define('WP_DEBUG_DISPLAY', false);
   ```

4. **Test Each Feature**
   - Use built-in test tools
   - Try different scenarios
   - Check browser console for JS errors

---

## ✨ Next Steps

After successful installation:

1. **Read:** [QUICK_START.md](QUICK_START.md) for 5-minute setup
2. **Configure:** Set up your complete availability
3. **Customize:** Add your services
4. **Test:** Make test bookings
5. **Launch:** Share booking page with customers!

---

**Installation Guide Version:** 1.0.0  
**Last Updated:** October 6, 2025  
**Plugin Version:** 1.0.0

---

Need help? Check [DOCUMENTATION_INDEX.md](DOCUMENTATION_INDEX.md) for complete guide listing.
