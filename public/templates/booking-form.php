<?php
if (!defined('ABSPATH')) exit;

$services = MyBooking_Database::get_services();
?>

<div class="mybooking-form-wrapper">
    <form id="mybooking-form" class="mybooking-form">
        <div class="mybooking-step mybooking-step-1">
            <h3>Select a Service</h3>
            
            <div class="mybooking-services">
                <?php foreach ($services as $service): ?>
                    <label class="mybooking-service-option">
                        <input type="radio" name="service_id" value="<?php echo $service->id; ?>" required>
                        <div class="service-card">
                            <div class="service-color" style="background-color: <?php echo esc_attr($service->color); ?>"></div>
                            <div class="service-info">
                                <h4><?php echo esc_html($service->name); ?></h4>
                                <?php if ($service->description): ?>
                                    <p><?php echo esc_html($service->description); ?></p>
                                <?php endif; ?>
                                <div class="service-meta">
                                    <span class="duration">⏱️ <?php echo $service->duration; ?> min</span>
                                    <?php if ($service->price > 0): ?>
                                        <span class="price">💵 $<?php echo number_format($service->price, 2); ?></span>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </label>
                <?php endforeach; ?>
            </div>
            
            <button type="button" class="mybooking-btn mybooking-next" disabled>Next</button>
        </div>
        
        <div class="mybooking-step mybooking-step-2" style="display: none;">
            <h3>Select Date & Time</h3>
            
            <div class="mybooking-datetime">
                <div class="mybooking-calendar-wrapper">
                    <label>Choose a Date:</label>
                    <div class="mybooking-calendar">
                        <div class="calendar-header">
                            <button type="button" class="calendar-nav prev-month">&lt;</button>
                            <span class="calendar-month-year"></span>
                            <button type="button" class="calendar-nav next-month">&gt;</button>
                        </div>
                        <div class="calendar-weekdays">
                            <div class="weekday">Su</div>
                            <div class="weekday">Mo</div>
                            <div class="weekday">Tu</div>
                            <div class="weekday">We</div>
                            <div class="weekday">Th</div>
                            <div class="weekday">Fr</div>
                            <div class="weekday">Sa</div>
                        </div>
                        <div class="calendar-days" id="calendar-days">
                            <!-- Days will be populated by JavaScript -->
                        </div>
                    </div>
                    <input type="hidden" id="booking_date" name="date" required>
                    <p class="date-picker-help">
                        <span class="legend">
                            <span class="legend-item"><span class="dot available"></span> Available</span>
                            <span class="legend-item"><span class="dot unavailable"></span> Unavailable</span>
                            <span class="legend-item"><span class="dot selected"></span> Selected</span>
                        </span>
                    </p>
                </div>
                
                <div class="mybooking-time-slots">
                    <label>Available Time Slots:</label>
                    <div id="available-slots" class="time-slots-grid">
                        <p class="select-date-first">Please select a date first</p>
                    </div>
                </div>
            </div>
            
            <input type="hidden" name="time" id="selected_time">
            
            <div class="mybooking-nav">
                <button type="button" class="mybooking-btn mybooking-back">Back</button>
                <button type="button" class="mybooking-btn mybooking-next" disabled>Next</button>
            </div>
        </div>
        
        <div class="mybooking-step mybooking-step-3" style="display: none;">
            <h3>Your Information</h3>
            
            <div class="mybooking-form-fields">
                <div class="mybooking-field">
                    <label for="customer_name">Full Name *</label>
                    <input type="text" id="customer_name" name="name" required placeholder="John Doe">
                </div>
                
                <div class="mybooking-field">
                    <label for="customer_email">Email Address *</label>
                    <input type="email" id="customer_email" name="email" required placeholder="john@example.com">
                </div>
                
                <div class="mybooking-field">
                    <label for="customer_phone">Phone Number</label>
                    <input type="tel" id="customer_phone" name="phone" placeholder="+1 (555) 123-4567">
                </div>
                
                <div class="mybooking-field">
                    <label for="customer_notes">Additional Notes</label>
                    <textarea id="customer_notes" name="notes" rows="4" placeholder="Any special requests or notes..."></textarea>
                </div>
            </div>
            
            <div class="mybooking-summary">
                <h4>Booking Summary</h4>
                <div id="booking-summary"></div>
            </div>
            
            <div class="mybooking-nav">
                <button type="button" class="mybooking-btn mybooking-back">Back</button>
                <button type="submit" class="mybooking-btn mybooking-submit">Complete Booking</button>
            </div>
        </div>
        
        <div class="mybooking-step mybooking-step-success" style="display: none;">
            <div class="mybooking-success">
                <div class="success-icon">✓</div>
                <h3>Booking Confirmed!</h3>
                <p>Your booking has been successfully created. You will receive a confirmation email shortly.</p>
                
                <div id="calendar-links" class="calendar-links">
                    <h4>Add to Calendar:</h4>
                    <a href="#" class="calendar-link google-calendar" target="_blank">
                        📅 Google Calendar
                    </a>
                    <a href="#" class="calendar-link outlook-calendar" target="_blank">
                        📅 Outlook
                    </a>
                    <a href="#" class="calendar-link ical-download">
                        📅 Download iCal
                    </a>
                </div>
                
                <button type="button" class="mybooking-btn" onclick="location.reload();">Book Another Appointment</button>
            </div>
        </div>
        
        <div class="mybooking-loading" style="display: none;">
            <div class="spinner"></div>
            <p>Processing your booking...</p>
        </div>
    </form>
</div>
