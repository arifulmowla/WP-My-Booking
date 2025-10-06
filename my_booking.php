<?php
/**
 * Plugin Name: MyBooking - Advanced Booking & Scheduling
 * Plugin URI: https://ariful.dk
 * Description: A comprehensive booking and scheduling plugin with email notifications, calendar sync, and clean interface
 * Version: 1.0.0
 * Author: Md Ariful Mowla
 * Author URI: https://ariful.dk
 * License: GPL v2 or later
 * Text Domain: ariful
 */

// Exit if accessed directly
if (!defined('ABSPATH')) {
    exit;
}

// Define plugin constants
define('MYBOOKING_VERSION', '1.0.0');
define('MYBOOKING_PLUGIN_DIR', plugin_dir_path(__FILE__));
define('MYBOOKING_PLUGIN_URL', plugin_dir_url(__FILE__));
define('MYBOOKING_PLUGIN_FILE', __FILE__);

// Include required files
require_once MYBOOKING_PLUGIN_DIR . 'includes/class-mybooking-activator.php';
require_once MYBOOKING_PLUGIN_DIR . 'includes/class-mybooking-deactivator.php';
require_once MYBOOKING_PLUGIN_DIR . 'includes/class-mybooking-core.php';

// Activation hook
register_activation_hook(__FILE__, array('MyBooking_Activator', 'activate'));

// Deactivation hook
register_deactivation_hook(__FILE__, array('MyBooking_Deactivator', 'deactivate'));

// Initialize the plugin
function run_mybooking() {
    $plugin = new MyBooking_Core();
    $plugin->run();
}
run_mybooking();

// Schedule cron job for email reminders
if (!wp_next_scheduled('mybooking_send_reminders')) {
    wp_schedule_event(time(), 'hourly', 'mybooking_send_reminders');
}

// Hook to send reminders
add_action('mybooking_send_reminders', 'mybooking_process_email_reminders');

function mybooking_process_email_reminders() {
    require_once MYBOOKING_PLUGIN_DIR . 'includes/class-mybooking-email.php';
    MyBooking_Email::process_reminders();
}
