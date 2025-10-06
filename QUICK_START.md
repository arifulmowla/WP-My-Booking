# ⚡ Quick Start Guide - Availability Feature

## 5-Minute Setup

### Step 1: Activate Plugin (if not already active)
1. Go to **Plugins** in WordPress admin
2. Find **MyBooking**
3. Click **Activate**

### Step 2: Set Your Weekly Availability
1. Navigate to **MyBooking → Availability**
2. Check the boxes for days you're available
3. Set your hours using the time pickers
4. Click **Save Availability Schedule**

**Quick Tip:** Use the "Quick Set: Weekdays 9-5" button for instant setup!

### Step 3: Add Your First Service (if not done)
1. Go to **MyBooking → Services**
2. Click **Add New**
3. Fill in service details
4. Click **Save Service**

### Step 4: Add Booking Form to a Page
1. Create or edit a WordPress page
2. Add this shortcode: `[mybooking_form]`
3. Publish the page
4. Done! Your booking system is live!

---

## Common Scenarios

### Scenario 1: "I work Monday-Friday, 9 AM to 5 PM"
**Solution:**
1. Go to **MyBooking → Availability**
2. Click **"Quick Set: Weekdays 9-5"**
3. Click **Save Availability Schedule**
✅ Done in 10 seconds!

### Scenario 2: "I need a lunch break from 12-1 PM"
**Solution:**
1. Go to **MyBooking → Availability**
2. For each day, add TWO time slots:
   - Slot 1: 9:00 AM - 12:00 PM
   - Slot 2: 1:00 PM - 5:00 PM
3. Click **Save Availability Schedule**
✅ Split schedule created!

### Scenario 3: "I'm closed on Christmas Day"
**Solution:**
1. Go to **MyBooking → Availability**
2. Scroll to "Schedule Exceptions"
3. Click **"Add Exception"**
4. Set:
   - Date: December 25
   - Type: Unavailable
   - Reason: "Christmas Holiday"
5. Click **Add Exception**
✅ Day blocked!

### Scenario 4: "I close early on New Year's Eve"
**Solution:**
1. Go to **MyBooking → Availability**
2. Click **"Add Exception"**
3. Set:
   - Date: December 31
   - Type: Custom Hours
   - Hours: 9:00 AM - 1:00 PM
   - Reason: "New Year's Eve - Early Close"
4. Click **Add Exception**
✅ Custom hours set!

---

## Display Availability on Your Site

### Show Current Status Widget
Add this shortcode to any page:
```
[mybooking_availability]
```

This displays:
- ✅ Current open/closed status
- ✅ Next available time slot
- ✅ Full weekly schedule

Perfect for your homepage or contact page!

---

## Troubleshooting

### Problem: "No time slots showing on booking form"
**Check:**
1. Is that day enabled in your weekly schedule?
2. Is there an "Unavailable" exception for that date?
3. Is the service duration longer than your available hours?

**Fix:** Go to **MyBooking → Availability** and verify your settings.

### Problem: "Exception not working"
**Check:**
1. Is the date in the future? (Past exceptions are ignored)
2. Did you click "Add Exception"?

**Fix:** Re-add the exception and ensure it's saved.

### Problem: "Dashboard widget not showing"
**Check:**
1. Are you logged in as an admin?
2. Look at the WordPress Dashboard (not plugin pages)

**Fix:** Go to **Dashboard** and scroll down to see widgets.

---

## Pro Tips

### 💡 Tip 1: Plan Ahead
Add exceptions for the entire year's holidays at once!

### 💡 Tip 2: Use Reasons
Always add a reason to exceptions - you'll thank yourself later!

### 💡 Tip 3: Test It Out
Make a test booking after setting up to ensure everything works!

### 💡 Tip 4: Buffer Time
Consider setting your end time 15 minutes earlier than you actually close to allow for booking processing time.

### 💡 Tip 5: Review Monthly
Check your availability settings monthly and clean up old exceptions.

---

## Next Steps

### ✅ You're All Set! Now you can:

1. **Share Your Booking Page**
   - Copy the page URL
   - Share on social media
   - Add to your email signature
   - Put on business cards

2. **Customize Settings**
   - Go to **MyBooking → Settings**
   - Adjust time slot intervals
   - Configure email notifications
   - Set auto-approval

3. **Monitor Bookings**
   - Check **MyBooking → Bookings**
   - View upcoming appointments
   - Approve/reject requests

4. **Explore More**
   - Read the full documentation
   - Try other shortcodes
   - Customize your services

---

## Need Help?

📖 **Full Documentation:** See README.md
📖 **Availability Guide:** See AVAILABILITY_GUIDE.md
📧 **Support:** Contact plugin developer

---

**Congratulations! Your availability system is ready! 🎉**
