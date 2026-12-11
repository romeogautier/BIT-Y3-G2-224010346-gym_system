<?php ob_start(); ?>
<div class="nav-header">
    <h2>Trainers Management</h2>
    <a href="index.php?action=admin_dashboard" class="btn">&larr; Back to Dashboard</a>
</div>

<?php if(isset($_GET['msg'])): ?>
    <div class="alert-success">Trainer Saved successfully <?= htmlspecialchars($_GET['msg']) ?>!</div>
<?php endif; ?>

<div class="admin-form <?= $editingTrainer ? 'edit-mode' : '' ?>">
    <!-- MUST ADD enctype FOR FILE UPLOADS -->
    <form method="POST" enctype="multipart/form-data">
        <input type="hidden" name="trainer_id" value="<?= $editingTrainer['trainer_id'] ?? '' ?>">
        
        <h3><?= $editingTrainer ? 'Edit Trainer' : 'Add New Trainer' ?></h3>
        
        <div class="form-row">
            <div class="form-col">
                <label>Full Name</label>
                <input type="text" name="name" value="<?= htmlspecialchars($editingTrainer['full_name'] ?? '') ?>" required>
            </div>

            <div class="form-col">
                <label>Login Email</label>
                <input type="email" name="email" value="<?= htmlspecialchars($editingTrainer['email'] ?? '') ?>" required>
            </div>

            <div class="form-col">
                <label>Specialization</label>
                <input type="text" name="spec" value="<?= htmlspecialchars($editingTrainer['specialization'] ?? '') ?>" required>
            </div>
            <div class="form-col-small">
                <label>Rate (RWF/hr)</label>
                <input type="number" name="rate" step="5000" value="<?= htmlspecialchars($editingTrainer['hourly_rate'] ?? '') ?>" required>
            </div>
            <div class="form-col">
                <label>Upload Photo <?= $editingTrainer ? '(Leave blank to keep)' : '' ?></label>
                <input type="file" name="image" accept="image/*" <?= $editingTrainer ? '' : 'required' ?> style="padding: 7px; border: 1px solid #ccc; border-radius: 4px; width: 100%;">
            </div>
            <div>
                <?php if($editingTrainer): ?>
                    <button type="submit" name="update_trainer" class="btn-approve" style="padding: 10px 15px;">Save Changes</button>
                    <a href="index.php?action=admin_manage_trainers" class="btn" style="background: #95a5a6; padding: 10px 15px; text-decoration: none;">Cancel</a>
                <?php else: ?>
                    <button type="submit" name="add_trainer">Add Trainer</button>
                <?php endif; ?>
            </div>
        </div>
    </form>
</div>

<h3>Current Trainers</h3>
<table>
    <tr><th>Photo</th><th>ID</th><th>Name</th><th>Specialization</th><th>Rate</th><th>Actions</th></tr>
    <?php foreach($trainers as $t): ?>
    <tr>
        <td>
            <img src="<?= htmlspecialchars($t['image'] ?? 'public/uploads/default_trainer.png') ?>" alt="Trainer" style="width: 50px; height: 50px; object-fit: cover; border-radius: 50%; box-shadow: 0 2px 4px rgba(0,0,0,0.1);">
        </td>
        <td>#<?= $t['trainer_id'] ?></td>
        <td><strong><?= htmlspecialchars($t['full_name']) ?></strong></td>
        <td><?= htmlspecialchars($t['specialization']) ?></td>
        <td>RWF <?= number_format($t['hourly_rate']) ?></td>
        <td>
            <div class="action-buttons">
                <!-- FIXED: Changed $s['service_id'] to $t['trainer_id'] -->
                <a href="index.php?action=admin_manage_trainers&edit_id=<?= $t['trainer_id'] ?>" class="btn-edit">Edit</a>
                <a href="index.php?action=admin_manage_trainers&delete_id=<?= $t['trainer_id'] ?>" class="btn-delete" onclick="return confirm('Delete this trainer?');">Delete</a>
            </div>
        </td>
    </tr>
    <?php endforeach; ?>
</table>
<?php 
$content = ob_get_clean(); 
require __DIR__ . '/../layout.php'; 
?>