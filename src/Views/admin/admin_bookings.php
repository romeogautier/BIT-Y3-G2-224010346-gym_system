<?php ob_start(); ?>
<div class="nav-header">
    <h2>Bookings Management</h2>
    <a href="index.php?action=admin_dashboard" class="btn">&larr; Back to Dashboard</a>
</div>

<?php if(isset($_GET['msg'])): ?>
    <div class="alert-success">Booking status updated successfully!</div>
<?php endif; ?>

<table>
    <thead>
        <tr><th>ID</th><th>Member</th><th>Trainer</th><th>Date</th><th>Amount</th><th>Status</th><th>Action</th></tr>
    </thead>
    <tbody>
        <?php foreach($bookings as $b): ?>
        <tr id="booking-row-<?= $b['booking_id'] ?>">
            <td>#<?= $b['booking_id'] ?></td>
            <td><?= htmlspecialchars($b['member_name']) ?></td>
            <td><?= htmlspecialchars($b['trainer_name']) ?></td>
            <td><?= date('M d, Y', strtotime($b['session_date'])) ?></td>
            <td>RWF <?= number_format($b['amount']) ?></td>
            <td id="status-cell-<?= $b['booking_id'] ?>" class="status-<?= $b['status'] ?>"><?= ucfirst($b['status']) ?></td>
            <td class="action-buttons">
                <?php if($b['status'] === 'pending'): ?>
                    <!-- Using AJAX JS to confirm/reject instantly -->
                    <button class="ajax-action-btn btn-approve" data-id="<?= $b['booking_id'] ?>" data-status="confirmed">Confirm</button>
                    <button class="ajax-action-btn btn-reject" data-id="<?= $b['booking_id'] ?>" data-status="cancelled">Cancel</button>
                <?php else: ?>
                    <span class="text-muted">Processed</span>
                <?php endif; ?>
            </td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>
<?php 
$content = ob_get_clean(); 
require __DIR__ . '/../layout.php'; 
?>