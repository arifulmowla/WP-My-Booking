<?php
if (!defined('ABSPATH')) exit;

global $wpdb;
$table_availability = $wpdb->prefix . 'mybooking_availability';

// Handle form submissions
if (isset($_POST['mybooking_save_availability']) && check_admin_referer('mybooking_save_availability')) {
    
    // Delete all existing availability for current user
    $wpdb->delete($table_availability, array('user_id' => get_current_user_id()));
    
    // Insert new availability
    if (isset($_POST['days']) && is_array($_POST['days'])) {
        foreach ($_POST['days'] as $day => $slots) {
            if (isset($slots['enabled']) && $slots['enabled'] == '1') {
                
                // Handle multiple time slots per day
                if (isset($slots['times']) && is_array($slots['times'])) {
                    foreach ($slots['times'] as $time_slot) {
                        if (!empty($time_slot['start']) && !empty($time_slot['end'])) {
                            $wpdb->insert(
                                $table_availability,
                                array(
                                    'user_id' => get_current_user_id(),
                                    'day_of_week' => intval($day),
                                    'start_time' => sanitize_text_field($time_slot['start']),
                                    'end_time' => sanitize_text_field($time_slot['end']),
                                    'is_active' => 1
                                )
                            );
                        }
                    }
                }
            }
        }
    }
    
    echo '<div class="notice notice-success is-dismissible"><p>Availability settings saved successfully!</p></div>';
}

// Handle delete time slot exception
if (isset($_GET['action']) && $_GET['action'] == 'delete_exception' && isset($_GET['id'])) {
    check_admin_referer('delete_exception_' . $_GET['id']);
    $wpdb->delete($wpdb->prefix . 'mybooking_availability_exceptions', array('id' => intval($_GET['id'])));
    echo '<div class="notice notice-success is-dismissible"><p>Exception deleted successfully!</p></div>';
}

// Handle save exception
if (isset($_POST['mybooking_save_exception']) && check_admin_referer('mybooking_save_exception')) {
    $exception_date = sanitize_text_field($_POST['exception_date']);
    $exception_type = sanitize_text_field($_POST['exception_type']);
    $exception_start = sanitize_text_field($_POST['exception_start']);
    $exception_end = sanitize_text_field($_POST['exception_end']);
    
    // Create exceptions table if it doesn't exist
    $table_exceptions = $wpdb->prefix . 'mybooking_availability_exceptions';
    $charset_collate = $wpdb->get_charset_collate();
    
    $sql = "CREATE TABLE IF NOT EXISTS $table_exceptions (
        id bigint(20) NOT NULL AUTO_INCREMENT,
        user_id bigint(20) NOT NULL,
        exception_date date NOT NULL,
        exception_type varchar(20) NOT NULL,
        start_time time DEFAULT NULL,
        end_time time DEFAULT NULL,
        reason text DEFAULT NULL,
        created_at datetime DEFAULT CURRENT_TIMESTAMP,
        PRIMARY KEY (id),
        KEY user_id (user_id),
        KEY exception_date (exception_date)
    ) $charset_collate;";
    
    require_once(ABSPATH . 'wp-admin/includes/upgrade.php');
    dbDelta($sql);
    
    $data = array(
        'user_id' => get_current_user_id(),
        'exception_date' => $exception_date,
        'exception_type' => $exception_type,
        'reason' => sanitize_textarea_field($_POST['exception_reason'])
    );
    
    if ($exception_type == 'custom') {
        $data['start_time'] = $exception_start;
        $data['end_time'] = $exception_end;
    }
    
    $wpdb->insert($table_exceptions, $data);
    echo '<div class="notice notice-success is-dismissible"><p>Exception added successfully!</p></div>';
}

// Get current availability
$current_user_id = get_current_user_id();
$availability = $wpdb->get_results($wpdb->prepare(
    "SELECT * FROM $table_availability WHERE user_id = %d ORDER BY day_of_week, start_time",
    $current_user_id
));

// Organize availability by day
$availability_by_day = array();
foreach ($availability as $slot) {
    if (!isset($availability_by_day[$slot->day_of_week])) {
        $availability_by_day[$slot->day_of_week] = array();
    }
    $availability_by_day[$slot->day_of_week][] = $slot;
}

// Get exceptions
$table_exceptions = $wpdb->prefix . 'mybooking_availability_exceptions';
$exceptions = $wpdb->get_results($wpdb->prepare(
    "SELECT * FROM $table_exceptions WHERE user_id = %d AND exception_date >= %s ORDER BY exception_date",
    $current_user_id,
    date('Y-m-d')
));

$days_of_week = array(
    0 => 'Sunday',
    1 => 'Monday',
    2 => 'Tuesday',
    3 => 'Wednesday',
    4 => 'Thursday',
    5 => 'Friday',
    6 => 'Saturday'
);
?>

