<?php
if (!defined('ABSPATH')) exit;

// Handle form submissions
if (isset($_POST['mybooking_save_service']) && check_admin_referer('mybooking_save_service')) {
    $service_id = isset($_POST['service_id']) ? intval($_POST['service_id']) : 0;
    
    $data = array(
        'name' => sanitize_text_field($_POST['name']),
        'description' => sanitize_textarea_field($_POST['description']),
        'duration' => intval($_POST['duration']),
        'price' => floatval($_POST['price']),
        'color' => sanitize_hex_color($_POST['color']),
        'is_active' => isset($_POST['is_active']) ? 1 : 0
    );
    
    if ($service_id) {
        MyBooking_Database::update_service($service_id, $data);
        $message = 'Service updated successfully!';
    } else {
        MyBooking_Database::create_service($data);
        $message = 'Service created successfully!';
    }
    
    echo '<div class="notice notice-success"><p>' . $message . '</p></div>';
}

$action = isset($_GET['action']) ? $_GET['action'] : 'list';
$service_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if (($action == 'edit' || $action == 'add') && ($action == 'add' || $service_id)):
    $service = $action == 'edit' ? MyBooking_Database::get_service($service_id) : null;
?>

<div class="wrap">
    <h1><?php echo $action == 'edit' ? 'Edit Service' : 'Add New Service'; ?></h1>
    
    <form method="post" action="">
        <?php wp_nonce_field('mybooking_save_service'); ?>
        <?php if ($service): ?>
            <input type="hidden" name="service_id" value="<?php echo $service->id; ?>">
        <?php endif; ?>
        
        <table class="form-table">
            <tr>
                <th><label for="name">Service Name *</label></th>
                <td>
                    <input type="text" name="name" id="name" value="<?php echo $service ? esc_attr($service->name) : ''; ?>" required class="regular-text">
                </td>
            </tr>
            <tr>
                <th><label for="description">Description</label></th>
                <td>
                    <textarea name="description" id="description" rows="4" class="large-text"><?php echo $service ? esc_textarea($service->description) : ''; ?></textarea>
                </td>
            </tr>
            <tr>
                <th><label for="duration">Duration (minutes) *</label></th>
                <td>
                    <input type="number" name="duration" id="duration" value="<?php echo $service ? esc_attr($service->duration) : '30'; ?>" required class="small-text" min="15" step="15">
                </td>
            </tr>
            <tr>
                <th><label for="price">Price</label></th>
                <td>
                    <input type="number" name="price" id="price" value="<?php echo $service ? esc_attr($service->price) : '0.00'; ?>" class="small-text" min="0" step="0.01">
                    <p class="description">Leave as 0 for free services</p>
                </td>
            </tr>
            <tr>
                <th><label for="color">Color</label></th>
                <td>
                    <input type="color" name="color" id="color" value="<?php echo $service ? esc_attr($service->color) : '#3498db'; ?>">
                    <p class="description">This color will be used in the calendar view</p>
                </td>
            </tr>
            <tr>
                <th><label for="is_active">Active</label></th>
                <td>
                    <label>
                        <input type="checkbox" name="is_active" id="is_active" value="1" <?php echo ($service && $service->is_active) || !$service ? 'checked' : ''; ?>>
                        Enable this service for booking
                    </label>
                </td>
            </tr>
        </table>
        
        <p class="submit">
            <input type="submit" name="mybooking_save_service" class="button button-primary" value="Save Service">
            <a href="?page=mybooking-services" class="button">Cancel</a>
        </p>
    </form>
</div>

<?php else: ?>

<div class="wrap">
    <h1>
        Services
        <a href="?page=mybooking-services&action=add" class="page-title-action">Add New</a>
    </h1>
    
    <?php
    $services = MyBooking_Database::get_services(false);
    ?>
    
    <table class="wp-list-table widefat fixed striped">
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Duration</th>
                <th>Price</th>
                <th>Color</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($services)): ?>
                <tr>
                    <td colspan="7" style="text-align: center;">No services found</td>
                </tr>
            <?php else: ?>
                <?php foreach ($services as $service): ?>
                    <tr>
                        <td><?php echo $service->id; ?></td>
                        <td>
                            <strong><?php echo esc_html($service->name); ?></strong>
                            <?php if ($service->description): ?>
                                <br><small><?php echo esc_html($service->description); ?></small>
                            <?php endif; ?>
                        </td>
                        <td><?php echo $service->duration; ?> min</td>
                        <td>$<?php echo number_format($service->price, 2); ?></td>
                        <td>
                            <span class="color-badge" style="background-color: <?php echo esc_attr($service->color); ?>"></span>
                            <?php echo esc_html($service->color); ?>
                        </td>
                        <td>
                            <?php if ($service->is_active): ?>
                                <span class="status-badge status-approved">Active</span>
                            <?php else: ?>
                                <span class="status-badge status-cancelled">Inactive</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <a href="?page=mybooking-services&action=edit&id=<?php echo $service->id; ?>" class="button button-small">
                                Edit
                            </a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<?php endif; ?>
