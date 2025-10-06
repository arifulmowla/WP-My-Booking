# 📅 Calendar Integration Guide

Complete guide to the calendar integration features in MyBooking plugin, including email buttons, web buttons, and troubleshooting.

---

## 📋 Table of Contents

- [Overview](#overview)
- [Supported Calendar Services](#supported-calendar-services)
- [Where Calendar Links Appear](#where-calendar-links-appear)
- [How It Works](#how-it-works)
- [Testing Guide](#testing-guide)
- [Troubleshooting](#troubleshooting)
- [Customization](#customization)
- [API Reference](#api-reference)

---

## Overview

MyBooking includes comprehensive calendar integration that allows customers to easily add their appointments to their preferred calendar application with a single click.

### Features
- ✅ **Three Calendar Options** - Google, Outlook, and iCal
- ✅ **Email Integration** - Buttons in confirmation and reminder emails
- ✅ **Web Integration** - Buttons on booking success page
- ✅ **Pre-filled Details** - All event information included
- ✅ **Secure Downloads** - Nonce-protected iCal files
- ✅ **Mobile Friendly** - Works on all devices

---

## Supported Calendar Services

### 1. **Google Calendar**
- Opens Google Calendar in a new tab
- Pre-fills event details
- Works on all devices with Google account
- Color: Blue (#4285f4)

### 2. **Outlook Calendar**
- Opens Outlook.com calendar
- Works with Microsoft accounts
- Compatible with Outlook.com and Office 365
- Color: Dark Blue (#0078d4)

### 3. **iCal/Apple Calendar**
- Downloads .ics file
- Works with:
  - Apple Calendar (macOS/iOS)
  - Outlook Desktop
  - Thunderbird
  - Any calendar app supporting iCal format
- Color: Green (#34c759)

## Email Templates with Calendar Links

### Confirmation Email
```
Subject: Booking Confirmation - [Service Name]

Body:
- Booking details
- Calendar buttons (Google, Outlook, iCal)
- Status information
```

### Reminder Email
```
Subject: Reminder: Upcoming Appointment - [Service Name]

Body:
- Time until appointment
- Appointment details
- Calendar buttons (Google, Outlook, iCal)
- Important instructions
```

## How It Works

### Technical Flow

1. **Email Generation:**
   ```php
   // In send_customer_confirmation()
   $google_link = MyBooking_Calendar::get_google_calendar_link($booking_id);
   $outlook_link = MyBooking_Calendar::get_outlook_calendar_link($booking_id);
   $ical_link = admin_url('admin-ajax.php?action=mybooking_download_ical&booking_id=' . $booking_id);
   ```

2. **Calendar Link Generation:**
   - **Google:** Uses Google Calendar API URL with query parameters
   - **Outlook:** Uses Outlook Live Calendar deeplink
   - **iCal:** Generates download link to AJAX handler

3. **iCal File Download:**
   - Secure with nonce verification
   - Downloads .ics file
   - Contains event details in standard iCalendar format

### Security

- ✅ **Nonce verification** for iCal downloads
- ✅ **Booking ID validation**
- ✅ **Time-limited tokens** (WordPress nonces expire after 24 hours)
- ✅ **No authentication required** (customer uses email link)

## Testing Calendar Links

### 1. Test Email Sending

**Step 1:** Create a test booking
```
1. Go to your booking form
2. Fill in details with your email
3. Submit booking
```

**Step 2:** Check your email
```
1. Open confirmation email
2. Verify all three calendar buttons appear
3. Check button styling and layout
```

### 2. Test Each Calendar Service

#### Google Calendar
```
1. Click "Google Calendar" button in email
2. Should open Google Calendar in new tab
3. Event details should be pre-filled:
   - Title: Service name
   - Date & Time: Correct booking time
   - Description: Notes
   - Location: Site name
4. Click "Save" to add to calendar
```

#### Outlook Calendar
```
1. Click "Outlook" button in email
2. Should open Outlook.com
3. May require Microsoft account login
4. Event details pre-filled
5. Click "Save" to add
```

#### iCal Download
```
1. Click "Download iCal" button
2. File should download: booking-[ID].ics
3. Double-click file to open
4. Should open in default calendar app
5. Add to calendar
```

### 3. Verify iCal File Contents

Open downloaded .ics file in text editor:
```ical
BEGIN:VCALENDAR
VERSION:2.0
PRODID:-//MyBooking//NONSGML Event Calendar//EN
METHOD:REQUEST
BEGIN:VEVENT
UID:[unique-id]@[your-domain]
DTSTART:20251007T140000
DTEND:20251007T143000
SUMMARY:Consultation
DESCRIPTION:Customer notes here
ORGANIZER:CN=YourSite:MAILTO:admin@yoursite.com
ATTENDEE:CN=Customer Name:MAILTO:customer@email.com
STATUS:CONFIRMED
BEGIN:VALARM
TRIGGER:-PT30M
ACTION:DISPLAY
DESCRIPTION:Reminder
END:VALARM
END:VEVENT
END:VCALENDAR
```

## Email HTML Structure

### Calendar Buttons Section
```html
<div style='margin: 20px 0; padding: 20px; background: #f9f9f9; border-radius: 8px;'>
    <h4 style='margin-top: 0; color: #2c3e50;'>📅 Add to Your Calendar:</h4>
    <p style='margin-bottom: 15px;'>Click a button below to add this appointment to your calendar:</p>
    <div style='text-align: center;'>
        <!-- Google Calendar Button -->
        <a href='[google-url]' style='display: inline-block; margin: 5px; padding: 12px 24px; 
            background: #4285f4; color: white; text-decoration: none; border-radius: 5px;'>
            📅 Google Calendar
        </a>
        
        <!-- Outlook Button -->
        <a href='[outlook-url]' style='display: inline-block; margin: 5px; padding: 12px 24px; 
            background: #0078d4; color: white; text-decoration: none; border-radius: 5px;'>
            📅 Outlook
        </a>
        
        <!-- iCal Download Button -->
        <a href='[ical-url]' style='display: inline-block; margin: 5px; padding: 12px 24px; 
            background: #34c759; color: white; text-decoration: none; border-radius: 5px;'>
            📅 Download iCal
        </a>
    </div>
</div>
```

## Troubleshooting

### Calendar Buttons Not Showing

**Check:**
1. ✅ Email template includes calendar data
2. ✅ Links are being generated in email methods
3. ✅ Check email HTML source for links

**Solution:**
```php
// Verify in class-mybooking-email.php
// send_customer_confirmation() should include:
'google_calendar_link' => $google_link,
'outlook_calendar_link' => $outlook_link,
'ical_link' => $ical_link
```

### iCal Download Not Working

**Symptoms:**
- 404 error
- Security check failed
- Empty file download

**Solutions:**

1. **404 Error:**
   ```php
   // Verify AJAX action is registered
   add_action('wp_ajax_mybooking_download_ical', array($this, 'download_ical'));
   add_action('wp_ajax_nopriv_mybooking_download_ical', array($this, 'download_ical'));
   ```

2. **Security Check Failed:**
   ```php
   // Check nonce generation matches verification
   // Generation: wp_create_nonce('download_ical_' . $booking_id)
   // Verification: wp_verify_nonce($token, 'download_ical_' . $booking_id)
   ```

3. **Empty File:**
   ```php
   // Check MyBooking_Calendar::generate_ical() returns data
   // Verify booking exists and has valid data
   ```

### Google/Outlook Links Not Working

**Google Calendar:**
- Ensure URL uses HTTPS
- Check date format: `Ymd\THis` (e.g., 20251007T140000)
- Verify all required parameters present

**Outlook Calendar:**
- Check date format: `Y-m-d\TH:i:s` (e.g., 2025-10-07T14:00:00)
- Ensure path parameter is correct
- Test with different browsers

### Email Client Issues

**Gmail:**
- May show "Display images" warning
- Buttons should still work
- Use "Safe mode" to test without images

**Outlook Desktop:**
- May block external images
- Links should still be clickable
- Test by right-clicking links

**Apple Mail:**
- Usually displays perfectly
- iCal button works best here
- Test on iOS and macOS

## Best Practices

### 1. Email Deliverability
```php
// Use proper headers
$headers = array('Content-Type: text/html; charset=UTF-8');

// Consider SMTP plugin for better delivery
// WP Mail SMTP, Easy WP SMTP, etc.
```

### 2. Link Validation
```php
// Always check booking exists before generating links
if (!$booking) {
    return false;
}

// Verify service data
$service = MyBooking_Database::get_service($booking->service_id);
```

### 3. Date/Time Format
```php
// Google: Ymd\THis (no separators)
$start = date('Ymd\THis', strtotime($booking->booking_date . ' ' . $booking->start_time));

// Outlook: Y-m-d\TH:i:s (with separators)
$start = date('Y-m-d\TH:i:s', strtotime($booking->booking_date . ' ' . $booking->start_time));
```

### 4. Button Styling
```css
/* Inline styles for email compatibility */
style='
    display: inline-block;
    margin: 5px;
    padding: 12px 24px;
    background: #4285f4;
    color: white;
    text-decoration: none;
    border-radius: 5px;
    font-weight: bold;
'
```

## Advanced Customization

### Add More Calendar Services

**Yahoo Calendar:**
```php
public static function get_yahoo_calendar_link($booking_id) {
    $booking = MyBooking_Database::get_booking($booking_id);
    $service = MyBooking_Database::get_service($booking->service_id);
    
    $params = array(
        'v' => 60,
        'title' => $service->name,
        'st' => date('Ymd\THis', strtotime($booking->booking_date . ' ' . $booking->start_time)),
        'et' => date('Ymd\THis', strtotime($booking->booking_date . ' ' . $booking->end_time)),
        'desc' => $booking->notes,
        'in_loc' => get_bloginfo('name')
    );
    
    return 'https://calendar.yahoo.com/?' . http_build_query($params);
}
```

### Customize iCal File

**Add more details:**
```php
// In MyBooking_Calendar::generate_ical()

// Add location
$ical .= "LOCATION:" . self::escape_string($location) . "\r\n";

// Add URL
$ical .= "URL:" . get_site_url() . "\r\n";

// Add categories
$ical .= "CATEGORIES:Appointment\r\n";

// Add priority
$ical .= "PRIORITY:5\r\n";
```

### Email Template Customization

**Change button colors:**
```php
// Edit in class-mybooking-email.php
// Google: #4285f4 (Blue)
// Outlook: #0078d4 (Dark Blue)
// iCal: #34c759 (Green)
```

**Add more information:**
```php
$calendar_buttons = "
    <div>
        <h4>Add to Your Calendar:</h4>
        <p>Choose your preferred calendar application:</p>
        <ul>
            <li>Google Calendar - Works on all devices</li>
            <li>Outlook - For Microsoft users</li>
            <li>Download iCal - For Apple Calendar, Outlook Desktop</li>
        </ul>
        [buttons]
    </div>
";
```

## API Reference

### MyBooking_Calendar Methods

```php
// Generate iCal file content
MyBooking_Calendar::generate_ical($booking_id);
// Returns: string (iCal format)

// Get Google Calendar link
MyBooking_Calendar::get_google_calendar_link($booking_id);
// Returns: string (URL)

// Get Outlook Calendar link
MyBooking_Calendar::get_outlook_calendar_link($booking_id);
// Returns: string (URL)

// Download iCal file (via AJAX)
MyBooking_Ajax::download_ical();
// Outputs: .ics file download
```

### Email Methods with Calendar

```php
// Send confirmation with calendar links
MyBooking_Email::send_booking_confirmation($booking_id);

// Send reminder with calendar links
MyBooking_Email::send_booking_reminder($booking_id);
```

## Testing Checklist

Before deployment:

- [ ] Test email sending
- [ ] Verify all three buttons appear
- [ ] Click Google Calendar button
- [ ] Click Outlook button
- [ ] Download and open iCal file
- [ ] Test on mobile device
- [ ] Test in different email clients (Gmail, Outlook, Apple Mail)
- [ ] Verify dates/times are correct
- [ ] Check event details in calendar
- [ ] Test with long service names
- [ ] Test with special characters in notes
- [ ] Verify security (nonce validation)

## Support

If calendar links aren't working:
1. Check WordPress debug log
2. Test email manually with "Send Test Email"
3. Verify booking data is complete
4. Check AJAX handler is registered
5. Test calendar generation functions individually

---

**Status:** ✅ Fully Implemented
**Last Updated:** October 6, 2025
