<?php ob_start(); ?>
<div class="nav-header">
    <h2>Trainer Dashboard</h2>
    <p style="color: #666; margin-top: 5px;">Welcome, <strong><?= htmlspecialchars($_SESSION['username']) ?></strong>!</p>
</div>

<?php if(isset($_SESSION['flash_success'])): ?>
    <div class="alert-success"><?= $_SESSION['flash_success']; unset($_SESSION['flash_success']); ?></div>
<?php endif; ?>

<h3>My Upcoming Sessions</h3>
<table>
    <thead>
        <tr>
            <th>Client</th>
            <th>Contact</th>
            <th>Date & Time</th>
            <th>Duration</th>
            <th>Status</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        <?php if(empty($bookings)): ?>
            <tr><td colspan="6" style="text-align: center;">No sessions booked yet.</td></tr>
        <?php else: ?>
            <?php foreach($bookings as $b): ?>
            <tr>
                <td><strong><?= htmlspecialchars($b['member_name']) ?></strong></td>
                <td><?= htmlspecialchars($b['phone']) ?></td>
                <td><?= date('M d, Y h:i A', strtotime($b['session_date'])) ?></td>
                <td><?= $b['duration'] ?> hr(s)</td>
                <td class="status-<?= $b['status'] ?>"><?= ucfirst($b['status']) ?></td>
                <td>
                    <?php if($b['status'] === 'pending' || $b['status'] === 'confirmed'): ?>
                        <form method="POST" action="index.php?action=trainer_update_booking" style="display:inline;">
                            <input type="hidden" name="booking_id" value="<?= $b['booking_id'] ?>">
                            <input type="hidden" name="status" value="completed">
                            <button type="submit" name="update_status" class="btn-approve" style="padding: 5px 10px; font-size: 12px;">Mark Completed</button>
                        </form>
                        <form method="POST" action="index.php?action=trainer_update_booking" style="display:inline; margin-left: 5px;">
                            <input type="hidden" name="booking_id" value="<?= $b['booking_id'] ?>">
                            <input type="hidden" name="status" value="cancelled">
                            <button type="submit" name="update_status" class="btn-reject" style="padding: 5px 10px; font-size: 12px;">Cancel</button>
                        </form>
                    <?php else: ?>
                        <span class="text-muted">Processed</span>
                    <?php endif; ?>
                </td>
            </tr>
            <?php endforeach; ?>
        <?php endif; ?>
    </tbody>
</table>
<?php 
$content = ob_get_clean(); 
require __DIR__ . '/layout.php'; 
?>