# Availability Management Feature - Documentation

## Overview

The Availability Management feature allows administrators to fully customize when they are available for bookings. This includes setting weekly schedules with multiple time slots per day and creating exceptions for specific dates.

## Features

### 1. Weekly Schedule Management

**Set availability for each day of the week:**
- Enable/disable availability for any day
- Add multiple time slots per day (e.g., 9-12 AM and 2-5 PM)
- Quick set buttons for common schedules
- Visual, easy-to-use interface

**How to use:**
1. Go to **MyBooking → Availability**
2. Check the checkbox next to each day you want to be available
3. Set time slots using the time pickers
4. Click "Add Time Slot" to add multiple slots for a single day
5. Click "Save Availability Schedule"

**Quick Set Options:**
- **Weekdays 9-5**: Automatically sets Monday-Friday from 9 AM to 5 PM
- **Weekend 10-4**: Automatically sets Saturday-Sunday from 10 AM to 4 PM

### 2. Schedule Exceptions

**Create exceptions for specific dates:**
- **Unavailable (Closed)**: Block off entire days (holidays, vacations, etc.)
- **Custom Hours**: Set different hours for specific dates (special events, early closures, etc.)

**How to add an exception:**
1. Go to **MyBooking → Availability**
2. Click "Add Exception"
3. Select the date
4. Choose exception type:
   - **Unavailable**: Day will be completely blocked
   - **Custom Hours**: Set specific hours for that day
5. Add an optional reason (visible to you only)
6. Click "Add Exception"

**Examples:**
- Christmas Day: Exception type "Unavailable"
- Early closing: Exception type "Custom Hours" (9 AM - 1 PM)
- Conference day: Exception type "Unavailable" with reason "At conference"

### 3. Availability Widget

Display your availability schedule on any page using the shortcode:

```
[mybooking_availability]
```

**Widget displays:**
- Current status (Available/Unavailable) with live indicator
- Next available time slot if currently closed
- Full weekly schedule
- Clean, professional design

## How It Works

### Priority System

The system checks availability in this order:

1. **Exceptions First**: If there's an exception for the date, it takes priority
2. **Weekly Schedule**: If no exception, checks the regular weekly schedule
3. **Default Fallback**: If no schedule is set, defaults to 9 AM - 5 PM, Monday-Friday

### Integration with Booking Form

When customers use the booking form:

1. They select a date
2. System checks for exceptions on that date
3. If exception type is "Unavailable", no time slots are shown
4. If exception type is "Custom Hours", those hours are used
5. If no exception, regular weekly schedule is used
6. Time slots are generated based on the service duration
7. Already booked slots are automatically excluded

### Database Structure

**Availability Table:**
```
wp_mybooking_availability
- id (primary key)
- user_id (which admin)
- day_of_week (0-6, Sunday-Saturday)
- start_time
- end_time
- is_active
- created_at
```

**Exceptions Table:**
```
wp_mybooking_availability_exceptions
- id (primary key)
- user_id
- exception_date
- exception_type (unavailable/custom)
- start_time (for custom hours)
- end_time (for custom hours)
- reason (optional note)
- created_at
```

## Advanced Features

### Multiple Time Slots Per Day

You can set split schedules, such as:
- **Monday**: 9:00 AM - 12:00 PM, 2:00 PM - 6:00 PM
- **Tuesday**: 8:00 AM - 11:00 AM, 1:00 PM - 4:00 PM, 6:00 PM - 8:00 PM

This is useful for:
- Lunch breaks
- Different session types
- Split shifts

### Helper Functions

The plugin includes helper functions you can use in templates:

```php
// Check if currently open
MyBooking_Availability_Helper::is_currently_open();

// Get next available slot
MyBooking_Availability_Helper::get_next_available_slot();

// Get formatted schedule
MyBooking_Availability_Helper::get_formatted_schedule();

// Get availability summary
MyBooking_Availability_Helper::get_availability_summary();
```

## Best Practices

### 1. Set Your Regular Schedule First
Start by setting up your typical weekly availability before adding exceptions.

### 2. Use Exceptions for One-Time Changes
Don't modify your weekly schedule for temporary changes - use exceptions instead.

### 3. Plan Ahead
Add exceptions for known holidays and events in advance.

### 4. Be Consistent
Keep your schedule consistent to make it easier for customers to remember when you're available.

### 5. Add Reasons to Exceptions
While optional, adding reasons helps you remember why you blocked certain dates.

## Common Use Cases

### Scenario 1: Standard Business Hours
**Setup:**
- Monday-Friday: 9:00 AM - 5:00 PM
- Saturday-Sunday: Closed

**How:**
1. Use "Quick Set: Weekdays 9-5"
2. Leave Saturday and Sunday unchecked

### Scenario 2: Extended Weekend Hours
**Setup:**
- Monday-Friday: 9:00 AM - 6:00 PM
- Saturday: 10:00 AM - 4:00 PM
- Sunday: Closed

**How:**
1. Check Monday-Saturday
2. Set Monday-Friday times: 9:00 AM - 6:00 PM
3. Set Saturday times: 10:00 AM - 4:00 PM

### Scenario 3: Split Schedule with Lunch Break
**Setup:**
- Monday-Friday: 9:00 AM - 12:00 PM, 1:00 PM - 5:00 PM
- Weekends: Closed

**How:**
1. Check Monday-Friday
2. For each day, add two time slots:
   - Slot 1: 9:00 AM - 12:00 PM
   - Slot 2: 1:00 PM - 5:00 PM

### Scenario 4: Holiday Closure
**Setup:**
Close for Christmas Day (December 25)

**How:**
1. Click "Add Exception"
2. Date: December 25
3. Type: Unavailable
4. Reason: "Christmas Holiday"
5. Save

### Scenario 5: Early Closure
**Setup:**
Close early on December 24 (9 AM - 1 PM instead of usual 9 AM - 5 PM)

**How:**
1. Click "Add Exception"
2. Date: December 24
3. Type: Custom Hours
4. Times: 9:00 AM - 1:00 PM
5. Reason: "Christmas Eve - Early Close"
6. Save

## Troubleshooting

### Issue: Time slots not showing for a date
**Solution:**
1. Check if that day is enabled in your weekly schedule
2. Check if there's an "Unavailable" exception for that date
3. Verify the service duration fits within your availability window

### Issue: Exception not working
**Solution:**
1. Make sure the exception date is in the future
2. Verify the exception was saved (check the exceptions list)
3. Try refreshing the booking form page

### Issue: Can't add multiple time slots
**Solution:**
1. Make sure the day is enabled (checkbox checked)
2. Click "Add Time Slot" button
3. If button is not visible, try enabling the day first

## Tips & Tricks

1. **Batch Add Exceptions**: Plan ahead and add all your known holidays/vacations at once
2. **Regular Reviews**: Review your exceptions monthly and remove old ones
3. **Buffer Time**: Consider adding 5-10 minutes buffer between bookings by adjusting your time slots
4. **Test Bookings**: After setting availability, try making a test booking to ensure it works as expected
5. **Mobile Friendly**: The availability interface works great on mobile devices too

## Future Enhancements

Planned improvements:
- Recurring exceptions (e.g., "closed every first Monday")
- Import/export availability schedules
- Copy schedule from previous week/month
- Team member availability (for multiple staff)
- Automatic holiday detection based on location
- Integration with Google Calendar for automatic blocking

## Support

For questions or issues with the availability feature, please contact support or check the main plugin documentation.
