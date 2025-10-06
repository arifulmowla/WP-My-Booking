// MyBooking Public JavaScript

(function($) {
    'use strict';

    var currentStep = 1;
    var selectedService = null;
    var selectedDate = null;
    var selectedTime = null;
    var bookingId = null;
    var currentMonth = new Date();
    var unavailableDates = {};

    $(document).ready(function() {
        
        // Step navigation
        function showStep(step) {
            $('.mybooking-step').hide();
            $('.mybooking-step-' + step).show();
            currentStep = step;
        }
        
        // Service selection
        $('input[name="service_id"]').on('change', function() {
            selectedService = $(this).val();
            $('.mybooking-step-1 .mybooking-next').prop('disabled', false);
        });
        
        // Initialize calendar
        function initCalendar() {
            currentMonth = new Date();
            renderCalendar(currentMonth);
            loadMonthAvailability(currentMonth);
        }
        
        // Render calendar
        function renderCalendar(date) {
            var year = date.getFullYear();
            var month = date.getMonth();
            
            // Set month/year display
            var monthNames = ['January', 'February', 'March', 'April', 'May', 'June',
                            'July', 'August', 'September', 'October', 'November', 'December'];
            $('.calendar-month-year').text(monthNames[month] + ' ' + year);
            
            // Get first day of month and number of days
            var firstDay = new Date(year, month, 1).getDay();
            var daysInMonth = new Date(year, month + 1, 0).getDate();
            
            // Clear previous days
            $('#calendar-days').empty();
            
            // Add empty cells for days before month starts
            for (var i = 0; i < firstDay; i++) {
                $('#calendar-days').append('<div class="calendar-day empty"></div>');
            }
            
            // Add day cells
            var today = new Date();
            today.setHours(0, 0, 0, 0);
            
            for (var day = 1; day <= daysInMonth; day++) {
                var currentDate = new Date(year, month, day);
                var dateStr = formatDate(currentDate);
                var dayClass = 'calendar-day';
                
                // Check if past
                if (currentDate < today) {
                    dayClass += ' past';
                }
                
                // Check if today
                if (currentDate.getTime() === today.getTime()) {
                    dayClass += ' today';
                }
                
                // Check availability status
                if (unavailableDates[dateStr] === false) {
                    dayClass += ' unavailable';
                } else if (unavailableDates[dateStr] === true && currentDate >= today) {
                    dayClass += ' available';
                }
                
                $('#calendar-days').append(
                    '<div class="' + dayClass + '" data-date="' + dateStr + '">' + day + '</div>'
                );
            }
            
            // Bind click events to calendar days
            $('.calendar-day:not(.empty):not(.past):not(.unavailable)').on('click', function() {
                var date = $(this).data('date');
                selectDate(date);
            });
        }
        
        // Format date as YYYY-MM-DD
        function formatDate(date) {
            var year = date.getFullYear();
            var month = String(date.getMonth() + 1).padStart(2, '0');
            var day = String(date.getDate()).padStart(2, '0');
            return year + '-' + month + '-' + day;
        }
        
        // Load availability for entire month
        function loadMonthAvailability(date) {
            var year = date.getFullYear();
            var month = date.getMonth();
            var daysInMonth = new Date(year, month + 1, 0).getDate();
            
            for (var day = 1; day <= daysInMonth; day++) {
                var checkDate = new Date(year, month, day);
                var today = new Date();
                today.setHours(0, 0, 0, 0);
                
                if (checkDate >= today) {
                    var dateStr = formatDate(checkDate);
                    checkDateAvailability(dateStr, true);
                }
            }
        }
        
        // Calendar navigation
        $('.prev-month').on('click', function() {
            currentMonth.setMonth(currentMonth.getMonth() - 1);
            renderCalendar(currentMonth);
            loadMonthAvailability(currentMonth);
        });
        
        $('.next-month').on('click', function() {
            currentMonth.setMonth(currentMonth.getMonth() + 1);
            renderCalendar(currentMonth);
            loadMonthAvailability(currentMonth);
        });
        
        // Select a date
        function selectDate(date) {
            selectedDate = date;
            $('#booking_date').val(date);
            
            // Update visual selection
            $('.calendar-day').removeClass('selected');
            $('.calendar-day[data-date="' + date + '"]').addClass('selected');
            
            // Load time slots
            loadAvailableSlots();
        }
        
        // Check date availability
        function checkDateAvailability(date, isCalendarLoad) {
            isCalendarLoad = isCalendarLoad || false;
            
            $.ajax({
                url: mybooking_public.ajax_url,
                type: 'POST',
                data: {
                    action: 'mybooking_check_date_availability',
                    nonce: mybooking_public.nonce,
                    date: date
                },
                success: function(response) {
                    if (response.success) {
                        unavailableDates[date] = response.data.available;
                        
                        if (isCalendarLoad) {
                            // Update calendar day class
                            var dayEl = $('.calendar-day[data-date="' + date + '"]');
                            if (response.data.available) {
                                dayEl.addClass('available').removeClass('unavailable');
                            } else {
                                dayEl.addClass('unavailable').removeClass('available');
                            }
                        } else {
                            if (!response.data.available) {
                                var message = response.data.message || 'This date is not available';
                                var icon = response.data.reason === 'unavailable' ? '🚫' : '❌';
                                $('#available-slots').html('<p class="date-unavailable">' + icon + ' ' + message + '</p>');
                                $('.mybooking-step-2 .mybooking-next').prop('disabled', true);
                            }
                        }
                    }
                }
            });
        }
        
        // Load available time slots
        function loadAvailableSlots() {
            if (!selectedService || !selectedDate) {
                return;
            }
            
            $('#available-slots').html('<p class="loading">Loading available slots...</p>');
            
            $.ajax({
                url: mybooking_public.ajax_url,
                type: 'POST',
                data: {
                    action: 'mybooking_get_available_slots',
                    nonce: mybooking_public.nonce,
                    service_id: selectedService,
                    date: selectedDate
                },
                success: function(response) {
                    if (response.success && response.data.length > 0) {
                        var slotsHtml = '';
                        response.data.forEach(function(slot) {
                            slotsHtml += '<div class="time-slot" data-time="' + slot.value + '">' + slot.start + '</div>';
                        });
                        $('#available-slots').html(slotsHtml);
                        
                        // Bind click events to time slots
                        $('.time-slot').on('click', function() {
                            if ($(this).hasClass('disabled')) {
                                return;
                            }
                            $('.time-slot').removeClass('selected');
                            $(this).addClass('selected');
                            selectedTime = $(this).data('time');
                            $('#selected_time').val(selectedTime);
                            $('.mybooking-step-2 .mybooking-next').prop('disabled', false);
                        });
                    } else {
                        $('#available-slots').html('<p class="no-slots">No available time slots for this date. Please select another date.</p>');
                    }
                },
                error: function() {
                    $('#available-slots').html('<p class="error">Error loading slots. Please try again.</p>');
                }
            });
        }
        
        // Next button
        $('.mybooking-next').on('click', function() {
            if (currentStep === 1) {
                showStep(2);
                initCalendar();
            } else if (currentStep === 2) {
                updateSummary();
                showStep(3);
            }
        });
        
        // Back button
        $('.mybooking-back').on('click', function() {
            if (currentStep === 2) {
                showStep(1);
            } else if (currentStep === 3) {
                showStep(2);
            }
        });
        
        // Update booking summary
        function updateSummary() {
            var serviceName = $('input[name="service_id"]:checked').closest('.mybooking-service-option').find('h4').text();
            var formattedDate = new Date(selectedDate).toLocaleDateString('en-US', {
                weekday: 'long',
                year: 'numeric',
                month: 'long',
                day: 'numeric'
            });
            
            // Convert 24h time to 12h format
            var timeSlot = $('.time-slot.selected').text();
            
            var summaryHtml = '<p><strong>Service:</strong> ' + serviceName + '</p>';
            summaryHtml += '<p><strong>Date:</strong> ' + formattedDate + '</p>';
            summaryHtml += '<p><strong>Time:</strong> ' + timeSlot + '</p>';
            
            $('#booking-summary').html(summaryHtml);
        }
        
        // Form submission
        $('#mybooking-form').on('submit', function(e) {
            e.preventDefault();
            
            $('.mybooking-step').hide();
            $('.mybooking-loading').show();
            
            var formData = {
                action: 'mybooking_create_booking',
                nonce: mybooking_public.nonce,
                service_id: selectedService,
                date: selectedDate,
                time: selectedTime,
                name: $('#customer_name').val(),
                email: $('#customer_email').val(),
                phone: $('#customer_phone').val(),
                notes: $('#customer_notes').val()
            };
            
            $.ajax({
                url: mybooking_public.ajax_url,
                type: 'POST',
                data: formData,
                success: function(response) {
                    $('.mybooking-loading').hide();
                    
                    if (response.success) {
                        bookingId = response.data.booking_id;
                        
                        // Set calendar links from response
                        if (response.data.calendar_links) {
                            $('.google-calendar').attr('href', response.data.calendar_links.google);
                            $('.outlook-calendar').attr('href', response.data.calendar_links.outlook);
                            $('.ical-download').attr('href', response.data.calendar_links.ical);
                        }
                        
                        showStep('success');
                    } else {
                        alert('Error: ' + response.data);
                        showStep(3);
                    }
                },
                error: function() {
                    $('.mybooking-loading').hide();
                    alert('An error occurred. Please try again.');
                    showStep(3);
                }
            });
        });
        
    });

})(jQuery);
