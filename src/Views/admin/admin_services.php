<?php ob_start(); ?>
<div class="nav-header">
    <h2>Services Management</h2>
    <a href="index.php?action=admin_dashboard" class="btn">&larr; Back to Dashboard</a>
</div>

<?php if(isset($_GET['msg'])): ?>
    <div class="alert-success">Service data successfully <?= htmlspecialchars($_GET['msg']) ?>!</div>
<?php endif; ?>

<div class="admin-form <?= $editingService ? 'edit-mode' : '' ?>">
    <!-- MUST ADD enctype FOR FILE UPLOADS -->
    <form method="POST" enctype="multipart/form-data">
        <input type="hidden" name="service_id" value="<?= $editingService['service_id'] ?? '' ?>">
        
        <h3><?= $editingService ? 'Edit Service' : 'Add New Service' ?></h3>
        
        <div class="form-row">
            <div class="form-col">
                <label>Service Name</label>
                <input type="text" name="name" value="<?= htmlspecialchars($editingService['service_name'] ?? '') ?>" required>
            </div>
            <div class="form-col">
                <label>Description</label>
                <input type="text" name="desc" value="<?= htmlspecialchars($editingService['description'] ?? '') ?>" required>
            </div>
            <div class="form-col">
                <label>Upload Image <?= $editingService ? '(Leave blank to keep current)' : '' ?></label>
                <!-- File Input -->
                <input type="file" name="image" accept="image/*" <?= $editingService ? '' : 'required' ?> style="padding: 7px; border: 1px solid #ccc; border-radius: 4px; width: 100%;">
            </div>
            <div>
                <?php if($editingService): ?>
                    <button type="submit" name="update_service" class="btn-approve" style="padding: 10px 15px;">Save Changes</button>
                    <a href="index.php?action=admin_manage_services" class="btn" style="background: #95a5a6; padding: 10px 15px; text-decoration: none;">Cancel</a>
                <?php else: ?>
                    <button type="submit" name="add_service">Add Service</button>
                <?php endif; ?>
            </div>
        </div>
    </form>
</div>

<h3>Current Services</h3>
<table>
    <tr><th>Image</th><th>Service Name</th><th>Description</th><th>Actions</th></tr>
    <?php foreach($services as $s): ?>
    <tr>
        <!-- Display the image path stored in the DB -->
        <td>
            <img src="<?= htmlspecialchars($s['icon']) ?>" alt="<?= htmlspecialchars($s['service_name']) ?>" style="width: 50px; height: 50px; object-fit: cover; border-radius: 4px; box-shadow: 0 2px 4px rgba(0,0,0,0.1);">
        </td>
        <td><strong><?= htmlspecialchars($s['service_name']) ?></strong></td>
        <td><?= htmlspecialchars($s['description']) ?></td>
        <td>
            <div class="action-buttons">
            <a href="index.php?action=admin_manage_services&edit_id=<?= $s['service_id'] ?>" class="btn-edit">Edit</a>
            <a href="index.php?action=admin_manage_services&delete_id=<?= $s['service_id'] ?>" class="btn-delete" onclick="return confirm('Delete this service?');">Delete</a>
            </div>
        </td>
    </tr>
    <?php endforeach; ?>
</table>
<?php 
$content = ob_get_clean(); 
require __DIR__ . '/../layout.php'; 
?>