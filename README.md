# MyBooking - Advanced Booking & Scheduling Plugin

[![Version](https://img.shields.io/badge/version-1.0.0-blue.svg)](https://github.com/yourusername/mybooking)
[![WordPress](https://img.shields.io/badge/wordpress-5.0%2B-blue.svg)](https://wordpress.org/)
[![License](https://img.shields.io/badge/license-GPL--2.0%2B-green.svg)](LICENSE)

A comprehensive WordPress booking and scheduling plugin with premium features including automated email notifications, calendar synchronization, visual availability management, and a clean, modern interface.

---

## 📋 Table of Contents

- [Features](#-features)
- [Installation](#-installation)
- [Quick Start](#-quick-start)
- [Shortcodes](#-shortcodes)
- [Documentation](#-documentation)
- [Screenshots](#-screenshots)
- [Support](#-support)
- [License](#-license)

---

## ✨ Features

### 🎯 Core Booking System
- ✅ **Multi-Service Support** - Create unlimited services with custom durations and pricing
- ✅ **Smart Time Slots** - Automatic generation with conflict prevention
- ✅ **Visual Calendar** - Color-coded date picker showing availability at a glance
- ✅ **Booking Status Management** - Pending, Approved, Cancelled, Rejected, Completed
- ✅ **Responsive Design** - Works perfectly on desktop, tablet, and mobile

### 📧 Email System
- ✅ **Customer Confirmations** - Instant booking confirmation emails
- ✅ **Admin Notifications** - Real-time alerts for new bookings
- ✅ **Automated Reminders** - Send reminders X hours before appointments
- ✅ **Status Updates** - Automatic notifications on status changes
- ✅ **Beautiful Templates** - Professional HTML email design
- ✅ **Add to Calendar** - Google, Outlook, and iCal buttons in emails
- ✅ **Test Email** - Built-in email testing tool

### 📅 Calendar Integration
- ✅ **Google Calendar** - One-click add to Google Calendar
- ✅ **Outlook Integration** - Direct Outlook calendar integration
- ✅ **iCal Download** - Download .ics files for any calendar app
- ✅ **Calendar Links** - Available in emails AND web confirmation page
- ✅ **30-min Reminders** - Built-in calendar reminders

### ⏰ Availability Management
- ✅ **Weekly Schedules** - Set different hours for each day
- ✅ **Multiple Time Slots** - Add multiple sessions per day
- ✅ **Schedule Exceptions** - Handle holidays and special dates
- ✅ **Exception Types** - Unavailable or Custom Hours
- ✅ **Quick Set Templates** - Weekdays 9-5, Weekend hours, etc.
- ✅ **Live Status Widget** - Show current open/closed status
- ✅ **Visual Calendar** - See availability at a glance
- ✅ **Automatic Enforcement** - Blocks bookings outside business hours

### 🎨 Admin Dashboard
- ✅ **Statistics Overview** - Total, pending, and today's bookings
- ✅ **Booking Management** - View, edit, approve, reject bookings
- ✅ **Service Manager** - Colors, duration, pricing
- ✅ **Dashboard Widgets** - Availability status, upcoming bookings
- ✅ **Settings Panel** - Complete customization control

### 🔧 Advanced Features
- ✅ **Configurable Intervals** - 15, 30, or 60-minute slots
- ✅ **Booking Windows** - Min notice & max advance settings
- ✅ **Auto-Approval** - Optional automatic approval
- ✅ **WordPress Cron** - Automated reminder processing
- ✅ **Security** - Nonces, capability checks, SQL injection prevention
- ✅ **Clean Uninstall** - Removes all data on uninstall

---

## 🚀 Installation

### Automatic Installation
1. Log in to your WordPress admin panel
2. Go to **Plugins** → **Add New**
3. Search for "MyBooking"
4. Click **Install Now** and then **Activate**

### Manual Installation
1. Download the plugin ZIP file
2. Go to **Plugins** → **Add New** → **Upload Plugin**
3. Choose the downloaded ZIP file
4. Click **Install Now** and then **Activate**

### FTP Installation
1. Extract the ZIP file
2. Upload the `MyBooking` folder to `/wp-content/plugins/`
3. Go to **Plugins** in WordPress admin
4. Activate **MyBooking**

---

## ⚡ Quick Start

### 1️⃣ Initial Setup (5 minutes)

**Step 1: Configure Settings**
- Go to **MyBooking** → **Settings**
- Set your time slot interval (15, 30, or 60 minutes)
- Configure email notifications
- Set reminder hours (default: 24 hours before)
- Test email configuration with "Send Test Email"

**Step 2: Set Your Availability**
- Go to **MyBooking** → **Availability**
- Check days you're available
- Set your working hours
- Use "Quick Set" for common schedules
- Add holidays/exceptions if needed

**Step 3: Create Services**
- Go to **MyBooking** → **Services**
- Click **Add New**
- Enter service name, duration, price
- Choose a color for calendar display
- Save service

**Step 4: Add Booking Form**
- Create a new page or edit existing
- Add shortcode: `[mybooking_form]`
- Publish the page

**Done! Your booking system is ready!** ✅

### 2️⃣ Testing Your Setup

1. Visit your booking form page
2. Select a service
3. Pick a date (see color-coded availability!)
4. Choose a time slot
5. Fill in details with your email
6. Submit booking
7. Check your email for confirmation
8. Click calendar buttons to test integration

---

## 📝 Shortcodes

### `[mybooking_form]`
**The Complete Booking Form**
```
[mybooking_form]
```
Displays the multi-step booking form with:
- Service selection with visual cards
- Visual calendar with availability indicators
- Time slot selection
- Customer information form
- Booking summary
- Add to Calendar buttons on success

### `[mybooking_calendar]`
**Calendar View of Bookings**
```
[mybooking_calendar]
```
Shows a calendar view of all bookings (requires user to be logged in as admin).

### `[mybooking_my_bookings]`
**Customer Booking History**
```
[mybooking_my_bookings]
```
Displays current user's bookings (requires user login).

### `[mybooking_availability]`
**Live Availability Widget**
```
[mybooking_availability]
```
Shows:
- Current open/closed status
- Today's schedule
- Next available time slot
- Weekly schedule

---

## 📚 Documentation

### Comprehensive Guides

- **[QUICK_START.md](QUICK_START.md)** - Get started in 5 minutes
- **[AVAILABILITY_GUIDE.md](AVAILABILITY_GUIDE.md)** - Complete availability system guide
- **[EMAIL_SYSTEM.md](EMAIL_SYSTEM.md)** - Email notifications and reminders
- **[CALENDAR_LINKS_GUIDE.md](CALENDAR_LINKS_GUIDE.md)** - Calendar integration details
- **[UPDATE_NOTES.md](UPDATE_NOTES.md)** - Latest updates and features

### Key Features Documentation

#### Visual Calendar Picker
The booking form features a custom calendar with:
- 🟢 **Green dates** = Available
- 🔴 **Red dates** = Unavailable/Holiday
- 🔵 **Blue date** = Selected
- 🟡 **Yellow border** = Today
- ⚪ **Gray dates** = Past dates (disabled)

#### Automated Email Reminders
- Runs hourly via WordPress cron
- Configurable timing (0-168 hours before)
- Only sends to approved bookings
- Prevents duplicate reminders
- Includes calendar buttons

#### Availability Enforcement
- Server-side validation (not just client-side)
- Checks weekly schedule
- Checks exceptions
- Prevents past bookings
- Clear error messages

---

## 🖼️ Screenshots

*(Add screenshots in `/assets/` folder for WordPress.org)*

1. **Booking Form** - Multi-step form with visual calendar
2. **Calendar View** - Color-coded availability
3. **Admin Dashboard** - Statistics and quick actions
4. **Availability Manager** - Weekly schedule and exceptions
5. **Email Template** - Professional confirmation email
6. **Success Page** - Calendar integration buttons

---

## 🔧 Technical Details

### System Requirements
- WordPress 5.0 or higher
- PHP 7.2 or higher
- MySQL 5.6 or higher
- Modern browser with JavaScript enabled

### Database Tables
The plugin creates 5 custom tables:
- `wp_mybooking_bookings` - Booking records
- `wp_mybooking_services` - Service definitions
- `wp_mybooking_availability` - Weekly schedules
- `wp_mybooking_availability_exceptions` - Holiday/special dates
- `wp_mybooking_settings` - Plugin configuration

### Security Features
- ✅ WordPress nonce verification
- ✅ Capability checks (`manage_options`)
- ✅ SQL injection prevention (prepared statements)
- ✅ Input sanitization (`sanitize_text_field`, `sanitize_email`)
- ✅ Output escaping (`esc_html`, `esc_attr`)
- ✅ XSS protection

### Performance
- Optimized database queries with indexes
- AJAX-powered interface (no page reloads)
- Minimal JavaScript dependencies
- Lazy loading of time slots
- Efficient cron processing

---

## 🆘 Support

### Getting Help

**Documentation:**
- Check the guides in `/docs/` folder
- Read `EMAIL_SYSTEM.md` for email issues
- See `AVAILABILITY_GUIDE.md` for scheduling help

**Common Issues:**
1. **Emails not sending?** → Install WP Mail SMTP plugin
2. **Reminders not working?** → Check WordPress cron is enabled
3. **Calendar buttons not working?** → Clear browser cache
4. **Dates not showing availability?** → Set up availability schedule

**Debug Mode:**
```php
// Add to wp-config.php for debugging
define('WP_DEBUG', true);
define('WP_DEBUG_LOG', true);
define('WP_DEBUG_DISPLAY', false);
```

### Troubleshooting

**Test Email Configuration:**
- Go to MyBooking → Settings
- Scroll to "Email Testing"
- Click "Send Test Email"
- Check inbox (and spam folder)

**Manual Reminder Test:**
- Go to MyBooking → Settings
- Click "Send Reminders Now"
- Check how many were sent

**Check Cron Status:**
```php
// In WordPress admin or via WP-CLI
wp_next_scheduled('mybooking_send_reminders');
```

---

## 🎯 Use Cases

Perfect for:
- 📅 Appointment booking (doctors, lawyers, consultants)
- 💇 Salon and spa reservations
- 🏋️ Gym and fitness class booking
- 🎓 Tutoring and coaching sessions
- 🔧 Service provider scheduling
- 📞 Call scheduling
- 🏢 Meeting room reservations
- 👨‍⚕️ Healthcare appointments
- Any time-based booking needs!

---

## 🗺️ Roadmap

### Planned for v1.1
- [ ] Payment integration (Stripe, PayPal)
- [ ] SMS notifications
- [ ] Multi-language support (i18n)
- [ ] Customer portal with booking history
- [ ] Advanced analytics dashboard

### Planned for v1.2
- [ ] Team member management (multi-user)
- [ ] Resource allocation
- [ ] Recurring bookings
- [ ] Waiting list management
- [ ] Google Calendar two-way sync

### Planned for v2.0
- [ ] Mobile app integration
- [ ] Advanced custom fields
- [ ] Deposit and cancellation fees
- [ ] Customer membership system
- [ ] API for third-party integrations

---

## 🤝 Contributing

We welcome contributions! If you'd like to contribute:

1. Fork the repository
2. Create a feature branch
3. Make your changes
4. Submit a pull request

Please follow WordPress coding standards and include documentation for new features.

---

## 📜 License

This plugin is licensed under GPL v2 or later.

```
MyBooking - Advanced Booking & Scheduling Plugin
Copyright (C) 2025

This program is free software: you can redistribute it and/or modify
it under the terms of the GNU General Public License as published by
the Free Software Foundation, either version 2 of the License, or
(at your option) any later version.

This program is distributed in the hope that it will be useful,
but WITHOUT ANY WARRANTY; without even the implied warranty of
MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE. See the
GNU General Public License for more details.
```

---

## 👨‍💻 Author

**Md Ariful Mowla**

---

## ⭐ Show Your Support

If you find this plugin helpful:
- ⭐ Star the repository
- 📝 Write a review on WordPress.org
- 🐛 Report bugs or suggest features
- 💬 Share with others who might need it

---

**Version:** 1.0.0  
**Requires:** WordPress 5.0+  
**Tested up to:** WordPress 6.6  
**PHP Version:** 7.2+  
**Last Updated:** October 6, 2025

---

Made with ❤️ for the WordPress community

## Features

### ✨ Core Features
- **Multi-Service Booking System** - Create and manage multiple services with custom durations and pricing
- **Smart Time Slot Management** - Automatic time slot generation with conflict prevention
- **Booking Status Management** - Pending, Approved, Cancelled, Rejected, and Completed statuses
- **User-Friendly Interface** - Clean, modern, and responsive design

### 📧 Email Notifications
- **Customer Confirmations** - Automatic booking confirmation emails
- **Admin Notifications** - Instant alerts for new bookings
- **Status Updates** - Email notifications when booking status changes
- **Reminder Emails** - Upcoming appointment reminders (ready for cron implementation)
- **Beautiful Email Templates** - Professional HTML email templates

### 📅 Calendar Integration
- **iCal Export** - Download bookings as .ics files
- **Google Calendar** - Direct "Add to Calendar" links
- **Outlook Integration** - One-click Outlook calendar integration
- **Calendar Feed** - Subscribe to booking calendar

### 🎨 Admin Dashboard
- **Statistics Overview** - Quick view of total, pending, and today's bookings
- **Booking Management** - View, edit, and manage all bookings
- **Service Management** - Create and configure services with colors and pricing
- **Availability Management** - Full control over weekly schedules and exceptions
- **Settings Panel** - Comprehensive settings for customization
- **Dashboard Widgets** - Live availability status and upcoming bookings

### 🔧 Advanced Settings
- **Time Slot Intervals** - 15, 30, or 60-minute intervals
- **Booking Windows** - Minimum notice and maximum advance booking
- **Auto-Approval** - Option to auto-approve or require manual approval
- **Currency Settings** - Customizable currency display
- **Email Toggle** - Enable/disable specific email notifications

### 📋 Availability Management
- **Weekly Schedules** - Set different hours for each day of the week
- **Multiple Time Slots** - Add multiple time slots per day (e.g., morning and evening sessions)
- **Schedule Exceptions** - Create date-specific exceptions for holidays, events, etc.
- **Exception Types** - Unavailable (closed) or Custom Hours
- **Quick Set Options** - Pre-configured templates for common schedules
- **Live Status Widget** - Display current availability status on any page
- **Next Available** - Automatically shows next available booking slot

## Installation

1. Upload the `MyBooking` folder to `/wp-content/plugins/`
2. Activate the plugin through the 'Plugins' menu in WordPress
3. Go to MyBooking → Settings to configure the plugin
4. Create services in MyBooking → Services
5. Add the booking form to any page using shortcodes

## Shortcodes

### Booking Form
```
[mybooking_form]
```
Displays the complete booking form with service selection, date/time picker, and customer information.

### Calendar View
```
[mybooking_calendar]
```
Displays a calendar view of all bookings (requires additional calendar library integration).

### My Bookings
```
[mybooking_my_bookings]
```
Displays logged-in user's bookings (requires user authentication).

### Availability Widget
```
[mybooking_availability]
```
Displays live availability status with weekly schedule and current open/closed status.

## Usage

### Creating a Service

1. Go to **MyBooking → Services**
2. Click **Add New**
3. Fill in:
   - Service Name
   - Description
   - Duration (in minutes)
   - Price (optional)
   - Color (for calendar display)
   - Active status
4. Click **Save Service**

### Managing Bookings

1. Go to **MyBooking → Bookings**
2. View all bookings with filtering options
3. Click **Edit** to update booking details or status
4. Status changes trigger automatic email notifications

### Configuring Settings

1. Go to **MyBooking → Settings**
2. Configure:
   - **Time Slot Interval**: How often time slots are available
   - **Minimum Booking Notice**: Hours in advance required
   - **Maximum Booking Advance**: Days in advance allowed
   - **Default Status**: Auto-approve or require approval
   - **Email Notifications**: Toggle various email types
   - **Calendar Sync**: Enable calendar integration features

### Setting Up Availability

1. Go to **MyBooking → Availability**
2. **Set Weekly Schedule**:
   - Check each day you want to be available
   - Set start and end times for each day
   - Add multiple time slots per day if needed (e.g., for lunch breaks)
   - Use "Quick Set" buttons for common schedules
3. **Add Exceptions** (optional):
   - Click "Add Exception"
   - Select date and type (Unavailable or Custom Hours)
   - Add reason (optional, for your reference)
   - Save exception
4. Click **Save Availability Schedule**

**Quick Set Examples:**
- "Weekdays 9-5": Automatically sets Mon-Fri 9 AM - 5 PM
- "Weekend 10-4": Automatically sets Sat-Sun 10 AM - 4 PM

## Database Structure

The plugin creates 5 database tables:

1. **`wp_mybooking_bookings`** - Stores all booking information
2. **`wp_mybooking_services`** - Stores service definitions
3. **`wp_mybooking_availability`** - Stores weekly availability schedules
4. **`wp_mybooking_availability_exceptions`** - Stores date-specific exceptions
5. **`wp_mybooking_settings`** - Stores plugin settings

## File Structure

```
MyBooking/
├── my_booking.php (Main plugin file)
├── includes/
│   ├── class-mybooking-activator.php
│   ├── class-mybooking-deactivator.php
│   ├── class-mybooking-core.php
│   ├── class-mybooking-database.php
│   ├── class-mybooking-email.php
│   ├── class-mybooking-calendar.php
│   ├── class-mybooking-availability-helper.php
│   ├── class-mybooking-dashboard-widgets.php
│   ├── class-mybooking-shortcodes.php
│   └── class-mybooking-ajax.php
├── admin/
│   ├── class-mybooking-admin.php
│   ├── css/
│   │   └── mybooking-admin.css
│   ├── js/
│   │   └── mybooking-admin.js
│   └── views/
│       ├── dashboard.php
│       ├── bookings.php
│       ├── services.php
│       ├── availability.php
│       └── settings.php
└── public/
    ├── class-mybooking-public.php
    ├── css/
    │   └── mybooking-public.css
    ├── js/
    │   └── mybooking-public.js
    └── templates/
        ├── booking-form.php
        ├── booking-calendar.php
        └── my-bookings.php
```

## AJAX Endpoints

### Public AJAX Actions
- `mybooking_get_available_slots` - Fetch available time slots for a date
- `mybooking_create_booking` - Create a new booking
- `mybooking_get_bookings` - Get bookings for calendar view

### Admin AJAX Actions
- `mybooking_update_booking_status` - Update booking status
- `mybooking_delete_booking` - Delete a booking

## Email Templates

The plugin includes beautiful HTML email templates for:
- Customer booking confirmation
- Admin new booking notification
- Appointment reminders
- Booking status updates

## Calendar Integration Details

### iCal Export
- Standard .ics format
- Compatible with all major calendar applications
- Includes event details, times, and reminders

### Google Calendar
- Direct "Add to Calendar" link
- Pre-fills all event information
- Opens in user's Google Calendar

### Outlook Integration
- Outlook.com and Office 365 compatible
- Direct calendar event creation
- No additional login required

## Future Enhancements

Planned features for future versions:
- ✅ Payment integration (PayPal, Stripe)
- ✅ Multi-language support
- ✅ Google Calendar two-way sync
- ✅ Customer booking history dashboard
- ✅ Advanced reporting and analytics
- ✅ Custom fields for services
- ✅ Booking deposits and cancellation fees
- ✅ SMS notifications
- ✅ Team member availability (multi-user support)
- ✅ Recurring exceptions
- ✅ Automatic holiday detection

## Support

For support, feature requests, or bug reports, please contact the plugin developer.

## License

This plugin is licensed under GPL v2 or later.

## Credits

Developed with ❤️ for WordPress

---

**Version:** 1.0.0  
**Requires at least:** WordPress 5.0  
**Tested up to:** WordPress 6.6  
**PHP Version:** 7.4 or higher
