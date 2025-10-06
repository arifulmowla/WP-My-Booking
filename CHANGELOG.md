# Changelog

All notable changes to the MyBooking plugin will be documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.0.0/),
and this project adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

---

## [1.0.0] - 2025-10-06

### 🎉 Initial Release

#### ✨ Added - Core Features
- **Multi-Service Booking System** - Create unlimited services with custom settings
- **Smart Time Slot Generation** - Automatic slot creation with conflict prevention
- **Booking Status Management** - Pending, Approved, Cancelled, Rejected, Completed
- **Admin Dashboard** - Statistics, quick actions, and management interface
- **Public Booking Form** - Multi-step form with service selection and date/time picker
- **Shortcode System** - Four shortcodes for different displays

#### ✨ Added - Visual Calendar
- **Custom Calendar Picker** - Replaced native date input with visual calendar
- **Color-Coded Dates** - Green (available), Red (unavailable), Blue (selected)
- **Month Navigation** - Browse through months to find dates
- **Real-Time Availability** - AJAX checks for each date
- **Legend Display** - Visual guide for date color meanings
- **Past Date Prevention** - Gray out and disable past dates

#### ✨ Added - Availability Management
- **Weekly Schedules** - Set different hours for each day of the week
- **Multiple Time Slots** - Add multiple sessions per day (e.g., morning & evening)
- **Schedule Exceptions** - Create date-specific rules
- **Exception Types** - Unavailable (closed) or Custom Hours
- **Quick Set Buttons** - Pre-configured schedules (Weekdays 9-5, Weekend 10-4)
- **Live Status Widget** - Show current open/closed status via shortcode
- **Next Available Slot** - Automatically display next available booking time
- **Availability Enforcement** - Server-side validation prevents bookings outside hours

#### ✨ Added - Email System
- **Customer Confirmations** - Instant booking confirmation emails
- **Admin Notifications** - Real-time new booking alerts
- **Status Update Emails** - Automatic notifications on status changes
- **Automated Reminders** - Configurable reminders before appointments
- **Professional Templates** - Beautiful HTML email design
- **Test Email Feature** - Verify email configuration
- **Manual Reminder Trigger** - Send reminders immediately via admin

#### ✨ Added - Calendar Integration
- **Google Calendar Integration** - One-click add to Google Calendar
- **Outlook Integration** - Direct Outlook.com calendar integration
- **iCal Download** - Standard .ics files for any calendar app
- **Email Calendar Buttons** - Buttons in all confirmation and reminder emails
- **Web Calendar Buttons** - Buttons on booking success page
- **30-Minute Reminders** - Built-in calendar event reminders
- **Secure iCal Downloads** - Nonce-protected file downloads

#### ✨ Added - Dashboard Widgets
- **Availability Status Widget** - Current open/closed status
- **Upcoming Bookings Widget** - Today's and tomorrow's bookings
- **Statistics Dashboard** - Total, pending, and today's booking counts

#### ✨ Added - Settings & Configuration
- **Time Slot Intervals** - Choose 15, 30, or 60-minute intervals
- **Booking Windows** - Set minimum notice and maximum advance
- **Auto-Approval Option** - Choose manual or automatic approval
- **Email Toggles** - Enable/disable specific email types
- **Reminder Configuration** - Set hours before appointment (0-168)
- **Currency Settings** - Customizable currency display
- **Date/Time Formats** - Configurable display formats

#### 🔒 Added - Security Features
- **Nonce Verification** - All forms and AJAX requests protected
- **Capability Checks** - Admin functions require `manage_options`
- **SQL Injection Prevention** - Prepared statements for all queries
- **Input Sanitization** - All user input sanitized
- **Output Escaping** - All output properly escaped
- **XSS Protection** - Prevents cross-site scripting attacks

#### 🗄️ Added - Database
- **5 Custom Tables** - Optimized structure for bookings, services, availability
- **Proper Indexing** - Fast query performance
- **Clean Uninstall** - Complete data removal on uninstall
- **Auto Migration** - Automatic updates for existing installations

#### 📝 Added - Documentation
- **README.md** - Comprehensive plugin documentation
- **QUICK_START.md** - 5-minute setup guide
- **AVAILABILITY_GUIDE.md** - Complete availability system guide
- **EMAIL_SYSTEM.md** - Email notifications documentation
- **CALENDAR_LINKS_GUIDE.md** - Calendar integration guide
- **CHANGELOG.md** - Version history (this file)
- **LICENSE** - GPL v2 license file
- **readme.txt** - WordPress.org readme

#### 🔧 Added - Developer Features
- **AJAX API** - Well-documented AJAX endpoints
- **Action Hooks** - Extensibility points for developers
- **WordPress Cron** - Scheduled task system for reminders
- **Clean Code** - PSR-compliant, well-commented code
- **Modular Architecture** - Easy to extend and customize

### 🐛 Fixed
- **Availability Enforcement** - Prevented bookings outside business hours
- **Calendar Button URLs** - Fixed calendar links on web success page
- **Date Picker Validation** - Added real-time availability checking
- **Email Calendar Links** - Ensured all calendar buttons work in emails
- **Reminder Tracking** - Prevented duplicate reminder emails

### 🔧 Changed
- **Date Input** - Replaced native input with custom visual calendar
- **Email Templates** - Enhanced with calendar integration buttons
- **AJAX Responses** - Now include calendar links
- **Booking Validation** - Added comprehensive server-side checks

### ⚡ Performance
- **Optimized Queries** - Indexed database columns for speed
- **AJAX Loading** - Asynchronous time slot loading
- **Lazy Availability Check** - Only check dates when needed
- **Efficient Cron** - Hourly reminder processing

---

## [Unreleased]

### 🔮 Planned for v1.1
- Payment integration (Stripe, PayPal)
- SMS notifications
- Multi-language support (i18n)
- Customer booking history dashboard
- Advanced reporting and analytics

### 🔮 Planned for v1.2
- Team member management (multi-user support)
- Resource allocation
- Recurring bookings
- Waiting list functionality
- Google Calendar two-way sync

### 🔮 Planned for v2.0
- Mobile app integration
- Advanced custom fields
- Deposit and cancellation fees
- Customer membership system
- Third-party API integrations

---

## Version History Summary

| Version | Release Date | Key Features |
|---------|-------------|--------------|
| 1.0.0   | 2025-10-06  | Initial release with full booking system, calendar integration, email reminders |

---

## Upgrade Instructions

### From Fresh Installation
No action needed - all features are included.

### Database Updates
The plugin automatically handles database migrations:
- Activate plugin to create tables
- Reactivate to add new columns (e.g., `reminder_sent`)
- Settings are preserved during updates

---

## Breaking Changes

### v1.0.0
- None (initial release)

---

## Contributors

- **Md Ariful Mowla** - Initial development and release

---

## Support

For issues, feature requests, or questions:
- Check documentation in the plugin folder
- Review troubleshooting guides
- Test email functionality with built-in tools
- Enable WordPress debug mode for error logging

---

**Note:** This changelog will be updated with each new release. For detailed technical changes, see commit history.

[1.0.0]: https://github.com/yourusername/mybooking/releases/tag/v1.0.0