<div class="wrap mybooking-availability">
    <h1>Availability Settings</h1>
    
    <p class="description">Set your weekly availability schedule. You can add multiple time slots per day and create exceptions for specific dates.</p>
    
    <div class="mybooking-availability-container">
        
        <!-- Weekly Schedule -->
        <div class="mybooking-section">
            <h2>Weekly Schedule</h2>
            
            <form method="post" action="" id="availability-form">
                <?php wp_nonce_field('mybooking_save_availability'); ?>
                
                <div class="availability-days">
                    <?php foreach ($days_of_week as $day_num => $day_name): ?>
                        <?php 
                        $day_slots = isset($availability_by_day[$day_num]) ? $availability_by_day[$day_num] : array();
                        $is_enabled = !empty($day_slots);
                        ?>
                        
                        <div class="day-schedule" data-day="<?php echo $day_num; ?>">
                            <div class="day-header">
                                <label class="day-toggle">
                                    <input type="checkbox" 
                                           name="days[<?php echo $day_num; ?>][enabled]" 
                                           value="1" 
                                           class="day-enabled"
                                           <?php checked($is_enabled); ?>>
                                    <span class="day-name"><?php echo $day_name; ?></span>
                                </label>
                                
                                <button type="button" class="button button-small add-time-slot" 
                                        <?php echo !$is_enabled ? 'style="display:none;"' : ''; ?>>
                                    + Add Time Slot
                                </button>
                            </div>
                            
                            <div class="time-slots" <?php echo !$is_enabled ? 'style="display:none;"' : ''; ?>>
                                <?php if (empty($day_slots)): ?>
                                    <div class="time-slot-row">
                                        <input type="time" 
                                               name="days[<?php echo $day_num; ?>][times][0][start]" 
                                               value="09:00" 
                                               class="time-input">
                                        <span class="time-separator">to</span>
                                        <input type="time" 
                                               name="days[<?php echo $day_num; ?>][times][0][end]" 
                                               value="17:00" 
                                               class="time-input">
                                        <button type="button" class="button button-small remove-time-slot" style="visibility:hidden;">Remove</button>
                                    </div>
                                <?php else: ?>
                                    <?php foreach ($day_slots as $index => $slot): ?>
                                        <div class="time-slot-row">
                                            <input type="time" 
                                                   name="days[<?php echo $day_num; ?>][times][<?php echo $index; ?>][start]" 
                                                   value="<?php echo esc_attr(substr($slot->start_time, 0, 5)); ?>" 
                                                   class="time-input">
                                            <span class="time-separator">to</span>
                                            <input type="time" 
                                                   name="days[<?php echo $day_num; ?>][times][<?php echo $index; ?>][end]" 
                                                   value="<?php echo esc_attr(substr($slot->end_time, 0, 5)); ?>" 
                                                   class="time-input">
                                            <button type="button" class="button button-small remove-time-slot">Remove</button>
                                        </div>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </div>
                            
                            <div class="day-unavailable" <?php echo $is_enabled ? 'style="display:none;"' : ''; ?>>
                                <span class="unavailable-text">Unavailable</span>
                            </div>
                        </div>
                        
                    <?php endforeach; ?>
                </div>
                
                <div class="availability-actions">
                    <button type="submit" name="mybooking_save_availability" class="button button-primary button-large">
                        Save Availability Schedule
                    </button>
                    
                    <button type="button" class="button button-large quick-set-weekdays">
                        Quick Set: Weekdays 9-5
                    </button>
                    
                    <button type="button" class="button button-large quick-set-weekend">
                        Quick Set: Weekend 10-4
                    </button>
                </div>
            </form>
        </div>
        
        <!-- Exceptions -->
        <div class="mybooking-section">
            <h2>Schedule Exceptions</h2>
            <p class="description">Add specific dates when your availability differs from your regular schedule (holidays, special events, etc.)</p>
            
            <button type="button" class="button add-exception-btn" onclick="document.getElementById('exception-form').style.display='block';">
                + Add Exception
            </button>
            
            <div id="exception-form" class="exception-form" style="display:none;">
                <h3>Add New Exception</h3>
                <form method="post" action="">
                    <?php wp_nonce_field('mybooking_save_exception'); ?>
                    
                    <table class="form-table">
                        <tr>
                            <th><label for="exception_date">Date</label></th>
                            <td>
                                <input type="date" 
                                       name="exception_date" 
                                       id="exception_date" 
                                       required 
                                       min="<?php echo date('Y-m-d'); ?>"
                                       class="regular-text">
                            </td>
                        </tr>
                        <tr>
                            <th><label for="exception_type">Type</label></th>
                            <td>
                                <select name="exception_type" id="exception_type" class="regular-text" onchange="toggleExceptionTimes(this.value)">
                                    <option value="unavailable">Unavailable (Closed)</option>
                                    <option value="custom">Custom Hours</option>
                                </select>
                            </td>
                        </tr>
                        <tr id="exception_times" style="display:none;">
                            <th><label>Custom Hours</label></th>
                            <td>
                                <input type="time" name="exception_start" id="exception_start" class="time-input">
                                <span class="time-separator">to</span>
                                <input type="time" name="exception_end" id="exception_end" class="time-input">
                            </td>
                        </tr>
                        <tr>
                            <th><label for="exception_reason">Reason (Optional)</label></th>
                            <td>
                                <textarea name="exception_reason" 
                                          id="exception_reason" 
                                          rows="3" 
                                          class="large-text"
                                          placeholder="e.g., Holiday, Conference, Out of office"></textarea>
                            </td>
                        </tr>
                    </table>
                    
                    <p class="submit">
                        <input type="submit" name="mybooking_save_exception" class="button button-primary" value="Add Exception">
                        <button type="button" class="button" onclick="document.getElementById('exception-form').style.display='none';">Cancel</button>
                    </p>
                </form>
            </div>
            
            <?php if (!empty($exceptions)): ?>
                <h3>Upcoming Exceptions</h3>
                <table class="wp-list-table widefat fixed striped">
                    <thead>
                        <tr>
                            <th>Date</th>
                            <th>Type</th>
                            <th>Hours</th>
                            <th>Reason</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($exceptions as $exception): ?>
                            <tr>
                                <td><?php echo date('F j, Y', strtotime($exception->exception_date)); ?></td>
                                <td>
                                    <?php if ($exception->exception_type == 'unavailable'): ?>
                                        <span class="status-badge status-cancelled">Unavailable</span>
                                    <?php else: ?>
                                        <span class="status-badge status-pending">Custom Hours</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php if ($exception->exception_type == 'custom'): ?>
                                        <?php echo date('g:i A', strtotime($exception->start_time)); ?> - 
                                        <?php echo date('g:i A', strtotime($exception->end_time)); ?>
                                    <?php else: ?>
                                        Closed
                                    <?php endif; ?>
                                </td>
                                <td><?php echo esc_html($exception->reason); ?></td>
                                <td>
                                    <a href="?page=mybooking-availability&action=delete_exception&id=<?php echo $exception->id; ?>&_wpnonce=<?php echo wp_create_nonce('delete_exception_' . $exception->id); ?>" 
                                       class="button button-small"
                                       onclick="return confirm('Are you sure you want to delete this exception?');">
                                        Delete
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <p class="no-exceptions">No exceptions scheduled.</p>
            <?php endif; ?>
        </div>
        
    </div>
