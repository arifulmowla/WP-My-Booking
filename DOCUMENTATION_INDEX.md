# 📚 MyBooking Plugin Documentation

Complete documentation for the MyBooking WordPress plugin.

---

## 🚀 Getting Started

### New to MyBooking?

1. **[README.md](README.md)** - Start here! Overview, features, and installation
2. **[QUICK_START.md](QUICK_START.md)** - Get up and running in 5 minutes
3. **[CHANGELOG.md](CHANGELOG.md)** - What's new and version history

---

## 📖 User Guides

### Essential Documentation

| Guide | Description | When to Read |
|-------|-------------|--------------|
| **[AVAILABILITY_GUIDE.md](AVAILABILITY_GUIDE.md)** | Complete guide to setting up your availability schedule | Before accepting bookings |
| **[EMAIL_SYSTEM.md](EMAIL_SYSTEM.md)** | Email notifications and automated reminders | During initial setup |
| **[CALENDAR_LINKS_GUIDE.md](CALENDAR_LINKS_GUIDE.md)** | Calendar integration (Google, Outlook, iCal) | Optional enhancement |
| **[UPDATE_NOTES.md](UPDATE_NOTES.md)** | Latest updates and upgrade instructions | After plugin updates |

---

## 🎯 Quick Reference

### Common Tasks

