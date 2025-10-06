// MyBooking Admin JavaScript

(function($) {
    'use strict';

    $(document).ready(function() {
        
        // Handle booking status updates
        $('.update-booking-status').on('click', function(e) {
            e.preventDefault();
            
            var bookingId = $(this).data('booking-id');
            var status = $(this).data('status');
            
            if (confirm('Are you sure you want to update this booking status?')) {
                $.ajax({
                    url: mybooking_admin.ajax_url,
                    type: 'POST',
                    data: {
                        action: 'mybooking_update_booking_status',
                        nonce: mybooking_admin.nonce,
                        booking_id: bookingId,
                        status: status
                    },
                    success: function(response) {
                        if (response.success) {
                            location.reload();
                        } else {
                            alert('Error: ' + response.data);
                        }
                    },
                    error: function() {
                        alert('An error occurred. Please try again.');
                    }
                });
            }
        });
        
        // Handle booking deletion
        $('.delete-booking').on('click', function(e) {
            if (!confirm('Are you sure you want to delete this booking? This action cannot be undone.')) {
                e.preventDefault();
                return false;
            }
        });
        
    });

})(jQuery);