</div>

<script>
jQuery(document).ready(function($) {
    
    // Toggle day availability
    $('.day-enabled').on('change', function() {
        var daySchedule = $(this).closest('.day-schedule');
        var timeSlots = daySchedule.find('.time-slots');
        var unavailable = daySchedule.find('.day-unavailable');
        var addBtn = daySchedule.find('.add-time-slot');
        
        if ($(this).is(':checked')) {
            timeSlots.show();
            unavailable.hide();
            addBtn.show();
        } else {
            timeSlots.hide();
            unavailable.show();
            addBtn.hide();
        }
    });
    
    // Add time slot
    $('.add-time-slot').on('click', function() {
        var daySchedule = $(this).closest('.day-schedule');
        var day = daySchedule.data('day');
        var timeSlots = daySchedule.find('.time-slots');
        var index = timeSlots.find('.time-slot-row').length;
        
        var newSlot = '<div class="time-slot-row">' +
            '<input type="time" name="days[' + day + '][times][' + index + '][start]" value="09:00" class="time-input">' +
            '<span class="time-separator">to</span>' +
            '<input type="time" name="days[' + day + '][times][' + index + '][end]" value="17:00" class="time-input">' +
            '<button type="button" class="button button-small remove-time-slot">Remove</button>' +
            '</div>';
        
        timeSlots.append(newSlot);
        updateRemoveButtons(daySchedule);
    });
    
    // Remove time slot
    $(document).on('click', '.remove-time-slot', function() {
        var daySchedule = $(this).closest('.day-schedule');
        $(this).closest('.time-slot-row').remove();
        updateRemoveButtons(daySchedule);
    });
    
    // Update remove button visibility
    function updateRemoveButtons(daySchedule) {
        var slots = daySchedule.find('.time-slot-row');
        if (slots.length === 1) {
            slots.find('.remove-time-slot').css('visibility', 'hidden');
        } else {
            slots.find('.remove-time-slot').css('visibility', 'visible');
        }
    }
    
    // Initialize remove buttons
    $('.day-schedule').each(function() {
        updateRemoveButtons($(this));
    });
    
    // Quick set weekdays
    $('.quick-set-weekdays').on('click', function() {
        // Uncheck all
        $('.day-enabled').prop('checked', false).trigger('change');
        
        // Check Monday-Friday (1-5)
        for (var i = 1; i <= 5; i++) {
            var daySchedule = $('.day-schedule[data-day="' + i + '"]');
            daySchedule.find('.day-enabled').prop('checked', true).trigger('change');
            
            // Set 9-5 if no slots exist
            var timeSlots = daySchedule.find('.time-slot-row');
            if (timeSlots.length === 0) {
                daySchedule.find('.add-time-slot').click();
            }
            timeSlots.eq(0).find('input[type="time"]').eq(0).val('09:00');
            timeSlots.eq(0).find('input[type="time"]').eq(1).val('17:00');
        }
    });
    
    // Quick set weekend
    $('.quick-set-weekend').on('click', function() {
        // Check Saturday-Sunday (6, 0)
        [0, 6].forEach(function(day) {
            var daySchedule = $('.day-schedule[data-day="' + day + '"]');
            daySchedule.find('.day-enabled').prop('checked', true).trigger('change');
            
            var timeSlots = daySchedule.find('.time-slot-row');
            if (timeSlots.length === 0) {
                daySchedule.find('.add-time-slot').click();
            }
            timeSlots.eq(0).find('input[type="time"]').eq(0).val('10:00');
            timeSlots.eq(0).find('input[type="time"]').eq(1).val('16:00');
        });
    });
});