#### Initial Setup
1. [Install the plugin](README.md#-installation)
2. [Set your availability](QUICK_START.md#2-set-your-availability)
3. [Create your first service](QUICK_START.md#3-create-services)
4. [Add booking form to page](QUICK_START.md#4-add-booking-form)
5. [Test email configuration](EMAIL_SYSTEM.md#test-email-feature)

#### Ongoing Management
- [Managing bookings](README.md#managing-bookings)
- [Updating availability](AVAILABILITY_GUIDE.md)
- [Adding holidays/exceptions](AVAILABILITY_GUIDE.md#schedule-exceptions)
- [Changing email settings](EMAIL_SYSTEM.md#configuration)

#### Troubleshooting
- [Email not sending?](EMAIL_SYSTEM.md#troubleshooting)
- [Reminders not working?](EMAIL_SYSTEM.md#reminders-not-working)
- [Calendar buttons not working?](CALENDAR_LINKS_GUIDE.md#troubleshooting)
- [Availability issues?](AVAILABILITY_GUIDE.md#troubleshooting)

---

## 📋 Documentation by Feature

### Core Features

#### Booking System
- **Shortcodes**: See [README.md - Shortcodes](README.md#-shortcodes)
- **Admin Dashboard**: See [README.md - Admin Dashboard](README.md#-admin-dashboard)
- **Public Form**: See [QUICK_START.md](QUICK_START.md)

#### Availability Management
- **Weekly Schedules**: [AVAILABILITY_GUIDE.md - Weekly Schedules](AVAILABILITY_GUIDE.md)
- **Exceptions**: [AVAILABILITY_GUIDE.md - Exceptions](AVAILABILITY_GUIDE.md)
- **Quick Set**: [AVAILABILITY_GUIDE.md - Quick Set](AVAILABILITY_GUIDE.md)
- **Live Widget**: [README.md - Availability Widget](README.md#mybooking_availability)

#### Email System
- **Confirmations**: [EMAIL_SYSTEM.md - Booking Confirmation](EMAIL_SYSTEM.md)
- **Reminders**: [EMAIL_SYSTEM.md - Automated Reminders](EMAIL_SYSTEM.md)
- **Testing**: [EMAIL_SYSTEM.md - Testing](EMAIL_SYSTEM.md)
- **Templates**: [EMAIL_SYSTEM.md - Email Templates](EMAIL_SYSTEM.md)

#### Calendar Integration
- **Google Calendar**: [CALENDAR_LINKS_GUIDE.md - Google](CALENDAR_LINKS_GUIDE.md)
- **Outlook**: [CALENDAR_LINKS_GUIDE.md - Outlook](CALENDAR_LINKS_GUIDE.md)
- **iCal**: [CALENDAR_LINKS_GUIDE.md - iCal](CALENDAR_LINKS_GUIDE.md)
- **Email Buttons**: [CALENDAR_LINKS_GUIDE.md - Email Integration](CALENDAR_LINKS_GUIDE.md)

---

## 🔧 Technical Documentation

### For Developers

#### Architecture
- **File Structure**: See [README.md - File Structure](README.md#file-structure)
- **Database**: See [README.md - Database Structure](README.md#database-structure)
- **AJAX API**: See [README.md - AJAX Endpoints](README.md#ajax-endpoints)

#### Security
- **Best Practices**: All code includes nonce verification, capability checks, and sanitization
- **SQL Injection**: All queries use prepared statements
- **XSS Prevention**: All output is escaped

#### Hooks & Filters
```php
// Available actions
do_action('mybooking_after_booking_created', $booking_id);
do_action('mybooking_status_changed', $booking_id, $new_status);
do_action('mybooking_send_reminders'); // Cron hook

// Available filters
apply_filters('mybooking_time_slots', $slots, $date, $service_id);
apply_filters('mybooking_email_content', $content, $type, $booking_id);
```

---

## 📊 Documentation Status

| Document | Status | Last Updated |
|----------|--------|--------------|
| README.md | ✅ Complete | 2025-10-06 |
| QUICK_START.md | ✅ Complete | 2025-10-06 |
| AVAILABILITY_GUIDE.md | ✅ Complete | 2025-10-06 |
| EMAIL_SYSTEM.md | ✅ Complete | 2025-10-06 |
| CALENDAR_LINKS_GUIDE.md | ✅ Complete | 2025-10-06 |
| UPDATE_NOTES.md | ✅ Complete | 2025-10-06 |
| CHANGELOG.md | ✅ Complete | 2025-10-06 |
| readme.txt | ✅ Complete | 2025-10-06 |

---

## 🎓 Learning Path

### For First-Time Users

**Day 1: Setup (30 minutes)**
1. Read [README.md](README.md) - Overview
2. Follow [QUICK_START.md](QUICK_START.md) - Installation and setup
3. Test booking form on your site

**Day 2: Configuration (1 hour)**
4. Read [AVAILABILITY_GUIDE.md](AVAILABILITY_GUIDE.md)
5. Set up your complete weekly schedule
6. Add holidays/exceptions

**Day 3: Email Setup (30 minutes)**
7. Read [EMAIL_SYSTEM.md](EMAIL_SYSTEM.md)
8. Configure reminder settings
9. Test email functionality

**Day 4: Enhancement (30 minutes)**
10. Read [CALENDAR_LINKS_GUIDE.md](CALENDAR_LINKS_GUIDE.md)
11. Test calendar integrations
12. Customize if needed

**Day 5: Go Live! (15 minutes)**
13. Final testing
14. Announce to customers
15. Monitor first bookings

---

## 💡 Pro Tips

### Quick Wins
1. Use "Send Test Email" before going live
2. Set up availability exceptions for holidays in advance
3. Enable auto-approval for faster bookings
4. Use the live availability widget on your homepage
5. Install WP Mail SMTP for better email delivery

### Common Mistakes to Avoid
1. ❌ Not setting up availability schedule first
2. ❌ Forgetting to test email configuration
3. ❌ Not adding exceptions for holidays
4. ❌ Setting minimum notice too low
5. ❌ Not testing on mobile devices

---

## 🆘 Getting Help

### Step-by-Step Troubleshooting

**Issue: Emails not sending**
1. Go to [EMAIL_SYSTEM.md - Troubleshooting](EMAIL_SYSTEM.md#troubleshooting)
2. Use "Send Test Email" feature
3. Check spam folder
4. Consider installing SMTP plugin

**Issue: Bookings outside business hours**
1. Go to [AVAILABILITY_GUIDE.md - Troubleshooting](AVAILABILITY_GUIDE.md#troubleshooting)
2. Verify weekly schedule is saved
3. Check exceptions don't override
4. Test with debug mode on

**Issue: Calendar buttons not working**
1. Go to [CALENDAR_LINKS_GUIDE.md - Troubleshooting](CALENDAR_LINKS_GUIDE.md#troubleshooting)
2. Clear browser cache
3. Check browser console for errors
4. Test in different browser

---

## 📞 Support Channels

1. **Documentation** - Check relevant guide above
2. **Debug Mode** - Enable WP_DEBUG to see errors
3. **Test Tools** - Use built-in testing features
4. **WordPress Forums** - Search for similar issues
5. **Plugin Support** - Contact developer

---

## 🔄 Keeping Up-to-Date

### When Updates Are Released

1. Read [CHANGELOG.md](CHANGELOG.md) - See what changed
2. Read [UPDATE_NOTES.md](UPDATE_NOTES.md) - Upgrade instructions
3. Backup your database (recommended)
4. Update the plugin
5. Test key features
6. Check for new settings

---

## 📝 Contributing to Documentation

Found a typo? Have a suggestion? Documentation improvements are welcome!

**How to contribute:**
1. Note the document name and section
2. Describe the improvement
3. Submit feedback to plugin developer

---

## 📄 License

All documentation is released under GPL v2 or later, matching the plugin license.

---

**Documentation Version:** 1.0.0  
**Last Updated:** October 6, 2025  
**Plugin Version:** 1.0.0

---

Made with ❤️ for the WordPress community