function toggleExceptionTimes(type) {
    var timesRow = document.getElementById('exception_times');
    if (type === 'custom') {
        timesRow.style.display = 'table-row';
        document.getElementById('exception_start').required = true;
        document.getElementById('exception_end').required = true;
    } else {
        timesRow.style.display = 'none';
        document.getElementById('exception_start').required = false;
        document.getElementById('exception_end').required = false;
    }
}
</script>

<style>
.mybooking-availability-container {
    max-width: 1200px;
}

.mybooking-section {
    background: white;
    padding: 25px;
    margin: 20px 0;
    border: 1px solid #ddd;
    border-radius: 8px;
    box-shadow: 0 2px 4px rgba(0,0,0,0.05);
}

.mybooking-section h2 {
    margin-top: 0;
    padding-bottom: 15px;
    border-bottom: 2px solid #2271b1;
}

.availability-days {
    margin: 20px 0;
}

.day-schedule {
    background: #f8f9fa;
    border: 2px solid #e0e0e0;
    border-radius: 8px;
    padding: 15px;
    margin-bottom: 15px;
    transition: all 0.3s;
}

.day-schedule:hover {
    border-color: #2271b1;
}

.day-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 10px;
}

.day-toggle {
    display: flex;
    align-items: center;
    cursor: pointer;
    margin: 0;
}

.day-toggle input[type="checkbox"] {
    margin: 0 10px 0 0;
    width: 20px;
    height: 20px;
    cursor: pointer;
}

.day-name {
    font-size: 16px;
    font-weight: 600;
    color: #333;
}

.time-slots {
    margin-top: 15px;
}

.time-slot-row {
    display: flex;
    align-items: center;
    gap: 10px;
    margin-bottom: 10px;
    padding: 10px;
    background: white;
    border-radius: 6px;
}

.time-input {
    padding: 8px 12px;
    border: 2px solid #ddd;
    border-radius: 4px;
    font-size: 14px;
}

.time-separator {
    color: #666;
    font-weight: 500;
}

.day-unavailable {
    margin-top: 10px;
}

.unavailable-text {
    color: #999;
    font-style: italic;
}

.availability-actions {
    margin-top: 30px;
    padding-top: 20px;
    border-top: 2px solid #e0e0e0;
    display: flex;
    gap: 15px;
    flex-wrap: wrap;
}

.exception-form {
    background: #f8f9fa;
    padding: 20px;
    border-radius: 8px;
    margin: 20px 0;
    border: 2px solid #2271b1;
}

.exception-form h3 {
    margin-top: 0;
}

.no-exceptions {
    color: #999;
    font-style: italic;
    padding: 20px;
    text-align: center;
}

.add-exception-btn {
    margin: 15px 0;
}

@media (max-width: 768px) {
    .time-slot-row {
        flex-wrap: wrap;
    }
    
    .day-header {
        flex-direction: column;
        align-items: flex-start;
        gap: 10px;
    }
    
    .availability-actions {
        flex-direction: column;
    }
    
    .availability-actions .button {
        width: 100%;
    }
}
</style>
